<?php include('includes/header.php'); 

include('sec.php');

$existingTags = [];
$sql = "SELECT tag_name FROM tags"; // Your table containing pre-existing tags
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $existingTags[] = $row['tag_name'];
}

?>

<head>
<link rel="stylesheet" href="../../css/addsettings.css?v=<?php echo time(); ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/emojionearea/3.4.2/emojionearea.min.css"/>
<title>Property Advertisement | Adwire.lk</title>

</head>

<?php include('includes/navbar.php'); 
$old_input = $_SESSION['old_input'] ?? [];
?>

<body>
    <div class="container">
        <div class="header">
            <h1><i class="fa-solid fa-house-chimney"></i> Property Advertisement</h1>
            <a href="adminpanel.php">
              <button class="back-btn">
                 Back To Dashboard<i class="fas fa-arrow-right"></i>
             </button>
            </a>
        </div>

        <div class="step-counter">
            Step <span class="current-step" id="current-step">1</span> of 3
        </div>

        <div class="stepper">
            <div class="progress-line" id="progress-line"></div>
            <div class="step active" id="step1-indicator">
                <div class="step-number">1</div>
                <div class="step-label">Basic Info & Images</div>
            </div>
            <div class="step" id="step2-indicator">
                <div class="step-number">2</div>
                <div class="step-label">Location</div>
            </div>
            <div class="step" id="step3-indicator">
                <div class="step-number">3</div>
                <div class="step-label">Details & Submit</div>
            </div>
        </div>

        <form id="property-form" action="code.php" method="POST" enctype="multipart/form-data">
            <!-- Step 1: Basic Information & Images -->
            <div class="step-content active" id="step1">
            
         <div class="row">  
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="property-name" class="required">Advertisement Name</label>
                        <input type="text" name="name" id="property-name" class="form-control" value="<?php echo ($old_input['name'] ?? ''); ?>" placeholder="Example: Luxury Villa in Colombo">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="property_ad_category">Select Property Type <span class="requiredmsg"><i class="fa-solid fa-star-of-life"></i></span></label>
                        <select name="property_ad_category" id="property_ad_category" class="form-control" >
                            <option value="Rooms" <?php if (($old_input['property_ad_category'] ?? '') === 'Rooms') echo 'selected'; ?>>Rooms</option>
                            <option value="Villas" <?php if (($old_input['property_ad_category'] ?? '') === 'Villas') echo 'selected'; ?>>Villas</option>
                            <option value="Bungalow" <?php if (($old_input['property_ad_category'] ?? '') === 'Bungalow') echo 'selected'; ?>>Bungalow</option>
                            <option value="Holiday Home" <?php if (($old_input['property_ad_category'] ?? '') === 'Holiday Home') echo 'selected'; ?>>Holiday Home</option>
                            <option value="Guest House" <?php if (($old_input['property_ad_category'] ?? '') === 'Guest House') echo 'selected'; ?>>Guest House</option>
                            <option value="Hotel" <?php if (($old_input['property_ad_category'] ?? '') === 'Hotel') echo 'selected'; ?>>Hotel</option>
                            <option value="Restaurant" <?php if (($old_input['property_ad_category'] ?? '') === 'Restaurant') echo 'selected'; ?>>Restaurant</option>
                            <option value="Other" <?php if (($old_input['property_ad_category'] ?? '') === 'Other') echo 'selected'; ?>>Other</option>
                
                        </select>
                    </div>
                </div>
            </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="land-size">Land Size</label>
                            <input type="text" name="property_ad_Land_size" id="land-size" class="form-control" value="<?php echo ($old_input['property_ad_Land_size'] ?? ''); ?>" placeholder="Example: 40 perches / 1 acre">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="property-size">Built Property Size</label>
                            <input type="text" name="property_ad_Property_Size" id="property-size" class="form-control" value="<?php echo ($old_input['property_ad_Property_Size'] ?? ''); ?>" placeholder="Example: 900 sq. ft.">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="rooms">Number of Rooms</label>
                            <input type="number" id="rooms" name="roomcount" class="form-control" value="<?php echo ($old_input['roomcount'] ?? ''); ?>" placeholder="Example: 3">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="kitchens">Number of Kitchens</label>
                            <input type="number" id="kitchens" name="kitchencount" class="form-control" value="<?php echo ($old_input['kitchencount'] ?? ''); ?>" placeholder="Example: 1">
                        </div>
                    </div>
                </div> 

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="bathroomcount">Number of Bathrooms</label>
                            <input type="number" id="bathroomcount" name="bathroomcount" class="form-control" value="<?php echo ($old_input['bathroomcount'] ?? ''); ?>" placeholder="Example: 1">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for=">Number Of Floors">Number Of Floors</label>
                            <input type="text" id="number_of_floors" name="number_of_floors" class="form-control" value="<?php echo ($old_input['number_of_floors'] ?? ''); ?>" placeholder="Example: 2">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group" class="required">
                            <label for="price" class="required">Price</label>
                            <input type="text" id="price" name="product_price" class="form-control" value="<?php echo ($old_input['product_price'] ?? ''); ?>" placeholder="Example: 10 Million">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <?php $imagePaths = $_SESSION['pending_property']['images'] ?? []; ?>
                        <?php foreach ($imagePaths as $path): ?>
                       <input type="hidden" name="existing_images[]" value="<?= ($path) ?>">
                       <?php endforeach; ?>
                    <!-- Images Section - Moved from Step 4 -->
                        <div class="form-group">
                            <label for="images" class="required">Property Images</label>
                            <input type="file" name="images[]" id="images" class="form-control" multiple accept="image/*" <?= empty($imagePaths) ? 'required' : '' ?>>
                            <small>You can select multiple images (max 10)</small>
                            <small id="file-display" class="form-text text-muted">No files chosen</small>
                            <small id="count-display" class="form-text text-muted"></small>
                            <small id="upload-error" class="text-danger mt-2" style="display:none;"></small>
                            <div class="image-preview" id="image-preview"></div>
                            <?php include('formimage.php'); ?>
                        </div>
                    </div>
                </div>

                <script>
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
                
                    const dataTransfer = new DataTransfer();
                    const filesToKeep = selectedFiles.slice(0, availableSlots);
                    filesToKeep.forEach(file => dataTransfer.items.add(file));
                    document.getElementById("images").files = dataTransfer.files;
                    
                    selectedFiles = filesToKeep;
                    
                    updateFileInputDisplay();
                }
                </script>

                <div class="btn-group">
                    <div></div>
                    <button type="button" class="btn btn-next" id="firstnext" onclick="nextStep(2)">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>

            <!-- Step 2: Location -->
            <div class="step-content" id="step2">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="district" class="required">Select District</label>
                            <select id="district" name="distric" class="form-control" required>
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

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="nearest-town" class="required">Nearest Town</label>
                            <input type="text" name="property_ad_nearest_town" id="nearest-town" value="<?php echo ($old_input['property_ad_nearest_town'] ?? ''); ?>" class="form-control" placeholder="Example: Colombo" required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="address">Pickup Address</label>
                    <input type="text" id="address" name="Address" class="form-control" value="<?php echo ($old_input['Address'] ?? ''); ?>" placeholder="Example: 123 Galle Road, Colombo 03">
                </div>

                <?php include('googlemap.php') ?>

                <div class="btn-group">
                    <button type="button" class="btn btn-prev" onclick="prevStep(1)"><i class="fas fa-arrow-left"></i> Go Back</button>
                    <button type="button" class="btn btn-next" onclick="nextStep(3)">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>

            <!-- Step 3: Facilities, Other Details & Submit -->
            <div class="step-content" id="step3">
                <div class="form-group">
                    <label>Add Facilities</label>
                    <div class="existing-tags-box">
                        <?php foreach ($existingTags as $tag): ?>
                            <label class="tag-checkbox">
                                <input type="checkbox"
                                       class="existing-tag"
                                       name="auto_facilities[]"
                                       value="<?= ($tag) ?>">
                                <?= ($tag) ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                    
                <!-- Manual Tags -->
                <div class="form-group">
                    <label>Add Custom Facilities</label>
                    <div class="tag-input-box">
                        <div id="tag-container"></div>
            
                        <input type="hidden" id="manual_facilities_hidden" name="manual_facilities[]">
            
                        <input type="text" id="tag-input" placeholder="Type and press Enter">
                    </div>
                </div>
                
                <input type="hidden" name="tags" id="tags-hidden">

                <!-- Other Details - Moved from Step 4 -->
                <div class="form-group">
                    <label for="description">Other Details</label>
                    <textarea id="description" name="other_detail" class="form-control" rows="6" placeholder="Describe your property in detail..."><?php echo ($old_input['other_detail'] ?? ''); ?></textarea>
                </div>

                <div class="success-message" id="success-message">
                    <i class="fas fa-check-circle"></i> Your property has been successfully submitted!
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
      
                <hr>
                <?php
                // Get publisher details
                $publisherdetail = $conn->prepare("SELECT * FROM addpublisher WHERE publisher_id = ?");
                $publisherdetail->bind_param("i", $publisher_id);
                $publisherdetail->execute(); // Execute the query
                $result = $publisherdetail->get_result(); // Get the result
                $publisher = $result->fetch_assoc(); // Fetch the data
                $publisher_name = $publisher['publisher_name'] ?? '';
                $publisher_phone = $publisher['publisher_phone_number'] ?? '';
                $publisher_email = $publisher['publisher_email'] ?? ''; // Get publisher name
                ?>
      
                <div class="card-header">
                    <label for="meta_keyword">Publisher Name</label>
                    <p name="date" id="date"><?php echo ($publisher_name); ?></p>
                </div>

                <div class="card-header">
                     <label for="meta_keyword">Publisher Email</label>
                     <p name="date" id="date"><?php echo ($publisher_email); ?></p>
                 </div>

                <div class="card-header">
                     <label for="meta_keyword">Contact Number</label>
                     <p name="date" id="date"><?php echo ($publisher_phone); ?></p>
                     <a href="adpublisherprofile.php">Change Phone number</a>
                 </div>
                <hr>


        <br> 
        <div class="card-header">
            <label for="meta_keyword">Today</label>
           <h5 name="date" id="date"><?php echo date("Y.m.d"); ?></h5>
        </div>


                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

                <div class="btn-group">
                    <button type="button" class="btn btn-prev" onclick="prevStep(2)"><i class="fas fa-arrow-left"></i> Go Back</button>
                    <button type="submit" name="Tourismforrent_ad_category" class="btn btn-submit">Submit Property <i class="fa-solid fa-house-chimney"></i></button>
                </div>
            </div>
        </form>
    </div>

    <div class="loading-popup" id="loading-popup">
        <div class="loading-content">
            <div class="spinner"></div>
            <h3>Processing Your Property</h3>
            <p>This may take up to 2 minutes. Please don't refresh or close the page.</p>
        </div>
    </div>

    <script>
        let currentStep = 1;
        const totalSteps = 3; 
        const tagInput = document.getElementById('tag-input');
        const imageInput = document.getElementById('images');
        const imagePreview = document.getElementById('image-preview');
        const currentStepElement = document.getElementById('current-step');
        const progressLine = document.getElementById('progress-line');
        const completedSteps = new Set();

        // Initialize the form
        document.addEventListener('DOMContentLoaded', function() {
            updateStepCounter();
            updateProgressLine();
            
            // Add tag on Enter key press
            tagInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    addTag(this.value);
                    this.value = '';
                }
            });
        });

        function scrollToTop() {
           window.scrollTo({
               top: 0,
               behavior: "smooth"
           });
        }

        // Navigation functions
        function nextStep(step) {
            if (validateStep(currentStep)) {
                completedSteps.add(currentStep);
                document.getElementById(`step${currentStep}-indicator`).classList.add('completed');
        
                document.getElementById(`step${currentStep}`).classList.remove('active');
                document.getElementById(`step${currentStep}-indicator`).classList.remove('active');
        
                currentStep = step;
        
                document.getElementById(`step${currentStep}`).classList.add('active');
                document.getElementById(`step${currentStep}-indicator`).classList.add('active');
        
                updateStepCounter();
                updateProgressLine();
        
                scrollToTop();
            }
        }

        function prevStep(step) {
            document.getElementById(`step${currentStep}`).classList.remove('active');
            document.getElementById(`step${currentStep}-indicator`).classList.remove('active');
        
            currentStep = step;
        
            document.getElementById(`step${currentStep}`).classList.add('active');
            document.getElementById(`step${currentStep}-indicator`).classList.add('active');
        
            updateStepCounter();
            updateProgressLine();
        
            scrollToTop();
        }

        function updateStepCounter() {
            currentStepElement.textContent = currentStep;
        }

        function updateProgressLine() {
            const stepWidth = 100 / (totalSteps - 1);
            const progressWidth = (currentStep - 1) * stepWidth;
            progressLine.style.width = `${progressWidth}%`;
        }

        // Form validation
        function validateStep(step) {
            let isValid = true;
            
            if (step === 1) {
                const name = document.getElementById('property-name').value;
                const price = document.getElementById('price').value;
                const images = document.getElementById('images').value;
                
                if (!name) {
                    alert('Please enter a advertisment name');
                    isValid = false;
                } else if (!price) {
                    alert('Please enter a price');
                    isValid = false;
                }else if (!images) {
                    alert('Please enter at least one image');
                    isValid = false;
                }
            } else if (step === 2) {
                const district = document.getElementById('district').value;
                const town = document.getElementById('nearest-town').value;
                
                if (!district) {
                    alert('Please select a district');
                    isValid = false;
                } else if (!town) {
                    alert('Please enter the nearest town');
                    isValid = false;
                }
            }
            
            return isValid;
        }

        // Tag management
        let manualTags = [];
        
        const input = document.getElementById("tag-input");
        const container = document.getElementById("tag-container");
        
        input.addEventListener("keypress", function(e) {
            if (e.key === "Enter") {
                e.preventDefault();
                let tag = input.value.trim();
        
                if (tag !== "" && !manualTags.includes(tag)) {
                    manualTags.push(tag);
                    addManualTag(tag);
                }
        
                input.value = "";
                updateHiddenInputs();
            }
        });
        
        function addManualTag(tag) {
            const tagEl = document.createElement("div");
            tagEl.classList.add("tag");
            tagEl.innerHTML = `${tag} <span class="remove" onclick="removeManualTag('${tag}')">&times;</span>`;
            container.appendChild(tagEl);
        }
        
        function removeManualTag(tag) {
            manualTags = manualTags.filter(t => t !== tag);
            renderManualTags();
            updateHiddenInputs();
        }
        
        function renderManualTags() {
            container.innerHTML = "";
            manualTags.forEach(t => addManualTag(t));
        }
        
        function updateHiddenInputs() {
            let selectedTags = [];
        
            document.querySelectorAll(".existing-tag:checked").forEach(cb => {
                selectedTags.push(cb.value);
            });
        
            selectedTags = selectedTags.concat(manualTags);
        
            document.getElementById("tags-hidden").value = selectedTags.join(",");
            document.getElementById("manual_facilities_hidden").value = manualTags.join(",");
        }
        
        document.querySelectorAll(".existing-tag").forEach(cb => {
            cb.addEventListener("change", updateHiddenInputs);
        });

        // Form submission
        function submitForm(e) {
            if (!validateStep(currentStep)) return false;

            if (currentStep < totalSteps) {
                nextStep(currentStep + 1);
                return false;
            }

            const step3Required = document.querySelectorAll("#step3 [required]");
            for (let field of step3Required) {
                if (!field.value || field.value.trim() === "") {
                    alert("Please fill all required fields.");
                    field.focus();
                    return false;
                }
            }

            completedSteps.add(currentStep);
            document.getElementById(`step${currentStep}-indicator`).classList.add('completed');

            const loadingPopup = document.getElementById('loading-popup');
            loadingPopup.style.display = 'flex';

            const form = document.getElementById('property-form');
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'Tourismforrent_ad_category';
            hiddenInput.value = '1';
            form.appendChild(hiddenInput);

            const submitBtns = document.querySelectorAll('button[name="Tourismforrent_ad_category"]');
            submitBtns.forEach(btn => btn.disabled = true);

            form.submit();
            
            return true;
        }

        document.addEventListener('DOMContentLoaded', function() {
            updateStepCounter();
            updateProgressLine();
            
            const form = document.getElementById('property-form');
            form.addEventListener('submit', function(e) {
                e.preventDefault();
            });
            
            const submitBtn = document.querySelector('button[name="Tourismforrent_ad_category"]');
            if (submitBtn) {
                submitBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    submitForm();
                });
            }
        });

        function resetForm() {
            document.getElementById('property-form').reset();
            imagePreview.innerHTML = '';
            document.getElementById('success-message').style.display = 'none';
            
            completedSteps.clear();
            for (let i = 1; i <= totalSteps; i++) {
                document.getElementById(`step${i}-indicator`).classList.remove('completed');
            }
            
            document.getElementById(`step${currentStep}`).classList.remove('active');
            document.getElementById(`step${currentStep}-indicator`).classList.remove('active');
            
            currentStep = 1;
            
            document.getElementById(`step${currentStep}`).classList.add('active');
            document.getElementById(`step${currentStep}-indicator`).classList.add('active');
            
            updateStepCounter();
            updateProgressLine();
        }
    </script>

<?php include('includes/footer.php'); ?>