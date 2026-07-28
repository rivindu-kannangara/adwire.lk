<?php 
include('javascrpit.php');
include('header.php');
 ?>

<link rel="stylesheet" href="../css/productpage.css">
<link rel="stylesheet" href="./css/card-container.css">
    <title>product brand</title>
</head>
<body>
    
<?php 

include('navbar.php');
 ?>

      <table class="productpage">
        <tr><td class="brandname"><h1>SUZUKI</h1></td></tr>
        <tr><td class="product"><p>FILTER</p></td></tr>
<tr class="itemlist" style="top:-7rem;  position: relative;">
  <td>
    <center>
      <div class="gallery">
        <?php

$serviceQuery = "SELECT * FROM allproduct WHERE name='filter' and status='0'";
$result = mysqli_query($conn, $serviceQuery);

if($result){
    if(mysqli_num_rows($result) > 0){
        foreach($result as $row){
            ?>
        <div class="card">
          <?php if($row['image'] != '') :?>
          <img src="../php<?= $row['image']; ?>" style="width:100%" class="cardimage">
<?php else: ?>
          <img src="assets/images/no-img.jpg"   >
          <?php endif; ?>
            <div class="card-content">
                <h3><?= $row['name']; ?></h3>
                <p> <?= $row['small_description']; ?></p>
                <button>  <a href="product.php?slug=<?= $row['slug']; ?>"  class="link">read more</a></button>
            </div>
        </div>
        <?php
        }
    }else{
        echo "<h5>No Record Found</h5>";
    }
}else{
    echo "<h5>Something Went Wrong!</h5>";
}

?> 
        
    </div>
    </center>
</td>
</tr>


        
        <tr>
            <td colspan="3">
  <br><br><br><br><br>
              <footer>
                <div class="table-responsive">
                  <table>
                     
                      <tbody>
                      <?php 
include('footer.php');
 ?>
 </table>
 <script src="./js/darkmode.js"></script>