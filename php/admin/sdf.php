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
?>

<head>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/emojionearea/3.4.2/emojionearea.min.css"/>
<link rel="stylesheet" href="../../css/editsettings.css?v=<?php echo time(); ?>">
<title>Job Advertisement Edit | Adwire.lk</title>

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
                <input type="hidden" name="job_ad_id" value="<?= $service['data']['job_ad_id']; ?>" required>
                <input type="hidden" name="table" value="<?= $table;?>" required>
                <div class="row mb-3">
                    <div class="col-md-6">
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
                    

                    <label for="job_ad_category">Select Job Category<span class="requiredmsg"> <i class="fa-solid fa-star-of-life"></i> </span> </label>
                      <select name="job_ad_category" id="job_ad_category" class="form-control" required>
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

                    <div class="col-md-6">
                        <label for="">Job Name<span class="requiredmsg"> <i class="fa-solid fa-star-of-life"></i> </span> </label>
                        <input type="text" name="name" id="name" value="<?= $service['data']['name']; ?>" class="form-control" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="">Job Vacancy Name<span class="requiredmsg"> <i class="fa-solid fa-star-of-life"></i> </span> </label>
                        <input type="text" name="vacancy_for" id="vacancy_for" class="form-control" value="<?= $service['data']['job_ad_vacancy']; ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label for="">Salary Info</label>
                        <input type="text" name="Salary" id="Salary" class="form-control" value="<?= $service['data']['price']; ?>">
                    </div>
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
        <input type="text" name="job_ad_nearest_town" id="job_ad_nearest_town" class="form-control" value="<?= $service['data']['job_ad_nearest_town']; ?>" required>
    </div>
</div>

                <div class="row mb-3">
                    

                    <div class="col-md-6">
                        <label for="">Pickup Address<span class="requiredmsg"> <i class="fa-solid fa-star-of-life"></i> </span> </label>
                        <input type="text" name="Address" id="Address" class="form-control" value="<?= $service['data']['job_ad_address']; ?>" required>
                    </div>
               
                     <div class="col-md-6">
                        <label for="">Deadline Date<span class="requiredmsg"> <i class="fa-solid fa-star-of-life"></i> </span> </label><br>
                        <input type="date" name="Deadlines" id="Deadlines" class="form-control" value="<?= date('Y-m-d', strtotime($service['data']['job_ad_deadline'])); ?>" required>
                    </div> 
                </div>



<div class="row mb-3">

<div class="col-md-6">
    <?php
    // Prefer session preview if exists, else fall back to saved database image
    $previewThumbnail = isset($_SESSION['pending_job']['thumbnailImage'])
        ? $_SESSION['pending_job']['thumbnailImage']
        : (!empty($service['data']['job_ad_images'])
            ? $service['data']['job_ad_images']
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
             src="<?= $previewThumbnail ? htmlspecialchars($previewThumbnail) : '#' ?>"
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
                        <label for="">Contact No.<span class="requiredmsg"> <i class="fa-solid fa-star-of-life"></i> </span> </label>
                        <input type="tel" name="Contact_No" id="Contact_No" class="form-control" value="<?= $service['data']['job_ad_Contact_No']; ?>" required>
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
                         <label for="meta_title">Application Url</label>
                        <input type="text" name="applicationurl" id="applicationurl" class="form-control" value="<?= $service['data']['applicationurl']; ?>">
                 </div>

                </div>

                <div class="row mb-3">
                   <div class="col-md-12">
                        <label for="meta_keyword">Required Working Experiences</label>
                        <textarea name="Required_working_experience" class="form-control" rows="3" ><?=$service['data']['job_ad_Required_work_experience']; ?></textarea>
                    </div>   
                    </div>     
                   
                <div class="row mb-3"> 
                 <div class="col-md-12">
                         <label for="meta_title">Required Education Limits</label>
                         <textarea name="Required_education_limit" class="form-control" rows="3" ><?=$service['data']['job_ad_Required_education']; ?></textarea>
                 </div>

                </div>

                
              
               <div class="row mb-3">
                    <div class="col-md-12">
                      <label for="long_description">Google Map Embed Link <a href="https://youtu.be/hNV9wMXDOLk?si=csXw-tT9vrpV6Gth" class="embedhelp" target="_blank"> [Click here for a quick video guide]</a></label>
                      <textarea name="google_map_link" id="google_map_link" class="form-control" rows="4"><?= $service['data']['google_map']; ?></textarea>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <label for="meta_keyword">Other Detail</label>
                        <textarea name="other_detail" id="textarea" class="form-control" rows="3" style=" box-shadow: none !important;"><?=$service['data']['job_ad_other_detail']; ?></textarea>
                          <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
                          <script src="https://cdnjs.cloudflare.com/ajax/libs/emojionearea/3.4.2/emojionearea.min.js" ></script>
    
                         <script type="text/javascript">
                             $('#textarea').emojioneArea({
                                 pickerPosition:'bottom'
                             });
                          </script>                
                    </div>
                </div>
                 <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

                 <?php include('custormer_update_detail.php') ?>

                <div class="mb-3 text-end">
                    <button type="submit" name="jobupdatejob" id="updatebutton" class="btn btn-primary">Apply</button>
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

<?php
    } else {
        echo "<h5>No data found.</h5>";
    }
} else {
    echo "<h5>Something went wrong.</h5>";
}

include('includes/footer.php');
?>
