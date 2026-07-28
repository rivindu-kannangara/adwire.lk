<?php
session_start();
require './../config/dbcon.php';
require './../config/auth.php';

if (!isLoggedIn()) {
    echo '<div class="error-message">Please login to view messages</div>';
    exit;
}

if (isset($_GET['ad_id']) && isset($_GET['category']) && isset($_GET['receiver_id'])) {
    $ad_id = $_GET['ad_id'];
    $category = $_GET['category'];
    $receiver_id = intval($_GET['receiver_id']);
    $current_user_id = $_SESSION['auth_publisher']['publisher_id'];
    
    // Fetch messages between current user and receiver for this ad
    $query = "SELECT m.*, 
                     sender.publisher_name as sender_name,
                     sender.profileimage as sender_image,
                     receiver.publisher_name as receiver_name
              FROM messages m
              LEFT JOIN addpublisher sender ON m.sender_id = sender.publisher_id
              LEFT JOIN addpublisher receiver ON m.receiver_id = receiver.publisher_id
              WHERE m.ad_id = ? AND m.category = ? 
              AND ((m.sender_id = ? AND m.receiver_id = ?) OR (m.sender_id = ? AND m.receiver_id = ?))
              ORDER BY m.created_at ASC";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssiiii", $ad_id, $category, $current_user_id, $receiver_id, $receiver_id, $current_user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        while ($message = $result->fetch_assoc()) {
            $is_sender = $message['sender_id'] == $current_user_id;
            $message_class = $is_sender ? 'sent' : 'received';
            $time_ago = time_elapsed_string($message['created_at']);
            
            echo "
            <div class='message-bubble {$message_class}'>
                <div class='message-header'>
                    <strong>{$message['sender_name']}</strong>
                    <span class='message-time'>{$time_ago}</span>
                </div>
                <div class='message-content'>" . ($message['message']) . "</div>
            </div>
            ";
        }
    } else {
        echo '<div class="no-messages">No messages yet. Start the conversation!</div>';
    }
    
    $stmt->close();
} else {
    echo '<div class="error-message">Invalid request</div>';
}

function time_elapsed_string($datetime, $full = false) {
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    // Calculate weeks separately without modifying the DateInterval object
    $weeks = floor($diff->d / 7);
    $days = $diff->d - ($weeks * 7);

    $string = array();
    
    // Years
    if ($diff->y > 0) {
        $string['y'] = $diff->y . ' year' . ($diff->y > 1 ? 's' : '');
    }
    
    // Months
    if ($diff->m > 0) {
        $string['m'] = $diff->m . ' month' . ($diff->m > 1 ? 's' : '');
    }
    
    // Weeks
    if ($weeks > 0) {
        $string['w'] = $weeks . ' week' . ($weeks > 1 ? 's' : '');
    }
    
    // Days
    if ($days > 0) {
        $string['d'] = $days . ' day' . ($days > 1 ? 's' : '');
    }
    
    // Hours
    if ($diff->h > 0) {
        $string['h'] = $diff->h . ' hour' . ($diff->h > 1 ? 's' : '');
    }
    
    // Minutes
    if ($diff->i > 0) {
        $string['i'] = $diff->i . ' minute' . ($diff->i > 1 ? 's' : '');
    }
    
    // Seconds
    if ($diff->s > 0) {
        $string['s'] = $diff->s . ' second' . ($diff->s > 1 ? 's' : '');
    }

    if (!$full) {
        $string = array_slice($string, 0, 1);
    }
    
    return $string ? implode(', ', $string) . ' ago' : 'just now';
}
?>