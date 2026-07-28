<?php
session_start();
require './../config/function.php';
require './../config/auth.php';

if (!isLoggedIn()) {
    redirect('adpublisherlogin.php', 'Please login to view messages');
}

// Add the missing time_elapsed_string function
function time_elapsed_string($datetime, $full = false) {
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $weeks = intdiv($diff->d, 7);
    $days = $diff->d - ($weeks * 7);

    $units = [
        'y' => $diff->y,
        'm' => $diff->m,
        'w' => $weeks,
        'd' => $days,
        'h' => $diff->h,
        'i' => $diff->i,
        's' => $diff->s,
    ];

    $names = [
        'y' => 'year',
        'm' => 'month',
        'w' => 'week',
        'd' => 'day',
        'h' => 'hour',
        'i' => 'minute',
        's' => 'second',
    ];

    $parts = [];
    foreach ($units as $k => $v) {
        if ($v) {
            $parts[] = $v . ' ' . $names[$k] . ($v > 1 ? 's' : '');
        }
    }

    if (!$full) $parts = array_slice($parts, 0, 1);
    return $parts ? implode(', ', $parts) . ' ago' : 'just now';
}

$publisher_id = $_SESSION['auth_publisher']['publisher_id'];

// Get all messages for this publisher
$query = "SELECT m.*, 
                 sender.publisher_name as sender_name,
                 sender.profileimage as sender_image,
                 v.name as ad_title,
                 v.vehicle_ad_thumnail_image as ad_image
          FROM messages m
          LEFT JOIN addpublisher sender ON m.sender_id = sender.publisher_id
          LEFT JOIN vehicle v ON m.ad_id = v.vehicle_ad_id AND m.category = 'vehicle'
          WHERE m.receiver_id = ?
          ORDER BY m.created_at DESC";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $publisher_id);
$stmt->execute();
$result = $stmt->get_result();

$messages_data = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $messages_data[] = $row;
    }
}

include('includes/header.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publisher Messages | AdWire.lk</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        .publisher-messages-container {
            max-width: 1600px;
            margin: 0 auto;
            padding: 20px;
            min-height: 80vh;
            top: 7rem;
            position: relative;
            border-radius: 10px;
        }

        .messages-header h1 {
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 20px;
            text-align: center;
            position: relative;
            top: -0.5rem;
            font-family: "Kanit", sans-serif;
        }

        .dark .messages-header h1{
            color: #e7dedeff;
        }
        .messages-header p {
            margin: 0;
            font-size: 1.2rem;
            opacity: 0.9;
        }
        
        .messages-list-container {
            background: white;
            border-radius: 10px;
            border: 2px solid #e9ecef;
            overflow: hidden;
        }
        .message-count-bar {
            background-image:linear-gradient(rgb(255, 162, 0),rgb(255, 140, 0));            
            padding: 15px 20px;
            border-bottom: 2px solid #dee2e6;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: bold;
        }
        .message-count {
            color: #ffffffff;
            font-size: 1.1rem;
        }
        .click-hint {
            color: #ffffffff;
            font-size: 0.9rem;
            font-weight: normal;
        }
        
        .message-items-container {
            max-height: 600px;
            overflow-y: auto;
        }
        .message-item {
            padding: 20px;
            border-bottom: 1px solid #e9ecef;
            cursor: pointer;
            transition: all 0.9s ease;
            background: white;
        }
        .message-item:hover {
            background: #d3d4d6ff;
        }
        .message-item:last-child {
            border-bottom: none;
        }
        .message-item.unread {
            background: #f0f7ff;
            border-left: 4px solid #ff7700ff;
        }
        
        .message-top-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 10px;
            flex-wrap: wrap;
            gap: 10px;
        }
        .sender-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sender-name {
            font-weight: bold;
            color: #333;
            font-size: 1.2rem;
        }
        .message-time {
            color: #6c757d;
            font-size: 0.9rem;
            white-space: nowrap;
        }
        
        .message-preview {
            color: #495057;
            margin: 12px 0;
            line-height: 1.5;
            font-size: 1rem;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
            border-left: 3px solid #007bff;
        }
        
        .message-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
            flex-wrap: wrap;
            gap: 10px;
        }
        .ad-info {
            background: #e9ecef;
            padding: 6px 12px;
            border-radius: 5px;
            font-size: 0.9rem;
            color: #495057;
        }
        .status-badges {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .unread-badge {
            background: #dc3545;
            color: white;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        .replied-badge {
            background: #28a745;
            color: white;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        .unreplied-badge {
            background: #ffc107;
            color: #212529;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .no-messages {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
            background: white;
        }
        .no-messages i {
            font-size: 4rem;
            margin-bottom: 20px;
            display: block;
            color: #dee2e6;
        }
        .no-messages h3 {
            margin-bottom: 15px;
            color: #495057;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
        }
        .modal-content {
            background: white;
            margin: 5% auto;
            width: 90%;
            max-width: 700px;
            border-radius: 10px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.3);
        }
        .modal-header {
            padding: 20px;
            background: #ff7b00ff;
            color: white;
            border-radius: 10px 10px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .modal-header h3 {
            margin: 0;
        }
        .close-modal {
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
            padding: 5px 10px;
        }
        .message-thread {
            padding: 20px;
            max-height: 400px;
            overflow-y: auto;
            background: #f8f9fa;
        }
        .reply-section {
            padding: 20px;
            border-top: 2px solid #e9ecef;
        }
        .reply-textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid #007bff;
            border-radius: 8px;
            margin-bottom: 15px;
            font-family: inherit;
            font-size: 14px;
            min-height: 100px;
            resize: vertical;
        }
        .send-reply-btn {
            background: #28a745;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }
        .send-reply-btn:hover {
            background: #218838;
        }

        @media (max-width: 768px) {
            .publisher-messages-container {
                padding: 10px;
            }
            .message-top-row {
                flex-direction: column;
                align-items: flex-start;
            }
            .message-meta {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <?php include('includes/navbar.php'); ?>
    
    <main class="publisher-messages-container">
        <div class="messages-header">
            <h1>Your Messages</h1>
        </div>

        <div class="messages-list-container">
            <div class="message-count-bar">
                <div class="message-count">Total Messages: <?= count($messages_data) ?></div>
                <div class="click-hint">💡 Click any message to view and reply</div>
            </div>
            
            <div class="message-items-container">
                <?php if (!empty($messages_data)): ?>
<?php foreach ($messages_data as $message): ?>
    <?php
    $sender_name = !empty($message['sender_name']) ? ($message['sender_name']) : 'Unknown User';
    $ad_title = !empty($message['ad_title']) ? ($message['ad_title']) : 'Unknown Ad';
    $message_preview = (substr($message['message'], 0, 200));
    if (strlen($message['message']) > 200) {
        $message_preview .= '...';
    }
    
    // IMPORTANT: Ensure these values are set
    $msg_id = intval($message['id']);
    $sender_id = intval($message['sender_id']);
    $ad_id = $message['ad_id'] ?? '';
    $category = $message['category'] ?? '';
    $category_code = $message['category_code'] ?? '';
        $adname = $message['ad_name'] ?? '';

    ?>
    
    <div class="message-item <?= $message['is_read'] ? 'read' : 'unread' ?>" 
         data-message-id="<?= $msg_id ?>"
         data-sender-id="<?= $sender_id ?>"
         data-ad-id="<?= ($ad_id) ?>"
         data-category="<?= ($category) ?>"
         data-category-code="<?= ($category_code) ?>"
         onclick="openMessageThreadFromData(this)">
        
        <div class="message-top-row">
            <div class="sender-info">
                <span class="sender-name"><?= $sender_name ?></span>
                <?php if (!$message['is_read']): ?>
                    <span class="unread-badge">NEW</span>
                <?php endif; ?>
            </div>
            <span class="message-time"><?= time_elapsed_string($message['created_at']) ?></span>
        </div>
        
        <div class="message-preview">
            <?= $message_preview ?>
        </div>
        
        <div class="message-meta">
            <div class="ad-info">Advertisment Name: <?= $adname ?></div>
            <div class="status-badges">
                <?php if ($message['is_replied']): ?>
                    <span class="replied-badge">✓ Replied</span>
                <?php else: ?>
                    <span class="unreplied-badge">⏳ Needs Reply</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endforeach; ?>
                <?php else: ?>
                    <div class="no-messages">
                        <i class='bx bx-message-alt-x'></i>
                        <h3>No Messages Yet</h3>
                        <p>You haven't received any messages from customers yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

<div id="messageThreadModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>💬 Message Conversation</h3>
            <button class="close-modal" onclick="closeMessageThread()">&times;</button>
        </div>
        <div class="message-thread" id="messageThread">
            <div style="text-align: center; padding: 40px; color: #666;">
                Loading conversation...
            </div>
        </div>
        <div class="reply-section">
            <h4 style="margin-bottom: 15px; color: #333;">Send Reply:</h4>
            <form id="replyForm" onsubmit="sendReply(event)">
                <input type="hidden" id="reply_sender_id" name="sender_id">
                <input type="hidden" id="reply_ad_id" name="ad_id">
                <input type="hidden" id="reply_category" name="category">
                <input type="hidden" id="reply_category_code" name="category_code" value="">
                <input type="hidden" id="parent_message_id" name="parent_id">
                
                <textarea 
                    id="replyMessage" 
                    name="message" 
                    class="reply-textarea"
                    placeholder="Type your reply message here..."
                    required
                ></textarea>
                
                <button type="submit" class="send-reply-btn">
                    <i class='bx bx-send'></i> Send Reply
                </button>
            </form>
        </div>
    </div>
</div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    // Function to read from data attributes and open thread
   // Function to read from data attributes and open thread
function openMessageThreadFromData(element) {
    const messageId = element.getAttribute('data-message-id');
    const senderId = element.getAttribute('data-sender-id');
    const adId = element.getAttribute('data-ad-id');
    const category = element.getAttribute('data-category');
    const categoryCode = element.getAttribute('data-category-code') || '';
    
    console.log('Opening thread from element:', {messageId, senderId, adId, category, categoryCode});
    
    // Validate before opening
    if (!adId || adId === '' || adId === 'null') {
        alert('⚠️ This message has no associated ad ID. Cannot reply.');
        console.error('Invalid ad_id:', adId);
        return;
    }
    
    openMessageThread(messageId, senderId, adId, category, categoryCode);
}

function openMessageThread(messageId, senderId, adId, category, categoryCode) {
    console.log('Opening thread:', {messageId, senderId, adId, category, categoryCode});
    
    // Show modal
    document.getElementById('messageThreadModal').style.display = 'block';
    document.getElementById('messageThread').innerHTML = '<div style="text-align: center; padding: 40px; color: #666;">Loading conversation...</div>';
    
    // Set form values
    document.getElementById('reply_sender_id').value = senderId;
    document.getElementById('reply_ad_id').value = adId;
    document.getElementById('reply_category').value = category;
    document.getElementById('reply_category_code').value = categoryCode;
    document.getElementById('parent_message_id').value = messageId;
    
    // Debug: Verify form values
    console.log('Form values set:', {
        sender_id: document.getElementById('reply_sender_id').value,
        ad_id: document.getElementById('reply_ad_id').value,
        category: document.getElementById('reply_category').value,
        category_code: document.getElementById('reply_category_code').value,
        parent_id: document.getElementById('parent_message_id').value
    });
    
    // Mark as read
    fetch('mark_message_read.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'message_id=' + messageId
    }).catch(err => console.error('Mark as read failed:', err));
    
    // Load conversation
    loadMessageThread(senderId, adId, category);
}

// Separate function to load/reload the message thread
function loadMessageThread(senderId, adId, category) {
    console.log('Loading thread with:', {senderId, adId, category});
    
    $.ajax({
        url: 'load_message_thread.php',
        type: 'GET',
        data: {
            sender_id: senderId,
            ad_id: adId,
            category: category
        },
        success: function(response) {
            console.log('Thread loaded successfully. Response length:', response.length);
            console.log('Response preview:', response.substring(0, 200));
            
            if (response && response.trim().length > 0) {
                document.getElementById('messageThread').innerHTML = response;
                const thread = document.getElementById('messageThread');
                thread.scrollTop = thread.scrollHeight;
            } else {
                console.error('Empty response from server');
                document.getElementById('messageThread').innerHTML = 
                    '<div style="text-align: center; padding: 20px; color: #999;">No messages yet. Be the first to reply!</div>';
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error loading thread:', {status, error});
            console.error('Response Text:', xhr.responseText);
            console.error('Status Code:', xhr.status);
            
            let errorMsg = 'Failed to load conversation';
            if (xhr.status === 404) {
                errorMsg = 'load_message_thread.php not found (404)';
            } else if (xhr.status === 500) {
                errorMsg = 'Server error (500) - check PHP error logs';
            }
            
            document.getElementById('messageThread').innerHTML = 
                '<div style="text-align: center; padding: 20px; color: red;">' +
                '<p><strong>❌ ' + errorMsg + '</strong></p>' +
                '<p style="font-size: 0.9rem; margin-top: 10px;">Check browser console for details</p>' +
                '</div>';
        },
        complete: function() {
            console.log('Thread load request completed');
        }
    });
}

function sendReply(event) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    const sendBtn = form.querySelector('.send-reply-btn');
    const textarea = form.querySelector('textarea');
    
    if (!textarea.value.trim()) {
        alert('Please enter a message');
        return;
    }
    
    // Debug: Check what we're sending
    console.log('=== SENDING REPLY ===');
    console.log('Form Data being sent:');
    for (let pair of formData.entries()) {
        console.log(pair[0] + ': ' + pair[1]);
    }
    
    sendBtn.disabled = true;
    sendBtn.innerHTML = '<i class="bx bx-loader-alt bx-spin"></i> Sending...';
    
    $.ajax({
        url: 'send_reply.php',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(response) {
            console.log('=== REPLY RESPONSE ===');
            console.log('Full response:', response);
            
            if (response.debug) {
                console.log('Debug Info:', response.debug);
            }
            
            if (response.success) {
                console.log('Reply sent successfully!');
                textarea.value = '';
                
                // Get current conversation details
                const senderId = document.getElementById('reply_sender_id').value;
                const adId = document.getElementById('reply_ad_id').value;
                const category = document.getElementById('reply_category').value;
                
                console.log('Reloading thread after successful reply...');
                
                // Small delay to ensure database is updated
                setTimeout(function() {
                    loadMessageThread(senderId, adId, category);
                }, 300);
                
            } else {
                console.error('Reply failed:', response.message);
                alert('❌ ' + (response.message || 'Failed to send reply'));
            }
        },
        error: function(xhr, status, error) {
            console.error('=== REPLY ERROR ===');
            console.error('AJAX Error:', status, error);
            console.error('Status Code:', xhr.status);
            console.error('Response Text:', xhr.responseText);
            
            // Try to parse error response
            try {
                const errorResponse = JSON.parse(xhr.responseText);
                console.error('Parsed Error:', errorResponse);
                alert('❌ ' + (errorResponse.message || 'Failed to send reply'));
            } catch(e) {
                alert('❌ Failed to send reply. Check console for details.');
            }
        },
        complete: function() {
            sendBtn.disabled = false;
            sendBtn.innerHTML = '<i class="bx bx-send"></i> Send Reply';
        }
    });
}

function closeMessageThread() {
    document.getElementById('messageThreadModal').style.display = 'none';
    // Reload the page to update message list (shows read status, reply badges, etc.)
    window.location.reload();
}

window.onclick = function(event) {
    const modal = document.getElementById('messageThreadModal');
    if (event.target === modal) {
        closeMessageThread();
    }
}

// Log when script loads
console.log('Message thread script loaded successfully');
    </script>

    <?php include('includes/footer.php'); ?>
</body>
</html>