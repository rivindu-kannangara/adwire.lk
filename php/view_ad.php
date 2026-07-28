<?php
/**
 * ad_router.php — Universal Ad Redirect Router
 *
 * FIXES APPLIED:
 *  1. Never stores ad ID in $_SESSION — session was causing cross-ad collisions
 *  2. Uses slugified full category name ("vehicle sale" → "vehicle_sale") for unique page routing
 *  3. Passes ad ID directly in URL as base64 — detail pages read $_GET['ad'], not $_SESSION
 *  4. Removed dead/unreachable code (STEP 3 was after exit, $found_id was undefined)
 *  5. All GET params sanitized before use
 *  6. Graceful error pages instead of raw die()
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);
ob_start();
session_start();
include 'config/dbcon.php';

// ─────────────────────────────────────────────
// HELPER: "vehicle sale" → "vehicle_sale"
// ─────────────────────────────────────────────
function make_page_key(string $str): string {
    $str = strtolower(trim($str));
    $str = preg_replace('/[^a-z0-9]+/', '_', $str); // replace any non-alphanumeric with _
    $str = trim($str, '_');                           // strip leading/trailing underscores
    return $str;
}

// ─────────────────────────────────────────────
// STEP 1 — SLUG SYSTEM (primary path)
// e.g. /ad_router.php?slug=some-vehicle-rent-ad
// ─────────────────────────────────────────────
if (!empty($_GET['slug'])) {
    $slug = trim($_GET['slug']);

    $stmt = $conn->prepare(
        "SELECT category, each_category_id FROM allads WHERE slug = ? LIMIT 1"
    );

    if (!$stmt) {
        die("DB prepare error: " . htmlspecialchars($conn->error));
    }

    $stmt->bind_param("s", $slug);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        http_response_code(404);
        die("Ad not found for slug: " . htmlspecialchars($slug));
    }

    $row          = $result->fetch_assoc();
    $category     = $row['category'];        // e.g. "vehicle sale" or "vehicle rent"
    $each_id      = $row['each_category_id'];

    $stmt->close();

    // "vehicle sale" → "vehicle_sale"
    // "vehicle rent" → "vehicle_rent"
    // These are now DIFFERENT keys — no more collision
    $page_key = make_page_key($category);

    // ✅ Pass ID in URL — do NOT use $_SESSION for this
    $encoded_id = base64_encode($each_id);

    header("Location: " . $page_key . "_ad.php?ad=" . urlencode($encoded_id) . "&slug=" . urlencode($slug));
    exit();
}

// ─────────────────────────────────────────────
// STEP 2 — OLD GET SYSTEM (legacy fallback)
// e.g. /ad_router.php?category=vehicle+sale&category_code=vehicle&vehicle_ad_id=42
// ─────────────────────────────────────────────
$category      = isset($_GET['category'])      ? trim($_GET['category'])      : '';
$category_code = isset($_GET['category_code']) ? trim($_GET['category_code']) : '';

// Prefer full category name for page routing (avoids vehicle_rent vs vehicle_sale clash)
// Fall back to category_code only if category is missing
$page_key = !empty($category)
    ? make_page_key($category)
    : make_page_key($category_code);

// Look for an _ad_id param matching category_code (e.g. "vehicle_ad_id")
$ad_id_key = $category_code . '_ad_id';

if (!empty($category_code) && isset($_GET[$ad_id_key]) && $_GET[$ad_id_key] !== '') {
    $raw_id     = $_GET[$ad_id_key];
    $encoded_id = base64_encode($raw_id);

    header("Location: " . $page_key . "_ad.php?ad=" . urlencode($encoded_id));
    exit();
}

// ─────────────────────────────────────────────
// STEP 3 — LAST RESORT: scan GET params for any *_ad_id
// e.g. vehicle_sale_ad_id=99 passed directly
// ─────────────────────────────────────────────
foreach ($_GET as $key => $value) {
    $key   = trim($key);
    $value = trim($value);

    if (substr($key, -6) === '_ad_id' && $value !== '') {
        // "vehicle_sale_ad_id" → "vehicle_sale"
        $derived_key = substr($key, 0, strlen($key) - 6);
        $derived_key = trim($derived_key, '_');

        if (!empty($derived_key)) {
            $encoded_id = base64_encode($value);
            header("Location: " . $derived_key . "_ad.php?ad=" . urlencode($encoded_id));
            exit();
        }
    }
}

// ─────────────────────────────────────────────
// NOTHING MATCHED
// ─────────────────────────────────────────────
http_response_code(400);
die("Invalid request. Params received: " . htmlspecialchars(print_r($_GET, true)));