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

$table = 'job';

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
$checkTableQuery = "SELECT * FROM job ";
$checkTableResult = mysqli_query($conn, $checkTableQuery);

if (mysqli_num_rows($checkTableResult) == 0) {
    echo "<h5>Error: Table '$table' does not exist.</h5>";
    return false;
}

// Fetch data dynamically from the table
$service = getById($table, $paramResult);

if ($service) {
    if ($service['status'] == 200) {
        $existingImages = isset($service['data']['job_ad_images']) && !empty($service['data']['job_ad_images']) 
        ? explode(',', $service['data']['job_ad_images']) 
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
<title>Job Advertisement Edit | Adwire.lk</title>

</head>

<?php include('includes/navbar.php'); 
$old_input = $_SESSION['old_input'] ?? [];
?>

<body>
    <div class="container">
        <div class="header">
            <h1><i class="fa-solid fa-truck-ramp-box"></i> Job Advertisement Edit</h1>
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
            
            <input type="hidden" name="job_ad_id" value="<?= $service['data']['job_ad_id']; ?>" required>
            <input type="hidden" name="table" value="<?= $table;?>" required>

            <!-- Step 1: Basic Information & Images -->
            <div class="step-content active" id="step1">

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="" class="required">Advertisement Name</label>
                            <input type="text" name="name" id="name" placeholder="Example: Brooms for sale" class="form-control" value="<?= $service['data']['name']; ?>" required>
                        </div>
                    </div> 

                   <div class="col-md-6">
                        <div class="form-group">
                           <?php $selected_category = html_entity_decode($service['data']['job_ad_category'] ?? ''); ?>
                        <?php
                           $si_to_en = [
                              "විකුණුම් සහ අලෙවිකරණය" => "Sales & Marketing",
                              "තොරතුරු තාක්ෂණ සහ මෘදුකාංග සංවර්ධනය" => "IT & Software Development",
                              "පාරිභෝගික සේවා සහ ඇමතුම් මධ්‍යස්ථාන" => "Customer Service & Call Center",
                              "ගිණුම්කරණය සහ මුල්‍ය" => "Accounting & Finance",
                              "පරිපාලන සහ කාර්යාල සහායක" => "Administration & Office Supporter",
                              "අධ්‍යාපනය සහ ඉගැන්වීම" => "Education & Teaching",
                              "සෞඛ්‍ය සහ වෛද්‍ය" => "Healthcare & Medical",
                              "ඉංජිනේරු" => "Engineering",
                              "ප්‍රවාහන සහ සැපයුම්" => "Transport & Logistics",
                              "ඉදිකිරීම් සහ ගෘහ නිර්මාණ ශිල්පය" => "Construction & Architecture",
                              "ආගන්තුක සත්කාරය සහ සංචාරක" => "Hospitality & Tourism",
                              "නිෂ්පාදනය සහ මෙහෙයුම්" => "Manufacturing & Operations",
                              "ආරක්ෂාක" => "Security",
                              "විලාසිතා සහ රූපලාවන්‍ය" => "Fashion & Beauty",
                              "මාධ්‍ය සහ නිර්මාණකරනය" => "Media & Creative",
                              "කෘෂිකාර්මික රැකියාව" => "Agriculture job",
                              "නීති සහ උපදේශක" => "Legal & Consultor",
                              "අර්ධකාලීන රැකියා සහ නිදහස් රැකියා" => "Part-Time & Freelance",
                              "සීමාවාසික පුහුණුව සහ පුහුණු භූමිකාව" => "Internships & Trainee Roles"
                           ];
                           
                           if (isset($si_to_en[$selected_category])) {
                               $selected_category = $si_to_en[$selected_category];
                           }
                        ?>
                    

                    <label for="job_ad_category" class="required">Select Job Category</label>
                      <select name="job_ad_category" id="job_ad_category" class="form-control" required>
                        <option value="">Select Job Category</option>
                          <option value="Sales & Marketing" <?= $selected_category == 'Sales & Marketing' ? 'selected' : '' ?>>Sales & Marketing</option>
                          <option value="IT & Software Development" <?= $selected_category == 'IT & Software Development' ? 'selected' : '' ?>>IT & Software Development</option>
                          <option value="Customer Service & Call Center" <?= $selected_category == 'Customer Service & Call Center' ? 'selected' : '' ?>>Customer Service & Call Center</option>
                          <option value="Accounting & Finance" <?= $selected_category == 'Accounting & Finance' ? 'selected' : '' ?>>Accounting & Finance</option>
                          <option value="Administration & Office Supporter" <?= $selected_category == 'Administration & Office Supporter' ? 'selected' : '' ?>>Administration & Office Supporter</option>
                          <option value="Education & Teaching" <?= $selected_category == 'Education & Teaching' ? 'selected' : '' ?>>Education & Teaching</option>
                          <option value="Healthcare & Medical" <?= $selected_category == 'Healthcare & Medical' ? 'selected' : '' ?>>Healthcare & Medical</option>
                          <option value="Engineering" <?= $selected_category == 'Engineering' ? 'selected' : '' ?>>Engineering</option>
                          <option value="Transport & Logistics" <?= $selected_category == 'Transport & Logistics' ? 'selected' : '' ?>>Transport & Logistics</option>
                          <option value="Construction & Architecture" <?= $selected_category == 'Construction & Architecture' ? 'selected' : '' ?>>Construction & Architecture</option>
                          <option value="Hospitality & Tourism" <?= $selected_category == 'Hospitality & Tourism' ? 'selected' : '' ?>>Hospitality & Tourism</option>
                          <option value="Manufacturing & Operations" <?= $selected_category == 'Manufacturing & Operations' ? 'selected' : '' ?>>Manufacturing & Operations</option>
                          <option value="Security" <?= $selected_category == 'Security' ? 'selected' : '' ?>>Security</option>
                          <option value="Fashion & Beauty" <?= $selected_category == 'Fashion & Beauty' ? 'selected' : '' ?>>Fashion & Beauty</option>
                          <option value="Media & Creative" <?= $selected_category == 'Media & Creative' ? 'selected' : '' ?>>Media & Creative</option>
                          <option value="Agriculture job" <?= $selected_category == 'Agriculture job' ? 'selected' : '' ?>>Agriculture job</option>
                          <option value="Legal & Consultor" <?= $selected_category == 'Legal & Consultor' ? 'selected' : '' ?>>Legal & Consultor</option>
                          <option value="Part-Time & Freelance" <?= $selected_category == 'Part-Time & Freelance' ? 'selected' : '' ?>>Part-Time & Freelance</option>
                          <option value="Internships & Trainee Roles" <?= $selected_category == 'Internships & Trainee Roles' ? 'selected' : '' ?>>Internships & Trainee Roles</option>
                          <option value="Other" <?= $selected_category == 'Other' ? 'selected' : '' ?>>Other</option>
                      </select>
                        </div>
                    </div>
                </div>                
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="" class="required">Job Vacancy Name</label>
                            <input type="text" name="vname" id="vname" placeholder="Example: Brooms for sale" class="form-control" value="<?= $service['data']['job_ad_vacancy']; ?>" required>
                        </div>
                    </div> 

                   <div class="col-md-6">
                        <div class="form-group">
                            <label for="" class="required">Salary Info</label>
                            <input type="text" name="Salary" id="Salary" class="form-control" value="<?= $service['data']['price']; ?>">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="" class="required">Deadline Date</label>
                            <input type="date" name="Deadlines" id="Deadlines" class="form-control" value="<?= date('Y-m-d', strtotime($service['data']['job_ad_deadline'])); ?>" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                          <?php include 'editformimage.php'; ?>
                    </div>
                </div>

                <div class="btn-group">
                    <div>
                </div>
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
                             <label for="distric" class="required">Select District</label>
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
                            <input type="text" name="job_ad_nearest_town" id="nearest-town" value="<?= $service['data']['job_ad_nearest_town']; ?>" class="form-control" placeholder="Example: Colombo" required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="address">Pickup Address</label>
                    <input type="text" id="address" name="Address" class="form-control" value="<?= $service['data']['job_ad_address']; ?>" placeholder="Example: 123 Galle Road, Colombo 03">
                </div>

                <?php include('editgooglemap.php') ?>

                <div class="btn-group">
                    <button type="button" class="btn btn-prev" onclick="prevStep(1)"><i class="fas fa-arrow-left"></i> Go Back</button>
                    <button type="button" class="btn btn-next" onclick="nextStep(3)">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>

            <!-- Step 3: Facilities, job Details & Submit -->
        <div class="step-content" id="step3">
                <div class="form-group">
                    <label for="status">Status (Checked=Hidden, Unchecked=Visible)</label><br>
                    <input type="checkbox" name="status" id="status" style="width:30px; height:30px;"<?= $service['data']['status'] == 1 ? 'checked' : ''; ?>>
                </div>

                <!-- job Details - Moved from Step 4 -->
                <div class="form-group">
                    <label for="description">Application Url</label>
                    <input type="text" name="applicationurl" id="applicationurl" class="form-control" value="<?= $service['data']['applicationurl']; ?>">
                </div>                
                
                <div class="form-group">
                    <label for="description">Required Working Experiences</label>
                    <textarea name="Required_working_experience" class="form-control" rows="3" ><?=$service['data']['job_ad_Required_work_experience']; ?></textarea>
                </div>

                <div class="form-group">
                    <label for="description">Required Education Limits</label>
                    <textarea name="Required_education_limit" class="form-control" rows="3" ><?=$service['data']['job_ad_Required_education']; ?></textarea>
                </div>                
                
                <div class="form-group">
                    <label for="description">Other Details</label>
                     <textarea name="other_detail" id="textarea" class="form-control" rows="3" style=" box-shadow: none !important;"><?=$service['data']['job_ad_other_detail']; ?></textarea>                </div>

                <div class="success-message" id="success-message">
                    <i class="fas fa-check-circle"></i> Your advertisement has been successfully updated!
                </div>

                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

                <?php include('custormer_update_detail.php') ?>

                <div class="btn-group">
                    <button type="button" class="btn btn-prev" onclick="prevStep(2)"><i class="fas fa-arrow-left"></i> Go Back</button>
                    <button type="submit" name="jobupdatejob" class="btn btn-submit">Update Advertisement <i class="fa-solid fa-truck-ramp-box"></i></button>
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
        const name = document.getElementById('name').value;
        const job_ad_category = document.getElementById('job_ad_category').value;
        const vname = document.getElementById('vname').value;
        const Deadlines = document.getElementById('Deadlines').value;
        
        // Check if there are ANY images (existing OR new)
        const existingImageCount = document.querySelectorAll('#image-preview .existing-image').length;
        const newImageCount = document.querySelectorAll('#image-preview .new-image').length;
        const totalImages = existingImageCount + newImageCount;
        
        if (!name) {
            alert('Please enter an advertisement name');
            isValid = false;
        } else if (!job_ad_category) {
            alert('Please select a job category');
            isValid = false;
        } else if (!vname) {
            alert('Please enter a vacancy name');
            isValid = false;
        } else if (!Deadlines) {
            alert('Please enter a deadlines date');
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
            hiddenInput.name = 'jobupdatejob';
            hiddenInput.value = '1';
            form.appendChild(hiddenInput);

            const submitBtns = document.querySelectorAll('button[name="jobupdatejob"]');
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
            
            const submitBtn = document.querySelector('button[name="jobupdatejob"]');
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

<?php
    } else {
        echo "<h5>No data found.</h5>";
    }
} else {
    echo "<h5>Something went wrong.</h5>";
}

?>