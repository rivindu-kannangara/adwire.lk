<?php
include 'config/auth.php';
include 'config/function.php';
require_once __DIR__ . '/../vendor/autoload.php'; // Load Composer autoloader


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
    redirect('addpagesample.php', 'property not found');
}

$rowData = $result->fetch_assoc();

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
    redirect('addpagesample.php', 'property not found');
}

$rowData = $result->fetch_assoc();

include('header.php');
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Find houses, apartments & land in Sri Lanka. Post 3 free property ads on Adwire.lk and connect with buyers & renters quickly.">
    <title><?= !empty($rowData['name']) ? $rowData['name'] : 'Property Ad' ?> | AdWire.lk</title>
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
<h1 class="product-title"><?= !empty($rowData['name']) ? $rowData['name'] : 'Property Ad' ?></h1>
     <!-- Image Gallery -->
    <div class="product-gallery">
         <div class="main-image-container">
           <img id="mainImage" class="main-image" src="<?= $imagePaths[0] ?>" alt="Main Product Image">
         </div>
   
       <div class="thumbnail-slider">
         <button class="nav-button left" id="thumbnailbutton" onclick="scrollThumbnails('left')"><</button>
   
          <div class="thumbnails-wrapper">    
              <?php foreach ($imagePaths as $index => $image): ?>
                  <img src="<?= $image ?>"
                       class="thumbnail <?= $index === 0 ? 'active' : '' ?>"
                       onclick="changeMainImage('<?= $image ?>', this)"
                       alt="Thumbnail <?= $index + 1 ?>">
             <?php endforeach; ?>
          </div>
   
          <button class="nav-button right" id="thumbnailbutton" onclick="scrollThumbnails('right')">></button>
       </div>
    </div>

    <!-- Fullscreen Modal Gallery -->
    <div id="fullscreenModal" class="fullscreen-modal" onclick="closeFullscreenGallery(event)">
        <span class="close" onclick="closeFullscreenGallery(event)">&times;</span>
        
        <div class="fullscreen-gallery">
            <div class="main-image-container">
                <img id="fullscreenMainImage" class="main-image" src="" alt="Fullscreen Main Image">
            </div>
            <div class="thumbnail-slider">
                <button class="nav-button left" id="thumbnailbutton" onclick="scrollFullscreenThumbnails('left')"><</button>
                <div class="thumbnails-wrapper" id="fullscreenThumbnailsWrapper">
                    <!-- Thumbnails will be injected dynamically -->
                </div>
                <button class="nav-button right" id="thumbnailbutton" onclick="scrollFullscreenThumbnails('right')">></button>
            </div>
        </div>
    </div>

            <!-- Product Details -->
    <div class="product-details">
        <div class="detail-item">
            <span class="detail-label" lang="si">Price:</span>
            <span class="detail-value"><?= !empty($rowData['price']) ? 'Lkr ' . $rowData['price'] : 'Price not entered by the advertiser' ?></span>
        </div>
        <div class="detail-item">
            <span class="detail-label" lang="si">Category:</span>
            <span class="detail-value"><?= !empty($rowData['property_ad_category']) ? $rowData['property_ad_category'] : 'Category not entered by the advertiser' ?></span>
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
            </span>
        </div>

        <div class="detail-item">
            <span class="detail-label" lang="si">Available At:</span>
            <span class="detail-value"><?= !empty($rowData['property_ad_address']) ? $rowData['property_ad_address'] : 'Address not provided by the advertiser' ?></span>
        </div>
            
        <?php
        
        $userId = null;
        $isSaved = false;
        
        if (isLoggedIn()) {
            $userId = $_SESSION['auth_publisher']['publisher_id'];
            $adId = $each_category_id;
            $adType = 'property'; // Change based on your ad type
            $isSaved = isAdSaved($userId, $adId, $adType);
        }
        ?>

        <div class="save-ad-container">
            <button class="save-btn <?= isLoggedIn() && $isSaved ? 'saved' : '' ?>" 
                    id="saveAdBtn"
                    <?= !isLoggedIn() ? 'onclick="redirectToLogin()"' : '' ?>>
                <i class="bx <?= isLoggedIn() && $isSaved ? 'bxs-bookmark' : 'bx-bookmark' ?>"></i>
                <span>
                    <?php if (isLoggedIn()): ?>
                        <?= $isSaved ? 'Ad Saved' : 'Save Ad' ?>
                    <?php else: ?>
                        <a href="adpublisherlogin.php">Login to Save</a>
                    <?php endif; ?>
                </span>
            </button>
          <div class="share-wrapper">
            <button class="share-button" onclick="toggleShareBox()">
               <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#1f1f1f"><path d="M680-80q-50 0-85-35t-35-85q0-6 3-28L282-392q-16 15-37 23.5t-45 8.5q-50 0-85-35t-35-85q0-50 35-85t85-35q24 0 45 8.5t37 23.5l281-164q-2-7-2.5-13.5T560-760q0-50 35-85t85-35q50 0 85 35t35 85q0 50-35 85t-85 35q-24 0-45-8.5T598-672L317-508q2 7 2.5 13.5t.5 14.5q0 8-.5 14.5T317-452l281 164q16-15 37-23.5t45-8.5q50 0 85 35t35 85q0 50-35 85t-85 35Zm0-80q17 0 28.5-11.5T720-200q0-17-11.5-28.5T680-240q-17 0-28.5 11.5T640-200q0 17 11.5 28.5T680-160ZM200-440q17 0 28.5-11.5T240-480q0-17-11.5-28.5T200-520q-17 0-28.5 11.5T160-480q0 17 11.5 28.5T200-440Zm480-280q17 0 28.5-11.5T720-760q0-17-11.5-28.5T680-800q-17 0-28.5 11.5T640-760q0 17 11.5 28.5T680-720Zm0 520ZM200-480Zm480-280Z"/></svg></button>
               
               <div class="share-box" id="shareBox">
                 <div class="share-header">
                   Share this ad
                   <button class="close-share" onclick="closeShareBox()">×</button>
               </div>

            <div class="share-links">
               <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode("https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" target="_blank"><i class="fa-brands fa-facebook"></i>Facebook</a>
               <a href="https://wa.me/?text=<?php echo urlencode('Check this out: https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" target="_blank"><i class="fa-brands fa-square-whatsapp"></i>  WhatsApp</a>
               <a href="#" onclick="copyToClipboard(); return false;">🔗 Copy Link</a>
            </div>
          </div>
         </div>
        </div>
        <?php
        include('saveadjs.php');
        ?>
        <!-- Button to open the form -->
    <button class="open-button" onclick="openForm()">Have a Question?</button>
    
    <!-- The Popup Form -->
    <div class="form-popup" id="contactForm">
    
      <h2>Customer Inquiry</h2>
          <form id="popupForm" method="POST" onsubmit="submitEnquiry(event)">
              <input type="hidden" name="category" value="property" required />
              <input type="hidden" name="each_category_id" value="<?= ($each_category_id) ?>" required />
          
              <input type="text" name="name" placeholder="Your Name" required />
              <input type="email" name="email" placeholder="Your Email" required />
              <input type="tel" name="phone_number" placeholder="Your Phone Number" required />
              <input type="text" name="topic" placeholder="Topic" required />
              <textarea name="message" placeholder="Your Message" required></textarea>
          
              <button type="submit" class="btn">Send Message</button>
              <button type="button" class="btn close-btn" onclick="closeForm()">Close</button>
          </form>
      </div>
     </div>
    </div>
</div>
    <div class="other-item">
                <span class="detail-label" lang="si">Land Size :</span>
                <span class="detail-value"><?= !empty($rowData['property_ad_Land_size']) ? $rowData['property_ad_Land_size'] : 'Land size not provided by the advertiser' ?></span>
    </div>
    <div class="other-item">
        <span class="detail-label" lang="si">Built Property Size :</span>
        <span class="detail-value">
            <?= !empty($rowData['property_ad_Property_Size']) ? $rowData['property_ad_Property_Size'] : 'Property size not provided by the advertiser' ?>
        </span>
    </div>
    
    <div class="other-item">
        <span class="detail-label" lang="si">Location (City & District):</span>
        <span class="detail-value">
            <?= !empty($rowData['property_ad_nearest_town']) ? $rowData['property_ad_nearest_town'] : 'Nearest town not entered by the advertiser' ?>, 
            <?= !empty($rowData['district']) ? $rowData['district'] : 'District not entered by the advertiser' ?>
        </span>
    </div>
    
    <div class="card-body">
        <blockquote class="blockquote mb-0">
            <br>
        <span class="detail-label" lang="si">More Details</span>
        <br>
              <P class="otherdetails"><?= !empty($rowData['property_ad_other_detail']) ? nl2br($rowData['property_ad_other_detail']) : 'No additional details provided by the advertiser.' ?></P>
        </blockquote>
    </div>

     <br>

    <div class="map1">
       <blockquote class="blockquote mb-0">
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
      </blockquote>
        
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
    
    
               <!-- Similar Products -->
    <center><h2 class="similar-products-title">  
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
               "> More ads from<a href="#" onclick="event.preventDefault(); submitPublisherForm(<?= (int)$rowData['publisher_id'] ?>);">
                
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
              </script></h2></center>
    <div class="container swiper" id="contaier">
        <div class="slide-container-publisher">
            <div class="cards-wrapper swiper-wrapper">
                <?php
                    $publisherId = (int)$rowData['publisher_id']; // secure casting
                    
                    $serviceQuery = "SELECT o.*, 
                        ta.top_ad_end_date, 
                        fa.featured_ad_end_date, 
                        ua.urgent_ad_end_date
                    FROM property o
                    LEFT JOIN top_ad ta 
                        ON o.property_ad_id = ta.each_category_id 
                        AND ta.top_ad_end_date >= NOW()
                        AND ta.category = 'property'
                    LEFT JOIN featured_ad fa 
                        ON o.property_ad_id = fa.each_category_id 
                        AND fa.featured_ad_end_date >= NOW()
                        AND fa.category = 'property'
                    LEFT JOIN urgent_ad ua 
                        ON o.property_ad_id = ua.each_category_id 
                        AND ua.urgent_ad_end_date >= NOW()
                        AND ua.category = 'property'
                    WHERE o.status = '0' 
                      AND o.publisher_id = $publisherId
                    ORDER BY 
                        CASE 
                            WHEN ta.top_ad_end_date IS NOT NULL 
                              OR fa.featured_ad_end_date IS NOT NULL 
                              OR ua.urgent_ad_end_date IS NOT NULL
                            THEN 0 
                            ELSE 1 
                        END,
                        o.date_insert DESC";
    
                     $result = mysqli_query($conn, $serviceQuery);
                     $each_category_id = 'property_ad_id';
                    
                     if($result) {
                         if(mysqli_num_rows($result) > 0) {
                             foreach($result as $row) {
    
                    $mainImage = !empty($row['property_ad_thumnail_image']) ? $row['property_ad_thumnail_image'] : 'images/default.jpg';
                    $profileImage = !empty($row['profile_image']) ? $row['profile_image'] : 'images/profile/default.jpg';
                    $name = $row['name'] ;
                    $district = $row['district'];                    
                    $price = $row['price'];
                    $property_ad_nearest_town = $row['property_ad_nearest_town'];
                                    ?>
                                    <div class="cards swiper-slide">
                                        <div class="image-box">
                                            <img src="php/<?php echo $mainImage; ?>" alt="<?php echo $name; ?>" />
                                        </div>
                                        <div class="profile-details">
                                           
                                            <div class="name-job">
                                                <h4 class="name"><?php echo $name; ?></h4>
                                                <h4 class="name">Lkr.<?php echo $price; ?></h4>
                                                <h4 class="name"><?php echo $property_ad_nearest_town; ?>,<?php echo $district; ?></h4>
                                                <h4 class="job"><a href="view_ad.php?property_ad_id=<?= $row['property_ad_id'] ?>&category=property" >Read more</a>
                                          <div class="promo-icons">
                                          <?php
                                          // Check for active top ad promotion
                                          if (!empty($row['top_ad_end_date']) && strtotime($row['top_ad_end_date']) >= time()) {
                                              echo '<span class="badge bg-primary" id="toppro" title="Top Ad"><i class="fas fa-arrow-up"></i> Top</span> ';
                                          }
                                          
                                          // Check for active featured ad promotion
                                          if (!empty($row['featured_ad_end_date']) && strtotime($row['featured_ad_end_date']) >= time()) {
                                              echo '<span class="badge bg-warning text-dark" id="featuredpro" title="Featured Ad"><i class="fas fa-star"></i> Featured</span> ';
                                          }
                                          
                                          // Check for active urgent ad promotion
                                          if (!empty($row['urgent_ad_end_date']) && strtotime($row['urgent_ad_end_date']) >= time()) {
                                              echo '<span class="badge bg-danger" id="urgentpro" title="Urgent Ad"><i class="fas fa-bolt"></i> Urgent</span> ';
                                          }
                                          ?>
                                      </div>
                                                
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                }
                            } else {
                                echo '<div class="no-records"><h5>No Record Found</h5></div>';
                            }
                        } else {
                            echo '<div class="error"><h5>Something Went Wrong!</h5></div>';
                        }
                    ?>
            </div>
        </div>
    
    <!-- Add navigation buttons if needed -->
        <div class="swiper-button-next swiper-navBtn" id="next-publisher"></div>
        <div class="swiper-button-prev swiper-navBtn" id="prev-publisher"></div>
        <div class="swiper-pagination"></div>
      
    </div>
        <!-- Similar Products -->
    <center><h2 class="similar-products-title" id="suggestedtopic">Suggested Listings</h2></center>
    <div class="container swiper" id="contaier">
    <div class="slide-container">
        <div class="cards-wrapper swiper-wrapper">
    <?php
    // Updated query to join with three separate promotion tables
       $serviceQuery = "SELECT o.*, 
        ta.top_ad_end_date, 
        fa.featured_ad_end_date, 
        ua.urgent_ad_end_date
    FROM property o
    LEFT JOIN top_ad ta 
        ON o.property_ad_id = ta.each_category_id 
        AND ta.top_ad_end_date >= NOW()
        AND ta.category = 'property'
    LEFT JOIN featured_ad fa 
        ON o.property_ad_id = fa.each_category_id 
        AND fa.featured_ad_end_date >= NOW()
        AND fa.category = 'property'
    LEFT JOIN urgent_ad ua 
        ON o.property_ad_id = ua.each_category_id 
        AND ua.urgent_ad_end_date >= NOW()
        AND ua.category = 'property'
    WHERE o.status = '0'
    ORDER BY 
        CASE 
            WHEN ta.top_ad_end_date IS NOT NULL 
              OR fa.featured_ad_end_date IS NOT NULL 
              OR ua.urgent_ad_end_date IS NOT NULL
            THEN 0 
            ELSE 1 
        END,
        o.date_insert DESC";
    
                     $result = mysqli_query($conn, $serviceQuery);
                     $each_category_id = 'property_ad_id';
                 
                     if($result) {
                         if(mysqli_num_rows($result) > 0) {
                             foreach($result as $row) {
    
                    $mainImage = !empty($row['property_ad_thumnail_image']) ? $row['property_ad_thumnail_image'] : 'images/default.jpg';
                    $profileImage = !empty($row['profile_image']) ? $row['profile_image'] : 'images/profile/default.jpg';
                    $name = $row['name'] ;
                    $district = $row['district'];                    
                    $price = $row['price'];
                    $property_ad_nearest_town = $row['property_ad_nearest_town'];
                    ?>
                    <div class="cards swiper-slide">
                        <div class="image-box">
                            <img src="php/<?php echo $mainImage; ?>" alt="<?php echo $name; ?>" />
                        </div>
                        <div class="profile-details">
                           
                            <div class="name-job">
                                <h4 class="name"><?php echo $name; ?></h4>
                                <h4 class="name">Lkr.<?php echo $price; ?></h4>
                                <h4 class="name"><?php echo $property_ad_nearest_town; ?>,<?php echo $district; ?></h4>
                                <h4 class="job"><a href="view_ad.php?property_ad_id=<?= $row['property_ad_id'] ?>&category=property" >Read more</a>
                          <div class="promo-icons">
                                                    <?php
                          // Check for active top ad promotion
                          if (!empty($row['top_ad_end_date']) && strtotime($row['top_ad_end_date']) >= time()) {
                              echo '<span class="badge bg-primary" id="toppro" title="Top Ad"><i class="fas fa-arrow-up"></i> Top</span> ';
                          }
                          
                          // Check for active featured ad promotion
                          if (!empty($row['featured_ad_end_date']) && strtotime($row['featured_ad_end_date']) >= time()) {
                              echo '<span class="badge bg-warning text-dark" id="featuredpro" title="Featured Ad"><i class="fas fa-star"></i> Featured</span> ';
                          }
                          
                          // Check for active urgent ad promotion
                          if (!empty($row['urgent_ad_end_date']) && strtotime($row['urgent_ad_end_date']) >= time()) {
                              echo '<span class="badge bg-danger" id="urgentpro" title="Urgent Ad"><i class="fas fa-bolt"></i> Urgent</span> ';
                          }
                          ?>
                      </div>
                                
                                </h4>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo '<div class="no-records"><h5>No Record Found</h5></div>';
            }
        } else {
            echo '<div class="error"><h5>Something Went Wrong!</h5></div>';
        }
        ?>
        </div>
    </div>
    
    <!-- Add navigation buttons if needed -->
      <div class="swiper-button-next swiper-navBtn" id="next"></div>
      <div class="swiper-button-prev swiper-navBtn" id="prev"></div>
      <div class="swiper-pagination"></div>
      
    </div>
    </div>
    </div>
    </div>
   </div> 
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