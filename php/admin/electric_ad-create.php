<?php include('includes/header.php'); 

include('sec.php');

$existingTags = [];
$sql = "SELECT tag_name FROM tags"; // Your table containing pre-existing tags
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $existingTags[] = $row['tag_name'];
}
$category = 'electric';
?>

<head>
<link rel="stylesheet" href="../../css/addsettings.css?v=<?php echo time(); ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/emojionearea/3.4.2/emojionearea.min.css"/>
<title>Electronic Advertisement | Adwire.lk</title>

</head>

<?php include('includes/navbar.php'); 
$old_input = $_SESSION['old_input'] ?? [];
?>

<body>
    <div class="container">
        <div class="header">
            <h1><i class="fa-solid fa-laptop-medical"></i></i> Electronic Advertisement</h1>
            <a href="categories.php">
              <button class="back-btn">
                 Back to Categories <i class="fas fa-arrow-right"></i>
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

        <form id="electric-form" action="code.php" method="POST" enctype="multipart/form-data">
            <!-- Step 1: Basic Information & Images -->
            <div class="step-content active" id="step1">
              

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="electric-name" class="required">Advertisement Name</label>
                            <input type="text" name="name" id="electric-name" class="form-control" value="<?php echo ($old_input['name'] ?? ''); ?>" placeholder="Example: Apple 17 pro for sell">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                                <label for="electric_ad_category" class="required">Select Device Group</label>
                                <select name="electric_ad_category" id="electric_ad_category" class="form-control" required>
                                    <option value="">Select Device Group</option>
                                    <option value="Phones" <?php if (($old_input['electric_ad_category'] ?? '') === 'Phones') echo 'selected'; ?>>Phones</option>
                                    <option value="Home Appliances" <?php if (($old_input['electric_ad_category'] ?? '') === 'Home Appliances') echo 'selected'; ?>>Home Appliances</option>
                                    <option value="Computing Devices" <?php if (($old_input['electric_ad_category'] ?? '') === 'Computing Devices') echo 'selected'; ?>>Computing Devices</option>
                                    <option value="Home Entertainment" <?php if (($old_input['electric_ad_category'] ?? '') === 'Home Entertainment') echo 'selected'; ?>>Home Entertainment</option>
                                    <option value="Audio Devices" <?php if (($old_input['electric_ad_category'] ?? '') === 'Audio Devices') echo 'selected'; ?>>Audio Devices</option>
                                    <option value="Cameras" <?php if (($old_input['electric_ad_category'] ?? '') === 'Cameras') echo 'selected'; ?>>Cameras</option>
                                    <option value="Power Bank" <?php if (($old_input['electric_ad_category'] ?? '') === 'Power Bank') echo 'selected'; ?>>Power Bank</option>
                                    <option value="Lighting & Fixtures" <?php if (($old_input['electric_ad_category'] ?? '') === 'Lighting & Fixtures') echo 'selected'; ?>>Lighting & Fixtures</option>
                                    <option value="Wiring & Installation" <?php if (($old_input['electric_ad_category'] ?? '') === 'Wiring & Installation') echo 'selected'; ?>>Wiring & Installation</option>
                                    <option value="Control & Automation" <?php if (($old_input['electric_ad_category'] ?? '') === 'Control & Automation') echo 'selected'; ?>>Control & Automation Devices</option>
                                    <option value="Other" <?php if (($old_input['electric_ad_category'] ?? '') === 'Other') echo 'selected'; ?>>Other</option>
                                </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                   <div class="col-md-6">
                     <div class="form-group">
                         <label for="electric_ad_brand" class="required">Brand Name</label>
                         
                         <select name="electric_ad_brand" id="electric_ad_brand" class="form-control" required>
                             <option value="">Select Brand</option>
                         </select>
                 
                         <input type="text" name="other_brand" id="other_brand" class="form-control mt-2"
                                placeholder="Enter Brand Manually" 
                                value="<?php echo htmlspecialchars($old_input['other_brand'] ?? ''); ?>"
                                style="display:none;">
                         
                         
                         <input type="hidden" id="saved_brand_value" value="<?php echo htmlspecialchars($old_input['electric_ad_brand'] ?? ''); ?>">
                         <input type="hidden" id="saved_brand_manual_value" value="<?php echo htmlspecialchars($old_input['electric_ad_brand'] ?? ''); ?>">
                     </div>
              
              <script>
                (function() {
              const brandOptions = {
                                "Phones": [
                                    "Samsung","Apple","Xiaomi","Huawei","Oppo","Vivo","Realme",
                                    "Nokia","OnePlus","Google","Tecno","Infinix","Motorola","Generic"
                                ],
                        
                                "Home Appliances": [
                                    "Singer","Abans","LG","Samsung","Panasonic","Philips",
                                    "Sharp","TCL","Whirlpool","Hitachi","Haier","Damro","Generic"
                                ],
                        
                                "Computing Devices": [
                                    "HP","Dell","Lenovo","Asus","Acer","Apple",
                                    "MSI","Huawei","Microsoft","Gigabyte","Intel","Generic"
                                ],
                        
                                "Home Entertainment": [
                                    "Samsung","LG","Sony","Panasonic","TCL",
                                    "Hisense","Xiaomi","Sharp","Philips","Skyworth","Generic"
                                ],
                        
                                "Audio Devices": [
                                    "JBL","Sony","Bose","Samsung","Anker",
                                    "Xiaomi","Philips","Sennheiser","Skullcandy",
                                    "Harman Kardon","Generic"
                                ],
                        
                                "Cameras": [
                                    "Canon","Nikon","Sony","Fujifilm","Panasonic",
                                    "GoPro","DJI","Insta360","Leica","Generic"
                                ],
                        
                                "Power Bank": [
                                    "Anker","Xiaomi","Baseus","UGREEN","Remax",
                                    "Romoss","Samsung","Huawei","Apple","Generic"
                                ],
                        
                                "Lighting & Fixtures": [
                                    "Philips","Panasonic","Osram","GE Lighting",
                                    "Havells","Orange Electric","ACL Cables",
                                    "Syska","Lanka Electric","Generic"
                                ],
                        
                                "Wiring & Installation": [
                                    "ACL Cables","Orange Electric","Kelani Cables",
                                    "Lanka Cables","Clipsal","Schneider Electric",
                                    "Havells","ABB","Siemens","Generic"
                                ],
                        
                                "Control & Automation": [
                                    "Schneider Electric","Siemens","ABB","Honeywell",
                                    "Legrand","L&T","Panasonic","Xiaomi","Tuya","Generic"
                                ],
                        
                                "Other": ["Other"]
                            };
          
              function populateBrands(category, selectedBrand = '', manualBrand = '') {
                  const brandDropdown = document.getElementById('electric_ad_brand');
                  const otherBrandInput = document.getElementById('other_brand');
          
                  if (!brandDropdown) return;
          
                  // Clear current options
                  brandDropdown.innerHTML = '<option value="">Select Brand</option>';
          
                  if (brandOptions[category]) {
                      // Add all brands
                      brandOptions[category].forEach(brand => {
                          const option = document.createElement('option');
                          option.value = brand;
                          option.textContent = brand;
                          brandDropdown.appendChild(option);
                      });
                  }
          
                  // Always add "Other" option at the end
                  const otherOption = document.createElement('option');
                  otherOption.value = 'Other';
                  otherOption.textContent = 'Other';
                  brandDropdown.appendChild(otherOption);
          
                  // NOW set the selected value after all options are added
                  if (selectedBrand) {
                      brandDropdown.value = selectedBrand;
                      
                      // If "Other" was selected, show manual input
                      if (selectedBrand === 'Other' || (manualBrand && manualBrand.trim() !== '')) {
                          otherBrandInput.style.display = 'block';
                          otherBrandInput.required = true;
                          if (manualBrand) {
                              otherBrandInput.value = manualBrand;
                          }
                      }
                  }
          
                  // Bootstrap-select refresh if you are using it
                  if (typeof $ !== 'undefined' && $.fn.selectpicker) {
                      $(brandDropdown).selectpicker('refresh');
                  }
              }
          
              function init() {
                  const catElem = document.getElementById('electric_ad_category');
                  const brandElem = document.getElementById('electric_ad_brand');
                  const otherBrandInput = document.getElementById('other_brand');
                  const savedBrand = document.getElementById('saved_brand_value')?.value || '';
                  const savedManualBrand = document.getElementById('saved_brand_manual_value')?.value || '';
          
                  // Wait for DOM to be fully ready and category to be set
                  setTimeout(function() {
                      if (catElem && catElem.value) {
                          populateBrands(catElem.value, savedBrand, savedManualBrand);
                      }
                  }, 100);
          
                  // Change event for category - clears brand selection
                  if (catElem) {
                      catElem.addEventListener('change', function() {
                          otherBrandInput.value = '';
                          otherBrandInput.style.display = 'none';
                          otherBrandInput.required = false;
                          populateBrands(this.value);
                      });
                  }
          
                  // Change event for brand dropdown
                  if (brandElem) {
                      brandElem.addEventListener('change', function() {
                          if (this.value === 'Other') {
                              otherBrandInput.style.display = 'block';
                              otherBrandInput.required = true;
                              otherBrandInput.value = '';
                              otherBrandInput.focus();
                          } else {
                              otherBrandInput.style.display = 'none';
                              otherBrandInput.required = false;
                              otherBrandInput.value = '';
                          }
                      });
                  }
              }
          
              // Use DOMContentLoaded for better compatibility
              if (document.readyState === 'loading') {
                  document.addEventListener('DOMContentLoaded', init);
              } else {
                  init();
              }
          })();
              </script>
          </div>

                   <div class="col-md-6">
                        <div class="form-group">
                            <label for="long_description" class="required">Price</label>
                            <input type="text" id="price" name="product_price" placeholder="Example: 500000.00" id="product_price" value="<?php echo ($old_input['product_price'] ?? ''); ?>" class="form-control" required>
                        </div>
                    </div>
                </div> 
                
                <div class="row">

                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="condition" class="required">Condition</label>
                            <select name="condition" id="condition" class="form-control" required>
                                <option value="" >Select Condition</option>
                                <option value="Used" <?php if (($old_input['condition'] ?? '') === 'Used') echo 'selected'; ?>>Used</option>
                                <option value="Brand New" <?php if (($old_input['condition'] ?? '') === 'Brand New') echo 'selected'; ?>>Brand New</option>
                            </select>
                        </div>
                    </div>

                     <div class="col-md-6">
                        <?php include('formimage.php') ;?>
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
                            <label for="district" class="required">Select District</label>
                            <select id="district" name="distric" class="form-control" required>
                                <option value="">Select District</option>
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
                            <input type="text" name="electric_ad_nearest_town" id="nearest-town" value="<?php echo ($old_input['electric_ad_nearest_town'] ?? ''); ?>" class="form-control" placeholder="Example: Colombo" required>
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
                <!-- Other Details - Moved from Step 4 -->
                <div class="form-group">
                    <label for="description">Other Details</label>
                    <textarea id="description" name="other_detail" class="form-control" rows="6" placeholder="Describe more..."><?php echo ($old_input['other_detail'] ?? ''); ?></textarea>
                </div>

                <div class="success-message" id="success-message">
                    <i class="fas fa-check-circle"></i> Your advertisement has been successfully submitted!
                </div>

                <?php include('custormer_detail.php') ?>

                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

                <div class="btn-group">
                    <button type="button" class="btn btn-prev" onclick="prevStep(2)"><i class="fas fa-arrow-left"></i> Go Back</button>
                    <button type="submit" name="electric_ad_category_submit" class="btn btn-submit">Submit Advertisement <i class="fa-solid fa-laptop-medical"></i></button>
                </div>
            </div>
        </form>
    </div>

    <div class="loading-popup" id="loading-popup">
        <div class="loading-content">
            <div class="spinner"></div>
            <h3>Processing Your Advertisement</h3>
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
                const name = document.getElementById('electric-name').value;
                const electric_ad_category = document.getElementById('electric_ad_category').value;
                const electric_ad_brand = document.getElementById('electric_ad_brand').value;
                const condition = document.getElementById('condition').value;
                const price = document.getElementById('price').value;
                const images = document.getElementById('images').value;
                
                if (!name) {
                    alert('Please enter a advertisment name');
                    isValid = false;
                }else if (!electric_ad_category) {
                    alert('Please select category');
                    isValid = false;
                }else if (!electric_ad_brand) {
                    alert('Please enter a brand');
                    isValid = false;
                }else if (!price) {
                    alert('Please enter a price');
                    isValid = false;
                }else if (!condition) {
                    alert('Please select condition');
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

            const form = document.getElementById('electric-form');
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'electric_ad_category_submit';
            hiddenInput.value = '1';
            form.appendChild(hiddenInput);

            const submitBtns = document.querySelectorAll('button[name="electric_ad_category_submit"]');
            submitBtns.forEach(btn => btn.disabled = true);

            form.submit();
            
            return true;
        }

        document.addEventListener('DOMContentLoaded', function() {
            updateStepCounter();
            updateProgressLine();
            
            const form = document.getElementById('electric-form');
            form.addEventListener('submit', function(e) {
                e.preventDefault();
            });
            
            const submitBtn = document.querySelector('button[name="electric_ad_category_submit"]');
            if (submitBtn) {
                submitBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    submitForm();
                });
            }
        });

        function resetForm() {
            document.getElementById('electric-form').reset();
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