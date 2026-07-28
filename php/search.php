<?php 
include('header.php');
include('navbar.php');

// Handle POST request and redirect to GET
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['search'])) {
    $search = mysqli_real_escape_string($conn, $_POST['search']);
    header('Location: ' . $_SERVER['PHP_SELF'] . '?search=' . urlencode($search));
    exit();
}

// Now handle GET request
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
?>

<head>
  <link rel="stylesheet" href="../css/addpagesample.css?v=<?php echo time(); ?>">
  <link rel="stylesheet" href="../css/searchpage.css?v=<?php echo time(); ?>">
  <title>Search Results | Adwire.lk</title>
  <script>
    if (window.history.replaceState) {
      window.history.replaceState(null, null, window.location.href);
    }
  </script>
</head>

<div class="searchpage" style="top:5rem; position:relative; text-align: center;">
    
<h1 class="headerh1">Search Results</h1> 

<center>
<?php

if (!empty($search)) {
    
    $categorySql = "SELECT DISTINCT category_code FROM allads WHERE category_code IS NOT NULL AND category_code != ''";
    $categoryResult = mysqli_query($conn, $categorySql);
    
    $allResults = array();
    
    if ($categoryResult && mysqli_num_rows($categoryResult) > 0) {
        while ($catRow = mysqli_fetch_assoc($categoryResult)) {
            $categoryCode = $catRow['category_code'];
            $tableName = $categoryCode;
            
            $tableCheck = mysqli_query($conn, "SHOW TABLES LIKE '$tableName'");
            if ($tableCheck && mysqli_num_rows($tableCheck) > 0) {
                $columnsQuery = mysqli_query($conn, "SHOW COLUMNS FROM `$tableName`");
                $searchableColumns = array();
                
                while ($colRow = mysqli_fetch_assoc($columnsQuery)) {
                    $colName = $colRow['Field'];
                    $colType = strtolower($colRow['Type']);
                    
                    if (stripos($colType, 'varchar') !== false || 
                        stripos($colType, 'text') !== false ||
                        stripos($colType, 'char') !== false ||
                        stripos($colType, 'enum') !== false ||
                        stripos($colType, 'set') !== false) {
                        $searchableColumns[] = "`$colName` LIKE '%$search%'";
                    }
                }
                
                if (!empty($searchableColumns)) {
                    $searchCondition = implode(' OR ', $searchableColumns);
                    $sql = "SELECT *, '$categoryCode' as category_code_search FROM `$tableName` WHERE $searchCondition";
                    $result = mysqli_query($conn, $sql);
                    
                    if ($result && mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $allResults[] = $row;
                        }
                    }
                }
            }
        }
    }
    
    $queryResult = count($allResults);
    
    echo "<p class='result-count'>There are $queryResult results for \"" . htmlspecialchars($search) . "\"!</p>";
    
    echo "<div class='gallery'>";
    if ($queryResult > 0) {
        foreach ($allResults as $row) {

            // ── 1. CATEGORY & ID ──────────────────────────────────────────
            $categoryCode = $row['category_code_search'];
            $each_id      = intval($row["{$categoryCode}_ad_id"]);

            // ── 2. FETCH allads ROW (slug + category) ─────────────────────
            $cat_code = strtolower($categoryCode);
            $cat_name = strtolower($categoryCode);
            $slug     = '';

            $sqlA = "SELECT category, category_code, slug 
                     FROM allads 
                     WHERE each_category_id = $each_id 
                     AND category_code = '$categoryCode' 
                     LIMIT 1";
            $resA = mysqli_query($conn, $sqlA);

            if ($resA && mysqli_num_rows($resA) > 0) {
                $a = mysqli_fetch_assoc($resA);
                if (!empty($a['category_code'])) $cat_code = strtolower($a['category_code']);
                if (!empty($a['category']))      $cat_name = strtolower($a['category']);
                if (!empty($a['slug']))           $slug     = $a['slug'];
            }

            // ── 3. BUILD URL ──────────────────────────────────────────────
            if (!empty($slug)) {
                // SEO slug URL
                $adUrl = 'view_ad.php?slug=' . urlencode($slug);
            } else {
                // Old system fallback
                $adUrl = 'view_ad.php?'
                       . $cat_code . '_ad_id=' . urlencode($each_id)
                       . '&category='       . urlencode($cat_code)
                       . '&category_code='  . urlencode($cat_code);
            }

            // ── 4. DISPLAY FIELDS ─────────────────────────────────────────

            // Category label
            $category = isset($row['category']) ? $row['category'] :
                       (isset($row['category_name']) ? $row['category_name'] :
                        ucfirst(str_replace('_', ' ', $categoryCode)));

            // Thumbnail
            $thumbnailPath   = 'assets/images/no-img.jpg';
            $rawPath         = '';
            $thumbnailColumn = $categoryCode . '_ad_thumnail_image';
            $imagesColumn    = $categoryCode . '_ad_images';

            if (!empty($row[$thumbnailColumn])) {
                $rawPath = $row[$thumbnailColumn];
            } elseif (!empty($row[$imagesColumn])) {
                $rawPath = $row[$imagesColumn];
            } else {
                foreach (['thumbnailimage','thumbnail','image','image1','main_image','photo','picture','images'] as $imgCol) {
                    if (!empty($row[$imgCol])) { $rawPath = $row[$imgCol]; break; }
                }
            }

            if ($rawPath !== '') {
                $decoded = json_decode($rawPath, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded) && !empty($decoded[0])) {
                    $rawPath = trim($decoded[0]);
                } else {
                    $parts = explode(',', $rawPath);
                    if (!empty($parts[0])) $rawPath = trim($parts[0]);
                }

                while (strpos($rawPath, '../') === 0) $rawPath = substr($rawPath, 3);
                $rawPath = preg_replace('#^\./+#', '', $rawPath);

                if (stripos($rawPath, 'http://') === 0 || stripos($rawPath, 'https://') === 0) {
                    $thumbnailPath = $rawPath;
                } elseif (stripos($rawPath, 'admin/') === 0 || stripos($rawPath, 'assets/') === 0) {
                    $thumbnailPath = $rawPath;
                } else {
                    $thumbnailPath = 'assets/uploads/' . ltrim($rawPath, '/');
                }
            }

            // Brand
            $brand = '';
            foreach (['brand','manufacturer','make','company','brand_name'] as $brandCol) {
                if (!empty($row[$brandCol])) {
                    $brand = trim($row[$brandCol]);
                    if (mb_strlen($brand) > 30) $brand = mb_substr($brand, 0, 27) . '...';
                    break;
                }
            }

            // Name / title
            $name = '';
            foreach (['name','title','ad_title','item_name','product_name','heading','item_title'] as $nameCol) {
                if (!empty($row[$nameCol])) {
                    $name = trim($row[$nameCol]);
                    if (mb_strlen($name) > 30) $name = mb_substr($name, 0, 27) . '...';
                    break;
                }
            }
            if (empty($name)) $name = 'Ad';

            // Price
            $price_raw = '';
            foreach (['price','asking_price','sale_price','cost','amount'] as $priceCol) {
                if (isset($row[$priceCol]) && $row[$priceCol] !== '' && $row[$priceCol] !== null) {
                    $price_raw = (string)$row[$priceCol];
                    break;
                }
            }
            $price = ($price_raw === '') ? 'price not inserted' : (mb_strlen(trim($price_raw)) > 30 ? mb_substr(trim($price_raw), 0, 27) . '...' : trim($price_raw));

            // Town
            $town = '';
            foreach (['vehicle_ad_nearest_town','town','city','location','nearest_town','area'] as $townCol) {
                if (!empty($row[$townCol])) { $town = $row[$townCol]; break; }
            }

            // District
            $district = '';
            foreach (['district','province','state','region'] as $distCol) {
                if (!empty($row[$distCol])) { $district = $row[$distCol]; break; }
            }

            // ── 5. OUTPUT CARD ────────────────────────────────────────────
            echo '<div class="card">';
            echo '  <img src="' . htmlspecialchars($thumbnailPath) . '" style="width:100%" class="cardimage" alt="' . htmlspecialchars($name) . '">';
            echo '  <div class="card-content">';
            echo '      <h4>' . htmlspecialchars($name) . ' (' . htmlspecialchars($category) . ')</h4>';
            if (!empty($brand)) {
                echo '      <h6>' . htmlspecialchars($brand) . '</h6>';
            }
            echo '      <div class="promo-icons"></div>';

            if ($price === 'price not inserted') {
                echo '      <p>' . htmlspecialchars($price) . '</p>';
            } else {
                echo '      <p>LKR ' . htmlspecialchars($price) . '</p>';
            }

            if (!empty($town) || !empty($district)) {
                echo '      <p>' . htmlspecialchars($town) . ($town && $district ? ', ' : '') . htmlspecialchars($district) . '</p>';
            }

            echo '      <a href="' . htmlspecialchars($adUrl) . '" class="link"><button>Read more</button></a>';
            echo '  </div>';
            echo '</div>';
        }
    } else {
        echo "<h5 class='nodata'>No results match your search!</h5>";
    }
    echo "</div>";

} else {
    echo "<h5 class='nodata'>Please enter a search term</h5>";
}
?>
</center>
</div>

<script>
window.addEventListener('pageshow', function(event) {
    if (event.persisted) {
        window.location.reload();
    }
});

var form = document.querySelector('form[action*="search"]');
if (form) {
    form.addEventListener('submit', function() {
        var submitBtn = this.querySelector('button[type="submit"], input[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = true;
        }
    });
}
</script>

<table>
<?php include('footer.php'); ?>
</table>