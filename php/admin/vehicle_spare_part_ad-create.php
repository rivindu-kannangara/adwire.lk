<?php include('includes/header.php'); 

include('sec.php');

$existingTags = [];
$sql = "SELECT tag_name FROM vehicle_facilities"; // Your table containing pre-existing tags
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $existingTags[] = $row['tag_name'];
}
$category = 'vehicle';

?>

<head>
<link rel="stylesheet" href="../../css/addsettings.css?v=<?php echo time(); ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/emojionearea/3.4.2/emojionearea.min.css"/>
<title>Vehicle Spare Part Advertisement | Adwire.lk</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
</head>

<?php include('includes/navbar.php'); 
$old_input = $_SESSION['old_input'] ?? [];
?>

<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-car"></i> Vehicle Spare Part Advertisement</h1>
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

        <form id="Vehicle-form" action="code.php" method="POST" enctype="multipart/form-data">
            <!-- Step 1: Basic Information & Images -->
            <div class="step-content active" id="step1">
            
            <div class="row">  
                 <div class="col-md-6">
                    <div class="form-group">
                        <label for="Vehicle-name" class="required">Advertisement Name</label>
                        <input type="text" name="name" id="ad_name" class="form-control" placeholder="Example: Prius 30 Gs Complete Front Bumper For Sale" value="<?php echo ($old_input['name'] ?? ''); ?>">
                    </div>
                </div>

                    <div class="col-md-6">
                        <div class="form-group">
                          <label for="long_description" class="required">Part or Accessory Type</label>
                          <input type="text" name="part_or_accessory_type" id="Part_or_Accessory_Type" placeholder="Example: Prius 30 Gs Complete Front Bumper" value="<?php echo ($old_input['part_or_accessory_type'] ?? ''); ?>" class="form-control" required>
                        </div>
                    </div>
            </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="long_description" class="required">Brand Name</label>
                                <select name="brand" id="brand" class="form-control" required>
                                    <option value="">Select Brand Name</option>
                                
                                    <!-- Japanese -->
                                    <option value="Toyota" <?php if (($old_input['brand'] ?? '') === 'Toyota') echo 'selected'; ?>>Toyota</option>
                                    <option value="Nissan" <?php if (($old_input['brand'] ?? '') === 'Nissan') echo 'selected'; ?>>Nissan</option>
                                    <option value="Honda" <?php if (($old_input['brand'] ?? '') === 'Honda') echo 'selected'; ?>>Honda</option>
                                    <option value="Suzuki" <?php if (($old_input['brand'] ?? '') === 'Suzuki') echo 'selected'; ?>>Suzuki</option>
                                    <option value="Mitsubishi" <?php if (($old_input['brand'] ?? '') === 'Mitsubishi') echo 'selected'; ?>>Mitsubishi</option>
                                    <option value="Mazda" <?php if (($old_input['brand'] ?? '') === 'Mazda') echo 'selected'; ?>>Mazda</option>
                                    <option value="Isuzu" <?php if (($old_input['brand'] ?? '') === 'Isuzu') echo 'selected'; ?>>Isuzu</option>
                                    <option value="Subaru" <?php if (($old_input['brand'] ?? '') === 'Subaru') echo 'selected'; ?>>Subaru</option>
                                    <option value="Daihatsu" <?php if (($old_input['brand'] ?? '') === 'Daihatsu') echo 'selected'; ?>>Daihatsu</option>
                                
                                    <!-- Korean -->
                                    <option value="Hyundai" <?php if (($old_input['brand'] ?? '') === 'Hyundai') echo 'selected'; ?>>Hyundai</option>
                                    <option value="Kia" <?php if (($old_input['brand'] ?? '') === 'Kia') echo 'selected'; ?>>Kia</option>
                                
                                    <!-- Indian -->
                                    <option value="Tata" <?php if (($old_input['brand'] ?? '') === 'Tata') echo 'selected'; ?>>Tata</option>
                                    <option value="Mahindra" <?php if (($old_input['brand'] ?? '') === 'Mahindra') echo 'selected'; ?>>Mahindra</option>
                                    <option value="Bajaj" <?php if (($old_input['brand'] ?? '') === 'Bajaj') echo 'selected'; ?>>Bajaj</option>
                                    <option value="TVS" <?php if (($old_input['brand'] ?? '') === 'TVS') echo 'selected'; ?>>TVS</option>
                                    <option value="Ashok Leyland" <?php if (($old_input['brand'] ?? '') === 'Ashok Leyland') echo 'selected'; ?>>Ashok Leyland</option>
                                
                                    <!-- European / OEM -->
                                    <option value="Bosch" <?php if (($old_input['brand'] ?? '') === 'Bosch') echo 'selected'; ?>>Bosch</option>
                                    <option value="Denso" <?php if (($old_input['brand'] ?? '') === 'Denso') echo 'selected'; ?>>Denso</option>
                                    <option value="NGK" <?php if (($old_input['brand'] ?? '') === 'NGK') echo 'selected'; ?>>NGK</option>
                                    <option value="KYB" <?php if (($old_input['brand'] ?? '') === 'KYB') echo 'selected'; ?>>KYB</option>
                                    <option value="Exedy" <?php if (($old_input['brand'] ?? '') === 'Exedy') echo 'selected'; ?>>Exedy</option>
                                    <option value="Valeo" <?php if (($old_input['brand'] ?? '') === 'Valeo') echo 'selected'; ?>>Valeo</option>
                                    <option value="SKF" <?php if (($old_input['brand'] ?? '') === 'SKF') echo 'selected'; ?>>SKF</option>
                                    <option value="Mahle" <?php if (($old_input['brand'] ?? '') === 'Mahle') echo 'selected'; ?>>Mahle</option>
                                </select>
                                
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                             <label for="long_description" class="required">Price</label>
                             <input type="text" name="product_price" placeholder="Example: 10 0000.00" value="<?php echo ($old_input['product_price'] ?? ''); ?>" id="product_price" class="form-control" required>
                        </div>
                    </div>
                </div> 

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group" class="required">
                            <label for="condition" class="required">Select Condition</label>
                            <select name="condition" id="condition" class="form-control" required>
                                <option value="">Select Condition</option>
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
                            <input type="text" name="vehicle_ad_nearest_town" id="nearest-town" value="<?php echo ($old_input['vehicle_ad_nearest_town'] ?? ''); ?>" class="form-control" placeholder="Example: Colombo" required>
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
                    <button type="submit" name="vehicle_sparepart_ad_category" class="btn btn-submit">Submit Advertisement <i class="fas fa-car"></i></button>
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
                const ad_name = document.getElementById('ad_name').value;
                const brand = document.getElementById('brand').value;
                const Part_or_Accessory_Type = document.getElementById('Part_or_Accessory_Type').value;
                const condition = document.getElementById('condition').value;
                const product_price = document.getElementById('product_price').value;
                const images = document.getElementById('images').value;
                
                if (!ad_name) {
                    alert('Please Enter Advertisment Name');
                    isValid = false;
                }else if (!Part_or_Accessory_Type) {
                    alert('Please Enter Vehicle Part Or Accessory Type');
                    isValid = false;
                }else if (!brand) {
                    alert('Please Select Brand');
                    isValid = false;
                }else if (!product_price){
                    alert('Please enter a price');
                    isValid = false;
                }else if (!condition) {
                    alert('Please Select Condition');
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
                    alert('Please enter the Nearest Town');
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

            const form = document.getElementById('Vehicle-form');
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'vehicle_sparepart_ad_category';
            hiddenInput.value = '1';
            form.appendChild(hiddenInput);

            const submitBtns = document.querySelectorAll('button[name="vehicle_sparepart_ad_category"]');
            submitBtns.forEach(btn => btn.disabled = true);

            form.submit();
            
            return true;
        }

        document.addEventListener('DOMContentLoaded', function() {
            updateStepCounter();
            updateProgressLine();
            
            const form = document.getElementById('Vehicle-form');
            form.addEventListener('submit', function(e) {
                e.preventDefault();
            });
            
            const submitBtn = document.querySelector('button[name="vehicle_sparepart_ad_category"]');
            if (submitBtn) {
                submitBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    submitForm();
                });
            }
        });

        function resetForm() {
            document.getElementById('Vehicle-form').reset();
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