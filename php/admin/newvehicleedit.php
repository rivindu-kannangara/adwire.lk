<?php include('includes/header.php'); ?>
<?php 
include('sec.php');

// Validate ID parameter
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cat_id'])) {
    $_SESSION['cat_id'] = (int)$_POST['cat_id'];

    $paramResult = $_SESSION['cat_id'];

} else {
    header("Location: adminpanel.php");
    exit;
}

$table = 'vehicle';

if (!$paramResult || !is_numeric($paramResult)) {
    echo "<h5>Error: Invalid ID.</h5>";
    return false;
}

if (!$table) {
    echo "<h5>Error: No table selected.</h5>";
    return false;
}

// Secure table name (prevent SQL injection)
$table = mysqli_real_escape_string($conn, $table);

// Check if the table exists
$checkTableQuery = "SELECT * FROM vehicle ";
$checkTableResult = mysqli_query($conn, $checkTableQuery);

if (mysqli_num_rows($checkTableResult) == 0) {
    echo "<h5>Error: Table '$table' does not exist.</h5>";
    return false;
}

// Fetch data dynamically from the table
$service = getById($table, $paramResult);

if ($service) {
    if ($service['status'] == 200) {
        $existingImages = isset($service['data']['vehicle_ad_images']) && !empty($service['data']['vehicle_ad_images']) 
        ? explode(',', $service['data']['vehicle_ad_images']) 
        : [];
?>

<head>
<link rel="stylesheet" href="../../css/editsettings.css?v=<?php echo time(); ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/emojionearea/3.4.2/emojionearea.min.css"/>

<title>Vehicle Advertisement Edit | Adwire.lk</title>

</head>
<?php include('includes/navbar.php'); ?>

<div class="row">

        <div class="card-body">
            
            <form action="code.php" method="POST" class="dataform" id="AdForm" enctype="multipart/form-data">
          <?php if (isset($_SESSION['error'])): ?>
           <div class="error">
               <?php
                   echo ($_SESSION['error']);
                   unset($_SESSION['error']); // clear message after displaying
               ?>
           </div>
          <?php endif; ?>  
             <div class="formheader d-flex justify-content-between align-items-center">
                 <h4 class="mb-0">Edit Ad</h4>
                 <a href="adminpanel.php" class="btn btn-danger">Back</a>
             </div>

                <input type="hidden" name="vehicle_ad_id" value="<?= $service['data']['vehicle_ad_id']; ?>" required>
                
                <input type="hidden" name="table" value="<?= $table;?>" required>
                <div class="row mb-3">
               
              <div class="col-md-6">
                        <?php 
                        $selected_vehicle_category = html_entity_decode($service['data']['vehicle_ad_category'] ?? ''); 
                    
                        // Sinhala → English map
                        $si_to_en = [
                            "මෝටර් රථ" => "Car",
                            "ත්‍රිරෝද රථ" => "Three-Wheelers (Tuk-Tuks)",
                            "යතුරුපැදි සහ ස්කූටරය" => "Motorcycles and Scooters",
                            "වෑන් රථ" => "Van",
                            "SUV රථ" => "SUV",
                            "පිකප් රථ" => "Pickup",
                            "ට්‍රක් රථ" => "Truck",
                            "කෘෂිකාර්මික රථ" => "Agricultural Vehicle",
                            "ඉදිකිරීම් රථ" => "Construction Vehicle",
                            "ෆෝක්ලිෆ්ට් රථ" => "Forklift",
                            "ට්රේලරය" => "Trailer",
                            "බෝට්ටු" => "Boat",
                            "උප මාදිලි නාමය" => "Edition Of Vehicle",
                            "ATV" => "ATV",
                            "ගොල්ෆ් රථ" => "Golf Cart",
                            "කැරවාන්" => "Caravan",
                            "ට්‍රැක්ටරය" => "Tractor",
                            "වෙනත්"  => "Other"
                        ];
                    
                        // Convert Sinhala → English if needed
                        if (isset($si_to_en[$selected_vehicle_category])) {
                            $selected_vehicle_category = $si_to_en[$selected_vehicle_category];
                        }
                        ?>
                    
                        <label for="vehicle_ad_category">
                            Select Vehicle Type
                            <span class="requiredmsg"><i class="fa-solid fa-star-of-life"></i></span>
                        </label>
                    
                        <select name="vehicle_ad_category" id="vehicle_ad_category" class="form-control" required>
                            <option value="Car" <?= $selected_vehicle_category == 'Car' ? 'selected' : '' ?>>Car</option>
                            <option value="Three-Wheelers (Tuk-Tuks)" <?= $selected_vehicle_category == 'Three-Wheelers (Tuk-Tuks)' ? 'selected' : '' ?>>Three-Wheelers (Tuk-Tuks)</option>
                            <option value="Motorcycles and Scooters" <?= $selected_vehicle_category == 'Motorcycles and Scooters' ? 'selected' : '' ?>>Motorcycles and Scooters</option>
                            <option value="Van" <?= $selected_vehicle_category == 'Van' ? 'selected' : '' ?>>Van</option>
                            <option value="SUV" <?= $selected_vehicle_category == 'SUV' ? 'selected' : '' ?>>SUV</option>
                            <option value="Pickup" <?= $selected_vehicle_category == 'Pickup' ? 'selected' : '' ?>>Pickup</option>
                            <option value="Truck" <?= $selected_vehicle_category == 'Truck' ? 'selected' : '' ?>>Truck</option>
                            <option value="Agricultural Vehicle" <?= $selected_vehicle_category == 'Agricultural Vehicle' ? 'selected' : '' ?>>Agricultural Vehicle</option>
                            <option value="Tractor" <?= $selected_vehicle_category == 'Tractor' ? 'selected' : '' ?>>Tractor</option>
                            <option value="Construction Vehicle" <?= $selected_vehicle_category == 'Construction Vehicle' ? 'selected' : '' ?>>Construction Vehicle</option>
                            <option value="Forklift" <?= $selected_vehicle_category == 'Forklift' ? 'selected' : '' ?>>Forklift</option>
                            <option value="Trailer" <?= $selected_vehicle_category == 'Trailer' ? 'selected' : '' ?>>Trailer</option>
                            <option value="Boat" <?= $selected_vehicle_category == 'Boat' ? 'selected' : '' ?>>Boat</option>
                            <option value="ATV" <?= $selected_vehicle_category == 'ATV' ? 'selected' : '' ?>>ATV</option>
                            <option value="Golf Cart" <?= $selected_vehicle_category == 'Golf Cart' ? 'selected' : '' ?>>Golf Cart</option>
                            <option value="Caravan" <?= $selected_vehicle_category == 'Caravan' ? 'selected' : '' ?>>Caravan</option>
                            <option value="Other" <?= $selected_vehicle_category == 'Other' ? 'selected' : '' ?>>Other</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="">Advertisement Name<span class="requiredmsg"> <i class="fa-solid fa-star-of-life"></i> </span> </label>
                        <input type="text" name="advertisement_name" id="advertisement_name" class="form-control" value="<?= $service['data']['advertisement_name']; ?>" required>
                    </div>
                    
                   

                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="">Brand Name<span class="requiredmsg"> <i class="fa-solid fa-star-of-life"></i> </span> </label>
                        <input type="text" name="brand" id="brand" class="form-control" value="<?= $service['data']['vehicle_ad_brand']; ?>" required>
                    </div>
                    <div class="col-md-6">
                            <label for="">Vehicle Model<span class="requiredmsg"> <i class="fa-solid fa-star-of-life"></i> </span> </label>
                            <input type="text" name="name" id="name" value="<?= $service['data']['name']; ?>" class="form-control" required>
                        </div>
                       
                </div>
                
                
                 <div class="row mb-3">
                      <div class="col-md-6">
                            <label for="">Edition Name<span class="requiredmsg"> <i class="fa-solid fa-star-of-life"></i> </span> </label>
                            <input type="text" name="Vehicle_Edition" id="Vehicle_Edition" class="form-control" value="<?= $service['data']['Vehicle_Edition']; ?>" required>
                         </div>
                         
                    <div class="col-md-6">
                            <label for="">Price<span class="requiredmsg"> <i class="fa-solid fa-star-of-life"></i> </span> </label>
                            <input type="text" name="product_price" id="product_price" class="form-control" value="<?= $service['data']['price']; ?>" required>
                    </div>
                         
                    
                </div>

                <div class="row mb-3">
                        
                        <div class="col-md-6">
                    
                                     <?php $selected_Fuel_Type = html_entity_decode($service['data']['Fuel_Type'] ?? ''); ?>
                             
                                                     <?php
                                                         $si_to_en = [
                                                          "පෙට්‍රල්" => "Petrol",
                                                          "ඩීසල්" => "Diesel",
                                                          "දෙමුහුන්" => "Hybrid",
                                                          "ප්ලග්-ඉන් හයිබ්‍රිඩ්" => "Plug-in Hybrid",
                                                          "විද්‍යුත්" => "Electric",
                                                          "CNG ඉන්ධන" => "CNG",
                                                         ];
                                                         
                                                         // Convert Sinhala to English if found
                                                         if (isset($si_to_en[$selected_Fuel_Type])) {
                                                             $selected_Fuel_Type = $si_to_en[$selected_Fuel_Type];
                                                         }
                                                     ?>
                             <label for="Fuel_Type">Engine Fuel<span class="requiredmsg"> <i class="fa-solid fa-star-of-life"></i> </span> </label>
                             <select name="Fuel_Type" id="Fuel_Type" class="form-control" required>
                                 <option value="Petrol" <?= $selected_Fuel_Type == 'Petrol' ? 'selected' : '' ?>>Petrol</option>
                                 <option value="Diesel" <?= $selected_Fuel_Type == 'Diesel' ? 'selected' : '' ?>>Diesel</option>
                                 <option value="Hybrid" <?= $selected_Fuel_Type == 'Hybrid' ? 'selected' : '' ?>>Hybrid</option>
                                 <option value="Plug-in Hybrid" <?= $selected_Fuel_Type == 'Plug-in Hybrid' ? 'selected' : '' ?>>Plug-in Hybrid</option>
                                 <option value="Electric" <?= $selected_Fuel_Type == 'Electric' ? 'selected' : '' ?>>Electric</option>
                                 <option value="CNG" <?= $selected_Fuel_Type == 'CNG' ? 'selected' : '' ?>>CNG</option>
                           
                             </select>


                      </div>
                        
                    <div class="col-md-6">
                    
                                     <?php $selected_distric = html_entity_decode($service['data']['district'] ?? ''); ?>
                             
                                                     <?php
                                                         $si_to_en = [
                                                          "යාපනය" => "Jaffna",
                                                          "කිලිනොච්චි" => "Kilinochchi",
                                                          "මන්නාරම" => "Mannar",
                                                          "මුලතිව්" => "Mullaitivu",
                                                          "වවුනියාව" => "Vavuniya",
                                                          "පුත්තලම" => "Puttalam",
                                                          "කුරුණෑගල" => "Kurunegala",
                                                          "ගම්පහ" => "Gampaha",
                                                          "කොළඹ" => "Colombo",
                                                          "කළුතර" => "Kalutara",
                                                          "අනුරාධපුර" => "Anuradhapura",
                                                          "පොළොන්නරුව" => "Polonnaruwa",
                                                          "මාතලේ" => "Matale",
                                                          "මහනුවර" => "Kandy",
                                                          "නුවරඑළිය" => "Nuwara Eliya",
                                                          "කෑගල්ල" => "Kegalle",
                                                          "රත්නපුර" => "Ratnapura",
                                                          "ත්‍රිකුණාමලය" => "Trincomalee",
                                                          "මඩකලපුව" => "Batticaloa",
                                                          "අම්පාර" => "Ampara",
                                                          "බදුල්ල" => "Badulla",
                                                          "මොණරාගල" => "Monaragala",
                                                          "හම්බන්තොට" => "Hambantota",
                                                          "මාතර" => "Matara",
                                                          "ගාල්ල" => "Galle",
                             
                                                         ];
                                                         
                                                         // Convert Sinhala to English if found
                                                         if (isset($si_to_en[$selected_distric])) {
                                                             $selected_distric = $si_to_en[$selected_distric];
                                                         }
                                                     ?>
                             <label for="distric">Select District<span class="requiredmsg"> <i class="fa-solid fa-star-of-life"></i> </span> </label>
                             <select name="distric" id="distric" class="form-control" required>
                                 <option value="Ampara" <?= $selected_distric == 'Ampara' ? 'selected' : '' ?>>Ampara</option>
                                 <option value="Anuradhapura" <?= $selected_distric == 'Anuradhapura' ? 'selected' : '' ?>>Anuradhapura</option>
                                 <option value="Badulla" <?= $selected_distric == 'Badulla' ? 'selected' : '' ?>>Badulla</option>
                                 <option value="Batticaloa" <?= $selected_distric == 'Batticaloa' ? 'selected' : '' ?>>Batticaloa</option>
                                 <option value="Colombo" <?= $selected_distric == 'Colombo' ? 'selected' : '' ?>>Colombo</option>
                                 <option value="Galle" <?= $selected_distric == 'Galle' ? 'selected' : '' ?>>Galle</option>
                                 <option value="Gampaha" <?= $selected_distric == 'Gampaha' ? 'selected' : '' ?>>Gampaha</option>
                                 <option value="Hambantota" <?= $selected_distric == 'Hambantota' ? 'selected' : '' ?>>Hambantota</option>
                                 <option value="Jaffna" <?= $selected_distric == 'Jaffna' ? 'selected' : '' ?>>Jaffna</option>
                                 <option value="Kalutara" <?= $selected_distric == 'Kalutara' ? 'selected' : '' ?>>Kalutara</option>
                                 <option value="Kandy" <?= $selected_distric == 'Kandy' ? 'selected' : '' ?>>Kandy</option>
                                 <option value="Kegalle" <?= $selected_distric == 'Kegalle' ? 'selected' : '' ?>>Kegalle</option>
                                 <option value="Kilinochchi" <?= $selected_distric == 'Kilinochchi' ? 'selected' : '' ?>>Kilinochchi</option>
                                 <option value="Kurunegala" <?= $selected_distric == 'Kurunegala' ? 'selected' : '' ?>>Kurunegala</option>
                                 <option value="Mannar" <?= $selected_distric == 'Mannar' ? 'selected' : '' ?>>Mannar</option>
                                 <option value="Matale" <?= $selected_distric == 'Matale' ? 'selected' : '' ?>>Matale</option>
                                 <option value="Matara" <?= $selected_distric == 'Matara' ? 'selected' : '' ?>>Matara</option>
                                 <option value="Monaragala" <?= $selected_distric == 'Monaragala' ? 'selected' : '' ?>>Monaragala</option>
                                 <option value="Mullaitivu" <?= $selected_distric == 'Mullaitivu' ? 'selected' : '' ?>>Mullaitivu</option>
                                 <option value="Nuwara Eliya" <?= $selected_distric == 'Nuwara Eliya' ? 'selected' : '' ?>>Nuwara Eliya</option>
                                 <option value="Polonnaruwa" <?= $selected_distric == 'Polonnaruwa' ? 'selected' : '' ?>>Polonnaruwa</option>
                                 <option value="Puttalam" <?= $selected_distric == 'Puttalam' ? 'selected' : '' ?>>Puttalam</option>
                                 <option value="Ratnapura" <?= $selected_distric == 'Ratnapura' ? 'selected' : '' ?>>Ratnapura</option>
                                 <option value="Trincomalee" <?= $selected_distric == 'Trincomalee' ? 'selected' : '' ?>>Trincomalee</option>
                                 <option value="Vavuniya" <?= $selected_distric == 'Vavuniya' ? 'selected' : '' ?>>Vavuniya</option>
                             </select>


                      </div>
                   
                      
                </div>

                <div class="row mb-3">
                    
                    
                      <div class="col-md-6">
                        <label for="">Nearest Town<span class="requiredmsg"> <i class="fa-solid fa-star-of-life"></i> </span> </label>
                        <input type="text" name="vehicle_ad_nearest_town" id="vehicle_ad_nearest_town" class="form-control" value="<?= $service['data']['vehicle_ad_nearest_town']; ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label for="">Pickup Address<span class="requiredmsg"> <i class="fa-solid fa-star-of-life"></i> </span> </label>
                        <input type="text" name="Address" id="Address" class="form-control" value="<?= $service['data']['vehicle_ad_address']; ?>" required>
                    </div>
                  

                </div>

                <div class="row mb-3">
                    
                     <div class="col-md-6">
                    
                                     <?php $selected_transmission = html_entity_decode($service['data']['vehicle_ad_transmission'] ?? ''); ?>
                             
                                                     <?php
                                                         $si_to_en = [
                                                          "ස්වයංක්රීය ගියර්" => "Auto",
                                                          "කායික ගියර්" => "Manual",
                                                          "ටිප්ටොනික්" => "Tiptronic",
                                                         ];
                                                         
                                                         // Convert Sinhala to English if found
                                                         if (isset($si_to_en[$selected_transmission])) {
                                                             $selected_transmission = $si_to_en[$selected_transmission];
                                                         }
                                                     ?>
                             <label for="Fuel_Type">Transmission<span class="requiredmsg"> <i class="fa-solid fa-star-of-life"></i> </span> </label>
                             <select name="transmission" id="transmission" class="form-control" required>
                                 <option value="Auto" <?= $selected_transmission == 'Auto' ? 'selected' : '' ?>>Auto</option>
                                 <option value="Manual" <?= $selected_transmission == 'Manual' ? 'selected' : '' ?>>Manual</option>
                                 <option value="Tiptronic" <?= $selected_transmission == 'Tiptronic' ? 'selected' : '' ?>>Tiptronic</option>
                           
                             </select>


                      </div>

                    <div class="col-md-6">
                        <label for="">Manufacture Year<span class="requiredmsg"> <i class="fa-solid fa-star-of-life"></i> </span> </label>
                        <input type="text" name="manufactured_year" id="manufactured_year" class="form-control" value="<?= $service['data']['vehicle_ad_manufactured_year']; ?>">
                    </div>

                </div>
                <div class="row mb-3">
                    
                    
                     <div class="col-md-6">
                    
                                     <?php $selected_Condition = html_entity_decode($service['data']['vehicle_ad_condition'] ?? ''); ?>
                             
                                                     <?php
                                                         $si_to_en = [
                                                          "පාවිච්චි කරන ලද" => "Used",
                                                          "අලුත්" => "Brand New",
                                                          "යළි සැකසූ" => "Reconditioned",
                                                         ];
                                                         
                                                         // Convert Sinhala to English if found
                                                         if (isset($si_to_en[$selected_Condition])) {
                                                             $selected_Condition = $si_to_en[$selected_Condition];
                                                         }
                                                     ?>
                             <label for="Fuel_Type">Condition<span class="requiredmsg"> <i class="fa-solid fa-star-of-life"></i> </span> </label>
                             <select name="condition" id="condition" class="form-control" required>
                                 <option value="Used" <?= $selected_Condition == 'Used' ? 'selected' : '' ?>>Used</option>
                                 <option value="Brand New" <?= $selected_Condition == 'Brand New' ? 'selected' : '' ?>>Brand New</option>
                                 <option value="Reconditioned" <?= $selected_Condition == 'Reconditioned' ? 'selected' : '' ?>>Reconditioned</option>
                           
                             </select>


                      </div>
                    
                    
                    <div class="col-md-6">
                        <label for="">Engine Capasity <span class="requiredmsg"> <i class="fa-solid fa-star-of-life"></i> </span> </label><br>
                        <input type="text" name="engine_capasity" id="engine_capasity" class="form-control" value="<?= $service['data']['vehicle_ad_engine_capasity']; ?>" required>
                    </div>
                </div>

                <div class="row mb-3">
                
                    <div class="col-md-6">
                        <label for="meta_keyword">Mileage driven<span class="requiredmsg"> <i class="fa-solid fa-star-of-life"></i> </span> </label>
                        <input type="text" name="Mileages" id="Mileages" class="form-control" value="<?= $service['data']['vehicle_ad_milages']; ?>" required>
                    </div>
                <div class="col-md-6">
                <label for="thumbnailImage">Thumbnail Image [Max size: 2MB (JPG, JPEG, PNG only)]<span class="requiredmsg"> <i class="fa-solid fa-star-of-life"></i> </span> </label>
                <input type="file" name="thumbnailImage" id="thumbnailImage" class="form-control" onchange="previewImage(this)">
                <!-- Hidden field to track if we should delete the old image -->
                <input type="hidden" name="delete_old_image" id="deleteOldImage" value="0" >
                
                <!-- Image container -->
                <div id="imageContainer">
                    <?php if(!empty($service['data']['vehicle_ad_thumnail_image'])): ?>
                        <img src="<?= $service['data']['vehicle_ad_thumnail_image'] ?>" alt="Current Image"  id="currentImage">
                    <?php endif; ?>
                </div>
</div>

<script>
function previewImage(input) {
    const imageContainer = document.getElementById('imageContainer');
    const deleteOldImage = document.getElementById('deleteOldImage');
    
    // If a file is selected
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            // Clear previous content
            imageContainer.innerHTML = '';
            
            // Create new image element
            const img = document.createElement('img');
            img.src = e.target.result;
            img.style.width = '70px';
            img.style.height = '70px';
            img.alt = 'Preview Image';
            
            // Add to container
            imageContainer.appendChild(img);
            
            // Set flag to delete old image when form is submitted
            deleteOldImage.value = '1';
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
                    
                </div>

                <div class="row mb-3">
                    
                    <div class="col-md-6">
                        <label for="images">Images [Max count: 10 images (JPG, JPEG, PNG only)]<span class="requiredmsg"> <i class="fa-solid fa-star-of-life"></i> </span> </label>
                        <input type="file" name="fileImg[]" multiple id="images" class="form-control" accept="image/*" <?= empty($existingImages) ? 'required' : '' ?>>
                        <!-- Scrollable Image Preview Container -->
                        <div id="image-preview-container" class="mt-3">
                            <div id="image-preview" class="d-flex flex-nowrap overflow-auto">
                                <!-- Load Previously Uploaded Images -->
                                <?php 
                                if (!empty($existingImages)) {
                                    foreach ($existingImages as $image) { 
                                        $imagePath = './' . $image;  // Change this to your actual absolute path
                                ?>
                                <div class="image-preview-item">
                                    <img src="<?= $imagePath ?>" alt="IMG">
                                    <button type="button" class="remove-btn" onclick="removeOldImage(this, '<?= $image ?>')">×</button>
                                </div>
                                <?php
                                    }
                                }
                                ?>
                            </div>
                        </div>

                        <!-- Hidden input to store removed images -->
                        <input type="hidden" id="removedImages" name="removedImages">
                    </div>

                    <script>
                    document.getElementById("images").addEventListener("change", function(event) {
                        let files = event.target.files;
                        let previewContainer = document.getElementById("image-preview");

                        for (let i = 0; i < files.length; i++) {
                            let file = files[i];
                            let reader = new FileReader();

                            reader.onload = function(e) {
                                let div = document.createElement("div");
                                div.classList.add("image-preview-item");

                                let img = document.createElement("img");
                                img.src = e.target.result;

                                let removeBtn = document.createElement("button");
                                removeBtn.innerHTML = "×";
                                removeBtn.classList.add("remove-btn");

                                removeBtn.onclick = function() {
                                    div.remove();
                                };

                                div.appendChild(img);
                                div.appendChild(removeBtn);
                                previewContainer.appendChild(div);
                            };
                            reader.readAsDataURL(file);
                        }
                    });

                    // Function to handle removing old images
                    function removeOldImage(button, imageName) {
                        button.parentElement.remove(); // Remove image from preview

                        // Store removed images in a hidden input
                        let removedInput = document.getElementById("removedImages");
                        let removedFiles = removedInput.value ? JSON.parse(removedInput.value) : [];
                        removedFiles.push(imageName);
                        removedInput.value = JSON.stringify(removedFiles);
                    }
                    </script>
                    <div class="col-md-6">
                        <label for="meta_keyword">Colour</label>
                        <input type="text" name="colour" id="colour" class="form-control" value="<?= $service['data']['vehicle_ad_color']; ?>">
                    </div>
                  
                    

                </div>
                    <div class="col-md-6">
                      <label for="status">Status (Checked=Hidden, Unchecked=Visible)</label><br>
                      <input type="checkbox" name="status" id="status" style="width:30px; height:30px;"<?= $service['data']['status'] == 1 ? 'checked' : ''; ?>>
                    </div>
                <div class="col-md-12">
                      <label for="long_description">Google Map Embed Link <a href="https://youtu.be/hNV9wMXDOLk?si=csXw-tT9vrpV6Gth" class="embedhelp" target="_blank"> [Click here for a quick video guide]</a></label>
                      <textarea name="google_map_link" id="google_map_link" class="form-control" rows="4"><?= $service['data']['google_map']; ?></textarea>
                </div>
                <br>

            <div class="col-md-12">
                    <label for="meta_keyword">Other Detail</label>
                    <textarea name="other_detail" id="textarea" class="form-control" rows="3" style=" box-shadow: none !important;"><?= htmlspecialchars(stripslashes($service['data']['vehicle_ad_other_detail'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
                    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
                    <script src="https://cdnjs.cloudflare.com/ajax/libs/emojionearea/3.4.2/emojionearea.min.js" ></script>

                     <script type="text/javascript">
                         $('#textarea').emojioneArea({
                             pickerPosition:'bottom'       
             
                         });
                      </script>               
                 </div>

                 <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <br>
                <div class="mb-3 text-end">
                    <button type="submit" name="vehicleupdateService" id="updatebutton">Apply</button>
                </div>
             <div id="loadingPopup" style="
                 display:none; 
                 position:fixed; 
                 top:0; left:0; 
                 width:100%; height:100%; 
                 background:rgba(0,0,0,0.5); 
                 align-items:center; 
                 justify-content:center; 
                 z-index:9999;
             ">
             <div style="background:#fff; padding:20px 30px; border-radius:10px; text-align:center; font-weight:bold;">
                 ⏳ This may take a few seconds.<br>
                 Please don’t refresh or close.
             </div>
</div>
    
            <script>
                document.getElementById("AdForm").addEventListener("submit", function(e) {
                    if (this.checkValidity()) {  
                        document.getElementById("loadingPopup").style.display = "flex";
                    } else {
                        e.preventDefault();
                        this.reportValidity();
                    }
                });
            </script>
            </form>
        </div>
    </div>
</div>
            <?php include('includes/footer.php'); ?>

<?php
    } else {
        echo "<h5>No data found.</h5>";
    }
} else {
    echo "<h5>Something went wrong.</h5>";
}

?>
