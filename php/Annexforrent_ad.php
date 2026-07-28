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
        $_SESSION['current_property_ad_id'] = $each_category_id; // optional store
    } else {
        redirect('property.php', 'Invalid ad link');
    }

} elseif (isset($_GET['property_ad_id'])) {
    // --- Step 2: Regular ID in URL ---
    $each_category_id = $_GET['property_ad_id'];
    $_SESSION['current_property_ad_id'] = $each_category_id;

} elseif (isset($_SESSION['current_property_ad_id'])) {
    // --- Step 3: Use session fallback ---
    $each_category_id = $_SESSION['current_property_ad_id'];

} else {
    // --- Step 4: Nothing available ---
    redirect('property.php', 'No ad selected');
}

// --- Step 5: Ensure database connection ---
if (!isset($conn)) {
    die("Database connection not available");
}

// Fetch property data using prepared statement
$stmt = $conn->prepare("SELECT * FROM property WHERE status='0' AND property_ad_id = ? LIMIT 1");
$stmt->bind_param("s", $each_category_id);
$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows === 0) {
    redirect('property.php', 'property not found');
}
$rowData = $result->fetch_assoc();
$mgcategory='property';


// Process images more securely
$imagePaths = [];
if (!empty($rowData['property_ad_images'])) {
    $dbImages = explode(',', $rowData['property_ad_images']); 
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
        './images/default-property.jpg',
        './admin/assets/uploads/67e266a915084.jpg'
    ];
}

// Fetch property and seller data using prepared statement
$stmt = $conn->prepare("SELECT v.*, p.publisher_name, p.publisher_phone_number, p.profileimage, p.phones , p.phone_display
                        FROM addpublisher p 
                        JOIN property v ON p.publisher_id = v.publisher_id  
                        WHERE v.status='0' AND v.property_ad_id = ? LIMIT 1");
$stmt->bind_param("s", $each_category_id);
$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows === 0) {
    redirect('property.php', 'property not found');
}

$rowData = $result->fetch_assoc();
$admsgcategory='property';
include('header.php');
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Buy & sell propertys in Sri Lanka. Post 3 free ads for cars, bikes, vans & more on Adwire.lk. Boost ads for faster sales.">
    <title><?= !empty($rowData['name']) ? $rowData['name'] : 'property Rent Ad' ?> | AdWire.lk</title>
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
            <span class="detail-label" lang="si">Property Type:</span>
            <span class="detail-value"><?= !empty($rowData['property_ad_category']) ? $rowData['property_ad_category'] : 'property Category not entered by the advertiser' ?></span>
        </div>        
        
        <div class="detail-item">
            <span class="detail-label" lang="si">Rent Fees:</span>
            <span class="detail-value"><?= !empty($rowData['price']) ? $rowData['price'] : 'Price not entered by the advertiser' ?></span>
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
            <span class="detail-value"><?= !empty($rowData['publisher_phone_number']) ? $rowData['publisher_phone_number'] : 'Contact number not entered by the advertiser' ?>
           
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
            $edition = isset($rowData['property_ad_address']) ? trim((string)$rowData['property_ad_address']) : '';
            if ($edition !== '' && $edition !== '0'): 
        ?>
        
        <?php
           $edition = isset($rowData['property_ad_address']) ? trim((string)$rowData['property_ad_address']) : '';
           if ($edition !== '' && $edition !== '0'): 
        ?>
        <div class="detail-item">
            <span class="detail-label" lang="si">Available At:</span>
            <span class="detail-value"><?= !empty($rowData['property_ad_address']) ? $rowData['property_ad_address'] : 'Address not provided by the advertiser' ?></span>
        </div>

        <?php endif; ?>
       
        <?php endif; ?>

        <?php include 'buttonline.php'; ?>
    </div>

    </div>
    </div>

    <?php
       $edition = isset($rowData['property_ad_Land_size']) ? trim((string)$rowData['property_ad_Land_size']) : '';
       if ($edition !== '' && $edition !== '0'): 
    ?>

    <div class="other-item">
                <span class="detail-label" lang="si">Land Size:</span>
                <span class="detail-value"><?= !empty($rowData['property_ad_Land_size']) ? $rowData['property_ad_Land_size'] : 'Land Size not entered by the advertiser' ?></span>
    </div>  

    <?php endif; ?>

    <?php
       $edition = isset($rowData['property_ad_Property_Size']) ? trim((string)$rowData['property_ad_Property_Size']) : '';
       if ($edition !== '' && $edition !== '0'): 
    ?>

    <div class="other-item">
                <span class="detail-label" lang="si">Built Property Size:</span>
                <span class="detail-value"><?= !empty($rowData['property_ad_Property_Size']) ? $rowData['property_ad_Property_Size'] : 'Land Size not entered by the advertiser' ?></span>
    </div>  

    <?php endif; ?>

    <?php
       $edition = isset($rowData['roomcount']) ? trim((string)$rowData['roomcount']) : '';
       if ($edition !== '' && $edition !== '0'): 
    ?>

    <div class="other-item">
                <span class="detail-label" lang="si">Number of Rooms:</span>
                <span class="detail-value"><?= !empty($rowData['roomcount']) ? $rowData['roomcount'] : 'Land Size not entered by the advertiser' ?></span>
    </div>  

    <?php endif; ?>

    <?php
       $edition = isset($rowData['kitchencount']) ? trim((string)$rowData['kitchencount']) : '';
       if ($edition !== '' && $edition !== '0'): 
    ?>

    <div class="other-item">
                <span class="detail-label" lang="si">Number of Kitchens:</span>
                <span class="detail-value"><?= !empty($rowData['kitchencount']) ? $rowData['kitchencount'] : 'Land Size not entered by the advertiser' ?></span>
    </div>  

    <?php endif; ?>

    <?php
       $edition = isset($rowData['bathroomcount']) ? trim((string)$rowData['bathroomcount']) : '';
       if ($edition !== '' && $edition !== '0'): 
    ?>

    <div class="other-item">
                <span class="detail-label" lang="si">Number of Bathrooms:</span>
                <span class="detail-value"><?= !empty($rowData['bathroomcount']) ? $rowData['bathroomcount'] : 'Land Size not entered by the advertiser' ?></span>
    </div>  

    <?php endif; ?>

    <?php
       $edition = isset($rowData['numberoffloor']) ? trim((string)$rowData['numberoffloor']) : '';
       if ($edition !== '' && $edition !== '0'): 
    ?>

    <div class="other-item">
                <span class="detail-label" lang="si">Number Of Floors:</span>
                <span class="detail-value"><?= !empty($rowData['numberoffloor']) ? $rowData['numberoffloor'] : 'Land Size not entered by the advertiser' ?></span>
    </div>  

    <?php endif; ?>
        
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
         <span class="detail-label" lang="si">Annex Features</span>
         <ul class="detail-list">
             <?php foreach ($features as $f): ?>
                 <li class="detail-value"><?= $f, '' ?></li>
             <?php endforeach; ?>
         </ul>
     </div>
     <?php endif; ?>

    <div class="other-item">
                <span class="detail-label" lang="si">Location (City & District):</span>
                <span class="detail-value"><?= !empty($rowData['property_ad_nearest_town']) ? $rowData['property_ad_nearest_town'] : 'Nearest town not entered by the advertiser' ?>, 
                <?= !empty($rowData['district']) ? $rowData['district'] : 'District not entered by the advertiser' ?></span>
    </div>

    <?php
        $edition = isset($rowData['property_ad_other_detail']) ? trim((string)$rowData['property_ad_other_detail']) : '';
        if ($edition !== '' && $edition !== '0'): 
    ?>
    <div class="other-item">
        <span class="detail-label" lang="si">More Details</span> <br>
        <text class="detail-value"><?= !empty($rowData['property_ad_other_detail']) ? nl2br($rowData['property_ad_other_detail']) : 'No additional details provided by the advertiser.' ?></text>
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