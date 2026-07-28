<?php
session_start();
include 'config/function.php';
include 'config/dbcon.php';

// Get publisher_id
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['publisher_id'])) {
    $publisher_id = (int)$_POST['publisher_id'];
    $_SESSION['view_publisher_id'] = $publisher_id;
} elseif (isset($_SESSION['view_publisher_id'])) {
    $publisher_id = (int)$_SESSION['view_publisher_id'];
} elseif (isset($_SESSION['auth_publisher']['publisher_id'])) {
    $publisher_id = (int)$_SESSION['auth_publisher']['publisher_id'];
    $_SESSION['view_publisher_id'] = $publisher_id;
} else {
    die("Invalid publisher.");
}

// Pagination
$adsPerPage = 12;
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($currentPage < 1) $currentPage = 1;

// Ad types (IMPORTANT: include image fields)
$adTypes = [
    'other' => ['table'=>'other','id_column'=>'other_ad_id','fields'=>'name, price, other_ad_thumnail_image, other_ad_images, other_ad_nearest_town, district, date_insert'],
    'vehicle' => ['table'=>'vehicle','id_column'=>'vehicle_ad_id','fields'=>'name, price, vehicle_ad_thumnail_image AS other_ad_thumnail_image, vehicle_ad_images AS other_ad_images, vehicle_ad_nearest_town AS other_ad_nearest_town, district, date_insert'],
    'pet' => ['table'=>'pet','id_column'=>'pet_ad_id','fields'=>'name, price, pet_ad_images AS other_ad_images, pet_ad_nearest_town AS other_ad_nearest_town, district, date_insert'],
    'job' => ['table'=>'job','id_column'=>'job_ad_id','fields'=>'job_ad_category AS name, price, job_ad_images AS other_ad_images, job_ad_nearest_town AS other_ad_nearest_town, district, date_insert'],
    'agriculture' => ['table'=>'agriculture','id_column'=>'agriculture_ad_id','fields'=>'name, price, agriculture_ad_images AS other_ad_images, agriculture_ad_nearest_town AS other_ad_nearest_town, district, date_insert'],
    'accessory' => ['table'=>'accessory','id_column'=>'accessory_ad_id','fields'=>'name, price, accessory_ad_images AS other_ad_images, accessory_ad_nearest_town AS other_ad_nearest_town, district, date_insert'],
    'education' => ['table'=>'education','id_column'=>'education_ad_id','fields'=>'education_ad_category AS name, price, education_ad_images AS other_ad_images, education_ad_nearest_town AS other_ad_nearest_town, district, date_insert'],
    'electric' => ['table'=>'electric','id_column'=>'electric_ad_id','fields'=>'name, price, electric_ad_images AS other_ad_images, electric_ad_nearest_town AS other_ad_nearest_town, district, date_insert'],
    'entertainment' => ['table'=>'entertainment','id_column'=>'entertainment_ad_id','fields'=>'name, price, entertainment_ad_images AS other_ad_images, entertainment_ad_nearest_town AS other_ad_nearest_town, district, date_insert'],
    'fashion' => ['table'=>'fashion','id_column'=>'fashion_ad_id','fields'=>'name, price, fashion_ad_images AS other_ad_images, fashion_ad_nearest_town AS other_ad_nearest_town, district, date_insert'],
    'property' => ['table'=>'property','id_column'=>'property_ad_id','fields'=>'name, price, property_ad_images AS other_ad_images, property_ad_nearest_town AS other_ad_nearest_town, district, date_insert'],
    'service' => ['table'=>'service','id_column'=>'service_ad_id','fields'=>'name, price, service_ad_images AS other_ad_images, service_ad_nearest_town AS other_ad_nearest_town, district, date_insert'],
];

// Publisher info
$publisher = null;
$pub_stmt = $conn->prepare("SELECT publisher_name, profileimage FROM addpublisher WHERE publisher_id = ?");
$pub_stmt->bind_param("i", $publisher_id);
$pub_stmt->execute();
$pub_result = $pub_stmt->get_result();
if ($pub_result && $pub_result->num_rows > 0) {
    $publisher = $pub_result->fetch_assoc();
}
$pub_stmt->close();

// Get all ads
$allPublisherAds = [];
foreach ($adTypes as $type => $info) {
    $sql = "
        SELECT a.{$info['id_column']} AS ad_id,
               a.{$info['fields']},
               '$type' AS ad_type
        FROM {$info['table']} a
        WHERE a.publisher_id = ? AND a.status = '0'
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $publisher_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $ads = $result->fetch_all(MYSQLI_ASSOC);
    $allPublisherAds = array_merge($allPublisherAds, $ads);
}

// Sort
usort($allPublisherAds, function ($a, $b) {
    return strtotime($b['date_insert']) - strtotime($a['date_insert']);
});

// Pagination
$totalAds = count($allPublisherAds);
$totalPages = ceil($totalAds / $adsPerPage);
if ($currentPage > $totalPages && $totalPages > 0) $currentPage = $totalPages;

$offset = ($currentPage - 1) * $adsPerPage;
$publisherAds = array_slice($allPublisherAds, $offset, $adsPerPage);

include('header.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Publisher's Ads</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../css/saved_add_display.css?v=<?= time() ?>">
<link rel="stylesheet" href="../css/pagination.css?v=<?= time() ?>">
</head>

<body>
<?php include('navbar.php'); ?>

<main class="saved-ads-container">

<h1 class="title">
<?php if ($publisher): ?>
<?= htmlspecialchars($publisher['publisher_name']) ?>'s Ads
<?php else: ?>
Publisher's Ads
<?php endif; ?>
</h1>

<div class="ads-grid">

<?php foreach ($publisherAds as $ad): ?>
<div class="ad-card">

<div class="ad-image">
<?php
$thumbnailPath = 'images/default.jpg';
$rawPath = '';

if (!empty($ad['other_ad_thumnail_image'])) {
    $rawPath = $ad['other_ad_thumnail_image'];
} elseif (!empty($ad['other_ad_images'])) {
    $rawPath = $ad['other_ad_images'];
}

if ($rawPath !== '') {
    $decoded = json_decode($rawPath, true);

    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded) && !empty($decoded[0])) {
        $rawPath = trim($decoded[0]);
    } else {
        $parts = explode(',', $rawPath);
        if (!empty($parts[0])) $rawPath = trim($parts[0]);
    }

    while (strpos($rawPath, '../') === 0) {
        $rawPath = substr($rawPath, 3);
    }

    $rawPath = preg_replace('#^\./+#', '', $rawPath);

    if (stripos($rawPath, 'http') === 0) {
        $thumbnailPath = $rawPath;
    } elseif (stripos($rawPath, 'assets/') === 0 || stripos($rawPath, 'admin/') === 0) {
        $thumbnailPath = $rawPath;
    } else {
        $thumbnailPath = 'assets/uploads/' . ltrim($rawPath, '/');
    }
}
?>
<img src="<?= $thumbnailPath ?>" alt="<?= htmlspecialchars($ad['name']) ?>">
</div>

<div class="ad-details">
<h3><?= htmlspecialchars($ad['name']) ?> (<?= htmlspecialchars($ad['ad_type']) ?>)</h3>
<p class="price">LKR <?= htmlspecialchars($ad['price']) ?></p>
<p class="location"><?= htmlspecialchars($ad['other_ad_nearest_town']) ?>, <?= htmlspecialchars($ad['district']) ?></p>
<p class="date"><?= date('Y-m-d', strtotime($ad['date_insert'])) ?></p>

<div class="ad-actions">
<?php
$each_id = intval($ad['ad_id']);
$type = $ad['ad_type'];

$sqlA = "SELECT slug FROM allads WHERE each_category_id = $each_id AND category_code = '$type' LIMIT 1";
$resA = mysqli_query($conn, $sqlA);

$slug = '';
if ($resA && mysqli_num_rows($resA) > 0) {
    $a = mysqli_fetch_assoc($resA);
    if (!empty($a['slug'])) $slug = $a['slug'];
}

if (!empty($slug)) {
    $viewUrl = "view_ad.php?slug=" . urlencode($slug);
} else {
    $viewUrl = "view_ad.php?{$type}_ad_id={$each_id}&category={$type}";
}
?>

<a href="<?= $viewUrl ?>" class="view-btn">Read more</a>
</div>

</div>
</div>
<?php endforeach; ?>

</div>

</main>

<?php include('footer.php'); ?>
</body>
</html>