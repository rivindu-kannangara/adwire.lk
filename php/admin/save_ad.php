<?php
require '../config/function.php';
require '../config/auth.php';

if (!isLoggedIn()) {
    echo json_encode(['status' => 'error', 'message' => 'Please login to save ads']);
    exit;
}

if (!isset($_POST['action']) || !isset($_POST['ad_id']) || !isset($_POST['ad_type'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
    exit;
}

$userId = $_SESSION['auth_publisher']['publisher_id'];
$adId = validate($_POST['ad_id']);
$adType = validate($_POST['ad_type']);
$action = validate($_POST['action']);

try {
    if ($action === 'save') {
        if (saveAd($userId, $adId, $adType)) {
            echo json_encode(['status' => 'success', 'saved' => true]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to save ad']);
        }
    } elseif ($action === 'unsave') {
        if (unsaveAd($userId, $adId, $adType)) {
            echo json_encode(['status' => 'success', 'saved' => false]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to unsave ad']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>

