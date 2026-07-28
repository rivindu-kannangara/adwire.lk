<?php include('includes/header.php'); ?>
<?php 
include('sec.php');

$existingTags = [];
$sql = "SELECT tag_name FROM tags";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $existingTags[] = $row['tag_name'];
}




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

$auto_facilities = [];
$mannual_facilities = [];

if (!empty($service['data']['auto_facilities'])) {
    $auto_facilities = array_map('trim', explode(',', $service['data']['auto_facilities']));
}

if (!empty($service['data']['mannual_facilities'])) {
    $mannual_facilities = array_map('trim', explode(',', $service['data']['mannual_facilities']));
}


?>

<head>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/emojionearea/3.4.2/emojionearea.min.css"/>
<link rel="stylesheet" href="../../css/addsettings.css?v=<?php echo time(); ?>">
<title>House For Rent Advertisement Edit | Adwire.lk</title>

</head>

<?php include('includes/navbar.php'); 
$old_input = $_SESSION['old_input'] ?? [];
?>

<body>
    <div class="container">
        <div class="header">
            <h1><i class="fa-solid fa-house-chimney"></i> House For Rent Advertisement Edit</h1>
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
                <div class="step-label">Facilities & Submit</div>
            </div>
        </div>

        <form id="property-form" action="code.php" method="POST" enctype="multipart/form-data">
            
            <input type="hidden" name="property_ad_id" value="<?= $service['data']['property_ad_id']; ?>" required>
            <input type="hidden" name="table" value="<?= $table;?>" required>

            <!-- Step 1: Basic Information & Images -->
            <div class="step-content active" id="step1">
                <div class="form-group">
                    <label for="property-name" class="required">Advertisement Name</label>
                    <input type="text" name="name" id="property-name" class="form-control" value="<?= $service['data']['name']; ?>" placeholder="Example: House for rent in Colombo">
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="land-size">Land Size</label>
                            <input type="text" name="property_ad_Land_size" id="land-size" class="form-control" value="<?= $service['data']['property_ad_Land_size']; ?>" placeholder="Example: 40 perches / 1 acre">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="property-size">Built Property Size</label>
                            <input type="text" name="property_ad_Property_Size" id="property-size" class="form-control"value="<?= $service['data']['property_ad_Property_Size']; ?>" placeholder="Example: 900 sq. ft.">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="rooms">Number of Rooms</label>
                            <input type="number" id="rooms" name="roomcount" value="<?= $service['data']['roomcount']; ?>" class="form-control" placeholder="Example: 3">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="kitchens">Number of Kitchens</label>
                            <input type="number" id="kitchens" name="kitchencount" value="<?= $service['data']['kitchencount']; ?>" class="form-control" placeholder="Example: 1">
                        </div>
                    </div>
                </div> 

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="bathroomcount">Number of Bathrooms</label>
                            <input type="number" id="bathroomcount" name="bathroomcount" value="<?= $service['data']['bathroomcount']; ?>" class="form-control" placeholder="Example: 1">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group" class="required">
                            <label for="price" class="required">Number of Floors</label>
                            <input type="text" id="numberoffloor" name="numberoffloor" class="form-control" value="<?= $service['data']['numberoffloor']; ?>" placeholder="Example: 4">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group" class="required">
                            <label for="price" class="required">Price</label>
                            <input type="text" id="price" name="product_price" class="form-control" value="<?= $service['data']['price']; ?>" placeholder="Example: 10 Million">
                        </div>
                    </div>

                   <div class="col-md-6">
                          <?php include 'editformimage.php'; ?>
                        </div>
                  
                </div>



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
                                 <option value="">Select District</option>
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

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="nearest-town" class="required">Nearest Town</label>
                            <input type="text" name="property_ad_nearest_town" id="nearest-town" value="<?= $service['data']['property_ad_nearest_town']; ?>" class="form-control" placeholder="Example: Colombo" required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="address">Pickup Address</label>
                    <input type="text" id="address" name="Address" class="form-control" value="<?= $service['data']['property_ad_address']; ?>" placeholder="Example: 123 Galle Road, Colombo 03">
                </div>

                <?php include('editgooglemap.php') ?>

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
                                 value="<?= ($tag) ?>"
                                 <?= in_array($tag, $auto_facilities) ? 'checked' : '' ?>>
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
            
                    <input type="hidden" id="manual_facilities_hidden" name="manual_facilities">
            
                    <input type="text" id="tag-input" placeholder="Type and press Enter">
            
                    <div style="display:flex; gap:8px; margin-top:8px;">
                        <button type="button" id="add-tag-btn">Add</button>
                    </div>
                </div>
            </div>
                
            <input type="hidden" name="tags" id="tags-hidden">

                <div class="form-group">
                    <label for="status">Status (Checked=Hidden, Unchecked=Visible)</label><br>
                    <input type="checkbox" name="status" id="status" style="width:30px; height:30px;"<?= $service['data']['status'] == 1 ? 'checked' : ''; ?>>
                </div>

                <!-- Other Details - Moved from Step 4 -->
                <div class="form-group">
                    <label for="description">Other Details</label>
                    <textarea id="description" name="other_detail" class="form-control" rows="6" placeholder="Describe your property in detail..."><?=$service['data']['property_ad_other_detail']; ?></textarea>
                </div>

                <div class="success-message" id="success-message">
                    <i class="fas fa-check-circle"></i> Your advertisement has been successfully updated!
                </div>

                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

                <?php include('custormer_update_detail.php') ?>

                <div class="btn-group">
                    <button type="button" class="btn btn-prev" onclick="prevStep(2)"><i class="fas fa-arrow-left"></i> Go Back</button>
                    <button type="submit" name="propertyhouserentupdateService" class="btn btn-submit">Update Advertisement <i class="fa-solid fa-house-chimney"></i></button>
                </div>
            </div>
        </form>
    </div>

    <div class="loading-popup" id="loading-popup">
        <div class="loading-content">
            <div class="spinner"></div>
            <h3>Updating Your Advertisement</h3>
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

        document.addEventListener('DOMContentLoaded', function() {
        updateStepCounter();
        updateProgressLine();
        
        // Load existing manual facilities
        const mannualFacilitiesStr = '<?= implode(',', $mannual_facilities); ?>';
        if (mannualFacilitiesStr) {
            manualTags = mannualFacilitiesStr.split(',').map(t => t.trim()).filter(t => t);
            renderManualTags();
        }
        
        // Update hidden inputs with existing data
        updateHiddenInputs();
        
        // Add tag on Enter key press
        const tagInput = document.getElementById('tag-input');
        if (tagInput) {
            tagInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    let tag = this.value.trim();
                    if (tag !== "" && !manualTags.includes(tag)) {
                        manualTags.push(tag);
                        addManualTag(tag);
                        updateHiddenInputs();
                    }
                    this.value = '';
                }
            });
        }
    });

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
        
        // Check if there are ANY images (existing OR new)
        const existingImageCount = document.querySelectorAll('#image-preview .existing-image').length;
        const newImageCount = document.querySelectorAll('#image-preview .new-image').length;
        const totalImages = existingImageCount + newImageCount;
        
        if (!name) {
            alert('Please enter an advertisement name');
            isValid = false;
        } else if (!price) {
            alert('Please enter a price');
            isValid = false;
        } else if (totalImages === 0) {
            alert('Please upload at least one image');
            isValid = false;
        }
    } else if (step === 2) {
        const district = document.getElementById('distric').value;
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

// Function to update the required attribute of the image input
function updateImageInputRequired() {
    const imageInput = document.getElementById('images');
    const existingImageCount = document.querySelectorAll('#image-preview .existing-image').length;
    const newImageCount = document.querySelectorAll('#image-preview .new-image').length;
    const totalImages = existingImageCount + newImageCount;
    
    // Only require images if there are NO existing images
    imageInput.required = (totalImages === 0);
}

// Call this on page load to set initial state
document.addEventListener('DOMContentLoaded', function() {
    updateImageInputRequired();
    updateInfoDisplay();
});

    //tag manage
    let manualTags = [];

    const input = document.getElementById("tag-input");
    const container = document.getElementById("tag-container");
    const addBtn = document.getElementById("add-tag-btn");
    const manualHidden = document.getElementById("manual_facilities_hidden");
    const tagsHidden = document.getElementById("tags-hidden");
    
    /* Add tag function */
    function addTag(tag) {
        tag = tag.trim();
        if (tag === "" || manualTags.includes(tag)) return;
    
        manualTags.push(tag);
        renderManualTags();
        updateHiddenInputs();
    }
    
    /* Enter key support */
    input.addEventListener("keypress", function (e) {
        if (e.key === "Enter") {
            e.preventDefault();
            addTag(input.value);
            input.value = "";
        }
    });
    
    /* 🔥 ADD BUTTON SUPPORT */
    addBtn.addEventListener("click", function () {
        addTag(input.value);
        input.value = "";
    });
    
    /* Render tags */
    function renderManualTags() {
        container.innerHTML = "";
        manualTags.forEach(tag => {
            const tagEl = document.createElement("div");
            tagEl.className = "tag";
            tagEl.innerHTML = `
                ${tag}
                <span class="remove" onclick="removeTag('${tag}')">&times;</span>
            `;
            container.appendChild(tagEl);
        });
    }
    
    /* Remove tag */
    function removeTag(tag) {
        manualTags = manualTags.filter(t => t !== tag);
        renderManualTags();
        updateHiddenInputs();
    }
    
    /* Update hidden inputs */
    function updateHiddenInputs() {
        manualHidden.value = manualTags.join(",");
        tagsHidden.value = manualTags.join(",");
    }
    
    /* Load existing tags (EDIT MODE) */
    document.addEventListener("DOMContentLoaded", () => {
        const existing = '<?= implode(",", $mannual_facilities ?? []) ?>';
        if (existing) {
            manualTags = existing.split(",").map(t => t.trim()).filter(Boolean);
            renderManualTags();
            updateHiddenInputs();
        }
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
            hiddenInput.name = 'propertyhouserentupdateService';
            hiddenInput.value = '1';
            form.appendChild(hiddenInput);

            const submitBtns = document.querySelectorAll('button[name="propertyhouserentupdateService"]');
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
            
            const submitBtn = document.querySelector('button[name="propertyhouserentupdateService"]');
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

<?php
    } else {
        echo "<h5>No data found.</h5>";
    }
} else {
    echo "<h5>Something went wrong.</h5>";
}

?>