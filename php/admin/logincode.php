<?php



error_reporting(0);

session_start();
if (isset($_SESSION["user_id"])) {
  header("location:login.php");
}

include 'config.php';

if (isset($_POST["signup"])) {
  $publisher_name = mysqli_real_escape_string($conn,$_POST["publisher_name"]);
  $publisher_email = mysqli_real_escape_string($conn,$_POST["publisher_email"]);
  $publisher_password	 = mysqli_real_escape_string($conn, md5($_POST["publisher_password	"]));
  $signup_cpassword = mysqli_real_escape_string($conn, md5($_POST["signup_cpassword"]));
  $publisher_phone_number = mysqli_real_escape_string($conn,$_POST["publisher_phone_number"]);

  $check_email = mysqli_num_rows(mysqli_query($conn, "SELECT email FROM addpublisher WHERE email='$publisher_email'"));

  if($publisher_password	 !== $signup_cpassword){
     echo "<script>alert('password did not match.');</script>";
  }
  elseif($check_email > 0){

    echo "<script>alert('email alredy exiest in database.');</script>";

  } else {
    
    $sql = "INSERT INTO addpublisher (publisher_name, email, password , publisher_phone_number,) VALUES ('$publisher_name', '$publisher_email',' $publisher_password', '$publisher_phone_number')";
    $result = mysqli_query($conn, $sql);
    if($result){
      echo "<script>alert(' login successfull.');</script>";
    }

    else {
      
      echo "<script>alert('login fail.');</script>";
    }

  }


}





if (isset($_POST["signin"])) {
  
  $email = mysqli_real_escape_string($conn,$_POST["email"]);
  $password = mysqli_real_escape_string($conn, md5($_POST["password"]));

  $check_email = mysqli_query($conn, "SELECT id FROM users WHERE email='$email' AND password=' $password'");

  if(mysqli_num_rows($check_email) > 0){
     $row = mysqli_fetch_assoc($check_email);
    $_SESSION["user_id"] = $row['id'];
    header("location: welcome.php");

  }else{
    echo "<script>alert(' login datail fail. try again');</script>";
  }
  
  }

?>
