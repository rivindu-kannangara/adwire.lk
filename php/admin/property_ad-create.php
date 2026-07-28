<?php include('includes/header.php'); ?>
<?php

include('sec.php');
?>

<head>
<link rel="stylesheet" href="../../css/addsettings.css?v=<?php echo time(); ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/emojionearea/3.4.2/emojionearea.min.css"/>
<title>Property Advertisement | Adwire.lk</title>

</head>

<?php include('includes/navbar.php'); 
$old_input = $_SESSION['old_input'] ?? [];
?>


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
               <h4 class="mb-0">Advertisement Details</h4>
               <a href="categories.php" class="btn btn-danger">Back</a>
            </div>
   <div class="row mb-3">
   <div class="col-md-6">
        <label for="property_ad_category">Select Property Type <span class="requiredmsg"><i class="fa-solid fa-star-of-life"></i></span></label>
        <select name="property_ad_category" id="property_ad_category" class="form-control" >
            <option value="House Sale" <?php if (($old_input['property_ad_category'] ?? '') === 'House Sale') echo 'selected'; ?>>House Sale</option>
            <option value="House Rent" <?php if (($old_input['property_ad_category'] ?? '') === 'House Rent') echo 'selected'; ?>>House Rent</option>
            <option value="Apartment" <?php if (($old_input['property_ad_category'] ?? '') === 'Apartment') echo 'selected'; ?>>Apartment</option>
            <option value="Lands Sale" <?php if (($old_input['property_ad_category'] ?? '') === 'Lands Sale') echo 'selected'; ?>>Lands Sale</option>
            <option value="Lands Rent" <?php if (($old_input['property_ad_category'] ?? '') === 'Lands Rent') echo 'selected'; ?>>Lands Rent</option>
            <option value="Rooms" <?php if (($old_input['property_ad_category'] ?? '') === 'Rooms') echo 'selected'; ?>>Rooms</option>
            <option value="Villas" <?php if (($old_input['property_ad_category'] ?? '') === 'Villas') echo 'selected'; ?>>Villas</option>
            <option value="Bungalow" <?php if (($old_input['property_ad_category'] ?? '') === 'Bungalow') echo 'selected'; ?>>Bungalow</option>
            <option value="Holiday Home" <?php if (($old_input['property_ad_category'] ?? '') === 'Holiday Home') echo 'selected'; ?>>Holiday Home</option>
            <option value="Office" <?php if (($old_input['property_ad_category'] ?? '') === 'Office') echo 'selected'; ?>>Office</option>
            <option value="Commercial Building" <?php if (($old_input['property_ad_category'] ?? '') === 'Commercial Building') echo 'selected'; ?>>Commercial Building</option>
            <option value="Shop" <?php if (($old_input['property_ad_category'] ?? '') === 'Shop') echo 'selected'; ?>>Shop</option>
            <option value="Warehouse" <?php if (($old_input['property_ad_category'] ?? '') === 'Warehouse') echo 'selected'; ?>>Warehouse</option>
            <option value="Factory" <?php if (($old_input['property_ad_category'] ?? '') === 'Factory') echo 'selected'; ?>>Factory</option>
            <option value="Guest House" <?php if (($old_input['property_ad_category'] ?? '') === 'Guest House') echo 'selected'; ?>>Guest House</option>
            <option value="Hotel" <?php if (($old_input['property_ad_category'] ?? '') === 'Hotel') echo 'selected'; ?>>Hotel</option>
            <option value="Restaurant" <?php if (($old_input['property_ad_category'] ?? '') === 'Restaurant') echo 'selected'; ?>>Restaurant</option>
            <option value="Studio" <?php if (($old_input['property_ad_category'] ?? '') === 'Studio') echo 'selected'; ?>>Studio</option>
            <option value="Annex" <?php if (($old_input['property_ad_category'] ?? '') === 'Annex') echo 'selected'; ?>>Annex</option>
            <option value="Other" <?php if (($old_input['property_ad_category'] ?? '') === 'Other') echo 'selected'; ?>>Other</option>

        </select>
</div>

<div class="col-md-6">
        <label for="long_description">Advertisement Name<span class="requiredmsg"><i class="fa-solid fa-star-of-life"></i></span></label>
        <input type="text" name="name" id="name" placeholder="Example: Tasty World / Sri Lanka Villa" value="<?php echo ($old_input['name'] ?? ''); ?>" class="form-control" required>
   
    </div>
</div>

   <div class="row mb-3">
   <div class="col-md-6">
        <label for="long_description">Land size<span class="requiredmsg"></label>
        <input type="text" name="property_ad_Land_size" placeholder="Example: 40 perches / 1 acre" id="Land_size" value="<?php echo ($old_input['property_ad_Land_size'] ?? ''); ?>" class="form-control">
   
    </div>
    <div class="col-md-6">
        <label for="long_description">Built Property Size</label>
        <input type="text" name="property_ad_Property_Size" placeholder="Example: 900 sq. ft." id="Property_Size" value="<?php echo ($old_input['property_ad_Property_Size'] ?? ''); ?>" class="form-control">
   
    </div>
   </div>

        <div class="row mb-3">
                <?php
                $previewThumbnail = isset($_SESSION['pending_property']['thumbnailImage']) ? $_SESSION['pending_property']['thumbnailImage'] : null;
                ?>
               <div class="col-md-6">
                     <label for="image">
                         Thumbnail Image [Max size: 2MB (JPG, JPEG, PNG only)]
                         <span class="requiredmsg"><i class="fa-solid fa-star-of-life"></i></span>
                     </label>
                     <input 
                         type="file" 
                         name="thumbnailImage" 
                         id="image" 
                         class="form-control" 
                         accept="image/*" 
                         onchange="validateAndPreviewImage(event)" 
                         <?= !empty($_SESSION['pending_property']['thumbnailImage']) ? '' : 'required' ?>
                     >
                 
                     <!-- 🆕 Added: inline error message area -->
                     <small id="imageError" style="color:red; display:none; margin-top:5px;"></small>
                 
                     <div id="imagePreviewContainer" style="margin-top: 10px; position: relative; <?= $previewThumbnail ? '' : 'display: none;' ?>">
                         <img id="imagePreview" src="<?= $previewThumbnail ? ($previewThumbnail) : '#' ?>" alt="Preview">
                     </div>
                </div>
                
                <script>
                 function validateAndPreviewImage(event) {
                     const fileInput = event.target;
                     const file = fileInput.files[0];
                     const errorEl = document.getElementById('imageError');
                     const previewContainer = document.getElementById('imagePreviewContainer');
                     const previewImage = document.getElementById('imagePreview');
                 
                     errorEl.style.display = 'none';
                     errorEl.textContent = '';
                 
                     if (!file) return;
                 
                     // 🔸 Size limit: 2 MB
                     if (file.size > 2 * 1024 * 1024) {
                         errorEl.textContent = '❌ File is too large! Please upload an image under 2MB.';
                         errorEl.style.display = 'block';
                         fileInput.value = '';
                         previewContainer.style.display = 'none';
                         previewImage.src = '#';
                         return;
                     }
                 
                     // 🔸 File type check
                     const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
                     if (!allowedTypes.includes(file.type)) {
                         errorEl.textContent = '❌ Invalid file type! Only JPG, JPEG, and PNG are allowed.';
                         errorEl.style.display = 'block';
                         fileInput.value = '';
                         previewContainer.style.display = 'none';
                         previewImage.src = '#';
                         return;
                     }
                 
                     // ✅ Show preview
                     const reader = new FileReader();
                     reader.onload = function(e) {
                         previewImage.src = e.target.result;
                         previewContainer.style.display = 'block';
                     };
                     reader.readAsDataURL(file);
                 }
                 </script>
        
                <div class="col-md-6">
                     <?php
                     $imagePaths = $_SESSION['pending_property']['images'] ?? [];
                     ?>
<?php foreach ($imagePaths as $path): ?>
        <input type="hidden" name="existing_images[]" value="<?= ($path) ?>">
    <?php endforeach; ?>
    
    <label for="images">
        Images [Max count: 10 images (JPG, JPEG, PNG only, total ≤ 12 MB)]
        <span class="requiredmsg"><i class="fa-solid fa-star-of-life"></i></span>
    </label>

    <div class="form-group">
        <input 
            type="file" 
            name="images[]" 
            multiple 
            id="images" 
            class="form-control" 
            accept="image/*" 
            <?= empty($imagePaths) ? 'required' : '' ?>
        >
        <small id="file-display" class="form-text text-muted">No files chosen</small>
        <small id="count-display" class="form-text text-muted"></small>
        <small id="upload-error" class="text-danger mt-2" style="display:none;"></small>
    </div>

    <div id="image-preview" style="display:flex; flex-wrap:wrap; gap:8px;"></div>
</div>

<script>
let selectedFiles = []; // Store new File objects
let hasExistingImages = <?= !empty($imagePaths) ? 'true' : 'false' ?>;
const MAX_TOTAL_SIZE = 12 * 1024 * 1024; // 12 MB
const MAX_TOTAL_IMAGES = 10; // Maximum 9 images

document.addEventListener('DOMContentLoaded', function() {
    updateFileInputDisplay();
    updatePreview();

    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            const totalFiles = selectedFiles.length + document.querySelectorAll('input[name="existing_images[]"]').length;
            if (totalFiles === 0) {
                e.preventDefault();
                showError('Please upload at least one image');
                return false;
            }

            if (this.getAttribute('data-submitting') === 'true') {
                e.preventDefault();
                return false;
            }

            this.setAttribute('data-submitting', 'true');
            return true;
        });
    }
});

document.getElementById("images").addEventListener("change", function(event) {
    const newFiles = Array.from(event.target.files);
    const existingFileNames = Array.from(document.querySelectorAll('input[name="existing_images[]"]'))
        .map(input => input.value.substring(input.value.lastIndexOf('/') + 1));

    // Calculate current total images
    const currentExistingCount = document.querySelectorAll('input[name="existing_images[]"]').length;
    const currentTotalImages = currentExistingCount + selectedFiles.length;
    
    let addedFiles = 0;
    let skippedFiles = 0;
    let totalSize = selectedFiles.reduce((sum, f) => sum + f.size, 0);

    newFiles.forEach(file => {
        // Check if we've reached the maximum limit
        if (currentTotalImages + addedFiles >= MAX_TOTAL_IMAGES) {
            skippedFiles++;
            return; // Skip this file
        }

        const isDuplicateInSelection = selectedFiles.some(existingFile =>
            existingFile.name === file.name &&
            existingFile.size === file.size &&
            existingFile.lastModified === file.lastModified
        );

        const isDuplicateInExisting = existingFileNames.includes(file.name);

        if (!isDuplicateInSelection && !isDuplicateInExisting) {
            totalSize += file.size;
            if (totalSize > MAX_TOTAL_SIZE) {
                showError('Total image size reached 12 MB limit. Cannot add more images');
                totalSize -= file.size; // revert last addition
                skippedFiles++;
                return; // skip this file
            }
            selectedFiles.push(file);
            addedFiles++;
        } else {
            skippedFiles++;
        }
    });

    // Show appropriate messages
    if (skippedFiles > 0) {
        let message = `${skippedFiles} file(s) skipped. `;
        if (currentTotalImages + addedFiles >= MAX_TOTAL_IMAGES) {
            message += `Maximum ${MAX_TOTAL_IMAGES} images allowed.`;
            showError(`You have reached the maximum of ${MAX_TOTAL_IMAGES} images.`);
        } else if (skippedFiles === newFiles.length) {
            message += 'Files were duplicates or exceeded size limit.';
        }
        alert(message);
    }

    updatePreview();
    updateFileInputDisplay();
});

function showError(message) {
    const errorEl = document.getElementById('upload-error');
    errorEl.textContent = message;
    errorEl.style.display = 'block';
    
    // Auto hide error after 5 seconds
    setTimeout(hideError, 5000);
}

function hideError() {
    const errorEl = document.getElementById('upload-error');
    errorEl.style.display = 'none';
}

function updatePreview() {
    const previewContainer = document.getElementById("image-preview");
    previewContainer.innerHTML = "";

    const existingInputs = document.querySelectorAll('input[name="existing_images[]"]');
    hasExistingImages = existingInputs.length > 0;

    // Display existing images first
    existingInputs.forEach((input) => {
        const imagePath = input.value;
        const imgContainer = document.createElement("div");
        imgContainer.className = "image-container";
        imgContainer.style.cssText = "position:relative;margin:5px;display:inline-block;";

        const img = document.createElement("img");
        img.src = imagePath;
        img.style.cssText = "width:100px;height:100px;object-fit:cover;border:1px solid #ccc;";
        img.onerror = function() {
            this.style.opacity = '0.5';
            this.style.border = '1px dashed red';
            this.title = 'Image not found';
        };

        const removeBtn = document.createElement("button");
        removeBtn.innerHTML = "&times;";
        removeBtn.type = "button";
        removeBtn.style.cssText = `
            position:absolute;
            top:-1px;
            right:-2px;
            width:24px;
            height:24px;
            background:#f44336;
            color:white;
            border:none;
            border-radius:50%;
            cursor:pointer;
            font-size:14px;
            display:flex;
            align-items:center;
            justify-content:center;
        `;

        removeBtn.onclick = async function(e) {
            e.preventDefault();
            e.stopPropagation();
            if (!confirm('Are you sure you want to permanently delete this image?')) return;

            removeBtn.disabled = true;
            removeBtn.innerHTML = '<span style="display:inline-block;width:12px;height:12px;border:2px solid transparent;border-top-color:white;border-radius:50%;animation:spin 1s linear infinite"></span>';

            try {
                const response = await fetch('property_delete_temp_image.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ image: imagePath })
                });

                if (response.redirected && response.url.includes('login.php')) {
                    window.location.href = 'login.php';
                    return;
                }

                const data = await response.json();
                if (data.success) {
                    imgContainer.remove();
                    input.remove();

                    const removedInput = document.createElement('input');
                    removedInput.type = 'hidden';
                    removedInput.name = 'removed_images[]';
                    removedInput.value = imagePath;
                    document.querySelector('form').appendChild(removedInput);

                    updateFileInputDisplay();
                    hideError();
                } else {
                    alert(data.error || "Error deleting image.");
                }
            } catch (error) {
                alert("An error occurred: " + error);
            } finally {
                removeBtn.disabled = false;
                removeBtn.innerHTML = "&times;";
            }
        };

        imgContainer.appendChild(img);
        imgContainer.appendChild(removeBtn);
        previewContainer.appendChild(imgContainer);
    });

    // Display new image previews (limited to 9 total)
    const existingCount = existingInputs.length;
    const availableSlots = MAX_TOTAL_IMAGES - existingCount;
    
    // Ensure we don't exceed available slots
    const filesToDisplay = selectedFiles.slice(0, availableSlots);
    
    filesToDisplay.forEach((file, index) => {
        const imgContainer = document.createElement("div");
        imgContainer.className = "image-container";
        imgContainer.style.cssText = "position:relative;margin:5px;display:inline-block;";

        const img = document.createElement("img");
        const reader = new FileReader();
        reader.onload = function(e) {
            img.src = e.target.result;
        };
        reader.readAsDataURL(file);
        img.style.cssText = "width:100px;height:100px;object-fit:fill;border:1px solid #ccc;";

        const removeBtn = document.createElement("button");
        removeBtn.innerHTML = "&times;";
        removeBtn.type = "button";
        removeBtn.style.cssText = `
            position:absolute;
            top:-8px;
            right:-8px;
            width:24px;
            height:24px;
            background:#f44336;
            color:white;
            border:none;
            border-radius:50%;
            cursor:pointer;
            font-size:14px;
            display:flex;
            align-items:center;
            justify-content:center;
        `;

        removeBtn.onclick = function() {
            if (confirm('Remove this image from selection?')) {
                // Remove from selectedFiles using the actual index in the full array
                const actualIndex = selectedFiles.indexOf(file);
                if (actualIndex > -1) {
                    selectedFiles.splice(actualIndex, 1);
                }
                updatePreview();
                updateFileInputDisplay();
                hideError();
            }
        };

        imgContainer.appendChild(img);
        imgContainer.appendChild(removeBtn);
        previewContainer.appendChild(imgContainer);
    });

    // Update the actual file input with only the files that are within the limit
    const dataTransfer = new DataTransfer();
    const filesToKeep = selectedFiles.slice(0, availableSlots);
    filesToKeep.forEach(file => dataTransfer.items.add(file));
    document.getElementById("images").files = dataTransfer.files;
    
    // Update selectedFiles to only include files within the limit
    selectedFiles = filesToKeep;
    
    updateFileInputDisplay();
}

function updateFileInputDisplay() {
    const fileDisplay = document.getElementById("file-display");
    const countDisplay = document.getElementById("count-display");
    const existingCount = document.querySelectorAll('input[name="existing_images[]"]').length;
    const totalFiles = selectedFiles.length + existingCount;
    
    fileDisplay.textContent = totalFiles > 0
        ? `${totalFiles} file${totalFiles !== 1 ? 's' : ''} selected`
        : "No files chosen";
    
    countDisplay.textContent = `${totalFiles}/${MAX_TOTAL_IMAGES} images`;
    
    // Change color when approaching or reaching limit
    if (totalFiles >= MAX_TOTAL_IMAGES) {
        countDisplay.className = "form-text text-danger";
        countDisplay.innerHTML = `<strong>${totalFiles}/${MAX_TOTAL_IMAGES} images - Maximum reached!</strong>`;
    } else if (totalFiles >= MAX_TOTAL_IMAGES - 2) {
        countDisplay.className = "form-text text-warning";
    } else {
        countDisplay.className = "form-text text-muted";
    }

    document.getElementById("images").required = !hasExistingImages;
}

// Spinner animation CSS
const style = document.createElement("style");
style.textContent = `
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}`;
document.head.appendChild(style);
</script>
        </div>

   <div class="row mb-3">
    <div class="col-md-6">
        <label for="long_description">Price<span class="requiredmsg"><i class="fa-solid fa-star-of-life"></i></span></label>
        <input type="text" name="product_price" id="product_price" placeholder="Example: 10 Million" value="<?php echo ($old_input['product_price'] ?? ''); ?>" class="form-control" required>
    </div>
<div class="col-md-6">
     <label for="long_description">Select District<span class="requiredmsg"><i class="fa-solid fa-star-of-life"></i></span></label>
     <select name="distric" class="form-control">
        <option value="Ampara" <?php if (($old_input['distric'] ?? '') === 'Ampara') echo 'selected'; ?>>Ampara</option>
        <option value="Anuradhapura" <?php if (($old_input['distric'] ?? '') === 'Anuradhapura') echo 'selected'; ?>>Anuradhapura</option>
        <option value="Badulla" <?php if (($old_input['distric'] ?? '') === 'Badulla') echo 'selected'; ?>>Badulla</option>
        <option value="Batticaloa" <?php if (($old_input['distric'] ?? '') === 'Batticaloa') echo 'selected'; ?>>Batticaloa</option>
        <option value="Colombo" <?php if (($old_input['distric'] ?? '') === 'Colombo') echo 'selected'; ?>>Colombo</option>
        <option value="Galle" <?php if (($old_input['distric'] ?? '') === 'Galle') echo 'selected'; ?>>Galle</option>
        <option value="Gampaha" <?php if (($old_input['distric'] ?? '') === 'Gampaha') echo 'selected'; ?>>Gampaha</option>
        <option value="Hambantota" <?php if (($old_input['distric'] ?? '') === 'Hambantota') echo 'selected'; ?>>Hambantota</option>
        <option value="Jaffna" <?php if (($old_input['distric'] ?? '') === 'Jaffna') echo 'selected'; ?>>Jaffna</option>
        <option value="Kalutara" <?php if (($old_input['distric'] ?? '') === 'Kalutara') echo 'selected'; ?>>Kalutara</option>
        <option value="Kandy" <?php if (($old_input['distric'] ?? '') === 'Kandy') echo 'selected'; ?>>Kandy</option>
        <option value="Kegalle" <?php if (($old_input['distric'] ?? '') === 'Kegalle') echo 'selected'; ?>>Kegalle</option>
        <option value="Kilinochchi" <?php if (($old_input['distric'] ?? '') === 'Kilinochchi') echo 'selected'; ?>>Kilinochchi</option>
        <option value="Kurunegala" <?php if (($old_input['distric'] ?? '') === 'Kurunegala') echo 'selected'; ?>>Kurunegala</option>
        <option value="Mannar" <?php if (($old_input['distric'] ?? '') === 'Mannar') echo 'selected'; ?>>Mannar</option>
        <option value="Matale" <?php if (($old_input['distric'] ?? '') === 'Matale') echo 'selected'; ?>>Matale</option>
        <option value="Matara" <?php if (($old_input['distric'] ?? '') === 'Matara') echo 'selected'; ?>>Matara</option>
        <option value="Monaragala" <?php if (($old_input['distric'] ?? '') === 'Monaragala') echo 'selected'; ?>>Monaragala</option>
        <option value="Mullaitivu" <?php if (($old_input['distric'] ?? '') === 'Mullaitivu') echo 'selected'; ?>>Mullaitivu</option>
        <option value="Nuwara Eliya" <?php if (($old_input['distric'] ?? '') === 'Nuwara Eliya') echo 'selected'; ?>>Nuwara Eliya</option>
        <option value="Polonnaruwa" <?php if (($old_input['distric'] ?? '') === 'Polonnaruwa') echo 'selected'; ?>>Polonnaruwa</option>
        <option value="Puttalam" <?php if (($old_input['distric'] ?? '') === 'Puttalam') echo 'selected'; ?>>Puttalam</option>
        <option value="Ratnapura" <?php if (($old_input['distric'] ?? '') === 'Ratnapura') echo 'selected'; ?>>Ratnapura</option>
        <option value="Trincomalee" <?php if (($old_input['distric'] ?? '') === 'Trincomalee') echo 'selected'; ?>>Trincomalee</option>
        <option value="Vavuniya" <?php if (($old_input['distric'] ?? '') === 'Vavuniya') echo 'selected'; ?>>Vavuniya</option>
    </select>

 </div>

 </div>

   <div class="row mb-3">
       <div class="col-md-6">
        <label for="long_description">Nearest Town<span class="requiredmsg"><i class="fa-solid fa-star-of-life"></i></span></label>
        <input type="text" name="property_ad_nearest_town" placeholder="Example: Colombo" value="<?php echo ($old_input['property_ad_nearest_town'] ?? ''); ?>" id="property_ad_nearest_town" class="form-control" required>
   
    </div>
    <div class="col-md-6">
        <label for="long_description">Pickup Address<span class="requiredmsg"></span></label>
        <input type="text" name="Address" id="Address" placeholder="Example: 123 Galle Road, Colombo 03" value="<?php echo ($old_input['Address'] ?? ''); ?>" class="form-control">
    </div>

 
</div>
       <div class="row mb-3">

            <div class="col-md-12">
                   <label for="meta_keyword">Google Map Embed Link <a href="https://youtu.be/hNV9wMXDOLk?si=csXw-tT9vrpV6Gth" class="embedhelp" target="_blank"> [Click here for a quick video guide]</a></label>
                   <textarea name="google_map_link" class="form-control" placeholder="Example:  <iframe>........</iframe>" rows="4" style=" box-shadow: none !important;"><?php echo ($old_input['google_map_link'] ?? ''); ?></textarea>
            </div>
        </div>
      <div class="row mb-3">

          <div class="col-md-12">
                  <label for="meta_keyword">Other Detail</label>
                  <textarea name="other_detail" id="textarea" class="form-control" rows="8" style=" box-shadow: none !important;"><?php echo ($old_input['other_detail'] ?? ''); ?></textarea>
                    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/emojionearea/3.4.2/emojionearea.min.js" ></script>

        <script type="text/javascript">
            $('#textarea').emojioneArea({
                pickerPosition:'bottom'
            });
         </script>
                </div>
      </div>

  <?php
      $adcount = 0;
      if (isset($publisher_id)) {
          $stmt = $conn->prepare("SELECT COUNT(*) as total FROM property WHERE publisher_id = ?");
          $stmt->bind_param("i", $publisher_id);
          $stmt->execute();
          $result = $stmt->get_result();
          $row = $result->fetch_assoc();
          $adcount = (int)$row['total'];
      }
      ?>
      
      <?php if ($adcount < 10): ?>
          <div class="alert alert-success mb-3">
              You can post this ad-free.
          </div>
      <?php else: ?>
           <?php include('price.php'); ?>
      
      <?php endif; ?>

       <br> 
    <div class="card-header">
        <label for="meta_keyword">Today</label>
       <h5 name="date" id="date"><?php echo date("Y.m.d"); ?></h5>
    </div>

     <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

<div class="mb-3 text-end">
        <button type="submit" name="property_ad_save" id="nextbutton" class="btn">Next</button>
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
        ⏳ This may take up to 2 minute<br>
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
    </div>
    <?php unset($_SESSION['old_input']); ?>

</form>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>
<script src="../../js/thumbnail.js"></script>
