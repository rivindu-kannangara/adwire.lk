<?php include('includes/header.php'); 

include('sec.php');

$existingTags = [];
$sql = "SELECT tag_name FROM tags"; // Your table containing pre-existing tags
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $existingTags[] = $row['tag_name'];
}
$category = 'education';
?>

<head>
<link rel="stylesheet" href="../../css/addsettings.css?v=<?php echo time(); ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/emojionearea/3.4.2/emojionearea.min.css"/>
<title>Education Advertisement | Adwire.lk</title>

</head>

<?php include('includes/navbar.php'); 
$old_input = $_SESSION['old_input'] ?? [];
?>

<body>
    <div class="container">
        <div class="header">
            <h1><i class="fa-solid fa-user-graduate"></i> Education Advertisement</h1>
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

        <form id="education-form" action="code.php" method="POST" enctype="multipart/form-data">
            <!-- Step 1: Basic Information & Images -->
            <div class="step-content active" id="step1">
              

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="education-name" class="required">Advertisement Name</label>
                            <input type="text" name="name" id="education-name" class="form-control" value="<?php echo ($old_input['name'] ?? ''); ?>" placeholder="Example: A/L Maths Class">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                               <label for="education_ad_category" class="required">Select Education Type</label>
                                <select name="education_ad_category" id="education_ad_category" class="form-control" >
                                    <option value="">Select Education Type</option>
                                     <option value="G.C.E. O/L Tuition" <?php if (($old_input['education_ad_category'] ?? '') === 'G.C.E. O/L Tuition') echo 'selected'; ?>>G.C.E. O/L Tuition</option>
                                     <option value="G.C.E. A/L Tuition" <?php if (($old_input['education_ad_category'] ?? '') === 'G.C.E. A/L Tuition') echo 'selected'; ?>>G.C.E. A/L Tuition</option>
                                     <option value="Home Visit Tuition" <?php if (($old_input['education_ad_category'] ?? '') === 'Home Visit Tuition') echo 'selected'; ?>>Home Visit Tuition</option>
                                     <option value="Language Classes" <?php if (($old_input['education_ad_category'] ?? '') === 'Language Classes') echo 'selected'; ?>>Language Classes</option>
                                     <option value="University Courses" <?php if (($old_input['education_ad_category'] ?? '') === 'University Courses') echo 'selected'; ?>>University Courses</option>
                                     <option value="International School Tuition" <?php if (($old_input['education_ad_category'] ?? '') === 'International School Tuition') echo 'selected'; ?>>International School Tuition</option>
                                     <option value="Primary School Education" <?php if (($old_input['education_ad_category'] ?? '') === 'Primary School Education') echo 'selected'; ?>>Primary School Education</option>
                                     <option value="Secondary School Education" <?php if (($old_input['education_ad_category'] ?? '') === 'Secondary School Education') echo 'selected'; ?>>Secondary School Education</option>
                                     <option value="IT & Computer Courses" <?php if (($old_input['education_ad_category'] ?? '') === 'IT & Computer Courses') echo 'selected'; ?>>IT & Computer Courses</option>
                                     <option value="Music, Dancing & Art Classes" <?php if (($old_input['education_ad_category'] ?? '') === 'Music, Dancing & Art Classes') echo 'selected'; ?>>Music, Dancing & Art Classes</option>
                                     <option value="Photography & Videography" <?php if (($old_input['education_ad_category'] ?? '') === 'Photography & Videography') echo 'selected'; ?>>Photography & Videography</option>
                                     <option value="Fashion Design" <?php if (($old_input['education_ad_category'] ?? '') === 'Fashion Design') echo 'selected'; ?>>Fashion Design</option>
                                     <option value="Yoga & Meditation Training" <?php if (($old_input['education_ad_category'] ?? '') === 'Yoga & Meditation Training') echo 'selected'; ?>>Yoga & Meditation Training</option>
                                    <option value="Other" <?php if (($old_input['education_ad_category'] ?? '') === 'Other') echo 'selected'; ?>>Other</option>
                                </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                   <div class="col-md-6">
                        <div class="form-group">
                            <label for="long_description" class="required">Subject</label>
                            <input type="text" name="subject" id="subject" placeholder="Example: Sinhala" value="<?php echo ($old_input['subject'] ?? ''); ?>" class="form-control" required>
                        </div>
                    </div>

                   <div class="col-md-6">
                        <div class="form-group">
                            <label for="long_description" class="required">Fees / Price</label>
                            <input type="text" id="price" name="product_price" placeholder="Example: 5000.00" value="<?php echo ($old_input['product_price'] ?? ''); ?>" class="form-control" required>
                        </div>
                    </div>
                </div> 
                
                <div class="row">

                     <div class="col-md-12">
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
                            <input type="text" name="education_ad_nearest_town" id="nearest-town" value="<?php echo ($old_input['education_ad_nearest_town'] ?? ''); ?>" class="form-control" placeholder="Example: Colombo" required>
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
                    <button type="submit" name="education_ad_save" class="btn btn-submit">Submit Advertisement <i class="fa-solid fa-user-graduate"></i></i></button>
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
                const name = document.getElementById('education-name').value;
                const education_ad_category = document.getElementById('education_ad_category').value;
                const subject = document.getElementById('subject').value;
                const price = document.getElementById('price').value;
                const images = document.getElementById('images').value;
                
                if (!name) {
                    alert('Please enter a advertisment name');
                    isValid = false;
                } else if (!education_ad_category) {
                    alert('Please select education type');
                    isValid = false;
                }else if (!subject) {
                    alert('Please enter subject');
                    isValid = false;
                }else if (!price) {
                    alert('Please enter a price / fee');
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

            const form = document.getElementById('education-form');
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'education_ad_save';
            hiddenInput.value = '1';
            form.appendChild(hiddenInput);

            const submitBtns = document.querySelectorAll('button[name="education_ad_save"]');
            submitBtns.forEach(btn => btn.disabled = true);

            form.submit();
            
            return true;
        }

        document.addEventListener('DOMContentLoaded', function() {
            updateStepCounter();
            updateProgressLine();
            
            const form = document.getElementById('education-form');
            form.addEventListener('submit', function(e) {
                e.preventDefault();
            });
            
            const submitBtn = document.querySelector('button[name="education_ad_save"]');
            if (submitBtn) {
                submitBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    submitForm();
                });
            }
        });

        function resetForm() {
            document.getElementById('education-form').reset();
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