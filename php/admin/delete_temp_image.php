<?php
// MUST be the very first line — no whitespace, no blank lines before <?php
ob_start(); // buffer any accidental output
session_start();
header('Content-Type: application/json');

// Suppress warnings from appearing in output (they break JSON)
error_reporting(0);
ini_set('display_errors', 0);

try {
    ob_clean(); // discard anything accidentally output before this point
    
    $input = file_get_contents('php://input');
    $data  = json_decode($input, true);

    if (!$data || !isset($data['image'], $data['category'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Missing required fields']);
        exit();
    }

    $category   = preg_replace('/[^a-zA-Z0-9_\-]/', '', $data['category']);
    $sessionKey = 'pending_' . $category;

    $imagePath        = ltrim(urldecode(trim($data['image'])), '/');

    if (!isset($_SESSION[$sessionKey]['images'])) {
        $_SESSION[$sessionKey]['images'] = [];
    }

    $normalizedSession = array_map(function($p) {
        return ltrim(urldecode(trim($p)), '/');
    }, $_SESSION[$sessionKey]['images']);

    $key = array_search($imagePath, $normalizedSession);

    if ($key === false) {
        $incomingFilename = basename($imagePath);
        foreach ($normalizedSession as $k => $p) {
            if (basename($p) === $incomingFilename) {
                $key = $k;
                break;
            }
        }
    }

    if ($key === false) {
        ob_clean();
        echo json_encode([
            'success' => false,
            'error'   => 'Image not found in session'
        ]);
        exit();
    }

    $originalSessionPath = $_SESSION[$sessionKey]['images'][$key];
    $basePath = rtrim($_SERVER['DOCUMENT_ROOT'], '/');
    $fullPath = realpath($basePath . '/' . ltrim($originalSessionPath, '/'));

    if ($fullPath && strpos($fullPath, $basePath) === 0 && file_exists($fullPath)) {
        unlink($fullPath);
    }

    unset($_SESSION[$sessionKey]['images'][$key]);
    $_SESSION[$sessionKey]['images'] = array_values($_SESSION[$sessionKey]['images']);

    session_write_close();
    session_start();

    ob_clean();
    echo json_encode([
        'success'   => true,
        'remaining' => count($_SESSION[$sessionKey]['images']),
        'images'    => $_SESSION[$sessionKey]['images'],
    ]);

} catch (Exception $e) {
    ob_clean();
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Server error: ' . $e->getMessage()]);
}
?>