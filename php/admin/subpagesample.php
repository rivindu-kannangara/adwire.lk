<?php 
$pageTitle = "services";
include('includes/header.php');
 ?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../../css/index.css">
    <link rel="stylesheet" href="../../css/subpage.css">
    <!--tempory add this css-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="../../css/navbar.css">
    <link rel="stylesheet" href="../../css/imagecard.css">
    <link rel="stylesheet" href="../../css/custormer_review.css">
    <link rel="stylesheet" href="../../css/swiper-bundle.min.css">
    <link rel="stylesheet" href="../../css/custormer.css">
    <link rel="stylesheet" href="../../css/footer.css">
    <link rel="stylesheet" href="../../css/googlemap.css">
    <link rel="stylesheet" href="../../css/scrollbar.css">
    <!--darkmode css link-->
    <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet">

    <title>Document</title>
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary" style="position: fixed; z-index: 1; width: 100%; color: #1b1b1b;">
        <div class="container-fluid">
          <a class="navbar-brand" href="#"><img src="../../images/slider1.jpg" style="width:50px;" cl alt=""></a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
              <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="#">Home</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#">Link</a>
              </li>
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                  Dropdown
                </a>
                <ul class="dropdown-menu">
                  <li><a class="dropdown-item" href="#">Action</a></li>
                  <li><a class="dropdown-item" href="#">Another action</a></li>
                  <li><hr class="dropdown-divider"></li>
                  <li><a class="dropdown-item" href="#">Something else here</a></li>
                </ul>
              </li>
              
            </ul>
            <input type="checkbox" id="toggle">
      <!--darkmode codes-->
            <label class="toggle" for="toggle">
                <i class="bx bxs-sun"></i>
                <i class="bx bx-moon"></i>
                <span class="ball"></span>
            </label>

            <form class="d-flex" role="search">
              <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
              <button class="btn btn-outline-success" type="submit">Search</button>
            </form>
          </div>
        </div>
      </nav>
      <br><br><br>
      <table>
        <tr>
            
            <td colspan="2">Lorem ipsum dolor sit amet consectetus explicabo  quisquam alias?</td>
            <td class="detail">
                <i class="fab fa-facebook-square"></i>
                <i class="fab fa-whatsapp"></i>
                <i class="fab fa-instagram"></i>  | <i class="fas fa-mobile-alt"></i> 0777262149

                <i class="fas fa-user"></i>login/register
            </td>  
        </tr>
        <tr>
            <td class="subpagebanner" colspan="3"><img src="../../images/slider3.jpg" alt=""> </td>
        </tr>
        <tr>
            <td colspan="3">
                <div class="textbox">
                    <h1>AUTO SPOT</h1>
                  </div>
                
            </td>
        </tr>
        <tr><th colspan="4" class="subtopicparts">PARTS</th></tr>

       
        <table class="descriptonlist">
          

  
<div class="py-5 bg-light">
    <div class="container">
        <div class="row">

        <?php

$serviceQuery = "SELECT * FROM spareparts WHERE status='0'";
$result = mysqli_query($conn, $serviceQuery);

if($result){
    if(mysqli_num_rows($result) > 0){
        foreach($result as $row){
            ?>


<div class="col-md-3 mb-3">
                <div class="card shadow-sm">
                    
                <?php if($row['image'] != '') :?>
                    <img src="<?= $row['image']; ?>" class="w-100 rounded" alt="img" style="min-height:200px; max-height:100px;">
        <?php else: ?>
                    <img src="assets/images/no-img.jpg" class="w-100 round" alt="img" style="min-height:200px; max-height:200px;">
                    <?php endif; ?>

                    <div class="card-body">
                         <h5><?= $row['name']; ?></h5>
                         <p>
                         <?= $row['small_description']; ?>
                         </p>
                         <div>
                            <a href="servicedisplay.php?slug=<?= $row['slug']; ?>" class="text-primary">read more</a>
                         </div>
                    </div>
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
    </div>
</div>

           </table>
           <tr>
            <td colspan="3">
              <footer>
                <div class="table-responsive">
                  <table>
                     
                      <tbody>
                          
                          <tr>
                              <td class="logo"><img src="logo (1).jpg" alt=""></td>
                          
                              <td>Data 2</td>
                              <td>OUR STORE</td>
                              <td>OUR PRODUCTS</td>
                             
                          </tr>
  
                          <tr class="">
                            
                            <td colspan="2" rowspan="3">
                              <div class="mapouter">
    
    
                              <div class="gmap_canvas">
                                <iframe width="100%" height="1000" id="gmap_canvas" src="https://maps.google.com/maps?q=Sandwani Academy of Music&t=&z=15&ie=UTF8&iwloc=&output=embed" frameborder="0" scrolling="no" marginheight="0" marginwidth="0">
                            
                                </iframe>
                                <a href="https://www.whatismyip-address.com"></a>
                                <br>
                              <a href="https://www.embedgooglemap.net">google embed</a>
                                      </div>
                             </td>
                            <br><br><br>
                            <td>
                              <ul>
                                <li>were</li>
                                <li>were</li>
                                <li>were</li>
                                <li>were</li>
                                <li>were</li>
  
                                <li>were</li>
                                <li>were</li>
                                <li>were</li>
                              </ul>
                            </td>
                            <td>
                              <ul>
                                <li>were</li>
                                <li>were</li>
                                <li>were</li>
                                <li>were</li>
                                <li>were</li>
  
                                <li>were</li>
                                <li>were</li>
                                <li>were</li>
                              </ul>
                            </td>
                            
                          
                           
                        </tr>
                         
                        
                          <!-- More rows as needed -->
                      </tbody>
                  </table>
              </div>
              </footer>
            </td>
          </tr>
           </table>
</body>
<script src="darkmode.js"></script>
</html>