<?php

require_once __DIR__ . '/../vendor/autoload.php'; // Load Composer autoloader
include 'config/auth.php';
include 'config/function.php';


if (isset($_GET['ad'])) {
    // Decode Base64-encoded ad ID from the URL
    $decoded_id = base64_decode($_GET['ad'], true);

    // Validate decoded value (must be numeric and not empty)
    if ($decoded_id !== false && is_numeric($decoded_id)) {
        $each_category_id = $decoded_id;
        $_SESSION['current_vehicle_ad_id'] = $each_category_id; // optional store
    } else {
        redirect('vehicle.php', 'Invalid ad link');
    }

} elseif (isset($_GET['vehicle_ad_id'])) {
    // --- Step 2: Regular ID in URL ---
    $each_category_id = $_GET['vehicle_ad_id'];
    $_SESSION['current_vehicle_ad_id'] = $each_category_id;

} elseif (isset($_SESSION['current_vehicle_ad_id'])) {
    // --- Step 3: Use session fallback ---
    $each_category_id = $_SESSION['current_vehicle_ad_id'];

} else {
    // --- Step 4: Nothing available ---
    redirect('vehicle.php', 'No ad selected');
}

// --- Step 5: Ensure database connection ---
if (!isset($conn)) {
    die("Database connection not available");
}

// Fetch vehicle data using prepared statement
$stmt = $conn->prepare("SELECT * FROM vehicle WHERE status='0' AND vehicle_ad_id = ? LIMIT 1");
$stmt->bind_param("s", $each_category_id);
$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows === 0) {
    redirect('vehicle.php', 'vehicle not found');
}
$rowData = $result->fetch_assoc();
$mgcategory='vehicle';


// Process images more securely
$imagePaths = [];
if (!empty($rowData['vehicle_ad_images'])) {
    $dbImages = explode(',', $rowData['vehicle_ad_images']); 
    foreach ($dbImages as $image) {
        $cleanImage = trim($image);
        $cleanImage = str_replace("../", "./", $cleanImage);
        $fullPath = filter_var($cleanImage, FILTER_SANITIZE_URL);
        
        if (file_exists($fullPath)) {
            $imagePaths[] = $fullPath;
        } else {
            error_log("Image not found: " . $fullPath); 
        }
    }
}

// Fallback images
if (empty($imagePaths)) {
    $imagePaths = [
        './images/default-vehicle.jpg',
        './admin/assets/uploads/67e266a915084.jpg'
    ];
}

// Fetch vehicle and seller data using prepared statement
$stmt = $conn->prepare("SELECT v.*, p.publisher_name, p.publisher_phone_number, p.profileimage, p.phones , p.phone_display
                        FROM addpublisher p 
                        JOIN vehicle v ON p.publisher_id = v.publisher_id  
                        WHERE v.status='0' AND v.vehicle_ad_id = ? LIMIT 1");
$stmt->bind_param("s", $each_category_id);
$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows === 0) {
    redirect('vehicle.php', 'vehicle not found');
}

$rowData = $result->fetch_assoc();
$admsgcategory='vehicle';
include('header.php');
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Buy & sell vehicles in Sri Lanka. Post 3 free ads for cars, bikes, vans & more on Adwire.lk. Boost ads for faster sales.">
    <title><?= !empty($rowData['name']) ? $rowData['name'] : 'Vehicle Rent Ad' ?> | AdWire.lk</title>
    <link rel="stylesheet" href="../css/swiper-bundle.min.css?v=<?= time() ?>">
    <link rel="stylesheet" href="../css/productdisplay.css?v=<?= time() ?>">
    <link rel="stylesheet" href="../css/infinateproductcards.css?v=<?= time() ?>">
    <link rel="stylesheet" href="../css/scrollbar.css?v=<?= time() ?>">
    <link rel="stylesheet" href="../css/card-container.css?v=<?= time() ?>">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
   
 <?php include('navbar.php'); ?>
    
<main class="product-container">
      

 <div class="product-display">
     
 <h1 class="product-title"><?= !empty($rowData['name']) ? $rowData['name'] : '' ?></h1>  
     <!-- Image Gallery -->
<div class="product-gallery">
    
    
    <?php include('mainimage.php') ?>

            <!-- Product Details -->
    <div class="product-details">
        <div class="detail-item">
            <span class="detail-label" lang="si">Vehicle Type:</span>
            <span class="detail-value"><?= !empty($rowData['vehicle_ad_category']) ? $rowData['vehicle_ad_category'] : 'Category not entered by the advertiser' ?></span>
        </div>
        <div class="detail-item">
            <span class="detail-label" lang="si">Price:</span>
            <span class="detail-value"><?= !empty($rowData['price']) ? 'Lkr ' . $rowData['price'] : 'Price not entered by the advertiser' ?></span>
        </div>
        <div class="detail-item">
            <span class="detail-label" lang="si">Date Posted:</span>
             <span class="detail-value"><?= ($rowData['date_insert'] ? date('Y-m-d', strtotime($rowData['date_insert'])) : 'N/A') ?></span>
        </div>
        <div class="detail-item">
            <span class="detail-label" lang="si">Posted By:</span>
            <span class="detail-value">
              <a href="#" onclick="event.preventDefault(); submitPublisherForm(<?= (int)$rowData['publisher_id'] ?>);">
             <img 
               src="../<?php echo !empty($rowData['profileimage']) 
                   ? htmlspecialchars($rowData['profileimage'], ENT_QUOTES, 'UTF-8') 
                   : 'images/default-profile.png'; ?>" 
               alt="Profile Image" 
               class="profileimage"
               onerror="
                 this.onerror=null;
                 this.src='<?php echo !empty($rowData['profileimage']) 
                     ? htmlspecialchars($rowData['profileimage'], ENT_QUOTES, 'UTF-8') 
                     : '../images/default-profile.png'; ?>';
                 this.onerror=function(){
                     this.src='../images/default-profile.png';
                 };
               ">
                <?= ($rowData['publisher_name']); ?>
              </a>
              <form id="publisherForm" action="publisherads.php" method="post" style="display:none;">
                <input type="hidden" name="publisher_id" id="publisherIdInput">
              </form>
              <script>
                function submitPublisherForm(publisherId) {
                  document.getElementById('publisherIdInput').value = publisherId;
                  document.getElementById('publisherForm').submit();
                }
              </script>
            </span>
        </div>  
        
        <div class="detail-item">
            <span class="detail-label" lang="si">Contact Number:</span>
            <span class="detail-value"><?= !empty($rowData['publisher_phone_number']) ? $rowData['publisher_phone_number'] : '' ?>
           
           <?php
                $edition = isset($rowData['phone_display']) ? trim((string)$rowData['phone_display']) : '';
                if ($edition !== '' && $edition !== '0'): 
            ?>
             , <?= !empty($rowData['phones']) ? $rowData['phones'] : '' ?>
            <?php endif; ?>

            <?php
                $edition = isset($rowData['other_contact number']) ? trim((string)$rowData['other_contact number']) : '';
                if ($edition !== '' && $edition !== '0'): 
            ?>
             , <?= !empty($rowData['other_contact number']) ? $rowData['other_contact number'] : '' ?>
            <?php endif; ?>
            </span>
        </div>

        <?php
            $edition = isset($rowData['vehicle_ad_address']) ? trim((string)$rowData['vehicle_ad_address']) : '';
            if ($edition !== '' && $edition !== '0'): 
        ?>
        
        <?php
           $edition = isset($rowData['vehicle_ad_address']) ? trim((string)$rowData['vehicle_ad_address']) : '';
           if ($edition !== '' && $edition !== '0'): 
        ?>
        <div class="detail-item">
            <span class="detail-label" lang="si">Available At:</span>
            <span class="detail-value"><?= !empty($rowData['vehicle_ad_address']) ? $rowData['vehicle_ad_address'] : 'Address not provided by the advertiser' ?></span>
        </div>

        <?php endif; ?>
       
        <?php endif; ?>

        <?php include 'buttonline.php'; ?>
    </div>

    </div>
    </div>


    <div class="other-item">
                <span class="detail-label" lang="si">Brand Name:</span>
                <span class="detail-value"><?= !empty($rowData['vehicle_ad_brand']) ? $rowData['vehicle_ad_brand'] : 'Brand not entered by the advertiser' ?></span>
    </div>    
    
    <?php
        $edition = isset($rowData['model']) ? trim((string)$rowData['model']) : '';
        if ($edition !== '' && $edition !== '0'): 
    ?>

    
    <div class="other-item">
                <span class="detail-label" lang="si">Vehicle Model:</span>
                <span class="detail-value"><?= !empty($rowData['model']) ? $rowData['model'] : 'Model not entered by the advertiser' ?></span>
    </div> 
    
     <?php endif; ?>
    
    <?php
        $edition = isset($rowData['Vehicle_Edition']) ? trim((string)$rowData['Vehicle_Edition']) : '';
        if ($edition !== '' && $edition !== '0'): 
    ?>

    <div class="other-item">
        <span class="detail-label" lang="si">Edition Name:</span>
        <span class="detail-value"><?= !empty($rowData['Vehicle_Edition']) ? $rowData['Vehicle_Edition'] : 'Edition not entered by the advertiser' ?></span>
    </div>

    <?php endif; ?>   
    
    <div class="other-item">
                <span class="detail-label" lang="si">Engine Fuel:</span>
                <span class="detail-value"><?= !empty($rowData['Fuel_Type']) ? $rowData['Fuel_Type'] : 'Fuel Type not entered by the advertiser' ?></span>
    </div>        
    
    <div class="other-item">
                <span class="detail-label" lang="si">Transmission:</span>
                <span class="detail-value"><?= !empty($rowData['vehicle_ad_transmission']) ? $rowData['vehicle_ad_transmission'] : 'Transmission not entered by the advertiser' ?></span>
    </div>   
    
    <div class="other-item">
                <span class="detail-label" lang="si">Manufacture Year:</span>
                <span class="detail-value"><?= !empty($rowData['vehicle_ad_manufactured_year']) ? $rowData['vehicle_ad_manufactured_year'] : 'Manufactured year not entered by the advertiser' ?></span>
    </div>

    <div class="other-item">
                <span class="detail-label" lang="si">Condition:</span>
                <span class="detail-value"><?= !empty($rowData['vehicle_ad_condition']) ? $rowData['vehicle_ad_condition'] : 'Condition not entered by the advertiser' ?></span>
    </div>

    <div class="other-item">
                <span class="detail-label" lang="si">Engine Capacity:</span>
                <span class="detail-value"><?= !empty($rowData['vehicle_ad_engine_capasity']) ? $rowData['vehicle_ad_engine_capasity'] : 'Engine capacity not entered by the advertiser' ?></span>
    </div>

    <?php
        $edition = isset($rowData['vehicle_ad_color']) ? trim((string)$rowData['vehicle_ad_color']) : '';
        if ($edition !== '' && $edition !== '0'): 
    ?>
    <div class="other-item">
                <span class="detail-label" lang="si">Colour:</span>
                <span class="detail-value"><?= !empty($rowData['vehicle_ad_color']) ? $rowData['vehicle_ad_color'] : 'Colour not entered by the advertiser' ?></span>
    </div>

    <?php endif; ?>   
  
    <?php
        $edition = isset($rowData['vehicle_ad_milages']) ? trim((string)$rowData['vehicle_ad_milages']) : '';
        if ($edition !== '' && $edition !== '0'): 
    ?>

    <div class="other-item">
                <span class="detail-label" lang="si">Mileage driven:</span>
                <span class="detail-value"><?= !empty($rowData['vehicle_ad_milages']) ? $rowData['vehicle_ad_milages'] : 'Mileage not entered by the advertiser' ?></span>
    </div>

    <?php endif; ?>   

    <div class="other-item">
                <span class="detail-label" lang="si">Location (City & District):</span>
                <span class="detail-value"><?= !empty($rowData['vehicle_ad_nearest_town']) ? $rowData['vehicle_ad_nearest_town'] : 'Nearest town not entered by the advertiser' ?>, 
                <?= !empty($rowData['district']) ? $rowData['district'] : 'District not entered by the advertiser' ?></span>
    </div>

<?php
$features = [];

$add_features = function($raw) use (&$features) {
    if ($raw === null || $raw === '') return;
    $raw = trim($raw);
    // try JSON array first
    $decoded = json_decode($raw, true);
    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
        $items = $decoded;
    } else {
        // split by comma, semicolon or newlines
        $items = preg_split('/[\r\n,;]+/', $raw);
    }
    foreach ($items as $it) {
        $it = trim((string)$it);
        if ($it !== '' && $it !== '0') $features[] = $it;
    }
};

$add_features($rowData['auto_facilities'] ?? '');
$add_features($rowData['mannual_facilities'] ?? '');

$features = array_values(array_unique($features));

if (!empty($features)):
?>
<div class="other-item">
    <span class="detail-label" lang="si">Vehicle Features</span>
    <ul class="detail-list">
        <?php foreach ($features as $f): ?>
            <li class="detail-value"><?= $f, '' ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

    <?php
        $edition = isset($rowData['vehicle_ad_other_detail']) ? trim((string)$rowData['vehicle_ad_other_detail']) : '';
        if ($edition !== '' && $edition !== '0'): 
    ?>
    <div class="other-item">
        <span class="detail-label" lang="si">More Details</span> <br>
        <text class="detail-value"><?= !empty($rowData['vehicle_ad_other_detail']) ? nl2br($rowData['vehicle_ad_other_detail']) : 'No additional details provided by the advertiser.' ?></text>
    </div>
    <?php endif; ?>

    <?php
        $edition = isset($rowData['google_map_lat']) ? trim((string)$rowData['google_map_lat']) : '';
        if ($edition !== '' && $edition !== '0.00000000'): 
    ?>

    <div class="other-item">
            <span class="detail-label" lang="si">View on Map</span>
            <br><br>
    
        <div class="mapouter">
            <div class="gmap_canvas" id="gmap_canvas">
                <?php if (!empty($rowData['google_map_lat']) && !empty($rowData['google_map_lng'])): ?>
                    <iframe 
                        width="100%" 
                        height="400" 
                        frameborder="0" 
                        style="border:0" 
                        src="https://maps.google.com/maps?q=<?= ($rowData['google_map_lat']) ?>,<?= ($rowData['google_map_lng']) ?>&z=15&output=embed"
                        allowfullscreen>
                    </iframe>
                <?php else: ?>
                    <p>Google map not provided by the advertiser</p>
                <?php endif; ?>
            </div>
        </div>         
    </div>
    <?php endif; ?>
    </div>

<center><a href="set_promote_session.php?each_category_id=<?= $each_category_id ?>" class="promotebtn">Boost Now</a></center>

    <?php
    include('advertising.php');
    ?>

    <div class="ad">
        <a href="">
            <img src="../images/subpagead.png" alt="">
        </a>
    </div>
    <?php include('sugads.php'); ?>
</main>

    <table>
    <?php include('footer.php'); ?>
    </table>
    
    <script src="../js/swiper-bundle.min.js"></script>
    <script src="../js/script.js?v=<?= time() ?>"></script>   
    <script src="../js/fullscreen.js"></script>
    <script src="../js/shadowbox.js"></script>
    <script src="../js/productimagegallery.js?v=<?= time() ?>"></script>
    <script src="../js/copytoclickboard.js"></script>
    <script src="../js/inquari.js"></script>

</body>
</html>