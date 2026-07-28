<?php
session_start();
require './../config/function.php';
require './../config/auth.php';

// Set JSON header at the very beginning
header('Content-Type: application/json');

// Turn off error display to prevent breaking JSON
ini_set('display_errors', 0);
error_reporting(0);

try {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Not authenticated']);
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['success' => false, 'message' => 'Invalid request method']);
        exit;
    }

    $publisher_id = $_SESSION['auth_publisher']['publisher_id'];
    
    // Debug: Log what we received
    error_log("POST Data: " . print_r($_POST, true));
    
    // Check if required fields exist
    if (!isset($_POST['sender_id']) || !isset($_POST['ad_id']) || 
        !isset($_POST['category']) || !isset($_POST['message'])) {
        echo json_encode([
            'success' => false, 
            'message' => 'Missing required fields',
            'debug' => [
                'has_sender_id' => isset($_POST['sender_id']),
                'has_ad_id' => isset($_POST['ad_id']),
                'has_category' => isset($_POST['category']),
                'has_message' => isset($_POST['message'])
            ]
        ]);
        exit;
    }
    
    $sender_id = intval($_POST['sender_id']);
    $ad_id = trim($_POST['ad_id']);
    $category_code = isset($_POST['category_code']) ? trim($_POST['category_code']) : '';
    $category = trim($_POST['category']);
    $message = trim($_POST['message']);
    $parent_id = isset($_POST['parent_id']) ? intval($_POST['parent_id']) : null;
    
    // Validate inputs
    if (empty($message)) {
        echo json_encode(['success' => false, 'message' => 'Message cannot be empty']);
        exit;
    }
    
    if ($sender_id <= 0) {
        echo json_encode([
            'success' => false, 
            'message' => 'Invalid sender ID',
            'debug' => ['sender_id' => $sender_id, 'original' => $_POST['sender_id']]
        ]);
        exit;
    }
    
    if (empty($ad_id)) {
        echo json_encode([
            'success' => false, 
            'message' => 'Invalid ad ID',
            'debug' => ['ad_id' => $ad_id, 'original' => $_POST['ad_id']]
        ]);
        exit;
    }
    
    if (empty($category)) {
        echo json_encode([
            'success' => false, 
            'message' => 'Invalid category',
            'debug' => ['category' => $category, 'original' => $_POST['category']]
        ]);
        exit;
    }
    
    // Escape for database
    $message_escaped = mysqli_real_escape_string($conn, $message);
    $category_escaped = mysqli_real_escape_string($conn, $category);
    $ad_id_escaped = mysqli_real_escape_string($conn, $ad_id);
    $category_code_escaped = mysqli_real_escape_string($conn, $category_code);
    
    // Insert reply message
    $query = "INSERT INTO messages (sender_id, receiver_id, ad_id, category, category_code, message, parent_id, is_read, is_replied, created_at) 
              VALUES (?, ?, ?, ?, ?, ?, ?, 0, 0, NOW())";
    
    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Database prepare error: ' . $conn->error]);
        exit;
    }

    $stmt->bind_param("iissssi", $publisher_id, $sender_id, $ad_id_escaped, $category_escaped, $category_code_escaped, $message_escaped, $parent_id);

    if ($stmt->execute()) {
        // Update the original message as replied
        if ($parent_id && $parent_id > 0) {
            $update_query = "UPDATE messages SET is_replied = 1 WHERE id = ?";
            $update_stmt = $conn->prepare($update_query);
            if ($update_stmt) {
                $update_stmt->bind_param("i", $parent_id);
                $update_stmt->execute();
                $update_stmt->close();
            }
        }
        
        // Send email notification to the customer (sender_id)
        sendReplyEmailNotification($sender_id, $publisher_id, $message, $ad_id, $category, $category_code, $parent_id);
        
        $stmt->close();
        echo json_encode([
            'success' => true, 
            'message' => 'Reply sent successfully',
            'debug' => [
                'publisher_id' => $publisher_id,
                'sender_id' => $sender_id,
                'ad_id' => $ad_id,
                'category' => $category,
                'category_code' => $category_code
            ]
        ]);
    } else {
        $stmt->close();
        echo json_encode(['success' => false, 'message' => 'Failed to send reply: ' . $stmt->error]);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}

function sendReplyEmailNotification($customer_id, $publisher_id, $messageText, $adId, $category, $category_code, $parent_id = null) {
    global $conn;
    
    // Get customer's email and name
    $customer_stmt = $conn->prepare("SELECT publisher_email, publisher_name FROM addpublisher WHERE publisher_id = ?");
    $customer_stmt->bind_param("i", $customer_id);
    $customer_stmt->execute();
    $customer_result = $customer_stmt->get_result();
    $customer_data = $customer_result->fetch_assoc();
    $customer_stmt->close();
    
    // Get publisher's (replier's) name
    $publisher_stmt = $conn->prepare("SELECT publisher_name FROM addpublisher WHERE publisher_id = ?");
    $publisher_stmt->bind_param("i", $publisher_id);
    $publisher_stmt->execute();
    $publisher_result = $publisher_stmt->get_result();
    $publisher_data = $publisher_result->fetch_assoc();
    $publisher_stmt->close();
    
    // If category_code is empty, try to fetch it from messages table
    if (empty($category_code)) {
        $cat_stmt = $conn->prepare("SELECT category_code FROM messages WHERE ad_id = ? AND category_code IS NOT NULL AND category_code != '' LIMIT 1");
        $cat_stmt->bind_param("s", $adId);
        $cat_stmt->execute();
        $cat_result = $cat_stmt->get_result();
        if ($cat_result && $cat_result->num_rows > 0) {
            $cat_data = $cat_result->fetch_assoc();
            if (!empty($cat_data['category_code'])) {
                $category_code = $cat_data['category_code'];
            }
        }
        $cat_stmt->close();
    }

    if (empty($adname)) {
        $adname_stmt = $conn->prepare("SELECT ad_name FROM messages WHERE ad_id = ?");
        $adname_stmt->bind_param("s", $adId);
        $adname_stmt->execute();
        $adname_result = $adname_stmt->get_result();
        if ($adname_result && $adname_result->num_rows > 0) {
            $adname_data = $adname_result->fetch_assoc();
            if (!empty($adname_data['ad_name'])) {
                $adname = $adname_data['ad_name'];
            }
        }
        $adname_stmt->close();
    }
    
    // Build view URL - ensure category_code is properly formatted
    $viewUrl = 'view_ad.php?';
    
    if (!empty($category)) {
        // Use category_code in the parameter name (e.g., vehicle_ad_id=123)
        $viewUrl .= rawurlencode($category) . '_ad_id=' . rawurlencode($adId);
    } else {
        // Fallback if category_code is missing
        $viewUrl .= 'ad_id=' . rawurlencode($adId);
    }
    
    // Add category and category_code as separate parameters
    if (!empty($category_code)) {
        $viewUrl .= '&category=' . rawurlencode($category_code);
    }
    
    if (!empty($category)) {
        $viewUrl .= '&category_code=' . rawurlencode($category);
    }
    
    error_log("Generated View URL: " . $viewUrl);
    error_log("Category: " . $category . ", Category Code: " . $category_code . ", Ad ID: " . $adId);
    
    // Send email notification if customer email exists
    if ($customer_data && !empty($customer_data['publisher_email'])) {
        return sendEmailNotification(
            $customer_data['publisher_email'],
            $customer_data['publisher_name'],
            $publisher_data['publisher_name'] ?? 'AdWire User',
            $messageText,
            $adId,
            $adname,
            $viewUrl,
            true // This is a reply
        );
    }
    
    return false;
}

function sendEmailNotification($toEmail, $customerName, $senderName, $messageText, $adId, $adname, $viewUrl, $isReply = false) {
    global $conn;
    
    $apiKey = "9f1f3e8431e0f23003177db2d36e48c7-c8fae938-6e95-476b-b4ae-7ffc9f35041e";
    $baseUrl = "https://8kw519.api.infobip.com";
    
    $url = $baseUrl . "/email/2/send";
    
    // Validate email
    if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
        error_log("Invalid email address: " . $toEmail);
        return false;
    }
    
    // Truncate message if too long for email preview
    $messagePreview = strlen($messageText) > 150 
        ? substr($messageText, 0, 150) . '...' 
        : $messageText;
    
    $messageType = $isReply ? "reply" : "message";
    $subjectPrefix = $isReply ? "New Reply" : "New Message";
    
    // HTML email template
    $htmlContent = "<!DOCTYPE html>
<html>
<head>
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            line-height: 1.6; 
            color: #333; 
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container { 
            max-width: 600px; 
            margin: 20px auto; 
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header { 
            background-image:linear-gradient(rgb(255, 162, 0),rgb(255, 140, 0));
            color: white; 
            padding: 30px 20px; 
            text-align: center;
        }
        .header h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .content { 
            padding: 30px; 
        }
        .greeting {
            font-size: 16px;
            margin-bottom: 20px;
        }
        .message-box { 
            background-color: #ffa75ae2; 
            padding: 20px; 
            border-left: 4px solid #667eea; 
            margin: 25px 0;
            border-radius: 4px;
        }
        .message-box strong {
            color: #667eea;
            display: block;
            margin-bottom: 8px;
        }
        .message-text {
            color: #555;
            font-size: 15px;
            line-height: 1.6;
            margin-top: 10px;
        }
        .ad-info {
            background-color: #fff3cd;
            padding: 12px 15px;
            border-radius: 4px;
            margin: 20px 0;
            font-size: 14px;
            color: #856404;
        }
        .button { 
            display: inline-block; 
            padding: 14px 35px; 
            background-image:linear-gradient(rgb(255, 162, 0),rgb(255, 140, 0));
            color: white !important; 
            text-decoration: none; 
            border-radius: 6px; 
            margin-top: 25px;
            font-weight: 600;
            text-align: center;
        }
        .footer { 
            text-align: center; 
            padding: 25px 20px; 
            background-color: #f8f9fa;
            color: #666; 
            font-size: 13px;
            border-top: 1px solid #e9ecef;
        }
        .footer p {
            margin: 5px 0;
        }
        .divider {
            height: 1px;
            background-color: #e9ecef;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class='container'>
        <div class='header'>
            <h2>📨 " . ($isReply ? "New Reply" : "New Message") . " on AdWire</h2>
        </div>
        <div class='content'>
            <div class='greeting'>
                <p>Hi <strong>" . ($customerName) . "</strong>,</p>
            </div>
            
            <p>You have received a new " . $messageType . " regarding your advertisement.</p>
            
            <div class='ad-info'>
                📋 <strong>Advertisement Name:</strong> " . ($adname) . "
            </div>
            
            <div class='message-box'>
                <strong>👤 From: " . ($senderName) . "</strong>
                <div class='message-text'>" . nl2br(($messagePreview)) . "</div>
            </div>
            
            <div class='divider'></div>
            
            <p style='color: #666; font-size: 14px;'>Please log in to your AdWire account to view the full message and respond to the inquiry.</p>
            
            <div style='text-align: center;'>
                <a href='https://adwire.lk/php/" . ($viewUrl) . "' class='button'>View & Reply Message</a>
            </div>
        </div>
        <div class='footer'>
            <p><strong>AdWire - Sri Lanka's Smartest Ad Network</strong></p>
            <p>This is an automated notification. Please do not reply to this email.</p>
            <p style='margin-top: 15px;'>&copy; " . date('Y') . " AdWire. All rights reserved.</p>
        </div>
    </div>
</body>
</html>";

    
    // Plain text version
    $textContent = "Hi " . $customerName . ",\n\n";
    $textContent .= "You have received a new " . $messageType . " regarding your advertisement.\n\n";
    $textContent .= "Advertisement Name: " . $adname . "\n\n";
    $textContent .= "From: " . $senderName . "\n";
    $textContent .= "Message:\n" . $messagePreview . "\n\n";
    $textContent .= "Please log in to your AdWire account to view the full message and respond.\n\n";
    $textContent .= "Visit: https://adwire.lk/php/" . $viewUrl . "\n\n";
    $textContent .= "---\n";
    $textContent .= "This is an automated notification from AdWire.\n";
    $textContent .= "AdWire - Sri Lanka's Smartest Ad Network\n";
    $textContent .= "(c) " . date('Y') . " AdWire. All rights reserved.";
    
    // Prepare multipart form data
    $postData = array(
        'from' => 'AdWire <noreply@adwire.lk>',
        'to' => $toEmail,
        'subject' => $subjectPrefix . ' from ' . $senderName . ' - AdWire',
        'html' => $htmlContent,
        'text' => $textContent
    );
    
    // Initialize cURL
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Authorization: App ' . $apiKey
    ));
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    
    // Execute request
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);
    
    // Log results
    error_log("=== Email Send Attempt ===");
    error_log("To: " . $toEmail);
    error_log("View URL: " . $viewUrl);
    error_log("HTTP Code: " . $httpCode);
    error_log("Response: " . $response);
    if ($curlError) {
        error_log("cURL Error: " . $curlError);
    }
    error_log("=========================");
    
    return ($httpCode >= 200 && $httpCode < 300);
}
?>