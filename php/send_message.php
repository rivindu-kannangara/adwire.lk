<?php
session_start();
include 'config/function.php';
include 'config/auth.php';

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login to send messages']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $receiver_id = intval($_POST['receiver_id']);
    $ad_id = $_POST['ad_id'];
    $name = $_POST['name'];
    $category = $_POST['category'];
    $category_code = $_POST['category_code'];
    $message = trim($_POST['message']);
    $parent_id = isset($_POST['parent_id']) ? intval($_POST['parent_id']) : null;
    
    $sender_id = $_SESSION['auth_publisher']['publisher_id'];
    
    if (empty($message)) {
        echo json_encode(['success' => false, 'message' => 'Message cannot be empty']);
        exit;
    }
    
    // Prepare and execute the insert statement
    $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, ad_id, category, ad_name, category_code, message, parent_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iisssssi", $sender_id, $receiver_id, $ad_id, $category, $name, $category_code, $message, $parent_id);
    
    if ($stmt->execute()) {
        // If this is a reply, mark the original message as replied
        if ($parent_id) {
            $update_stmt = $conn->prepare("UPDATE messages SET is_replied = 1, replied_at = NOW() WHERE id = ?");
            $update_stmt->bind_param("i", $parent_id);
            $update_stmt->execute();
            $update_stmt->close();
        }
        
        // Get receiver's email from addpublisher table
        $email_stmt = $conn->prepare("SELECT publisher_email, publisher_name FROM addpublisher WHERE publisher_id = ?");
        $email_stmt->bind_param("i", $receiver_id);
        $email_stmt->execute();
        $email_result = $email_stmt->get_result();
        $receiver_data = $email_result->fetch_assoc();
        $email_stmt->close();
        
        // Get sender's name
        $sender_stmt = $conn->prepare("SELECT publisher_name FROM addpublisher WHERE publisher_id = ?");
        $sender_stmt->bind_param("i", $sender_id);
        $sender_stmt->execute();
        $sender_result = $sender_stmt->get_result();
        $sender_data = $sender_result->fetch_assoc();
        $sender_stmt->close();
        
        // Send email notification if receiver email exists
        if ($receiver_data && !empty($receiver_data['publisher_email'])) {
            sendEmailNotification(
                $receiver_data['publisher_email'],
                $receiver_data['publisher_name'],
                $sender_data['publisher_name'] ?? 'A user',
                $name, // Ad Name/ID
                $message, // Actual message content
                $parent_id ? true : false,
                $ad_id // Pass the actual ad_id as well
            );
        }
        
        echo json_encode(['success' => true, 'message' => 'Message sent successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to send message']);
    }
    
    $stmt->close();
}

function sendEmailNotification($toEmail, $publisherName, $senderName, $adName, $messageText, $isReply = false, $adId = null) {
    $apiKey = "9f1f3e8431e0f23003177db2d36e48c7-c8fae938-6e95-476b-b4ae-7ffc9f35041e";
    $baseUrl = "https://8kw519.api.infobip.com";
    
    // Use v2 endpoint with multipart form data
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
    
    // HTML email template - FIXED VERSION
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
            background: linear-gradient(135deg, #fc881bff 0%, #c76700ff 100%);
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
            background-color: #f8f9fa; 
            padding: 20px; 
            border-left: 4px solid #f3b46cff; 
            margin: 25px 0;
            border-radius: 4px;
        }
        .message-box strong {
            color: #dbddeaff;
            display: block;
            margin-bottom: 8px;
        }
        .message-text {
            color: #555;
            font-size: 15px;
            line-height: 1.6;
            margin-top: 10px;
            white-space: pre-wrap;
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
            background: linear-gradient(135deg, #ff9500ff 0%, #e38500ff 100%);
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
        .info-row {
            display: flex;
            margin-bottom: 10px;
            align-items: center;
        }
        .info-icon {
            width: 24px;
            margin-right: 10px;
            font-size: 16px;
        }
        .info-label {
            font-weight: bold;
            min-width: 80px;
            color: #555;
        }
        .info-value, info-value strong {
            color: #333;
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
                <p>Hi <strong>" . htmlspecialchars($publisherName) . "</strong>,</p>
            </div>
            
            <p>You have received a new " . $messageType . " regarding your advertisement.</p>
            
            <div class='ad-info'>
                <div class='info-row'>
                    <div class='info-icon'>🏷️</div>
                    <div class='info-label'>Ad Name:</div>
                    <div class='info-value'>" . htmlspecialchars($adName) . "</div>
                </div>
            </div>
            
            <div class='message-box'>
                <div class='info-row'>
                    <div class='info-icon'>👤</div>
                    <div class='info-label'>From:</div>
                    <div class='info-value'><strong style='color: #0d0d0dff;'>" . htmlspecialchars($senderName) . "</strong></div>
                </div>
                <div class='divider'></div>
                <div class='message-text'>" . nl2br(htmlspecialchars($messageText)) . "</div>
            </div>
            
            <div class='divider'></div>
            
            <p style='color: #666; font-size: 14px;'>Please log in to your AdWire account to view the full message and respond to the inquiry.</p>
            
            <div style='text-align: center;'>
                <a href='https://adwire.lk/php/admin/publisher_messages.php' class='button'>View & Reply Message</a>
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
    
    // Plain text version - FIXED
    $textContent = "Hi " . $publisherName . ",\n\n";
    $textContent .= "You have received a new " . $messageType . " regarding your advertisement.\n\n";
    $textContent .= "================================\n";
    $textContent .= "🏷️ Ad Name: " . $adName . "\n\n";
    $textContent .= "👤 From: " . $senderName . "\n\n";
    $textContent .= "Message:\n";
    $textContent .= "--------------------------------\n";
    $textContent .= $messageText . "\n";
    $textContent .= "--------------------------------\n\n";
    $textContent .= "Please log in to your AdWire account to view the full message and respond.\n\n";
    $textContent .= "👉 View & Reply: https://adwire.lk/php/admin/publisher_messages.php\n\n";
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
    error_log("Ad Name: " . $adName);
    error_log("Message: " . substr($messageText, 0, 100) . "...");
    error_log("HTTP Code: " . $httpCode);
    error_log("Response: " . $response);
    if ($curlError) {
        error_log("cURL Error: " . $curlError);
    }
    error_log("=========================");
    
    // Check for success
    return ($httpCode >= 200 && $httpCode < 300);
}
?>