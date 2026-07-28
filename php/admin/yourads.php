<?php
include('includes/header.php');

include ('sec.php');


// Pagination settings
$adsPerPage = 12; // Number of ads per page
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($currentPage < 1) {
    $currentPage = 1;
}

// List of ad type tables with their ID column and fields you want to display
$adTypes = [
    'other' => ['table' => 'other', 'id_column' => 'other_ad_id', 'fields' => 'name, price, other_ad_thumnail_image, other_ad_nearest_town, district, date_insert'],
    'vehicle' => ['table' => 'vehicle', 'id_column' => 'vehicle_ad_id', 'fields' => 'name AS name, price, vehicle_ad_thumnail_image AS other_ad_thumnail_image, vehicle_ad_nearest_town AS other_ad_nearest_town, district AS district, date_insert'],
    'pet' => ['table' => 'pet', 'id_column' => 'pet_ad_id', 'fields' => 'name AS name, price, pet_ad_thumnail_image AS other_ad_thumnail_image, pet_ad_nearest_town AS other_ad_nearest_town, district AS district, date_insert'],
    'job' => ['table' => 'job', 'id_column' => 'job_ad_id', 'fields' => 'job_ad_category AS name, price AS price, job_ad_images AS other_ad_thumnail_image, job_ad_nearest_town AS other_ad_nearest_town, district AS district, date_insert'],
    'agriculture' => ['table' => 'agriculture', 'id_column' => 'agriculture_ad_id', 'fields' => 'name AS name, price, agriculture_ad_thumnail_image AS other_ad_thumnail_image, agriculture_ad_nearest_town AS other_ad_nearest_town, district AS district, date_insert'],
    'accessory' => ['table' => 'accessory', 'id_column' => 'accessory_ad_id', 'fields' => 'name AS name, price, accessory_ad_thumnail_image AS other_ad_thumnail_image, accessory_ad_nearest_town AS other_ad_nearest_town, district AS district, date_insert'],
    'education' => ['table' => 'education', 'id_column' => 'education_ad_id', 'fields' => 'education_ad_category AS name, price, education_ad_thumnail_image AS other_ad_thumnail_image, education_ad_nearest_town AS other_ad_nearest_town, district AS district, date_insert'],
    'electric' => ['table' => 'electric', 'id_column' => 'electric_ad_id', 'fields' => 'name AS name, price, electric_ad_thumnail_image AS other_ad_thumnail_image, electric_ad_nearest_town AS other_ad_nearest_town, district AS district, date_insert'],
    'entertainment' => ['table' => 'entertainment', 'id_column' => 'entertainment_ad_id', 'fields' => 'name AS name, price, entertainment_ad_thumnail_image AS other_ad_thumnail_image, entertainment_ad_nearest_town AS other_ad_nearest_town, district AS district, date_insert'],
    'fashion' => ['table' => 'fashion', 'id_column' => 'fashion_ad_id', 'fields' => 'name AS name, price, fashion_ad_thumnail_image AS other_ad_thumnail_image, fashion_ad_nearest_town AS other_ad_nearest_town, district AS district, date_insert'],
    'property' => ['table' => 'property', 'id_column' => 'property_ad_id', 'fields' => 'name AS name, price, property_ad_thumnail_image AS other_ad_thumnail_image, property_ad_nearest_town AS other_ad_nearest_town, district AS district, date_insert'],
    'service' => ['table' => 'service', 'id_column' => 'service_ad_id', 'fields' => 'name AS name, price, service_ad_thumnail_image AS other_ad_thumnail_image, service_ad_nearest_town AS other_ad_nearest_town, district AS district, date_insert'],
];

// Get publisher info (optional, for display)
$publisher = null;
$pub_stmt = $conn->prepare("SELECT publisher_name, profileimage FROM addpublisher WHERE publisher_id = ?");
$pub_stmt->bind_param("i", $publisher_id);
$pub_stmt->execute();
$pub_result = $pub_stmt->get_result();
if ($pub_result && $pub_result->num_rows > 0) {
    $publisher = $pub_result->fetch_assoc();
}
$pub_stmt->close();

// First get all ads to determine total count
$allPublisherAds = [];
foreach ($adTypes as $type => $info) {
    $sql = "
        SELECT a.{$info['id_column']} AS ad_id, 
               a.{$info['fields']}, 
               '$type' AS ad_type
        FROM {$info['table']} a
        WHERE a.publisher_id = ? AND a.status = '0'
        ORDER BY a.date_insert DESC
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $publisher_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $ads = $result->fetch_all(MYSQLI_ASSOC);
    $allPublisherAds = array_merge($allPublisherAds, $ads);
}

// Sort all ads by date_insert descending
usort($allPublisherAds, function ($a, $b) {
    return strtotime($b['date_insert']) - strtotime($a['date_insert']);
});

// Calculate total number of ads and pages
$totalAds = count($allPublisherAds);
$totalPages = ceil($totalAds / $adsPerPage);

// Adjust current page if it's out of bounds
if ($currentPage > $totalPages && $totalPages > 0) {
    $currentPage = $totalPages;
}

// Get only the ads for the current page
$offset = ($currentPage - 1) * $adsPerPage;
$publisherAds = array_slice($allPublisherAds, $offset, $adsPerPage);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> <?= ($publisher['publisher_name']) ?>'s Ads |  Adwire.lk</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <link rel="stylesheet" href="../../css/saved_add_display.css?v=<?= time() ?>">
    <link rel="stylesheet" href="../../css/pagination.css?v=<?php echo time(); ?>">

</head>
<body>
    <?php include('includes/adminnavbar.php'); ?>
    
    <main class="saved-ads-container">
        <h1 class="title">
            <?php if ($publisher): ?>
                <?= ($publisher['publisher_name']) ?>'s Ads
              <img 
                 src="../../<?php echo !empty($publisher['profileimage']) 
                     ? htmlspecialchars($publisher['profileimage'], ENT_QUOTES, 'UTF-8') 
                     : 'images/default-profile.png'; ?>" 
                 alt="Profile" 
                 style="width:40px;height:40px;border-radius:50%;vertical-align:middle;"
                 onerror="
                   this.onerror=null;
                   this.src='<?php echo !empty($publisher['profileimage']) 
                       ? htmlspecialchars($publisher['profileimage'], ENT_QUOTES, 'UTF-8') 
                       : '../images/default-profile.png'; ?>';
                   this.onerror=function(){
                       this.src='../images/default-profile.png';
                   };
                 ">

            <?php else: ?>
                Publisher's Ads
            <?php endif; ?>
        </h1>
        
        <?php if (empty($allPublisherAds)): ?>
            <div class="no-ads">
                <p>This publisher hasn't posted any ads yet.</p>
                <a href="categories.php" class="publisherads">Place Your Ads</a>
            </div>
        <?php else: ?>

            
            <div class="ads-grid">
                <?php foreach ($publisherAds as $ad): ?>
                    <div class="ad-card">
                        <div class="ad-image">
                            <img src="<?= !empty($ad['other_ad_thumnail_image']) ? $ad['other_ad_thumnail_image'] : 'images/default.jpg' ?>" alt="<?= ($ad['name']) ?>">
                        </div>
                        <div class="ad-details">
                            <h3><?= ($ad['name']) ?> (<?= ($ad['ad_type']) ?>)</h3>
                            <p class="price">Lkr <?= ($ad['price']) ?></p>
                            <p class="location"><?= ($ad['other_ad_nearest_town']) ?>, <?= ($ad['district']) ?></p>
                            <p class="date"><?= date('Y-m-d', strtotime($ad['date_insert'])) ?></p>
                            <div class="ad-actions">
                                <a href="../view_ad.php?<?= $ad['ad_type'] ?>_ad_id=<?= $ad['ad_id'] ?>&category=<?= $ad['ad_type'] ?>" class="view-btn">Read more</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
               
                    <ul class="pagination">
                        <?php if ($currentPage > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?publisher_id=<?= $publisher_id ?>&page=<?= $currentPage - 1 ?>" aria-label="Previous">
                                    <span aria-hidden="true">&laquo;</span>
                                </a>
                            </li>
                        <?php else: ?>
                            <li class="page-item disabled">
                                <span class="page-link" aria-hidden="true">&laquo;</span>
                            </li>
                        <?php endif; ?>
                        
                        <?php 
                        // Show page numbers
                        $startPage = max(1, $currentPage - 2);
                        $endPage = min($totalPages, $currentPage + 2);
                        
                        if ($startPage > 1) {
                            echo '<li class="page-item"><a href="?page=<?= $i ?>">Page <?= $i ?></a></li>';
                            if ($startPage > 2) {
                                echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                            }
                        }
                        
                        for ($i = $startPage; $i <= $endPage; $i++) {
                            if ($i == $currentPage) {
                                echo '<li class="page-item active"><span class="page-link">'.$i.'</span></li>';
                            } else {
                                echo '<li class="page-item"><a class="page-link" href="?page='.$i.'">'.$i.'</a></li>';
                            }
                        }
                        
                        if ($endPage < $totalPages) {
                            if ($endPage < $totalPages - 1) {
                                echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                            }
                            echo '<li class="page-item"><a class="page-link" href="?publisher_id='.$publisher_id.'&page='.$totalPages.'">'.$totalPages.'</a></li>';
                        }
                        ?>
                        
                        <?php if ($currentPage < $totalPages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?publisher_id=<?= $publisher_id ?>&page=<?= $currentPage + 1 ?>" aria-label="Next">
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </li>
                        <?php else: ?>
                            <li class="page-item disabled">
                                <span class="page-link" aria-hidden="true">&raquo;</span>
                            </li>
                        <?php endif; ?>
                    </ul>
               <?php endif; ?>
        <?php endif; ?>
    </main>
     <?php include('includes/footer.php'); ?>
</body>
</html>