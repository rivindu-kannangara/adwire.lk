<?php
session_start();

require '../config/dbcon.php';


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['signin'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Query to check if user exists
    $sql = "SELECT * FROM workers WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Check password (plain text, not recommended for security)
        if ($password === $row['password']) {
            $_SESSION['worker_id'] = $row['worker_id'];
            $_SESSION['admin_email'] = $row['email'];
            
            header("Location: enquaries.php");
          } else {
            echo "<script>alert('Incorrect password!');</script>";
        }
    } else {
        echo "<script>alert('No account found with that email!');</script>";
    }
}

$conn->close();
?>

<?php include('includes/header.php');?>

<head>
   
    <link rel="stylesheet" href="../../css/adminlogin.css?v=<?php echo time(); ?>">
  
    <title>Admin Login | AdWire.LK</title>
</head>
<?php include('includes/navbar.php');
  $old_input = $_SESSION['old_input'] ?? [];
?>

<body>
    

<center>
  <h1 class="admin">ADMIN LOGIN</h1>
</center>
     <center>
<div class="adminlogin">
<br>

   <form action="" method="post">
     <div class="form-group">
       <label for="exampleInputEmail1">Email address</label>
       <input type="email" class="form-control"  aria-describedby="emailHelp" placeholder="Enter email" style="width: 60%;" name="email" required>
     </div>
   
     <div class="form-group">
       <label for="exampleInputPassword1">Password</label>
       <input type="password" class="form-control"  placeholder="Password" style="width: 60%;" name="password"  required />
     </div>
   <br>
     <button type="submit" value="Login" name="signin" class="btn btn-primary">Submit</button>
   
   </form> 
      </div>
  </center>



    <?php include('includes/footer.php'); ?>



<script src="/js/custormer.js"></script>
<script src="/js/darkmode.js"></script>
<script src="/js/swiper-bundle.min.js"></script>

</html>

<script>
  function openForm() {
    document.getElementById("myForm").style.display = "block";
  }
  
  function closeForm() {
    document.getElementById("myForm").style.display = "none";
  }
  </script>