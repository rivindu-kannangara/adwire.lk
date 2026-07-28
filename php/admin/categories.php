<?php include('includes/header.php'); ?>

<?php
include ('sec.php');
?>


<head>
    <title>Select Advertisement Category | Adwire.lk</title>
    <link rel="stylesheet" href="../../css/cardtile.css?v=<?php echo time(); ?>">

</head>

<body>
<?php include('includes/navbar.php'); ?>


<?php
$services = getAll('addpublisher'); // Assuming this returns a mysqli_result object

// Fetch one row of data (Modify if you need multiple rows)
$item = mysqli_fetch_assoc($services); 

if ($item) { 
?>
<?php 
} else {
    echo "No spare parts found.";
}
?>  
<table>
    <tr>
        <td>
           <h2>Click On Your Category</h2>
        </td>
    </tr>
    <tr>
      <td colspan="3">
        <div class="category-grid">
<!-- VEHICLE CATEGORY -->
<div class="vehicle-category">
  <div class="colcategory">
    <img src="../../images/car.png" alt="">
    <strong>Vehicles</strong>
  </div>
</div>

<div class="popup-overlay vehicle-overlay"></div>
<div class="popup-card vehicle-popup">
  <h6>Select Your Goal  <i class="fa-solid fa-car"></i></h6>
  <a href="vehicle_ad-create.php">Vehicle For Sale</a>
  <a href="vehicle_rent_ad-create.php">Vehicle For Rent</a>
  <a href="vehicle_spare_part_ad-create.php">Spare Parts</a>
</div>

<!-- PET CATEGORY -->
<div class="pet-category">
  <div class="colcategory">
    <img src="../../images/pets.png" alt="">
    <strong>Pets</strong>
  </div>
</div>

<div class="popup-overlay pet-overlay"></div>
<div class="popup-card pet-popup">
  <h6>Select Your Goal  <i class="fa-solid fa-cat"></i></h6>
  <a href="pet_ad-create.php">Pet For Sale</a>
  <a href="pet_accessory_ad-create.php">Pet Accessories</a>
  <a href="pet_food_ad-create.php">Pet Food</a>
</div>

<!-- JAVASCRIPT -->
<script>
document.addEventListener('DOMContentLoaded', function () {
  // Generic show/hide helpers
  function showPopup(category) {
    const popup = document.querySelector(`.${category}-popup`);
    const overlay = document.querySelector(`.${category}-overlay`);
    if (popup && overlay) {
      popup.style.display = 'block';
      overlay.style.display = 'block';
    }
  }
  function hidePopup(category) {
    const popup = document.querySelector(`.${category}-popup`);
    const overlay = document.querySelector(`.${category}-overlay`);
    if (popup && overlay) {
      popup.style.display = 'none';
      overlay.style.display = 'none';
    }
  }

  // Categories to wire up
  ['vehicle', 'pet', 'properties'].forEach(category => {
    const trigger = document.querySelector(`.${category}-category`);
    const overlay = document.querySelector(`.${category}-overlay`);
    if (trigger) trigger.addEventListener('click', () => showPopup(category));
    if (overlay) overlay.addEventListener('click', () => hidePopup(category));
  });

  // Optional: close all popups on ESC
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      ['vehicle', 'pet', 'properties'].forEach(hidePopup);
    }
  });
});
</script>


        <!-- properties CATEGORY -->
        <div class="properties-category">
          <div class="colcategory">
            <img src="../../images/properties.png" alt="">
            <strong>Properties</strong>
          </div>
        </div>
        
        <div class="popup-overlay properties-overlay"></div>
        <div class="popup-card properties-popup">
          <h6>Select Your Goal  <i class="fa-solid fa-house-circle-check"></i></h6>

            <div class="propertypop">
                <div class="pops">
                 <a href="houseForsale_ad-create.php">House For Sale</a>
                 <a href="apartmentforsale_ad-create.php">Apartment For Sale</a>
                 <a href="Landforsale_ad-create.php">Lands For Sale</a>
                 <a href="Commercialbuildingforsale_ad-create.php">Commercial Building For Sale</a>
                 <a href="AnnexForrent_ad-create.php">Annex For Rent</a>
                </div>
                
                <div class="pops">
                 <a href="houseforret_ad-create.php">House For Rent</a>
                 <a href="apartmentforrent_ad-create.php">Apartment For Rent</a>
                 <a href="Landforrent_ad-create.php">Lands For Rent</a>
                 <a href="Commercialbuildingforrent_ad-create.php">Commercial Building For Rent</a>
                </div>
            </div>
        </div>
        


          <a href="service_ad-create.php">
            <div class="colcategory">
              <img src="../../images/services.png" alt="">
              <strong>Services</strong>
            </div>
          </a>
          <a href="accessory_ad-create.php">
            <div class="colcategory">
              <img src="../../images/accesory.png" alt="">
              <strong>Accessories</strong>
            </div>
          </a>
          <a href="fashion_ad-create.php">
            <div class="colcategory">
              <img src="../../images/fashion.png" alt="">
              <strong>Fashion</strong>
            </div>
          </a>
          <a href="electric_ad-create.php">
            <div class="colcategory">
              <img src="../../images/electronic-device.png" alt="">
              <strong>Electronics</strong>
            </div>
          </a>
          <a href="entertainment_ad-create.php">
            <div class="colcategory">
              <img src="../../images/enterting.png" alt="">
              <strong>Entertainment</strong>
            </div>
          </a>
          <a href="job_ad-create.php">
            <div class="colcategory">
              <img src="../../images/job.png" alt="">
              <strong>Jobs</strong>
            </div>
          </a>
          <a href="education_ad-create.php">
            <div class="colcategory">
              <img src="../../images/classroom.png" alt="">
              <strong>Education</strong>
            </div>
          </a>
          <a href="agriculture_ad-create.php">
            <div class="colcategory">
              <img src="../../images/gardening.png" alt="">
              <strong>Agriculture</strong>
            </div>
          </a>
          <a href="other_ad-create.php">
            <div class="colcategory">
              <img src="../../images/others.png" alt="">
              <strong>Other</strong>
            </div>
          </a>
        </div>
      </td>
    </tr>
</table>

<?php include('includes/footer.php'); ?>

</body>
</html>