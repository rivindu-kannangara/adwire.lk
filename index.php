<?php
session_start();

if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
$lang = $_SESSION['lang'] ?? 'en';

$translations = include "php/languages/$lang.php";

ob_start(function ($buffer) use ($translations) {
    return strtr($buffer, $translations);
});
if (session_status() === PHP_SESSION_ACTIVE) {
    if (!isset($_SESSION['last_auto_delete']) || 
        (time() - $_SESSION['last_auto_delete'] > 86400)) {
        
        if (!isset($_SERVER['HTTP_X_REQUESTED_WITH']) || 
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) !== 'xmlhttprequest') {
            
            if (function_exists('autoDeleteExpiredRecords')) {
                try {
                    autoDeleteExpiredRecords();
                    $_SESSION['last_auto_delete'] = time();
                } catch (Exception $e) {
                    error_log("Auto-delete failed: " . $e->getMessage());
                }
            } else {
                error_log("Function autoDeleteExpiredRecords() not found");
            }
        }
    }
}


  include 'php/config/dbcon.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="facebook-domain-verification" content="a2fd3zuqt8uwg8pthozx4i2safo2or" />

    <meta name="description" content="Adwire.lk - Sri Lanka's trusted classifieds. Post 3 free ads in vehicles, property, jobs, pets, fashion, services & more. Boost ads for more reach.">
     <meta name="author" content="Adwire.lk">
    <link rel="icon" type="image/png" sizes="48x48" href="images/titlelogo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <title>Sri Lanka's Smartest Ad Network | Adwire.lk</title>
    <link rel="stylesheet" href="css/newindex.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="css/swiper-bundle.min.css?v=<?= time() ?>">
    <link rel="stylesheet" href="css/indexinfinatecard.css?v=<?= time() ?>">
    <link rel="stylesheet" href="css/navbar.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="css/indexfooter.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="css/scrollbar.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="css/card-container.css?v=<?php echo time(); ?>">
    <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <script type="module" src="https://cdn.jsdelivr.net/npm/@ionic/core/dist/ionic/ionic.esm.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>
    
    <!-- Meta Pixel Code -->
    <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '842805858460932');
    fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=842805858460932&ev=PageView&noscript=1"
    /></noscript>
    <!-- End Meta Pixel Code -->

</head>
<body>
    <!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/68ef1d8017b5211951235303/1j7j0mfuh';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->
  
       <nav class="navbar navbar-expand-lg " style="position: fixed; width: 100%;">
        <div class="container-fluid">
           <a class="navbar-brand" id="weblogo" href="index.php"></a>
           
          <div class="navbar-brand ms-auto" id="post_ad2" >
              <a href="php/admin/categories.php">Post Free Ad</a>
          </div>
          
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
  
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
              <li class="nav-item">
              </li>
              <li class="nav-item">
                <a class="nav-link" href="php/aboutus.php">About Us</a>
              </li>
                <li class="nav-item">
                <a class="nav-link" href="php/knowlagebase.php">Knowlage Base</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="php/admin/adminpanel.php">Login</a>
              </li>

              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                  Ad Categories
                </a>

                <ul class="dropdown-menu" style="width: 270px;">
                  <div class="row px-1">
                    <div class="col-4">
                      <li><a class="dropdown-item" href="php/vehicle.php">Vehicles</a></li>
                      <li><a class="dropdown-item" href="php/pet.php">Pets</a></li>
                      <li><a class="dropdown-item" href="php/property.php">Properties</a></li>
                      <li><a class="dropdown-item" href="php/service.php">Services</a></li>
                      <li><a class="dropdown-item" href="php/accessory.php">Accessories</a></li>
                      <li><a class="dropdown-item" href="php/fashion.php">Fashion</a></li>
                      <li><a class="dropdown-item" href="php/bannerads.php">Banner Ads</a></li>
                      <li><a class="dropdown-item" href="php/boostads.php">Promotion Ads</a></li>
                    </div>
                    <div class="col-4">
                      <li><a class="dropdown-item" href="php/electric.php">Electronics</a></li>
                      <li><a class="dropdown-item" href="php/entertainment.php">Entertainment</a></li>
                      <li><a class="dropdown-item" href="php/job.php">Jobs</a></li>
                      <li><a class="dropdown-item" href="php/education.php">Education</a></li>
                      <li><a class="dropdown-item" href="php/agriculture.php">Agriculture</a></li>
                      <li><a class="dropdown-item" href="php/other.php">Other</a></li>
                      <li><a class="dropdown-item" href="php/pagead.php">Page Ads</a></li>

                    </div>
                  </div>
                </ul>
              </li>
            </ul>

            <input type="checkbox" id="toggle" class="darkbutton">
            <label class="toggle" for="toggle">
                <i class="bx bxs-sun"></i>
                <i class="bx bx-moon"></i>
                <span class="ball"></span>
            </label>
            <ul>
              <form method="get" onchange="this.submit()" style="display: inline;">
                 <select name="lang" class="lanuagebutton">
                     <option class="languagedropdown" value="en" <?= $lang == 'en' ? 'selected' : '' ?>>English</option>
                     <option class="languagedropdown" value="si" <?= $lang == 'si' ? 'selected' : '' ?>>සිංහල</option>
                 </select>
              </form>
            </ul>
            
            <div class="post_ad1">
              <a href="php/admin/categories.php">Post Free Ad</a>
            </div>

          </div>
       
         <?php 
           
           $sql = "SELECT * FROM allads";
           $result = mysqli_query($conn, $sql);
           $queryResults = mysqli_num_rows( $result);
     
           if ($queryResults > 0){
             while ($row = mysqli_fetch_assoc($result)){
                echo"<div class='artical-box'>
               
                </div>";
             }
           }
           ?>
          </div>
        </div>
      </nav>
     <div class="secondline">
      <span class="slogan">Sri Lanka's Smartest Ad Network</span>

       <form class="searcharea ms-auto" role="search" action="php/search.php" method="POST">
         <input type="text" name="search" id="searchinput" placeholder="Search What You Want" aria-label="Search" required>
         <button class="btn" id="searchicon" type="submit" name="submit-search">
           <i class="fa fa-search" aria-hidden="true" id="searchico"></i>
         </button>
       </form>
     </div>
        <script>
          const body = document.querySelector("body");
          const toggle = document.querySelector("#toggle");
          const sunIcon = document.querySelector(".toggle .bxs-sun, .toggle .bx-sun");
          const moonIcon = document.querySelector(".toggle .bxs-moon, .toggle .bx-moon");
          
          // Load saved mode from localStorage on page load
          window.addEventListener("DOMContentLoaded", () => {
              const darkMode = localStorage.getItem("darkMode");
          
              if (darkMode === "enabled") {
                  body.classList.add("dark");
                  toggle.checked = true;
                  sunIcon.className = "bx bx-sun";
                  moonIcon.className = "bx bxs-moon";
              } else {
                  sunIcon.className = "bx bxs-sun";
                  moonIcon.className = "bx bx-moon";
              }
          });
          
          toggle.addEventListener("change", () => {
              body.classList.toggle("dark");
          
              if (body.classList.contains("dark")) {
                  localStorage.setItem("darkMode", "enabled");
                  sunIcon.className = "bx bx-sun";
                  moonIcon.className = "bx bxs-moon";
              } else {
                  localStorage.setItem("darkMode", "disabled");
                  sunIcon.className = "bx bxs-sun";
                  moonIcon.className = "bx bx-moon";
              }
          });
       
        </script>
   <?php include('php/javascrpit.php'); ?>
   

         <div class="slider-container">
           <div class="slider">
               <div class="slide"><a href="" target="_blank"><img src="images/banneradsin.png"  alt="Slide 1"></a></div>
               <div class="slide"><a href="" target="_blank"><img src="images/banneradeng.png"  alt="Slide 2"></a></div>
   
           </div>
         
            <button class="prev" onclick="moveSlide(-1)">&#10094;</button>
            <button class="next" onclick="moveSlide(1)">&#10095;</button>
            <div class="dots"></div>
         </div>
   
     <div class="firstrow">
          <h1 class="firstrowh1">Advertisement Categories</h1>
      
        <center>
          <div class="rowcategory">
            <a href="php/vehicle.php">
              <div class="colcategory">
                <center> 
                  <img src="images/car.png" alt="">
                </center>
                <strong>Vehicles</strong>
              </div>
            </a>


            <a href="php/pet.php">
              <div class="colcategory">
                <center> 
                  <img src="images/pets.png" alt="">
                </center>
                <strong>Pets</strong>
              </div>
            </a>
            <a href="php/property.php">
              <div class="colcategory">
                <center> 
                  <img src="images/properties.png" alt="">
                </center>
                <strong>Properties</strong>
              </div>
            </a>
            <a href="php/service.php">
              <div class="colcategory">
                <center> 
                  <img src="images/services.png" alt="">
                </center>
                <strong>Services</strong>
              </div>
            </a>
           </div>
        </center>
    
        <center>
          <div class="rowcategory">
            <a href="php/accessory.php">
              <div class="colcategory">
                <center> 
                  <img src="images/accesory.png" alt="">
                </center>
                <strong>Accessories</strong>
              </div>
            </a>


            <a href="php/fashion.php">
              <div class="colcategory">
                <center> 
                  <img src="images/fashion.png" alt="">
                </center>
                <strong>Fashion</strong>
              </div>
            </a>
            <a href="php/electric.php">
              <div class="colcategory">
                <center> 
                  <img src="images/electronic-device.png" alt="">
                </center>
                <strong>Electronics</strong>
              </div>
            </a>
            <a href="php/entertainment.php">
              <div class="colcategory">
                <center> 
                  <img src="images/enterting.png" alt="">
                </center>
                <strong>Entertainment</strong>
              </div>
            </a>
           </div>
        </center>
    
        <center>
          <div class="rowcategory">
            <a href="php/job.php">
              <div class="colcategory">
                <center> 
                  <img src="images/job.png" alt="">
                </center>
                <strong>Jobs</strong>
              </div>
            </a>


            <a href="php/education.php">
              <div class="colcategory">
                <center> 
                  <img src="images/classroom.png" alt="">
                </center>
                <strong>Education</strong>
              </div>
            </a>
            <a href="php/agriculture.php">
              <div class="colcategory">
                <center> 
                  <img src="images/gardening.png" alt="">
                </center>
                <strong>Agriculture</strong>
              </div>
            </a>
            <a href="php/other.php">
              <div class="colcategory">
                <center> 
                  <img src="images/others.png" alt="">
                </center>
                <strong>Other</strong>
              </div>
            </a>
           </div>
        </center>
    </div>
         
     
    
      <div class="secodnrow">
   
    
<div class="container swiper" id="contaier">
    <div class="slide-container">
        <div class="cards-wrapper swiper-wrapper">
            <?php
              $serviceQuery = "SELECT o.each_category_id, o.category, o.category_code,
                  ta.top_ad_end_date, 
                  fa.featured_ad_end_date, 
                  ua.urgent_ad_end_date
              FROM allads o
              LEFT JOIN top_ad ta 
                  ON o.each_category_id = ta.each_category_id 
                  AND ta.top_ad_end_date >= NOW()
                  AND ta.category = o.category
              LEFT JOIN featured_ad fa 
                  ON o.each_category_id = fa.each_category_id 
                  AND fa.featured_ad_end_date >= NOW()
                  AND fa.category = o.category
              LEFT JOIN urgent_ad ua 
                  ON o.each_category_id = ua.each_category_id 
                  AND ua.urgent_ad_end_date >= NOW()
                  AND ua.category = o.category
              ORDER BY 
                  CASE 
                      WHEN ta.top_ad_end_date IS NOT NULL 
                        OR fa.featured_ad_end_date IS NOT NULL 
                        OR ua.urgent_ad_end_date IS NOT NULL
                      THEN 0 
                      ELSE 1 
                  END,
                  RAND()";
              
              $result = mysqli_query($conn, $serviceQuery);
              
              if($result) {
                  if(mysqli_num_rows($result) > 0) {
                      foreach($result as $alladsRow) {
                          $eachCategoryId = $alladsRow['each_category_id'];
                          $category = strtolower($alladsRow['category']);
                          $categoryCode = $alladsRow['category_code'];
                          $tableName = $categoryCode;
                          
                          // Get ad details from the category-specific table
                          $adQuery = "SELECT * FROM `$tableName` WHERE `{$categoryCode}_ad_id` = $eachCategoryId AND status = '0' AND is_ad_active = '1' LIMIT 1";
                          $adResult = mysqli_query($conn, $adQuery);
                          
                          if($adResult && mysqli_num_rows($adResult) > 0) {
                              $row = mysqli_fetch_assoc($adResult);
                              
                              // Create proper view URL
                             $cat_code = strtolower($categoryCode);
                             $category_safe = $category;
                             $slug = '';
                             
                             // Optional: get slug for this ad (safe + future-proof)
                             $sqlA = "SELECT slug FROM allads 
                                      WHERE each_category_id = $eachCategoryId 
                                      AND category_code = '$categoryCode' 
                                      LIMIT 1";
                             
                             $resA = mysqli_query($conn, $sqlA);
                             
                             if ($resA && mysqli_num_rows($resA) > 0) {
                                 $a = mysqli_fetch_assoc($resA);
                                 if (!empty($a['slug'])) {
                                     $slug = trim($a['slug']);
                                 }
                             }
                             
                             // UNIVERSAL URL LOGIC
                             if (!empty($slug)) {
                                 $adUrl = "php/view_ad.php?slug=" . urlencode($slug);
                             } else {
                                 $adUrl = "php/view_ad.php?" . rawurlencode($cat_code) . "_ad_id=" . rawurlencode($eachCategoryId)
                                        . "&category=" . rawurlencode($category_safe)
                                        . "&category_code=" . rawurlencode($cat_code);
                             }

                              
                              
                              // Dynamic image handling
                              $thumbnailPath = 'images/default.jpg';
                              $rawPath = '';
                              
                              // Build dynamic column names based on category code
                              $thumbnailColumn = $categoryCode . '_ad_thumnail_image';
                              $imagesColumn = $categoryCode . '_ad_images';
                              
                              // Try to get image from dynamic columns first
                              if (!empty($row[$thumbnailColumn])) {
                                  $rawPath = $row[$thumbnailColumn];
                              } elseif (!empty($row[$imagesColumn])) {
                                  $rawPath = $row[$imagesColumn];
                              } else {
                                  // Fallback to common column names
                                  $imageColumns = ['thumbnailimage', 'thumbnail', 'image', 'image1', 'main_image', 'photo', 'picture', 'images'];
                                  foreach ($imageColumns as $imgCol) {
                                      if (!empty($row[$imgCol])) {
                                          $rawPath = $row[$imgCol];
                                          break;
                                      }
                                  }
                              }
                              
                              // Process the raw path if found
                              if ($rawPath !== '') {
                                  // Try to decode as JSON first
                                  $decoded = json_decode($rawPath, true);
                                  if (json_last_error() === JSON_ERROR_NONE && is_array($decoded) && !empty($decoded[0])) {
                                      $rawPath = trim($decoded[0]);
                                  } else {
                                      // Try comma-separated values
                                      $parts = explode(',', $rawPath);
                                      if (!empty($parts[0])) {
                                          $rawPath = trim($parts[0]);
                                      }
                                  }
                                  
                                  // Remove leading ../ and replace with php/
                                  $fixedPath = $rawPath;
                                  if (strpos($fixedPath, '../') === 0) {
                                      $fixedPath = 'php/' . substr($fixedPath, 3);
                                  }
                                  
                                  $thumbnailPath = $fixedPath;
                              } else {
                                  $thumbnailPath = $fixedPath;
                              }
                              
                              // Final path check - if it doesn't start with php/, admin/, http, add php/ prefix
                              if (strpos($thumbnailPath, 'http://') !== 0 && 
                                  strpos($thumbnailPath, 'https://') !== 0 && 
                                  strpos($thumbnailPath, 'php/') !== 0) {
                                  $fixedPath = 'php/' . ltrim($thumbnailPath, '/');
                              } else {
                                  $fixedPath = $thumbnailPath;
                              }
                              
                              // Get name/title
                              $name = '';
                              $nameColumns = ['name', 'title', 'ad_title', 'item_name', 'product_name', 'heading', 'item_title'];
                              foreach ($nameColumns as $nameCol) {
                                  if (!empty($row[$nameCol])) {
                                      $name = trim($row[$nameCol]);
                                      break;
                                  }
                              }
                              if (empty($name)) {
                                  $name = 'Ad';
                              }
                              
                              // Get price
                              $price = '';
                              $priceColumns = ['price', 'asking_price', 'sale_price', 'cost', 'amount'];
                              foreach ($priceColumns as $priceCol) {
                                  if (isset($row[$priceCol]) && $row[$priceCol] !== '' && $row[$priceCol] !== null) {
                                      $price = (string)$row[$priceCol];
                                      break;
                                  }
                              }
                              
                              // Get district
                              $district = '';
                              $districtColumns = ['district', 'province', 'state', 'region'];
                              foreach ($districtColumns as $distCol) {
                                  if (!empty($row[$distCol])) {
                                      $district = $row[$distCol];
                                      break;
                                  }
                              }
                              
                              // Get nearest town
                              $accessory_ad_nearest_town = '';
                              $townColumns = [$categoryCode . '_ad_nearest_town', 'town', 'city', 'location', 'nearest_town', 'area'];
                              foreach ($townColumns as $townCol) {
                                  if (!empty($row[$townCol])) {
                                      $accessory_ad_nearest_town = $row[$townCol];
                                      break;
                                  }
                              }
            ?>
                
                <div class="cards swiper-slide">
                    <div class="image-box">
                        <img src="<?php echo $fixedPath; ?>" alt="<?php echo $name; ?>" />
                    </div>
                    <div class="profile-details">
                        <div class="name-job">
                            <h4 class="name" title="<?php echo $name; ?>"> 
                                <?php echo mb_strimwidth($name, 0, 30, '...'); ?> 
                            </h4>
                            <h4 class="name" Lkr="<?php echo htmlspecialchars($price); ?>"> 
                                <?php echo mb_strimwidth($price, 0, 30, '...', 'UTF-8'); ?> 
                            </h4>
                            <h4 class="job">
                                <a href="<?php echo $adUrl; ?>">Read more</a>
                                <div class="promo-icons">
                                    <?php
                                    // Check for active top ad promotion
                                    if (!empty($alladsRow['top_ad_end_date']) && strtotime($alladsRow['top_ad_end_date']) >= time()) {
                                        echo '<span class="badge bg-primary" id="toppro" title="Top Ad"><i class="fas fa-arrow-up"></i> Top</span> ';
                                    }
                                    
                                    // Check for active featured ad promotion
                                    if (!empty($alladsRow['featured_ad_end_date']) && strtotime($alladsRow['featured_ad_end_date']) >= time()) {
                                        echo '<span class="badge bg-warning text-dark" id="featuredpro" title="Featured Ad"><i class="fas fa-star"></i> Featured</span> ';
                                    }
                                    
                                    // Check for active urgent ad promotion
                                    if (!empty($alladsRow['urgent_ad_end_date']) && strtotime($alladsRow['urgent_ad_end_date']) >= time()) {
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
    
      <div class="swiper-button-next swiper-navBtn" id="next"></div>
      <div class="swiper-button-prev swiper-navBtn" id="prev"></div>
      <div class="swiper-pagination"></div>
      
    </div>
    </div>
     
    </div>


          <div class="aboutrow">
                <div class="secodnrow">
                  <div class="about">
                    <div class="aboutimg">
                       <script src="https://unpkg.com/@dotlottie/player-component@2.7.12/dist/dotlottie-player.mjs" type="module"></script>
                       <dotlottie-player src="https://lottie.host/be66a97f-793c-461b-a2fd-c6ecbeb82fef/jiwnBN8j2F.lottie" background="transparent" speed="1" class="aboutimg" loop autoplay></dotlottie-player>
                    </div>
               
                    <div class="aboutpara">
                       <h2 class="headerbout">Why Smart People Choose Us</h1> </h2>
                        <br>  
                        <p>
                         Smart people don't waste time with complicated ad platforms. They choose AdWire.lk because we make advertising effortless—post your ad in seconds, 
              it goes live instantly, and reaches thousands through social media. With Google Maps integration and ad boost options, you get maximum 
              visibility with minimum effort. Smart advertisers choose the platform that works as fast as they do. Choose AdWire.lk.
                        </p>
                    </div>
          
           </div>
              
          <div>
      
        <div class="yt">
           <div class="topic"><h1 id="ythead"> Post Your Ads Like a Pro - We Make It Super Easy!</h1></div>
             <div class="ytarea">
             <iframe class="ytvideo" src="https://www.youtube.com/embed/VGwAMpV9fh0?si=KbP4XMb8iaWWEJYA" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
             
               <p class="description">
                Our video guides show you exactly how to get your ads noticed with featured spots, eye-catching banners,
                and smart category placements. No confusing jargon, no tech headaches - just simple steps that turn your
                listing into a customer magnet. Whether you're brand new or want better results, we've got your back every
                step of the way until your ad is live and bringing in customers!
                Follow our guides below to get started.</b>
                 <br><br>
                <a href="" class="descriptionbtn">Learn More</a>  
               </p> 
             </div>
        </div>
      </div>
     
     
    <div class="lastrow">
          <h1 id="lasthead">Stay Smart, Stay Safe - Your Advertising Security Guide</h1> </td>

 
        <div class="comments">
           <center>
            <p id="comment">
              Always inspect before you invest! Never send money or make payments until you've seen, tested, 
              and approved the product in person. Remember, AdWire.lk is your marketplace platform - we connect buyers and sellers, 
              but all deals and agreements happen directly between you and the advertiser. Think of us as the meeting place, not the middleman. 
              Shop smart, trust your instincts, and enjoy secure transactions!
            </p> 
           </center>
          </div>
    </div>
  
   <?php include('php/whatsapp.php'); ?>


    <footer class=bottomfooter>
       <div class="divisions">

          <ul class="footerparts1">
            <a href="index.php">
              <li  class="logo"></li>
            </a>              
          </ul>
            <ul class="footerparts">
              <li class="topicname">Quick Links</li>
              <li><a href="index.php">Home</a></li>
              <li><a href="php/knowlagebase.php">Knowlage Base</a></li>
              <li><a href="php/contactus.php">Contact Us</a></li>
          </ul>
  
          <ul class="footerparts">
              <li class="topicname">About Us</li>
              <li><a href="php/aboutus.php">About Us</a></li>
              <li><a href="php/termsandcondition.php">Terms And Condition</a></li>
              <li><a href="php/privacypolicy.php">Privacy Policy</a></li>
              <li><a href="php/refundpolicy.php">Refund Policy</a></li>
          </ul>

            <ul class="footerparts">
              <li class="topicname">Special Ads</li>
              <li><a href="php/bannerads.php">Banner Ads</a></li>
              <li><a href="php/pagead.php">Page Ads</a></li>
              <li><a href="php/boostads.php">Promotion Ads</a></li>
          </ul>

          <ul class="footerparts">
              <li class="topicname">Ad Categories</li>
           
                <div class="categoriesdiv1">
                   <div class="addcategories">
                        <li><a href="php/vehicle.php">Vehicles</a></li>
                        <li><a href="php/pet.php">Pets</a></li>
                        <li><a href="php/property.php">Properties</a></li>
                        <li><a href="php/service.php">Services</a></li>
                        <li><a href="php/accessory.php">Accessories</a></li>
                        <li><a href="php/fashion.php">Fashion</a></li>
                   </div>
       
                     <div class="addcategories">
                        <li><a href="php/electric.php">Electronics</a></li>
                        <li><a href="php/entertainment.php">Entertainment</a></li>
                        <li><a href="php/job.php">Jobs</a></li>
                        <li><a href="php/education.php">Education</a></li>
                        <li><a href="php/agriculture.php">Agriculture</a></li>
                        <li><a href="php/other.php">Other</a></li>
                   </div>
                </div>
  
          </ul>
  
          
          <ul class="footerparts">
              <li class="topicname">Watch Us ON</li>
                <div class="socialicon" id="socialtop">
                  <li><a href="https://web.facebook.com/profile.php?id=61582124817721" class="socialtop"><ion-icon name="logo-facebook"></ion-icon></a></li>
                  <li><a href="https://www.instagram.com/adwire.lk/" class="socialtop"><ion-icon name="logo-instagram"></ion-icon></a></li>
                  <li><a href="https://www.youtube.com/@AdWirelk" class="socialtop"><ion-icon name="logo-youtube"></ion-icon></a></li>
                  <li><a href="https://www.tiktok.com/@adwire.lk" class="socialtop"><ion-icon name="logo-tiktok"></ion-icon></a></li>
                </div>


          </ul>
       </div>
        <div class="lastrows">
            <div class="partsoflastrow">
                <hr class="dividedline">
            </div>
            <div class="partsoflastrow">
                <center><p>© 2025 Adwire.lk. All Rights Reserved</p></center>
            </div>
        </div>
        
    </footer>
</body>
</html>
   <?php ob_end_flush(); ?> 
<script src="js/indexanimations.js"></script>
<script src="js/slider.js"></script>
<script src="js/script.js?v=<?= time() ?>"></script>   




