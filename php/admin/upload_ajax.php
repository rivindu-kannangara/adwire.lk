<?php
session_start();
header('Content-Type: application/json');

// --- CONFIGURATION ---
$category = $_POST['category'] ?? 'default'; // Get category from AJAX data
$sessionKey = 'pending_' . $category;
// WARNING: Ensure this directory is writable by the web server (e.g., set chmod 777)
$uploadDir = __DIR__ . '/temp_uploads/'; 

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if (empty($_FILES['images'])) {
    echo json_encode(['success' => false, 'error' => 'No files uploaded.']);
    exit();
}

$uploadedPaths = [];
$errors = [];

// Initialize session array if it doesn't exist
if (!isset($_SESSION[$sessionKey]['images'])) {
    $_SESSION[$sessionKey]['images'] = [];
}

// Check current count against MAX_TOTAL_IMAGES defined in JS (10)
$maxFiles = 10;
$currentCount = count($_SESSION[$sessionKey]['images']);

foreach ($_FILES['images']['name'] as $index => $name) {
    if ($currentCount >= $maxFiles) {
        $errors[] = "Maximum file limit reached. Skipping " . ($name);
        continue;
    }

    $tmpName = $_FILES['images']['tmp_name'][$index];
    $error = $_FILES['images']['error'][$index];

    if ($error === UPLOAD_ERR_OK) {
        $fileExtension = pathinfo($name, PATHINFO_EXTENSION);
        // Create a unique, secure file name
        $safeFileName = uniqid($category . '_', true) . '.' . $fileExtension;
        $destination = $uploadDir . $safeFileName;
        
        if (move_uploaded_file($tmpName, $destination)) {
            // Store the RELATIVE path so it can be served by the web server
            $relativePath = 'temp_uploads/' . $safeFileName; 
            
            // Add to session and local array
            $_SESSION[$sessionKey]['images'][] = $relativePath;
            $uploadedPaths[] = $relativePath;
            $currentCount++;

        } else {
            $errors[] = "Failed to move uploaded file: " . ($name);
        }
    } else {
        $errors[] = "Upload error for " . ($name) . ": Code " . $error;
    }
}

// Final response
if (empty($errors)) {
    echo json_encode([
        'success' => true,
        'paths' => array_values(array_unique($uploadedPaths)),
    ]);
} else {
    // If some files failed but others succeeded, return success with paths and show warnings
    if (!empty($uploadedPaths)) {
         echo json_encode([
            'success' => true,
            'paths' => array_values(array_unique($uploadedPaths)),
            'warnings' => $errors
        ]);
    } else {
        // If all files failed
        echo json_encode([
            'success' => false,
            'error' => 'No images were successfully staged.',
            'details' => $errors
        ]);
    }
}
?>