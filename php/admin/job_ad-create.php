<?php include('includes/header.php'); 

include('sec.php');

$existingTags = [];
$sql = "SELECT tag_name FROM tags"; // Your table containing pre-existing tags
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $existingTags[] = $row['tag_name'];
}

$category = 'job';

?>

<head>
<link rel="stylesheet" href="../../css/addsettings.css?v=<?php echo time(); ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/emojionearea/3.4.2/emojionearea.min.css"/>
<title>Job Advertisement | Adwire.lk</title>

</head>

<?php include('includes/navbar.php'); 
$old_input = $_SESSION['old_input'] ?? [];
?>

<body>
    <div class="container">
        <div class="header">
            <h1><i class="fa-solid fa-user-doctor"></i> Job Advertisement</h1>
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

        <form id="job-form" action="code.php" method="POST" enctype="multipart/form-data">
            <!-- Step 1: Basic Information & Images -->
            <div class="step-content active" id="step1">
              

                <div class="row">

                  <div class="col-md-6">
                        <div class="form-group">
                              <label for="" class="required">Advertisement Name</label>
                              <input type="text" id="job-name" name="name" placeholder="Example: AI/ML Engineer" id="name" value="<?php echo ($old_input['name'] ?? ''); ?>" class="form-control" required>
                        </div>
                   </div>
                    <div class="col-md-6">
                        <div class="form-group">
                               <label for="job_ad_category" class="required">Select Job Category</label>
                                <select name="job_ad_category" id="job_ad_categories" class="form-control" required>
                                    <option value="">Select Job Category</option>
                                     <option value="Sales & Marketing" <?php if (($old_input['job_ad_category'] ?? '') === 'Sales & Marketing') echo 'selected'; ?>>Sales & Marketing</option>
                                     <option value="IT & Software Development" <?php if (($old_input['job_ad_category'] ?? '') === 'IT & Software Development') echo 'selected'; ?>>IT & Software Development</option>
                                     <option value="Customer Service & Call Center" <?php if (($old_input['job_ad_category'] ?? '') === 'Customer Service & Call Center') echo 'selected'; ?>>Customer Service & Call Center</option>
                                     <option value="Accounting & Finance Accountants" <?php if (($old_input['job_ad_category'] ?? '') === 'Accounting & Finance Accountants') echo 'selected'; ?>>Accounting & Finance</option>
                                     <option value="Administration & Office Supporter" <?php if (($old_input['job_ad_category'] ?? '') === 'Administration & Office Supporter') echo 'selected'; ?>>Administration & Office Supporter</option>
                                     <option value="Education & Teaching" <?php if (($old_input['job_ad_category'] ?? '') === 'Education & Teaching') echo 'selected'; ?>>Education & Teaching</option>
                                     <option value="Healthcare & Medical" <?php if (($old_input['job_ad_category'] ?? '') === 'Healthcare & Medical') echo 'selected'; ?>>Healthcare & Medical</option>
                                     <option value="Engineering" <?php if (($old_input['job_ad_category'] ?? '') === 'Engineering') echo 'selected'; ?>>Engineering</option>
                                     <option value="Transport & Logistics" <?php if (($old_input['job_ad_category'] ?? '') === 'Transport & Logistics') echo 'selected'; ?>>Transport & Logistics</option>
                                     <option value="Construction & Architecture" <?php if (($old_input['job_ad_category'] ?? '') === 'Construction & Architecture') echo 'selected'; ?>>Construction & Architecture</option>
                                     <option value="Hospitality & Tourism" <?php if (($old_input['job_ad_category'] ?? '') === 'Hospitality & Tourism') echo 'selected'; ?>>Hospitality & Tourism</option>
                                     <option value="Manufacturing & Operations" <?php if (($old_input['job_ad_category'] ?? '') === 'Manufacturing & Operations') echo 'selected'; ?>>Manufacturing & Operations</option>
                                     <option value="Security" <?php if (($old_input['job_ad_category'] ?? '') === 'Security') echo 'selected'; ?>>Security</option>
                                     <option value="Fashion & Beauty" <?php if (($old_input['job_ad_category'] ?? '') === 'Fashion & Beauty') echo 'selected'; ?>>Fashion & Beauty</option>
                                     <option value="Media & Creative" <?php if (($old_input['job_ad_category'] ?? '') === 'Media & Creative') echo 'selected'; ?>>Media & Creative</option>
                                     <option value="Agriculture job" <?php if (($old_input['job_ad_category'] ?? '') === 'Agriculture job') echo 'selected'; ?>>Agriculture job</option>
                                     <option value="Legal & Consultor" <?php if (($old_input['job_ad_category'] ?? '') === 'Legal & Consultor') echo 'selected'; ?>>Legal & Consultor</option>
                                     <option value="Part-Time & Freelance" <?php if (($old_input['job_ad_category'] ?? '') === 'Part-Time & Freelance') echo 'selected'; ?>>Part-Time & Freelance</option>
                                     <option value="Internships & Trainee Roles" <?php if (($old_input['job_ad_category'] ?? '') === 'Internships & Trainee Roles') echo 'selected'; ?>>Internships & Trainee Roles</option>
                                    <option value="Other" <?php if (($old_input['job_ad_category'] ?? '') === 'Other') echo 'selected'; ?>>Other</option>
                                   
                                </select>
                        </div>
                    </div>

                </div>

                <div class="row">
                   <div class="col-md-6">
                        <div class="form-group">
                             <label for="long_description" class="required">Job Vacancy Name</label>
                            <input type="text" name="vacancy_for" id="vname" placeholder="Example: Senior AI/ML Engineer" id="vacancy_for" value="<?php echo ($old_input['vacancy_for'] ?? ''); ?>" class="form-control" required>
                        </div>
                    </div>

                   <div class="col-md-6">
                        <div class="form-group">
                            <label for="long_description">Salary Info</label>
                             <input type="text" name="Salary" id="Salary" placeholder="Example:300000.00 / Per Month" value="<?php echo ($old_input['Salary'] ?? ''); ?>" class="form-control">
                        </div>
                    </div>
                </div>     
  
                <div class="row">
                   <div class="col-md-6">
                        <div class="form-group">
                            <label for="long_description" class="required">Deadline Date</label>
                            <input type="date" name="Deadlines" id="Deadlines" placeholder="Example:" value="<?php echo ($old_input['Deadlines'] ?? ''); ?>" class="form-control" required>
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
                            <input type="text" name="job_ad_nearest_town" id="nearest-town" value="<?php echo ($old_input['job_ad_nearest_town'] ?? ''); ?>" class="form-control" placeholder="Example: Colombo" required>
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
                    <label for="long_description">Application Url</label>
                    <input type="text" name="applicationurl" id="applicationurl" placeholder="Example: https://ABC.Lk" value="<?php echo ($old_input['applicationurl'] ?? ''); ?>" class="form-control">
                </div>     

                <div class="form-group">
                    <label for="meta_title">Required Education Limits</label>
                    <textarea name="Required_education_limit" class="form-control" placeholder="Example: BSc (Hons) in Information Technology - Artificial Intelligence" rows="3" ><?php echo ($old_input['Required_education_limit'] ?? ''); ?></textarea>
                </div>                
                
                <div class="form-group">
                    <label for="long_description">Required Working Experiences</label>
                    <textarea name="Required_working_experience" class="form-control" placeholder="Example:  3+ years of hands-on experience with AI / ML" rows="3" ><?php echo ($old_input['Required_working_experience'] ?? ''); ?></textarea>
                </div>               
                
                <div class="form-group">
                  <label for="description">Other Details</label>
                  <textarea id="description" name="other_detail" class="form-control" rows="6" placeholder="Describe more..."><?php echo ($old_input['other_detail'] ?? ''); ?></textarea>
                </div>

                <div class="success-message" id="success-message">
                    <i class="fas fa-check-circle"></i> Your advertisement has been successfully submitted!
                </div>

                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

                <?php include('custormer_detail.php') ?>

                <div class="btn-group">
                    <button type="button" class="btn btn-prev" onclick="prevStep(2)"><i class="fas fa-arrow-left"></i> Go Back</button>
                    <button type="submit" name="job_ad_category_ad" class="btn btn-submit">Submit Advertisement <i class="fa-solid fa-user-doctor"></i></button>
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
                const name = document.getElementById('job-name').value;
                const job_ad_categories = document.getElementById('job_ad_categories').value;
                const vname = document.getElementById('vname').value;
                const Deadlines = document.getElementById('Deadlines').value;
                const images = document.getElementById('images').value;
                
                if (!name) {
                    alert('Please enter a advertisment name');
                    isValid = false;
                 }else if (!job_ad_categories) {
                    alert('Please enter a job ad category');
                    isValid = false;
                }else if (!vname) {
                    alert('Please enter at vacancy name');
                    isValid = false;
                }else if (!Deadlines) {
                    alert('Please enter a deadline date');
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

            const form = document.getElementById('job-form');
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'job_ad_category_ad';
            hiddenInput.value = '1';
            form.appendChild(hiddenInput);

            const submitBtns = document.querySelectorAll('button[name="job_ad_category_ad"]');
            submitBtns.forEach(btn => btn.disabled = true);

            form.submit();
            
            return true;
        }

        document.addEventListener('DOMContentLoaded', function() {
            updateStepCounter();
            updateProgressLine();
            
            const form = document.getElementById('job-form');
            form.addEventListener('submit', function(e) {
                e.preventDefault();
            });
            
            const submitBtn = document.querySelector('button[name="job_ad_category_ad"]');
            if (submitBtn) {
                submitBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    submitForm();
                });
            }
        });

        function resetForm() {
            document.getElementById('job-form').reset();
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