<?error_reporting(0);

session_start();
if (isset($_SESSION["user_id"])) {
  header("location:adminlogin.php");
}

include 'config.php';

if (isset($_POST["signin"])) {
  
    $email = mysqli_real_escape_string($conn,$_POST["email"]);
    $password = mysqli_real_escape_string($conn, md5($_POST["password"]));
  
    $check_email = mysqli_query($conn, "SELECT id FROM admins WHERE email='$email' AND password=' $password'");
  
    if(mysqli_num_rows($check_email) > 0){
       $row = mysqli_fetch_assoc($check_email);
      $_SESSION["user_id"] = $row['id'];
      header("location: adminpanellist.php");
  
    }else{
      echo "<script>alert(' login datail fail. try again');</script>";
    }
    
    }php




?>