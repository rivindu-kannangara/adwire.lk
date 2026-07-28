<?php
require 'config/dbcon.php';
require 'config/function.php';
require 'config/social.php';
require __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

$baseUrl = "https://www.adwire.lk"; // update to your actual domain

// Check payments older than 90 seconds that are successful but still pending
$threshold_time = date('Y-m-d H:i:s', strtotime('-90 seconds'));

$sql = "SELECT * FROM payments 
        WHERE payment_done = 1 
          AND process = 'PENDING'
          AND created_at <= ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $threshold_time);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $order_id          = $row['order_id'];
    $category          = $row['category'];
    $each_category_id  = $row['each_category_id'];
    $top_ad            = $row['top_ad'];
    $urgent_ad         = $row['urgent_ad'];
    $featured_ad       = $row['featured_ad'];
    $top_ad_duration   = (int)($row['top_ad_duration'] ?? 0);
    $urgent_ad_duration= (int)($row['urgent_ad_duration'] ?? 0);
    $featured_duration = (int)($row['featured_ad_duration'] ?? 0);

    error_log("🟢 Processing cron for Order ID: $order_id");

    mysqli_begin_transaction($conn);
    try {
        $today = date('Y-m-d');
        $top_end      = date('Y-m-d', strtotime("+$top_ad_duration days"));
        $urgent_end   = date('Y-m-d', strtotime("+$urgent_ad_duration days"));
        $featured_end = date('Y-m-d', strtotime("+$featured_duration days"));

        // ✅ Insert Top Ad
        if ($top_ad == 1) {
            $stmt2 = $conn->prepare("INSERT INTO top_ad (top_ad_end_date, category, each_category_id) VALUES (?, ?, ?)");
            $stmt2->bind_param('ssi', $top_end, $category, $each_category_id);
            if (!$stmt2->execute()) {
                throw new Exception("Top Ad insert failed: " . $stmt2->error);
            }
        }

        // ✅ Insert Urgent Ad
        if ($urgent_ad == 1) {
            $stmt3 = $conn->prepare("INSERT INTO urgent_ad (urgent_ad_end_date, category, each_category_id) VALUES (?, ?, ?)");
            $stmt3->bind_param('ssi', $urgent_end, $category, $each_category_id);
            if (!$stmt3->execute()) {
                throw new Exception("Urgent Ad insert failed: " . $stmt3->error);
            }
        }

        // ✅ Insert or update Featured Ad
        if ($featured_ad == 1) {
            $check = $conn->prepare("SELECT fb_post_id, ig_media_id FROM featured_ad WHERE category=? AND each_category_id=? LIMIT 1");
            $check->bind_param('si', $category, $each_category_id);
            $check->execute();
            $check->bind_result($existing_fb_post_id, $existing_ig_media_id);
            $alreadyExists = $check->fetch();
            $check->close();

            if (!$alreadyExists) {
                $stmt4 = $conn->prepare("INSERT INTO featured_ad (featured_ad_end_date, category, each_category_id) VALUES (?, ?, ?)");
                $stmt4->bind_param('ssi', $featured_end, $category, $each_category_id);
                if (!$stmt4->execute()) {
                    throw new Exception("Featured Ad insert failed: " . $stmt4->error);
                }
                $fb_post_id = null;
                $ig_media_id = null;
            } else {
                $fb_post_id = $existing_fb_post_id;
                $ig_media_id = $existing_ig_media_id;
            }
        }

        // ✅ Update payments table to mark as SUCCESS
        $update = $conn->prepare("UPDATE payments SET process='SUCCESS' WHERE order_id=?");
        $update->bind_param('s', $order_id);
        $update->execute();

        mysqli_commit($conn);
        error_log("✅ Order ID $order_id marked as SUCCESS and ad data inserted.");

        // ✅ Background social posting (for featured ads only)
        if ($featured_ad == 1 && empty($fb_post_id)) {
            $socialManager = new SocialMediaManager($conn, $baseUrl);
            $postResults = $socialManager->postFeaturedAd($category, $each_category_id);

            $fb_post_id = $postResults['fb_post_id'] ?? null;
            $ig_media_id = $postResults['ig_media_id'] ?? null;

            $update2 = $conn->prepare("UPDATE featured_ad SET fb_post_id=?, ig_media_id=? WHERE category=? AND each_category_id=?");
            $update2->bind_param('sssi', $fb_post_id, $ig_media_id, $category, $each_category_id);
            $update2->execute();
            $update2->close();

            if (!($postResults['success'] ?? false)) {
                error_log("⚠️ Social post failed for Order $order_id: " . ($postResults['message'] ?? 'Unknown error'));
            } else {
                error_log("📢 Social post done for Order $order_id");
            }
        }

    } catch (Exception $e) {
        mysqli_rollback($conn);
        error_log("❌ Cron failed for Order $order_id: " . $e->getMessage());
    }
}

$stmt->close();
$conn->close();
echo "✅ Cron executed for pending-success payments.\n";
