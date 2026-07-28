<?php
session_start();
require './../config/function.php';
require './../config/auth.php';

if (!isLoggedIn()) {
    exit;
}

if (isset($_POST['message_id'])) {
    $message_id = intval($_POST['message_id']);
    $publisher_id = $_SESSION['auth_publisher']['publisher_id'];
    
    // Mark message as read
    $stmt = $conn->prepare("UPDATE messages SET is_read = 1 WHERE id = ? AND receiver_id = ?");
    $stmt->bind_param("ii", $message_id, $publisher_id);
    $stmt->execute();
    $stmt->close();
}
?>