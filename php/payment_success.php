<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// Load environment and dependencies
require __DIR__ . '/../vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

require './config/function.php';
require './config/dbcon.php';
require './config/social.php';

$baseUrl = "https://assume-saving-brunette-mats.trycloudflare.com/advertising%20web%20sample";

if (isset($_GET['order_id'], $_GET['status']) && $_GET['status'] === 'success') {
    $order_id     = $_GET['order_id'];
    $publisher_id = $_GET['publisher_id'] ?? null;
    error_log("✅ Payment Success - Order ID: $order_id");

    if (!isset($_SESSION['pending_accessory'])) {
        error_log("❌ No accessory data found in session.");
        redirect("accessory.php", "No accessory data found for listing.");
    }

    $data = $_SESSION['pending_accessory'];
    $category = $data['category'] ?? 'accessory';
    $each_category_id = $data['each_category_id'] ?? 'accessory';
    $admin_panel_url = $category . ".php";

    mysqli_begin_transaction($conn);
    try {
        // Extract promotion data
        $top_ad             = $data['top_ad'] ?? '0';
        $top_ad_duration    = (int)($data['top_ad_duration'] ?? 0);
        $urgent_ad          = $data['urgent_ad'] ?? '0';
        $urgent_ad_duration = (int)($data['urgent_ad_duration'] ?? 0);
        $featured_ad        = $data['featured_ad'] ?? '0';
        $featured_duration  = (int)($data['featured_ad_duration'] ?? 0);

        $today       = date('Y-m-d');
        $top_end     = date('Y-m-d', strtotime("+$top_ad_duration days"));
        $urgent_end  = date('Y-m-d', strtotime("+$urgent_ad_duration days"));
        $featured_end= date('Y-m-d', strtotime("+$featured_duration days"));

       $updatePayment = $conn->prepare("UPDATE payments SET process='SUCCESS' WHERE order_id=?");
        $updatePayment->bind_param('s', $order_id);
        $updatePayment->execute();
        $updatePayment->close();

        // Insert Top Ad
        if ($top_ad == 1) {
            $stmt = $conn->prepare("INSERT INTO top_ad (top_ad_end_date, category, each_category_id) VALUES (?, ?, ?)");
            $stmt->bind_param('ssi', $top_end, $category, $each_category_id);
            if (!$stmt->execute()) {
                throw new Exception("Top Ad insert failed: " . $stmt->error);
            }
        }

        // Insert Urgent Ad
        if ($urgent_ad == 1) {
            $stmt = $conn->prepare("INSERT INTO urgent_ad (urgent_ad_end_date, category, each_category_id) VALUES (?, ?, ?)");
            $stmt->bind_param('ssi', $urgent_end, $category, $each_category_id);
            if (!$stmt->execute()) {
                throw new Exception("Urgent Ad insert failed: " . $stmt->error);
            }
        }

        // Insert Featured Ad
        if ($featured_ad == 1) {
            // Check if already exists
            $check = $conn->prepare("SELECT fb_post_id, ig_media_id FROM featured_ad WHERE category=? AND each_category_id=? LIMIT 1");
            $check->bind_param('si', $category, $each_category_id);
            $check->execute();
            $check->bind_result($existing_fb_post_id, $existing_ig_media_id);
            $alreadyExists = $check->fetch();
            $check->close();

            if (!$alreadyExists) {
                // New Featured Ad
                $stmt = $conn->prepare("INSERT INTO featured_ad (featured_ad_end_date, category, each_category_id) VALUES (?, ?, ?)");
                $stmt->bind_param('ssi', $featured_end, $category, $each_category_id);
                if (!$stmt->execute()) {
                    throw new Exception("Featured Ad insert failed: " . $stmt->error);
                }
                $fb_post_id = null;
                $ig_media_id = null;
            } else {
                // Already exists in DB, skip new insert
                $fb_post_id = $existing_fb_post_id;
                $ig_media_id = $existing_ig_media_id;
            }
        }

        mysqli_commit($conn);

        // Clear session so refresh doesn't try again
unset($_SESSION['pending_accessory']);

// Send response early to user
ignore_user_abort(true);
ob_end_clean();
header("Location: $admin_panel_url?msg=" . urlencode("Accessory ad & promotions successfully listed."));
header("Connection: close");
ob_flush();
flush();

// ✅ Now request is closed, user is redirected instantly
if (function_exists('fastcgi_finish_request')) {
    fastcgi_finish_request();
}

// Background social posting (will continue even if user closes browser)
if ($featured_ad == 1 && empty($fb_post_id)) {
    $socialManager = new SocialMediaManager($conn, $baseUrl);
    $postResults = $socialManager->postFeaturedAd($category, $each_category_id);

    $fb_post_id = $postResults['fb_post_id'] ?? null;
    $ig_media_id = $postResults['ig_media_id'] ?? null;

    $update = $conn->prepare("UPDATE featured_ad SET fb_post_id=?, ig_media_id=? WHERE category=? AND each_category_id=?");
    $update->bind_param('sssi', $fb_post_id, $ig_media_id, $category, $each_category_id);
    $update->execute();
    $update->close();

    if (!($postResults['success'] ?? false)) {
        error_log("⚠️ Social posting failed: " . ($postResults['message'] ?? 'Unknown error'));
    }
}
    }
catch (Exception $e) {
        mysqli_rollback($conn);
        error_log("❌ Transaction failed: " . $e->getMessage());
        redirect($admin_panel_url, "Error processing request: " . $e->getMessage());
    }

} else {
    $order_id     = $_GET['order_id'] ?? 'Unknown';
    $publisher_id = $_GET['publisher_id'] ?? 'Unknown';
    error_log("❌ Payment failed/canceled. Order ID: $order_id");
    redirect("adminpanel.php?publisher_id=" . urlencode($publisher_id), "Payment failed or was canceled.");
}
