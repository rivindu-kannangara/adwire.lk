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

$table = 'property';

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
$checkTableQuery = "SELECT * FROM property ";
$checkTableResult = mysqli_query($conn, $checkTableQuery);

if (mysqli_num_rows($checkTableResult) == 0) {
    echo "<h5>Error: Table '$table' does not exist.</h5>";
    return false;
}

// Fetch data dynamically from the table
$service = getById($table, $paramResult);

if ($service) {
    if ($service['status'] == 200) {
        $existingImages = isset($service['data']['property_ad_images']) && !empty($service['data']['property_ad_images']) 
        ? explode(',', $service['data']['property_ad_images']) 
        : [];
?>

<head>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/emojionearea/3.4.2/emojionearea.min.css"/>
<link rel="stylesheet" href="../../css/editsettings.css?v=<?php echo time(); ?>">
<title>Property Advertisement Edit | Adwire.lk</title>

</head>
<?php include('includes/navbar.php'); ?>

<div class="row">

        <div class="card-body">
            <?= alertMessage(); ?>
            <form action="code.php" method="POST" class="dataform" id="AdForm" enctype="multipart/form-data">
             <div class="formheader d-flex justify-content-between align-items-center">
                 <h4 class="mb-0">Edit Ad</h4>
                 <a href="adminpanel.php" class="btn btn-danger">Back</a>
             </div>
                <input type="hidden" name="property_ad_id" value="<?= $service['data']['property_ad_id']; ?>" required>
                <input type="hidden" name="table" value="<?= $table;?>" required>
               
                <div class="row mb-3">
                    <div class="col-md-6">
                    <?php $selected_property_category = html_entity_decode($service['data']['property_ad_category'] ?? ''); ?>
                    
                        <?php
                           $si_to_en = [
                             "නිවාස විකිණීම" => "House Sale",
                             "මහල් නිවාසය" => "Apartment",
                             "ඉඩම් විකිණීම" => "Lands Sale",
                             "ඉඩම් කුලියට" => "Lands Rent",
                             "කාමර" => "Rooms",
                             "විලාස්" => "Villas",
                             "බංගලාව" => "Bungalow",
                             "නිවාඩු නිවහන" => "Holiday Home",
                             "කාර්යාලය" => "Office",
                             "වාණිජ ගොඩනැගිල්ල" => "Commercial Building",
                             "සාප්පු" => "Shop",
                             "ගබඩාව" => "Warehouse",
                             "කර්මාන්ත ශාලාව" => "Factory",
                             "ආගන්තුක නිවාසය" => "Guest House",
                             "හෝටලය" => "Hotel",
                             "ආපන ශාලාව" => "Restaurant",
                             "ස්ටූඩියෝ" => "Studio",
                             "ඇනෙක්ස්" => "Annex"
                           ];
                           
                           if (isset($si_to_en[$selected_property_category])) {
                               $selected_property_category = $si_to_en[$selected_property_category];
                           }
                        ?>

                    <label for="property_ad_category">Select Property Type<span class="requiredmsg"> <i class="fa-solid fa-star-of-life"></i> </span> </label>
                      <select name="property_ad_category" id="property_ad_category" class="form-control" required>
                          <option value="House Sale" <?= $selected_property_category == 'House Sale' ? 'selected' : '' ?>>House Sale</option>
                          <option value="House Rent" <?= $selected_property_category == 'House Rent' ? 'selected' : '' ?>>House Rent</option>
                          <option value="Apartment" <?= $selected_property_category == 'Apartment' ? 'selected' : '' ?>>Apartment</option>
                          <option value="Lands Sale" <?= $selected_property_category == 'Lands Sale' ? 'selected' : '' ?>>Lands Sale</option>
                          <option value="Lands Rent" <?= $selected_property_category == 'Lands Rent' ? 'selected' : '' ?>>Lands Rent</option>
                          <option value="Rooms" <?= $selected_property_category == 'Rooms' ? 'selected' : '' ?>>Rooms</option>
                          <option value="Villas" <?= $selected_property_category == 'Villas' ? 'selected' : '' ?>>Villas</option>
                          <option value="Bungalow" <?= $selected_property_category == 'Bungalow' ? 'selected' : '' ?>>Bungalow</option>
                          <option value="Holiday Home" <?= $selected_property_category == 'Holiday Home' ? 'selected' : '' ?>>Holiday Home</option>
                          <option value="Office" <?= $selected_property_category == 'Office' ? 'selected' : '' ?>>Office</option>
                          <option value="Commercial Building" <?= $selected_property_category == 'Commercial Building' ? 'selected' : '' ?>>Commercial Building</option>
                          <option value="Shop" <?= $selected_property_category == 'Shop' ? 'selected' : '' ?>>Shop</option>
                          <option value="Warehouse" <?= $selected_property_category == 'Warehouse' ? 'selected' : '' ?>>Warehouse</option>
                          <option value="Factory" <?= $selected_property_category == 'Factory' ? 'selected' : '' ?>>Factory</option>
                          <option value="Guest House" <?= $selected_property_category == 'Guest House' ? 'selected' : '' ?>>Guest House</option>
                          <option value="Hotel" <?= $selected_property_category == 'Hotel' ? 'selected' : '' ?>>Hotel</option>
                          <option value="Restaurant" <?= $selected_property_category == 'Restaurant' ? 'selected' : '' ?>>Restaurant</option>
                          <option value="Studio" <?= $selected_property_category == 'Studio' ? 'selected' : '' ?>>Studio</option>
                          <option value="Annex" <?= $selected_property_category == 'Annex' ? 'selected' : '' ?>>Annex</option>
                          <option value="Other" <?= $selected_property_category == 'Other' ? 'selected' : '' ?>>Other</option>
                      </select>
                      
                    </div>

                    <div class="col-md-6">
                      <label for="long_description">Advertisement Name<span class="requiredmsg"> <i class="fa-solid fa-star-of-life"></i> </span> </label>
                      <input type="text" name="name" id="name" value="<?= $service['data']['name']; ?>" class="form-control" required>
                    </div>
                    </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="">Land Size</label>
                        <input type="text" name="property_ad_Land_Size" id="property_ad_Land_size" class="form-control" value="<?= $service['data']['property_ad_Land_size']; ?>">
                    </div>

                    <div class="col-md-6">
                        <label for="">Built Property Size</label>
                        <input type="text" name="property_ad_Property_Size" id="property_ad_Property_Size" class="form-control" value="<?= $service['data']['property_ad_Property_Size']; ?>">
                    </div>
                </div>

                           

    <div class="row mb-3">
<div class="col-md-6">
    <?php
    // Prefer session preview if exists, else fall back to saved database image
    $previewThumbnail = isset($_SESSION['pending_property']['thumbnailImage'])
        ? $_SESSION['pending_property']['thumbnailImage']
        : (!empty($service['data']['property_ad_thumnail_image'])
            ? $service['data']['property_ad_thumnail_image']
            : null);
    ?>

    <label for="image">
        Thumbnail Image [Max size: 2MB (JPG, JPEG, PNG only)]
        <span class="requiredmsg"><i class="fa-solid fa-star-of-life"></i></span>
    </label>

    <input
        type="file"
        name="thumbnailImage"
        id="image"
        class="form-control"
        accept="image/jpeg,image/png,image/jpg"
        onchange="validateAndPreviewThumbnail(event)"
        <?= $previewThumbnail ? '' : 'required' ?>
    >

    <small id="thumbError" style="color:red; display:none; margin-top:5px;"></small>

    <!-- ✅ Preview / Current image -->
    <div id="imagePreviewContainer"
         style="margin-top:10px; position:relative; <?= $previewThumbnail ? '' : 'display:none;' ?>">
        <img id="imagePreview"
             src="<?= $previewThumbnail ? ($previewThumbnail) : '#' ?>"
             alt="Thumbnail Preview"
             style="max-width:150px; border:1px solid #ccc; border-radius:6px;">
    </div>
</div>

<script>
(function(){
    const MAX_BYTES = 2 * 1024 * 1024; // 2MB
    const input = document.getElementById('image');
    const errorEl = document.getElementById('thumbError');
    const previewContainer = document.getElementById('imagePreviewContainer');
    const previewImage = document.getElementById('imagePreview');
    const form = input.closest('form');

    function showError(msg) {
        errorEl.textContent = msg;
        errorEl.style.display = 'block';
    }
    function hideError() {
        errorEl.textContent = '';
        errorEl.style.display = 'none';
    }

    window.validateAndPreviewThumbnail = function(event) {
        const file = event.target.files && event.target.files[0];
        hideError();

        if (!file) return;

        // Type check
        const allowedTypes = ["image/jpeg", "image/png", "image/jpg"];
        if (!allowedTypes.includes(file.type)) {
            showError('Only JPG, JPEG, and PNG images are allowed.');
            input.value = '';
            return;
        }

        // Size check
        if (file.size > MAX_BYTES) {
            showError(`File is too large (${(file.size / 1024 / 1024).toFixed(2)} MB). Max 2 MB allowed.`);
            input.value = '';
            return;
        }

        // ✅ Show preview
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImage.src = e.target.result;
            previewContainer.style.display = 'block';
            hideError();
        };
        reader.readAsDataURL(file);
    };

    // ✅ Extra safeguard: recheck on form submit
    if (form) {
        form.addEventListener('submit', function(e) {
            const file = input.files && input.files[0];
            if (!file) return; // no new file — allow existing

            if (file.size > MAX_BYTES) {
                e.preventDefault();
                showError('Selected file exceeds 2 MB limit.');
                input.value = '';
                return false;
            }

            const allowedTypes = ["image/jpeg", "image/png", "image/jpg"];
            if (!allowedTypes.includes(file.type)) {
                e.preventDefault();
                showError('Only JPG, JPEG, and PNG images are allowed.');
                input.value = '';
                return false;
            }
        });
    }
})();
</script>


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
                                        <div class="col-md-6">
                         <?php
                         // Calculate existing image sizes (in bytes)
                         $existingImageSizes = [];
                         if (!empty($existingImages)) {
                             foreach ($existingImages as $image) {
                                 $imagePath = './' . $image;
                                 $existingImageSizes[] = file_exists($imagePath) ? filesize($imagePath) : 0;
                             }
                         }
                         ?>
                         
                         <script>
                             // Pass PHP data to JavaScript
                             const existingImageSizes = <?= json_encode($existingImageSizes) ?>;
                         </script>
                     
                         <label for="images">Images [Max count: 10 images (JPG, JPEG, PNG only), Total size: ≤ 12 MB]</label>
                         <input type="file" name="fileImg[]" multiple id="images" class="form-control" accept="image/*" <?= empty($existingImages) ? 'required' : '' ?>>
                     
                         <!-- Warning Message -->
                         <small id="image-error" class="text-danger mt-1 d-block"></small>
                         <small id="image-info" class="text-muted mt-1 d-block"></small>
                     
                         <!-- Scrollable Image Preview Container -->
                         <div id="image-preview-container" class="mt-3">
                             <div id="image-preview" class="d-flex flex-nowrap overflow-auto">
                                 <?php 
                                 if (!empty($existingImages)) {
                                     foreach ($existingImages as $index => $image) { 
                                         $imagePath = './' . $image;
                                         $imageSize = isset($existingImageSizes[$index]) ? $existingImageSizes[$index] : 0;
                                 ?>
                                 <div class="image-preview-item existing-image" data-size="<?= $imageSize ?>">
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
                     
                     <style>
                     #image-preview {
                         gap: 10px;
                         padding: 10px 0;
                     }
                     
                     .image-preview-item {
                         position: relative;
                         flex-shrink: 0;
                         width: 120px;
                         height: 120px;
                     }
                     
                     .image-preview-item img {
                         width: 100%;
                         height: 100%;
                         object-fit: cover;
                         border-radius: 5px;
                         border: 2px solid #ddd;
                     }
                     
                     .remove-btn {
                         position: absolute;
                         top: -8px;
                         right: -8px;
                         background: #dc3545;
                         color: white;
                         border: none;
                         border-radius: 50%;
                         width: 25px;
                         height: 25px;
                         cursor: pointer;
                         font-size: 18px;
                         line-height: 1;
                         padding: 0;
                     }
                     
                     .remove-btn:hover {
                         background: #c82333;
                     }
                     
                     #image-preview-container {
                         max-width: 100%;
                     }
                     
                     #image-preview {
                         overflow-x: auto;
                         overflow-y: hidden;
                     }
                     </style>
                     
                     <script>
                     const maxSizeMB = 12;
                     const maxCount = 10;
                     const maxSizeBytes = maxSizeMB * 1024 * 1024;
                     
                     // Calculate total existing images and their size
                     function getExistingStats() {
                         const existingItems = document.querySelectorAll("#image-preview .existing-image");
                         let count = existingItems.length;
                         let size = 0;
                         existingItems.forEach(item => {
                             size += parseInt(item.getAttribute('data-size') || 0);
                         });
                         return { count, size };
                     }
                     
                     // Calculate new images size
                     function getNewImagesStats() {
                         const newItems = document.querySelectorAll("#image-preview .new-image");
                         let count = newItems.length;
                         let size = 0;
                         newItems.forEach(item => {
                             size += item.file ? item.file.size : 0;
                         });
                         return { count, size };
                     }
                     
                     // Format bytes to readable format
                     function formatBytes(bytes) {
                         if (bytes === 0) return '0 Bytes';
                         const k = 1024;
                         const sizes = ['Bytes', 'KB', 'MB'];
                         const i = Math.floor(Math.log(bytes) / Math.log(k));
                         return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
                     }
                     
                     // Update info display
                     function updateInfoDisplay() {
                         const existing = getExistingStats();
                         const newImg = getNewImagesStats();
                         const totalCount = existing.count + newImg.count;
                         const totalSize = existing.size + newImg.size;
                         
                         const infoEl = document.getElementById("image-info");
                         infoEl.textContent = `Current: ${totalCount}/${maxCount} images, ${formatBytes(totalSize)}/${maxSizeMB} MB`;
                     }
                     
                     document.getElementById("images").addEventListener("change", function (event) {
                         const input = event.target;
                         const files = Array.from(input.files);
                         const previewContainer = document.getElementById("image-preview");
                         const errorMsg = document.getElementById("image-error");
                     
                         errorMsg.textContent = "";
                     
                         const existing = getExistingStats();
                         const newImg = getNewImagesStats();
                         
                         let currentCount = existing.count + newImg.count;
                         let currentSize = existing.size + newImg.size;
                     
                         let acceptedFiles = [];
                         let skippedCount = 0;
                         let skippedBySize = 0;
                         let skippedByCount = 0;
                     
                         // Check each file one by one
                         for (const file of files) {
                             // Check if adding this file would exceed count limit
                             if (currentCount + 1 > maxCount) {
                                 skippedByCount++;
                                 skippedCount++;
                                 continue;
                             }
                     
                             // Check if adding this file would exceed size limit
                             if (currentSize + file.size > maxSizeBytes) {
                                 skippedBySize++;
                                 skippedCount++;
                                 continue;
                             }
                     
                             // File is acceptable
                             currentCount++;
                             currentSize += file.size;
                             acceptedFiles.push(file);
                         }
                     
                         // Display appropriate message
                         if (skippedCount > 0) {
                             let message = `${skippedCount} image(s) skipped: `;
                             let reasons = [];
                             if (skippedByCount > 0) reasons.push(`${skippedByCount} exceeded count limit (max ${maxCount})`);
                             if (skippedBySize > 0) reasons.push(`${skippedBySize} exceeded size limit (max ${maxSizeMB} MB)`);
                             message += reasons.join(', ');
                             errorMsg.textContent = message;
                         }
                     
                         // Add accepted images to preview
                         acceptedFiles.forEach(file => {
                             const reader = new FileReader();
                             reader.onload = function (e) {
                                 const div = document.createElement("div");
                                 div.classList.add("image-preview-item", "new-image");
                                 div.file = file;
                                 div.setAttribute('data-size', file.size);
                     
                                 const img = document.createElement("img");
                                 img.src = e.target.result;
                     
                                 const removeBtn = document.createElement("button");
                                 removeBtn.innerHTML = "×";
                                 removeBtn.classList.add("remove-btn");
                                 removeBtn.type = "button";
                     
                                 removeBtn.onclick = function () {
                                     div.remove();
                                     updateFileInput();
                                     updateInfoDisplay();
                                     // Clear error if we're back under limits
                                     const newStats = getExistingStats();
                                     const newImgStats = getNewImagesStats();
                                     if (newStats.count + newImgStats.count <= maxCount && 
                                         newStats.size + newImgStats.size <= maxSizeBytes) {
                                         errorMsg.textContent = "";
                                     }
                                 };
                     
                                 div.appendChild(img);
                                 div.appendChild(removeBtn);
                                 previewContainer.appendChild(div);
                                 
                                 updateInfoDisplay();
                             };
                             reader.readAsDataURL(file);
                         });
                     
                         // Rebuild file input after a short delay to ensure preview is ready
                         setTimeout(() => {
                             updateFileInput();
                             updateInfoDisplay();
                         }, 100);
                     
                         input.value = ""; // Clear input to allow re-selection
                     });
                     
                     // Rebuild file input with all valid new images
                     function updateFileInput() {
                         const input = document.getElementById("images");
                         const dataTransfer = new DataTransfer();
                     
                         document.querySelectorAll(".new-image").forEach(div => {
                             if (div.file) {
                                 dataTransfer.items.add(div.file);
                             }
                         });
                     
                         input.files = dataTransfer.files;
                         
                         // Update required attribute
                         const existing = getExistingStats();
                         const newImg = getNewImagesStats();
                         input.required = (existing.count + newImg.count) === 0;
                     }
                     
                     // Remove old images
                     function removeOldImage(button, imageName) {
                         const itemDiv = button.parentElement;
                         itemDiv.remove();
                     
                         const removedInput = document.getElementById("removedImages");
                         let removedFiles = removedInput.value ? JSON.parse(removedInput.value) : [];
                         removedFiles.push(imageName);
                         removedInput.value = JSON.stringify(removedFiles);
                         
                         updateInfoDisplay();
                         
                         // Clear error if we're back under limits
                         const errorMsg = document.getElementById("image-error");
                         const existing = getExistingStats();
                         const newImg = getNewImagesStats();
                         if (existing.count + newImg.count <= maxCount && 
                             existing.size + newImg.size <= maxSizeBytes) {
                             errorMsg.textContent = "";
                         }
                         
                         // Update required attribute
                         const input = document.getElementById("images");
                         input.required = (existing.count + newImg.count) === 0;
                     }
                     
                     // Initialize info display on page load
                     document.addEventListener('DOMContentLoaded', function() {
                         updateInfoDisplay();
                     });
                     </script>

                </div>


                <div class="row mb-3">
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
                    
                    <div class="col-md-6">
                        <label for="">Nearest Town<span class="requiredmsg"> <i class="fa-solid fa-star-of-life"></i> </span> </label>
                        <input type="text" name="property_ad_nearest_town" id="property_ad_nearest_town" class="form-control" value="<?= $service['data']['property_ad_nearest_town']; ?>" required>
                    </div>


                </div>


                <div class="row mb-3">
            
                    <div class="col-md-6">
                        <label for="">Pickup Address<span class="requiredmsg"> </span> </label>
                        <input type="text" name="Address" id="Address" class="form-control" value="<?= $service['data']['property_ad_address']; ?>">
                    </div>

                     <div class="col-md-6">
                      <label for="long_description">Price<span class="requiredmsg"> <i class="fa-solid fa-star-of-life"></i> </span> </label>
                      <input type="text" name="product_price" id="product_price" value="<?= $service['data']['price']; ?>" class="form-control" required>
                    </div>


                </div>


                <div class="row mb-3">
                    <div class="col-md-6">
                      <label for="status">Status (Checked=Hidden, Unchecked=Visible)</label><br>
                      <input type="checkbox" name="status" id="status" style="width:30px; height:30px;"<?= $service['data']['status'] == 1 ? 'checked' : ''; ?>>
                     </div>

                </div>
                <div class="row mb-3">
                <div class="col-md-12">
                      <label for="long_description">Google Map Embed Link <a href="https://youtu.be/hNV9wMXDOLk?si=csXw-tT9vrpV6Gth" class="embedhelp" target="_blank"> [Click here for a quick video guide]</a></label>
                      <textarea name="google_map_link" id="google_map_link" class="form-control" rows="4"><?= $service['data']['google_map']; ?></textarea>
                </div>
               </div>  
               <br>

                <div class="col-md-12">
                    <label for="meta_keyword">Other Detail</label>
                    <textarea name="other_detail" id="textarea" class="form-control" rows="7" style=" box-shadow: none !important;"><?= $service['data']['property_ad_other_detail']; ?></textarea>
                       <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
                       <script src="https://cdnjs.cloudflare.com/ajax/libs/emojionearea/3.4.2/emojionearea.min.js" ></script>

                      <script type="text/javascript">
                         $('#textarea').emojioneArea({
                             pickerPosition:'bottom'
                         });
                      </script>            
                </div>
                <?php include('custormer_update_detail.php') ?>
                <br>
    
                <div class="mb-3 text-end">
                    <button type="submit" name="propertyupdateService" id="updatebutton" class="btn btn-primary">Apply</button>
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
                              ⏳ This may take up to 1 minute<br>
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
