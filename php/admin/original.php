<?php include('includes/header.php'); ?>
<?php

include('sec.php');
?>

<head>
<link rel="stylesheet" href="../../css/addsettings.css?v=<?php echo time(); ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/emojionearea/3.4.2/emojionearea.min.css"/>
<title>Job Advertisement | Adwire.lk</title>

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
        <label for="job_ad_category">Select Job Category<span class="requiredmsg"><i class="fa-solid fa-star-of-life"></i></span></label>
        <select name="job_ad_category" id="job_ad_category" class="form-control" required>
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
    <div class="col-md-6">
    <label for="">Job Name<span class="requiredmsg"><i class="fa-solid fa-star-of-life"></i></span></label>
    <input type="text" name="name" placeholder="Example: AI/ML Engineer" id="name" value="<?php echo ($old_input['name'] ?? ''); ?>" class="form-control" required>
       </div>
   </div>

   <div class="row mb-3">
   <div class="col-md-6">
        <label for="long_description">Job Vacancy Name<span class="requiredmsg"><i class="fa-solid fa-star-of-life"></i></span></label>
        <input type="text" name="vacancy_for" placeholder="Example: Senior AI/ML Engineer" id="vacancy_for" value="<?php echo ($old_input['vacancy_for'] ?? ''); ?>" class="form-control" required>
    </div>

    <div class="col-md-6">
        <label for="long_description">Salary Info</label>
        <input type="text" name="Salary" id="Salary" placeholder="Example:300000.00 / Per Month" value="<?php echo ($old_input['Salary'] ?? ''); ?>" class="form-control">
    </div>
   </div>

<div class="row mb-3">

    <div class="col-md-6">
        <label for="long_description">Deadline Date<span class="requiredmsg"><i class="fa-solid fa-star-of-life"></i></span></label>
        <input type="date" name="Deadlines" id="Deadlines" placeholder="Example:" value="<?php echo ($old_input['Deadlines'] ?? ''); ?>" class="form-control" required>
    </div>

<div class="col-md-6">
        <label for="long_description">Contact No<span class="requiredmsg"><i class="fa-solid fa-star-of-life"></i></span></label>
        <input type="text" name="Contact_No" id="Contact_No" placeholder="Example: 0734512411" value="<?php echo ($old_input['Contact_No'] ?? ''); ?>" class="form-control" required>
   
    </div>
</div>

   <div class="row mb-3">
        <?php
        $previewThumbnail = isset($_SESSION['pending_job']['thumbnailImage']) ? $_SESSION['pending_job']['thumbnailImage'] : null;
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
                         <?= !empty($_SESSION['pending_job']['thumbnailImage']) ? '' : 'required' ?>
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
        <input type="text" name="job_ad_nearest_town" placeholder="Example: Colombo" id="job_ad_nearest_town" value="<?php echo ($old_input['job_ad_nearest_town'] ?? ''); ?>" class="form-control" required>
   
    </div>

    <div class="col-md-6">
        <label for="long_description">Pickup Address<span class="requiredmsg"><i class="fa-solid fa-star-of-life"></i></span></label>
        <input type="text" name="Address" id="Address" placeholder="Example: 123 Galle Road, Colombo 03" value="<?php echo ($old_input['Address'] ?? ''); ?>" class="form-control" required>
    </div>
   </div>
   
    <div class="row mb-3">
    <div class="col-md-12">
           <label for="meta_keyword">Google Map Embed Link <a href="https://youtu.be/hNV9wMXDOLk?si=csXw-tT9vrpV6Gth" class="embedhelp" target="_blank"> [Click here for a quick video guide]</a></label>
           <textarea name="google_map_link"  class="form-control" placeholder="Example:  <iframe>........</iframe>" rows="4" style=" box-shadow: none !important;"><?php echo ($old_input['google_map_link'] ?? ''); ?></textarea>
    </div>
    </div>


   <div class="row mb-3">
   <div class="col-md-12">
        <label for="long_description">Application Url</label>
        <input type="text" name="applicationurl" id="applicationurl" placeholder="Example: https://ABC.Lk" value="<?php echo ($old_input['applicationurl'] ?? ''); ?>" class="form-control">
   
    </div>

    </div>


<div class="row mb-3">
<div class="col-md-12">
        <label for="meta_title">Required Education Limits</label>
        <textarea name="Required_education_limit" class="form-control" placeholder="Example: BSc (Hons) in Information Technology - Artificial Intelligence" rows="3" ><?php echo ($old_input['Required_education_limit'] ?? ''); ?></textarea>

</div>
</div>

<div class="row mb-3">
<div class="col-md-12">
        <label for="long_description">Required Working Experiences</label>
        <textarea name="Required_working_experience" class="form-control" placeholder="Example:  3+ years of hands-on experience with AI / ML" rows="3" ><?php echo ($old_input['Required_working_experience'] ?? ''); ?></textarea>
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
          $stmt = $conn->prepare("SELECT COUNT(*) as total FROM job WHERE publisher_id = ?");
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
        <button type="submit" name="job_ad_save" id="nextbutton" class="btn">Next</button>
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
    </div>
    <?php unset($_SESSION['old_input']); ?>
</form>
        </div>
    </div>
</div>
<script src="../../js/thumbnail.js"></script>
<?php include('includes/footer.php'); ?>

