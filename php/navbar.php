<?php
  include 'config/dbcon.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Set language from URL
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
$lang = $_SESSION['lang'] ?? 'en';

// Load translations
$translations = include "languages/$lang.php";

// Start output buffering
ob_start(function ($buffer) use ($translations) {
    return strtr($buffer, $translations);
});
?>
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
           <a class="navbar-brand" id="weblogo" href="../index.php"></a>
           
          <div class="navbar-brand ms-auto" id="post_ad2" >
          
              <a href="admin/categories.php">Post Free Ad</a>
          </div>
          
          <button class="navbar-toggler" id="drobutton" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
  
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
              <li class="nav-item">
              <a class="nav-link" href="aboutus.php">About Us</a>
              </li>
                <li class="nav-item">
                <a class="nav-link" href="knowlagebase.php">Knowlage Base</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="admin/adminpanel.php">Login</a>
              </li>

              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                  Ad Categories
                </a>

                <ul class="dropdown-menu" style="width: 270px;">
                  <div class="row px-1">
                    <div class="col-4">
                      <li><a class="dropdown-item" href="vehicle.php">Vehicles</a></li>
                      <li><a class="dropdown-item" href="pet.php">Pets</a></li>
                      <li><a class="dropdown-item" href="property.php">Properties</a></li>
                      <li><a class="dropdown-item" href="service.php">Services</a></li>
                      <li><a class="dropdown-item" href="accessory.php">Accessories</a></li>
                      <li><a class="dropdown-item" href="fashion.php">Fashion</a></li>
                      <li><a class="dropdown-item" href="bannerads.php">Banner Ads</a></li>
                      <li><a class="dropdown-item" href="boostads.php">Promotion Ads</a></li>

                    </div>
                    <div class="col-4">
                      <li><a class="dropdown-item" href="electric.php">Electronics</a></li>
                      <li><a class="dropdown-item" href="entertainment.php">Entertainment</a></li>
                      <li><a class="dropdown-item" href="job.php">Jobs</a></li>
                      <li><a class="dropdown-item" href="education.php">Education</a></li>
                      <li><a class="dropdown-item" href="agriculture.php">Agriculture</a></li>
                      <li><a class="dropdown-item" href="other.php">Other</a></li>
                      <li><a class="dropdown-item" href="pagead.php">Page Ads</a></li>
                  
                    </div>
                  </div>
                </ul>
              </li>
            </ul>

            <input type="checkbox" id="toggle" class="darkbutton">
      <!--darkmode codes-->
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
              <a href="admin/categories.php">Post Free Ad</a>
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

<form class="searcharea ms-auto" role="search" action="search.php" method="POST">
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

// Toggle and store dark mode preference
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
 
       <?php include('whatsapp.php'); ?>
