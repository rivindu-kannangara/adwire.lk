<?php 
session_start();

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
<?php include('includes/header.php'); ?>

<head>
    <link rel="stylesheet" href="../../css/adminpanel.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <title>Adminpanel | AdWire.Lk</title>
</head>

<body>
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


    <div class="admintable">
    <div class="col-md-12">
      
                <h4 class="currentads">Enquary List</h4>
        </div>
        <div class="card-body">

        <?= alertMessage(); ?>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Each Category Id</th>
                        <th>Topic</th>
                        <th>Created_at</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                          $users = getAllenquaries('enquaries');
                          if(mysqli_num_rows($users) > 0)
                          {
                               foreach($users as $userItem)
                               ?>
                                       <tr>
                    <td><?= $userItem['category']; ?></td>
                    <td><?= $userItem['each_category_id']; ?></td>
                    <td><?= $userItem['topic']; ?></td>
                    <td><?= $userItem['created_at']; ?></td>
                    <td><?= $userItem['Checked_status'] == 0 ?'not checked':'checked'; ?></td>
                  
                    <td>
                        <a href="enquary.php?id=<?= $userItem['id']; ?>" class="btn btn-success btn-sm">Read</a>
                     </td>
                    </tr>
                               <?php
                          }
                          else
                          {
                            ?>
                            <tr>
                                <td clospan="5">no record found</td>
                          </tr>
                          <?php
                          }
                      
                    ?>
            
                </tbody>
            </table>
        </div>
    </div>
</div>

    <a href="workerlogout.php" class="btn btn-primary float-start">Log Out</a>


</body>
</html>
