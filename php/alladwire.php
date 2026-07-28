<?php
include 'config/dbcon.php';

$today = date('Y-m-d H:i:s');

// Filters
$min_price = isset($_GET['min_price']) && $_GET['min_price'] !== '' ? (float)$_GET['min_price'] : null;
$max_price = isset($_GET['max_price']) && $_GET['max_price'] !== '' ? (float)$_GET['max_price'] : null;
$date_insert = isset($_GET['date_aded']) && $_GET['date_aded'] !== '' ? (int)$_GET['date_aded'] : null;
$sort = isset($_GET['sort']) && $_GET['sort'] !== '' ? $_GET['sort'] : 'date_desc';
$category = isset($_GET['category']) && $_GET['category'] !== '' ? $_GET['category'] : null; // Optional filter by category

// Pagination setup
$results_per_page = 32;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($current_page < 1) $current_page = 1;

// Base query from allads
$query = "SELECT a.*, 
       (SELECT 1 FROM top_ad t WHERE t.each_category_id = a.each_category_id AND t.category = a.category_code AND t.top_ad_end_date >= NOW() LIMIT 1) AS is_top,
       (SELECT 1 FROM featured_ad f WHERE f.each_category_id = a.each_category_id AND f.category = a.category_code AND f.featured_ad_end_date >= NOW() LIMIT 1) AS is_featured,
       (SELECT 1 FROM urgent_ad u WHERE u.each_category_id = a.each_category_id AND u.category = a.category_code AND u.urgent_ad_end_date >= NOW() LIMIT 1) AS is_urgent
FROM allads a
WHERE a.status = '0'";


// Filters
if ($category !== null) {
    $category_safe = mysqli_real_escape_string($conn, $category);
    $query .= " AND a.category_code = '$category_safe'";
}
if ($min_price !== null) {
    $query .= " AND a.price >= $min_price";
}
if ($max_price !== null) {
    $query .= " AND a.price <= $max_price";
}
if ($date_insert !== null) {
    $date_limit = date('Y-m-d H:i:s', strtotime("-$date_insert days"));
    $query .= " AND a.date_insert >= '$date_limit'";
}

// Sorting
switch ($sort) {
    case 'price_asc':
        $query .= " ORDER BY is_top DESC, is_featured DESC, is_urgent DESC, a.price ASC";
        break;
    case 'price_desc':
        $query .= " ORDER BY is_top DESC, is_featured DESC, is_urgent DESC, a.price DESC";
        break;
    case 'date_asc':
        $query .= " ORDER BY is_top DESC, is_featured DESC, is_urgent DESC, a.date_insert ASC";
        break;
    default:
        $query .= " ORDER BY is_top DESC, is_featured DESC, is_urgent DESC, a.date_insert DESC";
        break;
}

// Count query
$count_query = "SELECT COUNT(*) AS total FROM allads a WHERE a.status='0'";
if ($category !== null) $count_query .= " AND a.category_code = '$category_safe'";
if ($min_price !== null) $count_query .= " AND a.price >= $min_price";
if ($max_price !== null) $count_query .= " AND a.price <= $max_price";
if ($date_insert !== null) $count_query .= " AND a.date_insert >= '$date_limit'";

$total_result = mysqli_query($conn, $count_query);
$total_row = mysqli_fetch_assoc($total_result);
$total_records = $total_row['total'];
$total_pages = ceil($total_records / $results_per_page);

if ($current_page > $total_pages && $total_pages > 0) {
    $current_page = $total_pages;
}

$offset = ($current_page - 1) * $results_per_page;
$query .= " LIMIT $offset, $results_per_page";

// Execute final query
$result = mysqli_query($conn, $query);
?>


<?php
include('header.php');
?>
<?php 
include('javascrpit.php');
 ?>
 
<head>
  <link rel="stylesheet" href="../css/addpagesample.css?v=<?php echo time(); ?>">
  <meta name="description" content="Buy & sell accessories in Sri Lanka. Post 3 free ads for fashion, mobile & vehicle accessories on Adwire.lk.">
  <title>ALL ADS | AdWire.lk</title>
</head>
<body>
  
<?php
include('navbar.php');
?>
      <br>
      <table class="adpagetable">

<?php
include('subpageadbanner.php');
?>


<tr class="addpagefunctions">
  <td class="filtercetogy" colspan=3>
 <center>
 <form method="GET" action="" class="filter-large d-none d-lg-flex mb-3 mx-auto justify-content-center">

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

    <div>
      <label>Date Added:</label>
      <select name="date_aded" class="form-select">
        <option value="">Any Time</option>
        <option value="1" <?= (isset($_GET['date_aded']) && $_GET['date_aded'] == '1') ? 'selected' : '' ?>>Last 24 Hours</option>
        <option value="7" <?= (isset($_GET['date_aded']) && $_GET['date_aded'] == '7') ? 'selected' : '' ?>>Last 7 Days</option>
        <option value="30" <?= (isset($_GET['date_aded']) && $_GET['date_aded'] == '30') ? 'selected' : '' ?>>Last 30 Days</option>
      </select>
    </div>

    <div>
      <label>Sort By:</label>
      <select name="sort" class="form-select">
        <option value="">Default View</option>
        <option value="price_asc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'price_asc') ? 'selected' : '' ?>>Price: High to Low</option>
        <option value="price_desc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'price_desc') ? 'selected' : '' ?>>Price: Low to High</option>
        <option value="date_desc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'date_desc') ? 'selected' : '' ?>>Newest First</option>
        <option value="date_asc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'date_asc') ? 'selected' : '' ?>>Oldest First</option>
      </select>
    </div>

    <div class="d-flex gap-2 mt-4">
      <button type="submit" class="btn" id="idbtn">Apply</button>
      <?php if(isset($_GET['min_price']) || isset($_GET['max_price']) || isset($_GET['date_aded']) || isset($_GET['sort'])): ?>
       
      <?php endif; ?>
    </div>
  </form>

  <!-- Small screen dropdown layout -->
  <div class="filter-small d-lg-none">
    <div class="dropdown">
      <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" id="dropdownbutton">
        Filters
      </button>
      <div class="dropdown-menu">
        <form method="GET" action="" class="p-2">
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
            <option value="price_asc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'price_asc') ? 'selected' : '' ?>>Price: High to Low</option>
            <option value="price_desc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'price_desc') ? 'selected' : '' ?>>Price: Low to High</option>
            <option value="date_desc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'date_desc') ? 'selected' : '' ?>>Newest First</option>
            <option value="date_asc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'date_asc') ? 'selected' : '' ?>>Oldest First</option>
          </select>

          <div class="d-flex gap-2">
            <button type="submit" class="btn" id="idbtn">Apply</button>
            <?php if(isset($_GET['min_price']) || isset($_GET['max_price']) || isset($_GET['date_aded']) || isset($_GET['sort'])): ?>
             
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
          <td class="headerh1" colspan="3"><h1>ALL ADS</h1> </td>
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
                $hasTopAd = !empty($row['is_top']);
                $hasFeaturedAd = !empty($row['is_featured']);
                $hasUrgentAd = !empty($row['is_urgent']);
    ?>
              <div class="card">
                  <?php if($row['thumbnailimage'] != '') : ?>
                      <img src="php/<?= $row['thumbnailimage']; ?>" style="width:100%" class="cardimage">
                  <?php else: ?>
                      <img src="assets/images/no-img.jpg">
                  <?php endif; ?>
                  
                  <div class="card-content">
                      <h5><?= $row['name']; ?></h5>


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
                      
                      <p>Lkr <?= htmlspecialchars($row['price']); ?></p>
                      <p><?= date('Y-m-d', strtotime($row['date_insert'])); ?></p>
                      <button>
                         <a href="view_ad.php?<?= $row['category_code'] ?>_ad_id=<?= $row['each_category_id'] ?>&category=<?= $row['category_code'] ?>" class="link">Read more</a>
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