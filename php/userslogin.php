<?php
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

include('header.php');
include 'config/function.php';
include 'config/dbcon.php';
include 'config/auth.php';




if (isset($_POST["signup"])) {
    $username = validate($_POST['user_name']);
    $email = validate($_POST['user_email']);
    $password = validate($_POST['user_password']);
    $confirm_password = validate($_POST['signup_cpassword']);
    
    // Validation
    if ($password !== $confirm_password) {
        $error = "Passwords don't match";
    } else {
        // Check if username exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = "Username or email already exists";
        } else {
            // Create user
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $email, $hashed_password);
            
            if ($stmt->execute()) {
                redirect('userslogin.php', 'Registration successful. Please login.');
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}

if (isset($_POST["signin"])) {
    $username = validate($_POST['username']);
    $password = validate($_POST['user_password']);
    
    if (authenticateUser($username, $password)) {
        redirect('index.php', 'Login successful');
    } else {
        $error = "Invalid username or password";
    }
}
?>
<script>
        // Nuclear option: Clear entire browser history
        window.history.replaceState({}, "", window.location.href);
    </script>


<html lang="en">
<head>
    <script src="https://kit.fontawesome.com/64d58efce2.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="../css/login.css?v=<?php echo time(); ?>" />
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <title>Sign up | Sign in |</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@48,400,0,0" />

</head>
<body>
<?php
include('navbar.php');
?>

  <div class="container">
    <img src="logotrans 3.png" class="logo" alt="">
    <input type="checkbox" id="flip">
    <div class="cover">
      <div class="front">
        <div class="text">
          <img src="../images/userloginpage.jpeg" alt="mmmmm" class="backImg">

        </div>
      </div>
      <div class="back">

        <div class="text">
          <span class="text-1">Complete miles of journey <br> with one step</span>
          <span class="text-2">Let's get started</span>
        </div>
      </div>
    </div>
    <div class="forms">
        <div class="form-content">
          <div class="login-form">
            <div class="title">Login</div>
      
            <form action="#" class="sign-in-form" method="post">
            <div class="input-boxes">
              <div class="input-box">
                <i class="fas fa-envelope"></i>
                <input type="text" placeholder="email" name="username"  required />
              </div>
              <div class="input-box">
                <i class="fas fa-lock"></i>
                <input type="password" placeholder="Password" name="user_password"  required />
              </div>
         
              <div class="button input-box">
              <input type="submit" value="Login" name="signin" />
               </div>
              <div class="text sign-up-text">Don't have an account? <label for="flip">Sigup now</label></div>
            </div>
        </form>
      </div>

        <div class="signup-form">
          <div class="title">Signup</div>
        <form action="#" class="sign-up-form" method="post" enctype="multipart/form-data">
            <div class="input-boxes">
              <div class="input-box">
                <i class="fas fa-user"></i>
                <input type="text" placeholder="Username" name="user_name" value="<?php echo isset($_POST['user_name']) ? $_POST['user_name'] : ''; ?>" required />
              </div>
              <div class="input-box">
                <i class="fas fa-envelope"></i>
                <input type="email" placeholder="Email"  name="user_email" value="<?php echo isset($_POST['user_email']) ? $_POST['user_email'] : ''; ?>" required/>
              </div>
             
              <div class="input-box">
                <i class="fas fa-envelope"></i>
                <input type="password" placeholder="Password" name="user_password" value="<?php echo isset($_POST['user_password']) ? $_POST['user_password'] : ''; ?>" required />
              </div>
              <div class="input-box">
                <i class="fas fa-lock"></i>
                <input type="password" placeholder="confurm Password" name="signup_cpassword" value="<?php echo isset($_POST['signup_cpassword']) ? $_POST['signup_cpassword'] : ''; ?>" required />
              </div>
   
   
              <br>
               
              <div class="button input-box">
              <input type="submit" name="signup" value="Sign up" />
              </div>
              
           
              <div class="text sign-up-text">Already have an account? <label for="flip">Login now</label></div>
            </div>
      </form>
    </div>
    </div>
    </div>
  </div>

<table>

</table>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const sign_in_btn = document.querySelector("#sign-in-btn");
  const sign_up_btn = document.querySelector("#sign-up-btn");
  const container2 = document.querySelector(".container2");

  sign_up_btn.addEventListener("click", () => {
    container2.classList.add("sign-up-mode");
  });

  sign_in_btn.addEventListener("click", () => {
    container2.classList.remove("sign-up-mode");
  });
});
</script>
    <script src="./js/swiper-bundle.min.js"></script>
    <script src="../js/script.js"></script>
    <script src="../js/swiper-bundle.min.js"></script>
    <script src="../js/fullscreen.js"></script>
    <script src="../js/shadowbox.js"></script>
    <script src="../js/productimagegallery.js?v=<?= time() ?>"></script>
     <script src="../js/copytoclickboard.js"></script>
</body>
</html>
