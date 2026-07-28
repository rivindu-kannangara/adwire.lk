 <?php
include 'headerss.php';
?>
  <link href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,800" rel="stylesheet" />
  <!-- Nucleo Icons -->
  <link href="https://demos.creative-tim.com/soft-ui-dashboard/assets/css/nucleo-icons.css" rel="stylesheet" />
  <link href="https://demos.creative-tim.com/soft-ui-dashboard/assets/css/nucleo-svg.css" rel="stylesheet" />
  <!-- Font Awesome Icons -->
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <!-- CSS Files -->
  <link id="pagestyle" href="assets/css/soft-ui-dashboard.css?v=1.1.0" rel="stylesheet" />
<h1>Search Page</h1>
<div class="article-container">
<div class="card shadow-sm">
<?php
if (isset($_POST['submit-search'])) {
    $search = mysqli_real_escape_string($conn, $_POST['search']);

    $sql = "SELECT * FROM allads WHERE protype LIKE '%$search%' 
            OR name LIKE '%$search%' 
            OR brand LIKE '%$search%' 
            OR category LIKE '%$search%'";

    $result = mysqli_query($conn, $sql);
    $queryResult = mysqli_num_rows($result);

    echo "There are " . $queryResult . " results!";

    if ($queryResult > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            // Default image if 'proimg' is empty
            $imagePath = !empty($row['proimg']) ? htmlspecialchars($row['proimg']) : "images/default.jpg";

            echo "
            
            <a href='<?= strtolower($item['category']) ?>.php?each_category_id=" . $row['each_category_id'] . "'>
                <div class='article-box'>
                    <h3>" . htmlspecialchars($row['proname']) . "</h3>
                   
                    <p>Availability: " . htmlspecialchars($row['proability']) . "</p>
                </div>
            </a>";
        }
    } else {
        echo "There are no results matching your search!";
    }
}
?>
</div>
</div>