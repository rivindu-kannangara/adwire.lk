<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect promotion data safely
    $top_ad = isset($_POST['top_ad']) ? '1' : '0';
    $top_ad_duration = $_POST['top_ad_duration'] ?? 0;
    $top_ad_price = $_POST['top_ad_price'] ?? 0;

    $urgent_ad = isset($_POST['urgent_ad']) ? '1' : '0';
    $urgent_ad_duration = $_POST['urgent_ad_duration'] ?? 0;
    $urgent_ad_price = $_POST['urgent_ad_price'] ?? 0;

    $featured_ad = isset($_POST['featured_ad']) ? '1' : '0';
    $featured_ad_duration = $_POST['featured_ad_duration'] ?? 0;
    $featured_ad_price = $_POST['featured_ad_price'] ?? 0;

    $each_category_id = $_POST['each_category_id'] ?? 0;
    $category = $_POST['category'] ?? 0;
    // Calculate total price
    $totalPrice = (float)$top_ad_price + (float)$urgent_ad_price + (float)$featured_ad_price;
   

    // Store in session
    $_SESSION['pending_accessory'] = [
        'top_ad' => $top_ad,
        'top_ad_duration' => $top_ad_duration,
        'top_ad_price' => $top_ad_price,
        'urgent_ad' => $urgent_ad,
        'urgent_ad_duration' => $urgent_ad_duration,
        'urgent_ad_price' => $urgent_ad_price,
        'featured_ad' => $featured_ad,
        'featured_ad_duration' => $featured_ad_duration,
        'featured_ad_price' => $featured_ad_price,
        'totalPrice' => $totalPrice,
        'each_category_id' => $each_category_id,
        'category' => $category,
        
    ];

    error_log("Pending accessory Data Before Redirect: " . print_r($_SESSION['pending_accessory'], true));

$_SESSION['addcategory'] = $category;
$_SESSION['totalPrice'] = $totalPrice;

header("Location: payment.php");
exit();

    exit;
}
?>
