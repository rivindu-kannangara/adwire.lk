<?php
session_start();

// Configuration
$allowedPaths = ['uploads/']; // Add all directories where images can be stored

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $imagePath = $data['image_path'] ?? '';

    // Validate the path is in allowed directories
    $isAllowed = false;
    foreach ($allowedPaths as $allowedPath) {
        if (strpos($imagePath, $allowedPath) === 0) {
            $isAllowed = true;
            break;
        }
    }

    if (!$isAllowed || !file_exists($imagePath)) {
        echo json_encode(['success' => false, 'message' => 'Invalid image path']);
        exit;
    }

    // Delete the file
    if (unlink($imagePath)) {
        // Remove from session if exists
        if (isset($_SESSION['pending_vehicle']['images'])) {
            $_SESSION['pending_vehicle']['images'] = array_filter(
                $_SESSION['pending_vehicle']['images'],
                function($path) use ($imagePath) {
                    return $path !== $imagePath;
                }
            );
        }
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Could not delete file']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}