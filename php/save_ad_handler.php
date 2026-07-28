<?php
session_start();
include 'config/function.php';
include 'config/dbcon.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['auth']) || $_SESSION['auth'] !== true) {/
    echo json_encode(['success' => false, 'message' => 'Please loginnnnn to save ads']);
    exit;
}

$userId = $_SESSION['auth_publisher']['publisher_id'] ?? null;
if (!$userId) {
    echo json_encode(['success' => false, 'message' => 'Invalid user session']);
    exit;
}

// Validate input
if (!isset($_POST['action']) || !in_array($_POST['action'], ['save', 'unsave'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
    exit;
}

if (!isset($_POST['ad_id']) || empty($_POST['ad_id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid ad ID']);
    exit;
}

if (!isset($_POST['category']) || empty($_POST['category'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid category']);
    exit;
}

$action = $_POST['action'];
$adId = $_POST['ad_id'];
$category = $_POST['category'];

try {
    if ($action === 'save') {
        // Check if already saved
        $stmt = $conn->prepare("SELECT id FROM saved_ads WHERE user_id = ? AND ad_id = ? AND category = ?");
        $stmt->bind_param("iss", $userId, $adId, $category);
        $stmt->execute();
        
        if ($stmt->get_result()->num_rows > 0) {
            echo json_encode(['success' => false, 'message' => 'Ad already saved']);
            exit;
        }
        
        // Save the ad
        $stmt = $conn->prepare("INSERT INTO saved_ads (user_id, ad_id, category) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $userId, $adId, $category);
        $stmt->execute();
        
        echo json_encode(['success' => true, 'message' => 'Ad saved successfully']);
    } else {
        // Unsave the ad
        $stmt = $conn->prepare("DELETE FROM saved_ads WHERE user_id = ? AND ad_id = ? AND category = ?");
        $stmt->bind_param("iss", $userId, $adId, $category);
        $stmt->execute();
        
        echo json_encode(['success' => true, 'message' => 'Ad removed from saved']);
    }
} catch (Exception $e) {
    error_log("Save Ad Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error']);
}

$conn->close();
?>