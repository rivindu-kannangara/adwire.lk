<?php include('includes/header.php'); ?>
<?php

include('sec.php');
?>

<head>
<link rel="stylesheet" href="../../css/addsettings.css?v=<?php echo time(); ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/emojionearea/3.4.2/emojionearea.min.css"/>
<title>Vehicle Advertisement | Adwire.lk</title>

</head>

<?php include('includes/navbar.php'); 
$old_input = $_SESSION['old_input'] ?? [];
?>


<div class="row">

    <div class="card-body">

      <?= alertMessage(); ?>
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
                 <label for="vehicle_ad_category"> Select Vehicle Type<span class="requiredmsg"><i class="fa-solid fa-star-of-life"></i></span></label>
                   <select name="vehicle_ad_category" id="vehicle_ad_category" class="form-control" required>
                       <option value="Car" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Car') echo 'selected'; ?>>Car</option>
                       <option value="Three-Wheelers (Tuk-Tuks)" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Three-Wheelers (Tuk-Tuks)') echo 'selected'; ?>>Three-Wheelers (Tuk-Tuks)</option>
                       <option value="Motorcycles and Scooters" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Motorcycles and Scooters') echo 'selected'; ?>>Motorcycles and Scooters</option>
                       <option value="Van" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Van') echo 'selected'; ?>>Van</option>
                       <option value="SUV" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'SUV') echo 'selected'; ?>>SUV</option>
                       <option value="Pickup" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Pickup') echo 'selected'; ?>>Pickup</option>
                       <option value="Truck" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Truck') echo 'selected'; ?>>Truck</option>
                       <option value="Agricultural Vehicle" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Agricultural Vehicle') echo 'selected'; ?>>Agricultural Vehicle</option>
                       <option value="Tractor" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Tractor') echo 'selected'; ?>>Tractor</option>
                       <option value="Construction Vehicle" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Construction Vehicle') echo 'selected'; ?>>Construction Vehicle</option>
                       <option value="Forklift" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Forklift') echo 'selected'; ?>>Forklift</option>
                       <option value="Trailer" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Trailer') echo 'selected'; ?>>Trailer</option>
                       <option value="Boat" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Boat') echo 'selected'; ?>>Boat</option>
                       <option value="ATV" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'ATV') echo 'selected'; ?>>ATV</option>
                       <option value="Golf Cart" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Golf Cart') echo 'selected'; ?>>Golf Cart</option>
                       <option value="Caravan" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Caravan') echo 'selected'; ?>>Caravan</option>
                       <option value="Other" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Other') echo 'selected'; ?>>Other</option>
                   </select>
                </div>

               <div class="col-md-6">
                 <label for="long_description">Advertisement Name<span class="requiredmsg"><i class="fa-solid fa-star-of-life"></i></span></label>
                 <input type="text" name="advertisement_name" id="brand" placeholder="Example: Toyota CHR..." value="<?php echo ($old_input['advertisement_name'] ?? ''); ?>" class="form-control" required>
               </div>
            </div>

            <div class="row mb-3">
                
                <div class="col-md-6">
                 <label for="long_description">Brand Name<span class="requiredmsg"><i class="fa-solid fa-star-of-life"></i></span></label>
                 <input type="text" name="brand" id="brand" placeholder="Example: Toyota, Tvs, Tata, Bajaj..." value="<?php echo ($old_input['brand'] ?? ''); ?>" class="form-control" required>
               </div>
                <div class="col-md-6">
                  <label for="long_description">Vehicle Model<span class="requiredmsg"><i class="fa-solid fa-star-of-life"></i></span></label>
                  <input type="text" name="name" placeholder="Example: Axio, Caravan, Pulsar 150, RE (4-stroke), FZ-S" id="vehicle_model" value="<?php echo ($old_input['name'] ?? ''); ?>" class="form-control" required>
                </div>
            
            
          
              
            </div>
            
           <div class="row mb-3">
               
                <div class="col-md-6">
                  <label for="long_description">Edition Name<span class="requiredmsg"><i class="fa-solid fa-star-of-life"></i></span></label>
                  <input type="text" name="Vehicle_Edition" placeholder="Example: RS / ST / R-Line / AMG / M Sport" id="Vehicle_Edition" value="<?php echo ($old_input['Vehicle_Edition'] ?? ''); ?>" class="form-control" required>
                </div>
               
                <div class="col-md-6">
                  <label for="long_description">Price<span class="requiredmsg"><i class="fa-solid fa-star-of-life"></i></span></label>
                  <input type="text" name="product_price" placeholder="Example: 10 000000.00" value="<?php echo ($old_input['product_price'] ?? ''); ?>" id="product_price" class="form-control" required>
               </div>
               
               
             
            </div>
       <div class="row mb-3">
                
            <div class="col-md-6">
                 <label for="Fuel_Type">Engine Fuel<span class="requiredmsg"><i class="fa-solid fa-star-of-life"></i></span></label>
                   <select name="Fuel_Type" id="Fuel_Type" class="form-control" required>
                       <option value="Petrol" <?php if (($old_input['Fuel_Type'] ?? '') === 'Petrol') echo 'selected'; ?>>Petrol</option>
                       <option value="Diesel" <?php if (($old_input['Fuel_Type'] ?? '') === 'Diesel') echo 'selected'; ?>>Diesel</option>
                       <option value="Hybrid" <?php if (($old_input['Fuel_Type'] ?? '') === 'Hybrid') echo 'selected'; ?>>Hybrid</option>
                       <option value="Plug-in Hybrid" <?php if (($old_input['Fuel_Type'] ?? '') === 'Plug-in Hybrid') echo 'selected'; ?>>Plug-in Hybrid</option>
                       <option value="Electric" <?php if (($old_input['Fuel_Type'] ?? '') === 'Electric') echo 'selected'; ?>>Electric</option>
                       <option value="CNG" <?php if (($old_input['Fuel_Type'] ?? '') === 'CNG') echo 'selected'; ?>>CNG</option>
                   </select>
                </div>
               <div class="col-md-6">
                   <label for="long_description">Manufacture Year<span class="requiredmsg"><i class="fa-solid fa-star-of-life"></i></span></label>
                   <input type="text" name="manufactured_year" placeholder="Example: 2025" value="<?php echo ($old_input['manufactured_year'] ?? ''); ?>" id="manufactured_year" class="form-control" required>
               </div>
               
              
        </div>

        <div class="row mb-3">
                <div class="col-md-6">
                 <label for="condition">Condition<span class="requiredmsg"><i class="fa-solid fa-star-of-life"></i></span></label>
                   <select name="condition" id="condition" class="form-control" required>
                       <option value="Used" <?php if (($old_input['condition'] ?? '') === 'Used') echo 'selected'; ?>>Used</option>
                       <option value="Brand New" <?php if (($old_input['condition'] ?? '') === 'Brand New') echo 'selected'; ?>>Brand New</option>
                       <option value="Reconditioned" <?php if (($old_input['condition'] ?? '') === 'Reconditioned') echo 'selected'; ?>>Reconditioned</option>
                   </select>
                </div>
               <div class="col-md-6">
                    <label for="meta_title">Engine Capasity<span class="requiredmsg"><i class="fa-solid fa-star-of-life"></i></span></label>
                    <input type="text" name="engine_capacity" placeholder="Example: 155cc" value="<?php echo ($old_input['engine_capacity'] ?? ''); ?>" id="engine_capacity" class="form-control" required>
                </div>
        
        </div>

        <div class="row mb-3">
                <div class="col-md-6">
                    <label for="meta_keyword">Mileage driven<span class="requiredmsg"><i class="fa-solid fa-star-of-life"></i></span></label>
                    <input type="text" name="Mileages" id="Mileages" placeholder="Example: 100km" value="<?php echo ($old_input['Mileages'] ?? ''); ?>" class="form-control" required>
                </div>
                
                <div class="col-md-6">
                    <label for="meta_keyword">Colour</label>
                    <input type="text" name="colour" id="colour" placeholder="Example: Black" value="<?php echo ($old_input['colour'] ?? ''); ?>" class="form-control">
                </div>
                
        </div>

        <div class="row mb-3">
                
                <div class="col-md-6">
                   <label for="transmission">Transmission<span class="requiredmsg"><i class="fa-solid fa-star-of-life"></i></span></label>
                     <select name="transmission" id="transmission" class="form-control" required>
                         <option value="Auto" <?php if (($old_input['transmission'] ?? '') === 'Auto') echo 'selected'; ?>>Auto</option>
                         <option value="Manual" <?php if (($old_input['transmission'] ?? '') === 'Manual') echo 'selected'; ?>>Manual</option>
                         <option value="Tiptronic" <?php if (($old_input['transmission'] ?? '') === 'Tiptronic') echo 'selected'; ?>>Tiptronic</option>
                     </select>
                </div>
                
                <?php
                $previewThumbnail = isset($_SESSION['pending_vehicle']['thumbnailImage']) ? $_SESSION['pending_vehicle']['thumbnailImage'] : null;
                ?>
                <div class="col-md-6">
                    <label for="image">Thumbnail Image [Max size: 2MB (JPG, JPEG, PNG only)]<span class="requiredmsg"><i class="fa-solid fa-star-of-life"></i></span></label>
                    <input type="file" name="thumbnailImage" id="image" class="form-control" accept="image/*" onchange="previewImage(event)" <?= !empty($_SESSION['pending_vehicle']['thumbnailImage']) ? '' : 'required' ?>>
                    
                    <div id="imagePreviewContainer" style="margin-top: 10px; position: relative; <?= $previewThumbnail ? '' : 'display: none;' ?>">
                        <img id="imagePreview" src="<?= $previewThumbnail ? ($previewThumbnail) : '#' ?>" alt="Preview" >
                    </div>
                </div>
        
               

        </div>
    

        <div class="row mb-3">
            
             <div class="col-md-6">
                     <?php
                     $imagePaths = $_SESSION['pending_vehicle']['images'] ?? [];
                     ?>
                     <?php foreach ($imagePaths as $path): ?>
                         <input type="hidden" name="existing_images[]" value="<?= ($path) ?>">
                     <?php endforeach; ?>
                     
                     <label for="image">Images [Max count: 10 images (JPG, JPEG, PNG only)]<span class="requiredmsg"><i class="fa-solid fa-star-of-life"></i></span></label>
                     <div class="form-group">
                        <input type="file" name="images[]" multiple id="images" class="form-control" accept="image/*" <?= empty($imagePaths) ? 'required' : '' ?> required>
                        <small id="file-display" class="form-text text-muted">No files chosen</small>
                     </div>
                    <div id="image-preview"></div>
                    <div id="upload-error" class="text-danger mt-2" style="display:none;"></div>
                </div>

                  <script>
                      let selectedFiles = []; // Store new File objects
                      let hasExistingImages = <?= !empty($imagePaths) ? 'true' : 'false' ?>;
                      
                      document.addEventListener('DOMContentLoaded', function() {
                          updateFileInputDisplay();
                          updatePreview();
                          
                          const form = document.querySelector('form');
                          if (form) {
                              form.addEventListener('submit', function(e) {
                                  const totalFiles = selectedFiles.length + document.querySelectorAll('input[name="existing_images[]"]').length;
                                  if (totalFiles === 0) {
                                      e.preventDefault();
                                      document.getElementById('upload-error').textContent = 'Please upload at least one image';
                                      document.getElementById('upload-error').style.display = 'block';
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
                              .map(input => {
                                  const path = input.value;
                                  return path.substring(path.lastIndexOf('/') + 1);
                              });
                      
                          let addedFiles = 0;
                          newFiles.forEach(file => {
                              const isDuplicateInSelection = selectedFiles.some(existingFile =>
                                  existingFile.name === file.name &&
                                  existingFile.size === file.size &&
                                  existingFile.lastModified === file.lastModified
                              );
                      
                              const isDuplicateInExisting = existingFileNames.includes(file.name);
                      
                              if (!isDuplicateInSelection && !isDuplicateInExisting) {
                                  selectedFiles.push(file);
                                  addedFiles++;
                              }
                          });
                      
                          if (addedFiles < newFiles.length) {
                              alert(`${newFiles.length - addedFiles} duplicate file(s) were not added.`);
                          }
                      
                          updatePreview();
                          updateFileInputDisplay();
                      });
                      
                      function updatePreview() {
                          const previewContainer = document.getElementById("image-preview");
                          previewContainer.innerHTML = "";
                      
                          const existingInputs = document.querySelectorAll('input[name="existing_images[]"]');
                          hasExistingImages = existingInputs.length > 0;
                      
                          existingInputs.forEach((input) => {
                              const imagePath = input.value;
                      
                              const imgContainer = document.createElement("div");
                              imgContainer.className = "image-container";
                              imgContainer.style.cssText = `
                                  position: relative;
                                  margin: 5px;
                                  display: inline-block;
                              `;
                      
                              const img = document.createElement("img");
                              img.src = imagePath;
                              img.style.cssText = `
                                  width: 100px;
                                  height: 100px;
                                  object-fit: cover;
                                  border: 1px solid #ccc;
                              `;
                              img.onerror = function() {
                                  this.style.opacity = '0.5';
                                  this.style.border = '1px dashed red';
                                  this.title = 'Image not found';
                              };
                      
                              const removeBtn = document.createElement("button");
                              removeBtn.innerHTML = "&times;";
                              removeBtn.type = "button";
                              removeBtn.style.cssText = `
                                  position: absolute;
                                  top: -1px;
                                  right: -2px;
                                  width: 24px;
                                  height: 24px;
                                  background: #f44336;
                                  color: white;
                                  border: none;
                                  border-radius: 50%;
                                  cursor: pointer;
                                  font-size: 14px;
                                  display: flex;
                                  align-items: center;
                                  justify-content: center;
                                  padding: 0;
                                  z-index: 0;
                              `;
                      
                              removeBtn.onclick = async function(e) {
                                  e.preventDefault();
                                  e.stopPropagation();
                      
                                  if (!confirm('Are you sure you want to permanently delete this image?')) return;
                      
                                  removeBtn.disabled = true;
                                  removeBtn.innerHTML = '<span style="display:inline-block;width:12px;height:12px;border:2px solid transparent;border-top-color:white;border-radius:50%;animation:spin 1s linear infinite"></span>';
                      
                                  try {
                                      const response = await fetch('vehicle_delete_temp_image.php', {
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
                                          document.getElementById('upload-error').style.display = 'none';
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
                      
                          // New image previews
                          selectedFiles.forEach((file, index) => {
                              const imgContainer = document.createElement("div");
                              imgContainer.className = "image-container";
                              imgContainer.style.cssText = `
                                  position: relative;
                                  margin: 5px;
                                  display: inline-block;
                              `;
                      
                              const img = document.createElement("img");
                              const reader = new FileReader();
                              reader.onload = function(e) {
                                  img.src = e.target.result;
                              };
                              reader.readAsDataURL(file);
                              img.style.cssText = `
                                  width: 100px;
                                  height: 100px;
                                  object-fit: fill;
                                  border: 1px solid #ccc;
                              `;
                      
                              const removeBtn = document.createElement("button");
                              removeBtn.innerHTML = "&times;";
                              removeBtn.type = "button";
                              removeBtn.style.cssText = `
                                  position: absolute;
                                  top: -8px;
                                  right: -8px;
                                  width: 24px;
                                  height: 24px;
                                  background: #f44336;
                                  color: white;
                                  border: none;
                                  border-radius: 50%;
                                  cursor: pointer;
                                  font-size: 14px;
                                  display: flex;
                                  align-items: center;
                                  justify-content: center;
                                  padding: 0;
                                  z-index: 0;
                              `;
                      
                              removeBtn.onclick = function() {
                                  if (confirm('Remove this image from selection?')) {
                                      selectedFiles.splice(index, 1);
                                      updatePreview();
                                      updateFileInputDisplay();
                                      document.getElementById('upload-error').style.display = 'none';
                                  }
                              };
                      
                              imgContainer.appendChild(img);
                              imgContainer.appendChild(removeBtn);
                              previewContainer.appendChild(imgContainer);
                          });
                      
                          // Reflect selectedFiles to input
                          const dataTransfer = new DataTransfer();
                          selectedFiles.forEach(file => dataTransfer.items.add(file));
                          document.getElementById("images").files = dataTransfer.files;
                      }
                      
                      function updateFileInputDisplay() {
                          const fileDisplay = document.getElementById("file-display");
                          const totalFiles = selectedFiles.length + document.querySelectorAll('input[name="existing_images[]"]').length;
                          fileDisplay.textContent = totalFiles > 0
                              ? `${totalFiles} file${totalFiles !== 1 ? 's' : ''} selected`
                              : "No files chosen";
                      
                          document.getElementById("images").required = !hasExistingImages;
                      }
                      
                      // Spinner animation CSS
                      const style = document.createElement("style");
                      style.textContent = `
                          @keyframes spin {
                              0% { transform: rotate(0deg); }
                              100% { transform: rotate(360deg); }
                          }
                      `;
                      document.head.appendChild(style);
                  </script>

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
               <input type="text" name="vehicle_ad_nearest_town" placeholder="Example: Colombo" value="<?php echo ($old_input['vehicle_ad_nearest_town'] ?? ''); ?>" id="vehicle_ad_nearest_town" class="form-control" required>
           </div>
           
             <div class="col-md-6">
                 <label for="long_description">Pickup Address<span class="requiredmsg"><i class="fa-solid fa-star-of-life"></i></span></label>
                 <input type="text" name="Address" id="Address" placeholder="Example: 123 Galle Road, Colombo 03" value="<?php echo ($old_input['Address'] ?? ''); ?>" class="form-control" required>
             </div>
        </div>
        
        <div class="row mb-3">

            <div class="col-md-12">
                   <label for="meta_keyword">Google Map Embed Link <a href="https://youtu.be/hNV9wMXDOLk?si=csXw-tT9vrpV6Gth" class="embedhelp" target="_blank"> [Click here for a quick video guide]</a></label>
                   <textarea name="google_map_link" class="form-control" placeholder="Example: <iframe>........</iframe>" rows="4" style=" box-shadow: none !important;"><?php echo ($old_input['google_map_link'] ?? ''); ?></textarea>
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
          $stmt = $conn->prepare("SELECT COUNT(*) as total FROM vehicle WHERE publisher_id = ?");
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
        <button type="submit" name="vehicle_ad_save" id="nextbutton" class="btn">Next</button>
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
    </div>
        <?php unset($_SESSION['old_input']); ?>
</form>
        </div>
    </div>
</div>
<script src="../../js/thumbnail.js"></script>

<?php include('includes/footer.php'); ?> 