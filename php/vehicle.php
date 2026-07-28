<?php
include 'config/dbcon.php';

$today = date('Y-m-d H:i:s');

// Get filter parameters
$min_price = isset($_GET['min_price']) && $_GET['min_price'] !== '' ? (float)$_GET['min_price'] : null;
$max_price = isset($_GET['max_price']) && $_GET['max_price'] !== '' ? (float)$_GET['max_price'] : null;
$date_insert = isset($_GET['date_aded']) && $_GET['date_aded'] !== '' ? (int)$_GET['date_aded'] : null;
$sort = isset($_GET['sort']) && $_GET['sort'] !== '' ? $_GET['sort'] : 'date_desc';
$vehicle_ad_brand = isset($_GET['vehicle_ad_brand']) && $_GET['vehicle_ad_brand'] !== '' ? $_GET['vehicle_ad_brand'] : null;
$district = isset($_GET['district']) && $_GET['district'] !== '' ? $_GET['district'] : null;
$urgent_ad = isset($_GET['urgent_ad']) && $_GET['urgent_ad'] === '1';
$category = isset($_GET['category']) && $_GET['category'] !== '' ? $_GET['category'] : null; // NEW
$forwhat = isset($_GET['forwhat']) && $_GET['forwhat'] !== '' ? $_GET['forwhat'] : null; // NEW

// Pagination setup
$results_per_page = 28;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($current_page < 1) $current_page = 1;

// Base query
$query = "SELECT o.*, 
       (SELECT 1 FROM top_ad t WHERE t.each_category_id = o.vehicle_ad_id AND category='vehicle' AND t.top_ad_end_date >= NOW() LIMIT 1) AS is_top,
       (SELECT 1 FROM featured_ad f WHERE f.each_category_id = o.vehicle_ad_id AND category='vehicle' AND f.featured_ad_end_date >= NOW() LIMIT 1) AS is_featured,
       (SELECT 1 FROM urgent_ad u WHERE u.each_category_id = o.vehicle_ad_id AND category='vehicle' AND u.urgent_ad_end_date >= NOW() LIMIT 1) AS is_urgent
FROM vehicle o
WHERE o.status = '0' AND is_ad_active = '1'";

// Apply filters
if ($vehicle_ad_brand !== null) {
    $vehicle_ad_brand_safe = mysqli_real_escape_string($conn, $vehicle_ad_brand);
    $query .= " AND o.vehicle_ad_brand = '$vehicle_ad_brand_safe'";
}
if ($forwhat !== null) {
    $forwhat_safe = mysqli_real_escape_string($conn, $forwhat);
    $query .= " AND o.for_what = '$forwhat_safe'";
}
if ($district !== null) {
    $district_safe = mysqli_real_escape_string($conn, $district);
    $query .= " AND o.district = '$district_safe'";
}
if ($category !== null) { // NEW: category filter
    $category_safe = mysqli_real_escape_string($conn, $category);
    $query .= " AND o.vehicle_ad_category = '$category_safe'";
}
if ($min_price !== null) $query .= " AND o.price >= $min_price";
if ($max_price !== null) $query .= " AND o.price <= $max_price";
if ($date_insert !== null) {
    $date_limit = date('Y-m-d H:i:s', strtotime("-$date_insert days"));
    $query .= " AND o.date_insert >= '$date_limit'";
}
if ($urgent_ad) {
    $query .= " AND EXISTS (SELECT 1 FROM urgent_ad u WHERE u.each_category_id = o.vehicle_ad_id AND u.category = 'vehicle' AND u.urgent_ad_end_date >= NOW())";
}

// Sorting
switch ($sort) {
    case 'price_asc':
        $query .= " ORDER BY is_top DESC, is_featured DESC, is_urgent DESC, o.price ASC";
        break;
    case 'price_desc':
        $query .= " ORDER BY is_top DESC, is_featured DESC, is_urgent DESC, o.price DESC";
        break;
    case 'date_asc':
        $query .= " ORDER BY is_top DESC, is_featured DESC, is_urgent DESC, o.date_insert ASC";
        break;
    default:
        $query .= " ORDER BY is_top DESC, is_featured DESC, is_urgent DESC, o.date_insert DESC";
        break;
}

// Count query for pagination
$count_query = "SELECT COUNT(*) as total FROM vehicle o WHERE o.status='0'";
if ($vehicle_ad_brand !== null) $count_query .= " AND o.vehicle_ad_brand = '$vehicle_ad_brand_safe'";
if ($district !== null) $count_query .= " AND o.district = '$district_safe'";
if ($forwhat !== null) $count_query .= " AND o.for_what = '$forwhat_safe'";
if ($category !== null) $count_query .= " AND o.vehicle_ad_category = '$category_safe'"; // NEW
if ($min_price !== null) $count_query .= " AND o.price >= $min_price";
if ($max_price !== null) $count_query .= " AND o.price <= $max_price";
if ($date_insert !== null) $count_query .= " AND o.date_insert >= '$date_limit'";
if ($urgent_ad) {
    $count_query .= " AND EXISTS (SELECT 1 FROM urgent_ad u WHERE u.each_category_id = o.vehicle_ad_id AND u.category = 'vehicle' AND u.urgent_ad_end_date >= NOW())";
}

$total_result = mysqli_query($conn, $count_query);
$total_row = mysqli_fetch_assoc($total_result);
$total_records = $total_row['total'];
$total_pages = ceil($total_records / $results_per_page);
if ($current_page > $total_pages && $total_pages > 0) $current_page = $total_pages;

// Pagination limit
$offset = ($current_page - 1) * $results_per_page;
$query .= " LIMIT $offset, $results_per_page";

// Execute query
$result = mysqli_query($conn, $query);

// Get dynamic vehicle_ad_brand & category lists for dropdowns (store in arrays for reuse)
$vehicle_ad_brands = [];
$vehicle_ad_brands_res = mysqli_query($conn, "SELECT DISTINCT vehicle_ad_brand FROM vehicle WHERE vehicle_ad_brand != '' AND status = '0' ORDER BY vehicle_ad_brand ASC");
while ($r = mysqli_fetch_assoc($vehicle_ad_brands_res)) $vehicle_ad_brands[] = $r['vehicle_ad_brand'];

$cats = [];
$cats_res = mysqli_query($conn, "SELECT DISTINCT vehicle_ad_category FROM vehicle WHERE vehicle_ad_category != '' AND status = '0' ORDER BY vehicle_ad_category ASC");
while ($r = mysqli_fetch_assoc($cats_res)) $cats[] = $r['vehicle_ad_category'];

$forwhat_options = [];
$forwhat_res = mysqli_query($conn, "SELECT DISTINCT for_what FROM vehicle WHERE for_what != '' AND status = '0' ORDER BY for_what ASC");
while ($r = mysqli_fetch_assoc($forwhat_res)) $forwhat_options[] = $r['for_what'];
?>

<?php include('header.php'); ?>
<?php include('javascrpit.php'); ?>

<head>
  <meta name="description" content="Buy & sell vehicles in Sri Lanka. Post 3 free ads for cars, bikes, vans & more on Adwire.lk. Boost ads for faster sales.">
  <link rel="stylesheet" href="../css/filter.css?v=<?php echo time(); ?>">
  <title>Vehicle Listings | AdWire.lk</title>
</head>

<body>
<?php include('navbar.php'); ?>
<br>
<table class="adpagetable">
<?php include('subpageadbanner.php'); ?>

<tr class="addpagefunctions">
<td class="filtercetogy" colspan=3>
<center>

<!-- LARGE SCREEN FILTER -->
<form method="GET" action="" class="filter-large d-flex flex-column align-items-center justify-content-center mb-3 mx-auto">

 <div class="filtergroup1">
      <!-- Urgent -->


  <!-- District -->
  <div>
    <label>District:</label>
    <select name="district" class="form-select">
      <option value="">All Districts</option>
      <?php
      $districts = [
        "Colombo","Gampaha","Kalutara","Kandy","Matale","Nuwara Eliya","Galle","Matara","Hambantota",
        "Jaffna","Kilinochchi","Mannar","Vavuniya","Mullaitivu","Batticaloa","Ampara","Trincomalee",
        "Kurunegala","Puttalam","Anuradhapura","Polonnaruwa","Badulla","Monaragala","Ratnapura","Kegalle"
      ];
      foreach ($districts as $d) {
          $sel = (isset($_GET['district']) && $_GET['district'] == $d) ? 'selected' : '';
          echo "<option value='".($d)."' $sel>".($d)."</option>";
      }
      ?>
    </select>
  </div>

  <!-- Category (NEW) -->
  <div>
    <label>Ad Category:</label>
    <select name="forwhat" class="form-select">
      <option value="">All Types</option>
      <?php foreach ($forwhat_options as $c): ?>
        <option value="<?= htmlspecialchars($c, ENT_QUOTES) ?>" <?= (isset($_GET['forwhat']) && $_GET['forwhat'] == $c) ? 'selected' : '' ?>>
          <?= htmlspecialchars($c) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  
  <div>
    <label>Types:</label>
    <select name="category" class="form-select">
      <option value="">All Types</option>
      <?php foreach ($cats as $c): ?>
        <option value="<?= ($c) ?>" <?= (isset($_GET['category']) && $_GET['category'] == $c) ? 'selected' : '' ?>>
          <?= ($c) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <!-- vehicle_ad_brand -->
  <div>
    <label>Brand Name:</label>
    <select name="vehicle_ad_brand" class="form-select">
      <option value="">All Brands</option>
      <?php foreach ($vehicle_ad_brands as $b): ?>
        <option value="<?= ($b) ?>" <?= (isset($_GET['vehicle_ad_brand']) && $_GET['vehicle_ad_brand'] == $b) ? 'selected' : '' ?>>
          <?= ($b) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  
    <div class="urgentcheck">
        <label>Urgent Ads</label>
        <input type="checkbox" name="urgent_ad" value="1" class="urgentcheckbox"
        <?= isset($_GET['urgent_ad']) && $_GET['urgent_ad'] === '1' ? 'checked' : '' ?>>
    </div>
  
 </div>

  <!-- Min & Max Price -->
<div class="filtergroup2">
      <div>
    <label>Min Price:</label>
    <input type="number" name="min_price" class="form-control" placeholder="Min"
      value="<?= isset($_GET['min_price']) ? ($_GET['min_price']) : '' ?>">
  </div>

  <div>
    <label>Max Price:</label>
    <input type="number" name="max_price" class="form-control" placeholder="Max"
      value="<?= isset($_GET['max_price']) ? ($_GET['max_price']) : '' ?>">
  </div>

  <!-- Date Added -->
  <div>
    <label>Date Added:</label>
    <select name="date_aded" class="form-select">
      <option value="">Any Time</option>
      <option value="1" <?= (isset($_GET['date_aded']) && $_GET['date_aded'] == '1') ? 'selected' : '' ?>>Last 24 Hours</option>
      <option value="7" <?= (isset($_GET['date_aded']) && $_GET['date_aded'] == '7') ? 'selected' : '' ?>>Last 7 Days</option>
      <option value="30" <?= (isset($_GET['date_aded']) && $_GET['date_aded'] == '30') ? 'selected' : '' ?>>Last 30 Days</option>
    </select>
  </div>

  <!-- Sort -->
  <div>
    <label>Sort By:</label>
    <select name="sort" class="form-select">
      <option value="">Default View</option>
      <option value="price_asc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'price_asc') ? 'selected' : '' ?>>Price: Low to High</option>
      <option value="price_desc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'price_desc') ? 'selected' : '' ?>>Price: High to Low</option>
      <option value="date_desc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'date_desc') ? 'selected' : '' ?>>Newest First</option>
      <option value="date_asc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'date_asc') ? 'selected' : '' ?>>Oldest First</option>
    </select>
  </div>
   <!-- Buttons -->
  <div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn" id="idbtn">Apply</button>
    <?php if (!empty($_GET)): ?>
     
    <?php endif; ?>
  </div>
</div>
</form>

<!-- MOBILE FILTER (Dropdown) -->
<div class="filter-small d-lg-none">
  <div class="dropdown">
    <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" id="dropdownbutton">
      Filters
    </button>
    <div class="dropdown-menu p-3" style="min-width:300px;">
      <form method="GET" action="">
        <label>Urgent Ads</label>
        <input type="checkbox" name="urgent_ad" value="1" class="form-check-input mb-2"
          <?= isset($_GET['urgent_ad']) && $_GET['urgent_ad'] === '1' ? 'checked' : '' ?>><br>

        <label>District:</label>
        <select name="district" class="form-select mb-2">
          <option value="">All Districts</option>
          <?php foreach ($districts as $d) {
              $sel = (isset($_GET['district']) && $_GET['district'] == $d) ? 'selected' : '';
              echo "<option value='".($d)."' $sel>".($d)."</option>";
          } ?>
        </select>

    <label>Ad Category:</label>
      <select name="forwhat" class="form-select mb-2">
      <option value="">All Types</option>
      <?php foreach ($forwhat_options as $c): ?>
        <option value="<?= htmlspecialchars($c, ENT_QUOTES) ?>" <?= (isset($_GET['forwhat']) && $_GET['forwhat'] == $c) ? 'selected' : '' ?>>
          <?= htmlspecialchars($c) ?>
        </option>
      <?php endforeach; ?>
    </select>


        <label>Types:</label>
        <select name="category" class="form-select mb-2">
          <option value="">All Types</option>
          <?php foreach ($cats as $c): ?>
            <option value="<?= ($c) ?>" <?= (isset($_GET['category']) && $_GET['category'] == $c) ? 'selected' : '' ?>>
              <?= ($c) ?>
            </option>
          <?php endforeach; ?>
        </select>

        <label>Brand Name:</label>
        <select name="vehicle_ad_brand" class="form-select mb-2">
          <option value="">All Brands</option>
          <?php foreach ($vehicle_ad_brands as $b): ?>
            <option value="<?= ($b) ?>" <?= (isset($_GET['vehicle_ad_brand']) && $_GET['vehicle_ad_brand'] == $b) ? 'selected' : '' ?>>
              <?= ($b) ?>
            </option>
          <?php endforeach; ?>
        </select>

        <label>Min Price:</label>
        <input type="number" name="min_price" class="form-control mb-2" placeholder="Min"
          value="<?= isset($_GET['min_price']) ? ($_GET['min_price']) : '' ?>">

        <label>Max Price:</label>
        <input type="number" name="max_price" class="form-control mb-2" placeholder="Max"
          value="<?= isset($_GET['max_price']) ? ($_GET['max_price']) : '' ?>">

        <label>Date Added:</label>
        <select name="date_aded" class="form-select mb-2">
          <option value="">Any Time</option>
          <option value="1" <?= (isset($_GET['date_aded']) && $_GET['date_aded'] == '1') ? 'selected' : '' ?>>Last 24 Hours</option>
          <option value="7" <?= (isset($_GET['date_aded']) && $_GET['date_aded'] == '7') ? 'selected' : '' ?>>Last 7 Days</option>
          <option value="30" <?= (isset($_GET['date_aded']) && $_GET['date_aded'] == '30') ? 'selected' : '' ?>>Last 30 Days</option>
        </select>

        <label>Sort By:</label>
        <select name="sort" class="form-select mb-3">
          <option value="">Default View</option>
          <option value="price_asc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'price_asc') ? 'selected' : '' ?>>Price: Low to High</option>
          <option value="price_desc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'price_desc') ? 'selected' : '' ?>>Price: High to Low</option>
          <option value="date_desc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'date_desc') ? 'selected' : '' ?>>Newest First</option>
          <option value="date_asc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'date_asc') ? 'selected' : '' ?>>Oldest First</option>
        </select>

        <div class="d-flex gap-2">
          <button type="submit" class="btn" id="idbtn">Apply</button>
          <?php if (!empty($_GET)): ?>
           
          <?php endif; ?>
        </div>
      </form>
    </div>
  </div>
</div>

</center>
</td>
</tr>


        <tr>
          <td class="headerh1" colspan="3"><h1>Vehicle Listings</h1> </td>
       </tr>
     
      <tr>
        <td colspan="5">
          <center>

<div class="gallery">

              <?php
              $result = mysqli_query($conn, $query);
              if($result) {
                  if(mysqli_num_rows($result) > 0) {
                      foreach($result as $row) {
                          // Determine which promotions are active
                          $hasTopAd = !empty($row['is_top']);
                          $hasFeaturedAd = !empty($row['is_featured']);
                          $hasUrgentAd = !empty($row['is_urgent']);
              ?>
      
              <div class="card">
              <?php
              
                 $thumbnailPath = 'assets/images/no-img.jpg';
                 
                 $rawPath = '';
                 if (!empty($row['vehicle_ad_thumnail_image'])) {
                     $rawPath = $row['vehicle_ad_thumnail_image'];
                 } elseif (!empty($row['vehicle_ad_images'])) {
                     $rawPath = $row['vehicle_ad_images'];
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
                 
                     if (stripos($rawPath, 'http://') === 0 || stripos($rawPath, 'https://') === 0) {
                         $thumbnailPath = $rawPath;
                     }
                     elseif (stripos($rawPath, 'admin/') === 0 || stripos($rawPath, 'assets/') === 0) {
                         $thumbnailPath = $rawPath;
                     } else {
                         $thumbnailPath = 'assets/uploads/' . ltrim($rawPath, '/');
                     }
                 }
              ?>

                  <img src="<?= ($thumbnailPath); ?>" style="width:100%" class="cardimage">
                  
                  <div class="card-content">
                    
                      <h5 maxlength="30">
                          <?= mb_strlen($row['name'], 'UTF-8') > 30 ? mb_substr($row['name'], 0, 30, 'UTF-8') . '...'  : $row['name']; ?>
                      </h5>

                      <div class="promo-icons">
                          <?php
                          if ($hasTopAd) {
                              echo '<span class="badge bg-primary" title="Top Ad" id="Top"><i class="fas fa-arrow-up"></i> Top</span> ';
                          }
                          if ($hasFeaturedAd) {
                              echo '<span class="badge bg-warning text-dark" id="Featured" title="Featured Ad"><i class="fas fa-star"></i> Featured</span> ';
                          }
                          if ($hasUrgentAd) {
                              echo '<span class="badge bg-danger" id="Urgent" title="Urgent Ad"><i class="fas fa-bolt"></i> Urgent</span> ';
                          }
                          ?>
                      </div>
                      
                      <p>Lkr <?= ($row['price']); ?></p>
                      <p>
                        <?php
                            // Calculate time difference and display relative time
                            $postedTime = strtotime($row['date_insert']);
                            $currentTime = time();
                            $timeDiff = $currentTime - $postedTime;
                        
                            if ($timeDiff < 3600) {
                                // Less than 1 hour
                                $minutesAgo = floor($timeDiff / 60);
                                $timeDisplay = $minutesAgo . ' minute' . ($minutesAgo > 1 ? 's' : '') . ' ago';
                            } elseif ($timeDiff < 86400) {
                                // Less than 24 hours
                                $hoursAgo = floor($timeDiff / 3600);
                                $timeDisplay = $hoursAgo . ' hour' . ($hoursAgo > 1 ? 's' : '') . ' ago';
                            } elseif ($timeDiff < 2592000) {
                                // Less than 30 days
                                $daysAgo = floor($timeDiff / 86400);
                                $timeDisplay = $daysAgo . ' day' . ($daysAgo > 1 ? 's' : '') . ' ago';
                            } else {
                                // 30 days or more
                                $monthsAgo = floor($timeDiff / 2592000);
                                $timeDisplay = $monthsAgo . ' month' . ($monthsAgo > 1 ? 's' : '') . ' ago';
                            }
                        ?>
                        <p><?= $timeDisplay; ?></p></p>
                      <p maxlength="30"><?= ($row['vehicle_ad_nearest_town']); ?>, <?= ($row['district']); ?></p>
                      
            <?php
                        $each_id = intval($row['vehicle_ad_id']);
                        
                        // Get data from allads
                        $sqlA = "SELECT category, category_code, slug 
                                 FROM allads 
                                 WHERE each_category_id = $each_id 
                                 AND category_code = 'vehicle' 
                                 LIMIT 1";
                        
                        $resA = mysqli_query($conn, $sqlA);
                        
                        $cat_code = 'vehicle';
                        $category = 'vehicle';
                        $slug = '';
                        
                        if ($resA && mysqli_num_rows($resA) > 0) {
                            $a = mysqli_fetch_assoc($resA);
                        
                            if (!empty($a['category_code'])) $cat_code = strtolower($a['category_code']);
                            if (!empty($a['category'])) $category = strtolower($a['category']);
                            if (!empty($a['slug'])) $slug = $a['slug'];
                        }
                        
                        // ✅ NEW: Decide URL
                        if (!empty($slug)) {
                            // New SEO URL
                            $viewUrl = "view_ad.php?slug=" . urlencode($slug);
                        } else {
                            // Old system fallback
                            $viewUrl = 'view_ad.php?' . rawurlencode($cat_code) . '_ad_id=' . rawurlencode($each_id)
                                     . '&category=' . rawurlencode($category)
                                     . '&category_code=' . rawurlencode($cat_code);
                        }
                        ?>
                        
                        <a href="<?= $viewUrl ?>" class="link">
                            <button>Read more</button>
                        </a>
                  
                  </div>
              </div>
            <?php
            }
        } else {
            echo "<h5>No Ads Found.</h5>";
        }
    } else {
        echo "<h5>Something Went Wrong!</h5>";
    }
    ?>
</div>
          </center>
        </td>
      </tr>
           <br><br>  
<?php
include('pagination.php');
?>

    <table>
    <?php include('footer.php'); ?>
    </table>

</table>
</body>
</html>
    
<script src="../js/filter.js"></script>