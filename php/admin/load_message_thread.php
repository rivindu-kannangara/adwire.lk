<?php
session_start();
require './../config/function.php';
require './../config/auth.php';

// Enable error display for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isLoggedIn()) {
    echo '<div class="error-message">Please login to view messages</div>';
    exit;
}

if (isset($_GET['sender_id']) && isset($_GET['ad_id']) && isset($_GET['category'])) {
    $sender_id = intval($_GET['sender_id']);
    $ad_id = $_GET['ad_id']; // Keep as received first
    $category = trim($_GET['category']);
    $current_user_id = intval($_SESSION['auth_publisher']['publisher_id']);
    
    // Debug: Log what we received
    error_log("=== LOAD THREAD DEBUG ===");
    error_log("Raw ad_id: " . var_export($ad_id, true));
    error_log("Sender ID: $sender_id");
    error_log("Category: $category");
    error_log("Current User: $current_user_id");
    
    // Check if ad_id is numeric or string
    if (is_numeric($ad_id)) {
        $ad_id = intval($ad_id);
        $ad_id_type = "i"; // integer
        error_log("ad_id is NUMERIC (integer): $ad_id");
    } else {
        $ad_id_type = "s"; // string
        error_log("ad_id is STRING: $ad_id");
    }
    
    // Load entire conversation thread
    $query = "SELECT m.*, 
                     sender.publisher_name as sender_name,
                     sender.profileimage as sender_image
              FROM messages m
              LEFT JOIN addpublisher sender ON m.sender_id = sender.publisher_id
              WHERE m.ad_id = ? AND m.category = ? 
              AND ((m.sender_id = ? AND m.receiver_id = ?) OR (m.sender_id = ? AND m.receiver_id = ?))
              ORDER BY m.created_at ASC";
    
    error_log("SQL Query: $query");
    
    $stmt = $conn->prepare($query);
    
    // Bind parameters based on ad_id type
    if ($ad_id_type == "i") {
        $stmt->bind_param("isiiii", $ad_id, $category, $sender_id, $current_user_id, $current_user_id, $sender_id);
        error_log("Bind params: isiiii - ad_id=$ad_id, category=$category, sender=$sender_id, user=$current_user_id");
    } else {
        $stmt->bind_param("ssiiii", $ad_id, $category, $sender_id, $current_user_id, $current_user_id, $sender_id);
        error_log("Bind params: ssiiii - ad_id=$ad_id, category=$category, sender=$sender_id, user=$current_user_id");
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $row_count = $result->num_rows;
    error_log("Query returned $row_count messages");
    
    if ($row_count > 0) {
        while ($message = $result->fetch_assoc()) {
            $is_sender = $message['sender_id'] == $current_user_id;
            $message_class = $is_sender ? 'sent' : 'received';
            $time_ago = time_elapsed_string($message['created_at']);
            $sender_display = htmlspecialchars($message['sender_name'] ?? 'Unknown');
            $message_content = nl2br(htmlspecialchars($message['message']));
            
            error_log("Displaying message from: " . $message['sender_name'] . " - " . substr($message['message'], 0, 50));
            
            echo "
            <div class='message-bubble {$message_class}'>
                <div class='message-header'>
                    <strong>{$sender_display}</strong>
                    <span class='message-time'>{$time_ago}</span>
                </div>
                <div class='message-content'>{$message_content}</div>
            </div>
            ";
        }
    } else {
        error_log("NO MESSAGES FOUND - Checking database directly...");
        
        // Debug query to see what's actually in the database
        $debug_query = "SELECT id, sender_id, receiver_id, ad_id, category, message, created_at 
                        FROM messages 
                        WHERE ad_id = ? AND category = ?
                        LIMIT 5";
        $debug_stmt = $conn->prepare($debug_query);
        
        if ($ad_id_type == "i") {
            $debug_stmt->bind_param("is", $ad_id, $category);
        } else {
            $debug_stmt->bind_param("ss", $ad_id, $category);
        }
        
        $debug_stmt->execute();
        $debug_result = $debug_stmt->get_result();
        
        error_log("Debug: Found " . $debug_result->num_rows . " messages with ad_id=$ad_id and category=$category");
        
        while ($debug_row = $debug_result->fetch_assoc()) {
            error_log("DB Row: sender=" . $debug_row['sender_id'] . ", receiver=" . $debug_row['receiver_id'] . 
                     ", ad_id=" . $debug_row['ad_id'] . ", category=" . $debug_row['category']);
        }
        
        echo '<div class="no-messages" style="padding: 40px; text-align: center; color: #666;">
                <p style="font-size: 2rem; margin-bottom: 10px;">💬</p>
                <p>No messages in this conversation yet</p>
                <p style="font-size: 0.85rem; color: #999; margin-top: 10px;">
                    Start by sending your first message below
                </p>
              </div>';
    }
    
    $stmt->close();
} else {
    $missing = [];
    if (!isset($_GET['sender_id'])) $missing[] = 'sender_id';
    if (!isset($_GET['ad_id'])) $missing[] = 'ad_id';
    if (!isset($_GET['category'])) $missing[] = 'category';
    
    error_log("Missing parameters: " . implode(', ', $missing));
    echo '<div class="error-message">Invalid request - missing: ' . implode(', ', $missing) . '</div>';
}

function time_elapsed_string($datetime) {
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->getTimestamp() - $ago->getTimestamp();
    
    if ($diff < 3600) {
        return 'Just now';
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
    } elseif ($diff < 604800) {
        $days = floor($diff / 86400);
        return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
    } else {
        return $ago->format('M j, Y g:i A');
    }
}
?>
<style>
.message-bubble {
    margin: 15px 0;
    padding: 8px 5px;
    border-radius: 5px;
    max-width: 80%;
    word-wrap: break-word;
    animation: fadeIn 0.3s ease-in;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
.message-bubble.sent {
    background: #eb6d05ff;
    color: white;
    margin-left: auto;
    text-align: right;
}
.message-bubble.received {
    background: #f19d00ff;
    color: #ffffffff;
    margin-right: auto;
}
.message-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 8px;
    font-size: 0.85rem;
}
.message-bubble.sent .message-header {
    flex-direction: row-reverse;
}
.message-time {
    opacity: 0.7;
    font-size: 0.75rem;
}
.message-content {
    line-height: 1.5;
}
.no-messages, .error-message {
    text-align: center;
    padding: 20px 20px;
    color: #f3ededff;
}
.error-message {
    color: #dc3545;
    background: #ffe6e6;
    border-radius: 8px;
}
</style>