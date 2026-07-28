<?php
session_start();
header('Content-Type: application/json');

// Only POST allowed
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

// Check auth
if (!isset($_SESSION['auth_publisher']['publisher_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

// Get data
$input = json_decode(file_get_contents('php://input'), true);
$imagePath = $input['image'] ?? '';

if (!$imagePath || !file_exists($imagePath)) {
    echo json_encode(['success' => false, 'error' => 'Image not found']);
    exit;
}

// Delete file from server
if (unlink($imagePath)) {
    // Remove from session array
    if (isset($_SESSION['pending_entertainment']['images'])) {
        $_SESSION['pending_entertainment']['images'] = array_filter(
            $_SESSION['pending_entertainment']['images'],
            fn($img) => $img !== $imagePath
        );
    }

    echo json_encode(['success' => true]);
    exit;
}

echo json_encode(['success' => false, 'error' => 'Failed to delete image']);
