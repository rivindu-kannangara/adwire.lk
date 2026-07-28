<?php
include 'config/dbcon.php';

// Current date for promo validation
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
WHERE o.status = '0'";

// Apply filters
if ($vehicle_ad_brand !== null) {
    $vehicle_ad_brand_safe = mysqli_real_escape_string($conn, $vehicle_ad_brand);
    $query .= " AND o.vehicle_ad_brand = '$vehicle_ad_brand_safe'";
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
?>

<?php include('header.php'); ?>
<?php include('javascrpit.php'); ?>

<head>
  <meta name="description" content="Buy & sell vehicles in Sri Lanka. Post 3 free ads for cars, bikes, vans & more on Adwire.lk. Boost ads for faster sales.">
  <link rel="stylesheet" href="../css/filter.css?v=<?php echo time(); ?>">
  <title>Vehicle Category | AdWire.lk</title>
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
<form method="GET" action="" class="filter-large d-none d-lg-flex mb-3 mx-auto justify-content-center flex-wrap gap-3">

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
          echo "<option value='".htmlspecialchars($d)."' $sel>".htmlspecialchars($d)."</option>";
      }
      ?>
    </select>
  </div>

  <!-- Category (NEW) -->
  <div>
    <label>Category:</label>
    <select name="category" class="form-select">
      <option value="">All Categories</option>
      <?php foreach ($cats as $c): ?>
        <option value="<?= htmlspecialchars($c) ?>" <?= (isset($_GET['category']) && $_GET['category'] == $c) ? 'selected' : '' ?>>
          <?= htmlspecialchars($c) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <!-- vehicle_ad_brand -->
  <div>
    <label>vehicle ad brand:</label>
    <select name="vehicle_ad_brand" class="form-select">
      <option value="">All vehicle ad brands</option>
      <?php foreach ($vehicle_ad_brands as $b): ?>
        <option value="<?= htmlspecialchars($b) ?>" <?= (isset($_GET['vehicle_ad_brand']) && $_GET['vehicle_ad_brand'] == $b) ? 'selected' : '' ?>>
          <?= htmlspecialchars($b) ?>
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
      value="<?= isset($_GET['min_price']) ? htmlspecialchars($_GET['min_price']) : '' ?>">
  </div>

  <div>
    <label>Max Price:</label>
    <input type="number" name="max_price" class="form-control" placeholder="Max"
      value="<?= isset($_GET['max_price']) ? htmlspecialchars($_GET['max_price']) : '' ?>">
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
</div>

  <!-- Buttons -->
  <div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn" id="idbtn">Apply</button>
    <?php if (!empty($_GET)): ?>
     
    <?php endif; ?>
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
              echo "<option value='".htmlspecialchars($d)."' $sel>".htmlspecialchars($d)."</option>";
          } ?>
        </select>

        <label>Category:</label>
        <select name="category" class="form-select mb-2">
          <option value="">All Categories</option>
          <?php foreach ($cats as $c): ?>
            <option value="<?= htmlspecialchars($c) ?>" <?= (isset($_GET['category']) && $_GET['category'] == $c) ? 'selected' : '' ?>>
              <?= htmlspecialchars($c) ?>
            </option>
          <?php endforeach; ?>
        </select>

        <label>vehicle_ad_brand:</label>
        <select name="vehicle_ad_brand" class="form-select mb-2">
          <option value="">All vehicle_ad_brands</option>
          <?php foreach ($vehicle_ad_brands as $b): ?>
            <option value="<?= htmlspecialchars($b) ?>" <?= (isset($_GET['vehicle_ad_brand']) && $_GET['vehicle_ad_brand'] == $b) ? 'selected' : '' ?>>
              <?= htmlspecialchars($b) ?>
            </option>
          <?php endforeach; ?>
        </select>

        <label>Min Price:</label>
        <input type="number" name="min_price" class="form-control mb-2" placeholder="Min"
          value="<?= isset($_GET['min_price']) ? htmlspecialchars($_GET['min_price']) : '' ?>">

        <label>Max Price:</label>
        <input type="number" name="max_price" class="form-control mb-2" placeholder="Max"
          value="<?= isset($_GET['max_price']) ? htmlspecialchars($_GET['max_price']) : '' ?>">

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
                  <?php if($row['vehicle_ad_thumnail_image'] != '') : ?>
                      <img src="php/<?= $row['vehicle_ad_thumnail_image']; ?>" style="width:100%" class="cardimage">
                  <?php else: ?>
                      <img src="assets/images/no-img.jpg">
                  <?php endif; ?>
                  
                  <div class="card-content">
                      <h5><?= $row['advertisement_name']; ?></h5>

                      <div class="promo-icons">
                          <?php
                          // Show badges only for active promotions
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
                      
                      <p>Lkr <?= htmlspecialchars($row['price']); ?></p>
                      <p><?= date('Y-m-d', strtotime($row['date_insert'])); ?></p>
                      <p maxlength="30"><?= htmlspecialchars($row['vehicle_ad_nearest_town']); ?>, <?= htmlspecialchars($row['district']); ?></p>
                      <button>
                         <a href="view_ad.php?vehicle_ad_id=<?= $row['vehicle_ad_id'] ?>&category=vehicle" class="link">Read more</a>
                      </button>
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