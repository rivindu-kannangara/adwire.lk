<?php
include('includes/header.php');

include ('sec.php');

$userId = $_SESSION['auth_publisher']['publisher_id'];

// List of ad type tables with their ID column and fields you want to display
$adTypes = [
    'other' => ['table' => 'other', 'id_column' => 'other_ad_id', 'fields' => 'name, price, other_ad_thumnail_image, other_ad_nearest_town,district'],
    'vehicle' => ['table' => 'vehicle', 'id_column' => 'vehicle_ad_id', 'fields' => 'name AS name, price, vehicle_ad_thumnail_image AS other_ad_thumnail_image, vehicle_ad_nearest_town AS other_ad_nearest_town, district AS district'],
    'pet' => ['table' => 'pet', 'id_column' => 'pet_ad_id', 'fields' => 'name AS name, price, pet_ad_thumnail_image AS other_ad_thumnail_image, pet_ad_nearest_town AS other_ad_nearest_town, district AS district'],
    'job' => ['table' => 'job', 'id_column' => 'job_ad_id', 'fields' => 'job_ad_category AS name, price AS price, job_ad_images AS other_ad_thumnail_image, job_ad_nearest_town AS other_ad_nearest_town, district AS district'],
    'agriculture' => ['table' => 'agriculture', 'id_column' => 'agriculture_ad_id', 'fields' => 'name AS name, price, agriculture_ad_thumnail_image AS other_ad_thumnail_image, agriculture_ad_nearest_town AS other_ad_nearest_town, district AS district'],
    'accessory' => ['table' => 'accessory', 'id_column' => 'accessory_ad_id', 'fields' => 'name AS name, price, accessory_ad_thumnail_image AS other_ad_thumnail_image, accessory_ad_nearest_town AS other_ad_nearest_town, district AS district'],
    'education' => ['table' => 'education', 'id_column' => 'education_ad_id', 'fields' => 'education_ad_category AS name, price, education_ad_thumnail_image AS other_ad_thumnail_image, education_ad_nearest_town AS other_ad_nearest_town, district AS district'],
    'electric' => ['table' => 'electric', 'id_column' => 'electric_ad_id', 'fields' => 'name AS name, price, electric_ad_thumnail_image AS other_ad_thumnail_image, electric_ad_nearest_town AS other_ad_nearest_town, district AS district'],
    'entertainment' => ['table' => 'entertainment', 'id_column' => 'entertainment_ad_id', 'fields' => 'name AS name, price, entertainment_ad_thumnail_image AS other_ad_thumnail_image, entertainment_ad_nearest_town AS other_ad_nearest_town, district AS district'],
    'fashion' => ['table' => 'fashion', 'id_column' => 'fashion_ad_id', 'fields' => 'name AS name, price, fashion_ad_thumnail_image AS other_ad_thumnail_image, fashion_ad_nearest_town AS other_ad_nearest_town, district AS district'],
    'property' => ['table' => 'property', 'id_column' => 'property_ad_id', 'fields' => 'name AS name, price, property_ad_thumnail_image AS other_ad_thumnail_image, property_ad_nearest_town AS other_ad_nearest_town, district AS district'],
    'service' => ['table' => 'service', 'id_column' => 'service_ad_id', 'fields' => 'name AS name, price, service_ad_thumnail_image AS other_ad_thumnail_image, service_ad_nearest_town AS other_ad_nearest_town, district AS district'],
];


$savedAds = [];

foreach ($adTypes as $type => $info) {
    $sql = "
        SELECT s.*, 
               a.{$info['fields']}, 
               '$type' AS ad_type
        FROM saved_ads s
        JOIN {$info['table']} a ON s.ad_id = a.{$info['id_column']}
        WHERE s.user_id = ? AND s.ad_type = ?
        ORDER BY s.created_at DESC
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $userId, $type);
    $stmt->execute();
    $result = $stmt->get_result();
    $ads = $result->fetch_all(MYSQLI_ASSOC);

    $savedAds = array_merge($savedAds, $ads);
}

// Sort saved ads by saved time descending
usort($savedAds, function ($a, $b) {
    return strtotime($b['created_at']) - strtotime($a['created_at']);
});

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Saved Ads |  Adwire.lk</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="../../css/saved_add_display.css?v=<?= time() ?>">

</head>
<body>
<?php include('includes/adminnavbar.php'); ?>
    
    <main class="saved-ads-container">
        <h1 class="title">Saved Ads</h1>
        
        <?php if (empty($savedAds)): ?>
            <div class="no-ads">
                <p>You haven't saved any ads yet.</p>
                <a href="../../index.php" class="publisherads">Browse Ads</a>
            </div>
        <?php else: ?>
            <div class="ads-grid">
                <?php foreach ($savedAds as $ad): ?>
                    <div class="ad-card">
                        <div class="ad-image">
                            <img src="<?= !empty($ad['other_ad_thumnail_image']) ? $ad['other_ad_thumnail_image'] : 'images/default.jpg' ?>" alt="<?= ($ad['name']) ?>">
                        </div>
                        <div class="ad-details">
                            <h3><?= ($ad['name']) ?>(<?= ($ad['ad_type']) ?>)</h3>
                            <p class="price">LKR <?= ($ad['price']) ?></p>
                            <p class="location"><?= ($ad['other_ad_nearest_town']) ?>,<?= ($ad['district']) ?></p>
                            <div class="ad-actions">

                                <a href="../view_ad.php?<?= $ad['ad_type'] ?>_ad_id=<?= $ad['ad_id'] ?>&category=<?= $ad['ad_type'] ?>" class="view-btn">Read more</a>

                                <button class="unsave-btn" data-ad-id="<?= $ad['ad_id'] ?>" data-ad-type="<?= $ad['ad_type'] ?>">
                                    <i class="fas fa-bookmark"></i> Unsave
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
    
 <?php include('includes/footer.php'); ?>
<script src="../../js/saved_ads_display.js?v=<?= time() ?>"></script>
</body>
</html>