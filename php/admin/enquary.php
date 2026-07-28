<?php 
session_start();

include('includes/header.php');
require '../config/dbcon.php';
require '../config/function.php';

// Check if user is logged in
if (!isset($_SESSION['worker_id'])) {
    header("location: login.php");
    exit();
}

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Get user ID from session
$worker_id = $_SESSION['worker_id'];

// Fetch user details
$query = "SELECT * FROM workers WHERE worker_id = '$worker_id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

?>
<head>
    <link rel="stylesheet" href="../../css/enquary.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <title>Adminpanel | AdWire.Lk</title>
</head>
 <nav class="navbar navbar-expand-lg " style="position: fixed; z-index: 1; width: 100%;">
        <div class="container-fluid">
           <a class="navbar-brand" id="weblogo" href="../../index.php"></a>
           
          <div class="navbar-brand ms-auto" id="post_ad2" >
              <a href="categories.php">Post Ad</a>
          </div>
          
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
  
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
             
              <li class="nav-item">
                <a class="nav-link" href="enquary.php">Dashboard</a>
              </li>

              </li>
            </ul>
            </ul>

            <input type="checkbox" id="toggle" class="darkbutton">
      <!--darkmode codes-->
            <label class="toggle" for="toggle">
                <i class="bx bxs-sun"></i>
                <i class="bx bx-moon"></i>
                <span class="ball"></span>
            </label>
            <ul>
              
              
              <script>
              document.addEventListener('DOMContentLoaded', function() {
                  const langSelect = document.querySelector('.lanuagebutton');
              
                  langSelect.addEventListener('change', function() {
                      const lang = this.value;
              
                      // Get current URL including all query params
                      const url = new URL(window.location.href);
              
                      // Set/update lang param without removing others
                      url.searchParams.set('lang', lang);
              
                      // Redirect to new URL
                      window.location.href = url.toString();
                  });
              });
              </script>

              </form>
            </ul>

           
            <?php 
      
      $sql = "SELECT * FROM allads";
      $result = mysqli_query($conn, $sql);
      $queryResults = mysqli_num_rows( $result);

      if ($queryResults > 0){
        while ($row = mysqli_fetch_assoc($result)){
           echo"<div class='artical-box'>
          
           </div>";
        }
      }
      ?>
          </div>
        </div>
      </nav>

  <script>
  const body = document.querySelector("body");
const toggle = document.querySelector("#toggle");
const sunIcon = document.querySelector(".toggle .bxs-sun, .toggle .bx-sun");
const moonIcon = document.querySelector(".toggle .bxs-moon, .toggle .bx-moon");

window.addEventListener("DOMContentLoaded", () => {
    const darkMode = localStorage.getItem("darkMode");

    if (darkMode === "enabled") {
        body.classList.add("dark");
        toggle.checked = true;
        sunIcon.className = "bx bx-sun";
        moonIcon.className = "bx bxs-moon";
    } else {
        sunIcon.className = "bx bxs-sun";
        moonIcon.className = "bx bx-moon";
    }
});

toggle.addEventListener("change", () => {
    body.classList.toggle("dark");

    if (body.classList.contains("dark")) {
        localStorage.setItem("darkMode", "enabled");
        sunIcon.className = "bx bx-sun";
        moonIcon.className = "bx bxs-moon";
    } else {
        localStorage.setItem("darkMode", "disabled");
        sunIcon.className = "bx bxs-sun";
        moonIcon.className = "bx bx-moon";
    }
});

 </script>



<div class="row">
    <div class="col-md-12">
        <div class="cards">
         <div class="card-header">
                <a href="enquaries.php" class="btn btn-danger float-end">back</a>
            </h6>
         </div>
        </div>
        <div class="card-body">
        <form action="enquaricode.php" method="POST">
            <?php
               $paramResult = checkParamId('id');
               if(!is_numeric($paramResult)){
                echo '<h5>'.$paramResult.'</h5>';
                return false;
               }

               $service = getByIdenquary('enquaries',$paramResult);
               if($service)
               {
                  if($service['status'] == 200){
                    ?>

 <input type="hidden" name="enquaryId" value="<?= $service['data']['id'];?>" required>

<div class="enquarydata">
    <h6>Category</h6>
    <p><?= $service['data']['category'];?></p>
</div>

<div class="enquarydata">
    <h6>Category Id</h6>
    <p><?= $service['data']['each_category_id'];?></p>
</div>

<div class="enquarydata">
    <h6>Name</h6>
    <p><?= $service['data']['name'];?></p>
</div>

<div class="enquarydata">
    <h6>Email</h6>
    <p><?= $service['data']['email'];?></p>
</div>

<div class="enquarydata">
    <h6>Phone Number</h6>
    <p><?= $service['data']['phone_number'];?></p>
</div>

<div class="enquarydata">
    <h6>Created At</h6>
    <p><?= $service['data']['created_at'];?></p>
</div>

<div class="enquarydata">
    <h6>Topic</h6>
    <p><?= $service['data']['topic'];?></p>
</div>

<div class="enquarydata">
    <h6>Message</h6>
<?= nl2br($service['data']['message'] ?? '') ?>
</div>




<div class="enquarydata">
    <label>Mark Checked</label> <br>
    <input type="checkbox" name="Checked_status" style="width:25px; height:25px;" <?= $service['data']['Checked_status'] == 1 ? 'checked' : ''; ?> required>
</div>

<div class="col-md-12" id="enquarydata">
        <label for="long_description" class="enquarydata">Special Notes</label>
        <textarea name="Special_notes" class="form-control" rows="3" ><?=$service['data']['Special_notes']; ?></textarea>
</div>

<div class="mb-3">
 <button type="submit" name="updateUser" id="submitbtn" class="btn btn-primary">Submit</button>
</div>



</div>
         
<?php
                  }
               }
               else
               {
                  echo '<h5>something went wrong!</h5>';
               }
            ?>
    </form>
        </div>
    </div>
</div>
</div>

<?php include('includes/footer.php'); ?>

