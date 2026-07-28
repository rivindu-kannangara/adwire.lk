<?php
include('../../php/header.php');
session_start();
include 'config.php';

// Ensure user is logged in
if (!isset($_SESSION['publisher_id'])) {
    echo "<script>alert('Error: No publisher ID found. Please log in again.');</script>";
    exit();
}

$publisher_id = $_SESSION['publisher_id']; // Get publisher ID from session

// Fetch existing data (excluding password)
$sql = "SELECT publisher_name, publisher_email, publisher_phone_number FROM addpublisher WHERE publisher_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $publisher_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($row = mysqli_fetch_assoc($result)) {
    $publisher_name = $row['publisher_name'];
    $publisher_email = $row['publisher_email'];
    $publisher_phone_number = $row['publisher_phone_number'];
} else {
    echo "<script>alert('Error: User not found.');</script>";
    exit();
}

mysqli_stmt_close($stmt);

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update_profile'])) {

    $Edit_publisher_name = mysqli_real_escape_string($conn, $_POST["Edit_publisher_name"]);
    $Edit_publisher_email = mysqli_real_escape_string($conn, $_POST["Edit_publisher_email"]);
    $Edit_publisher_phone_number = mysqli_real_escape_string($conn, $_POST["Edit_publisher_phone_number"]);
    $Edit_publisher_password = mysqli_real_escape_string($conn, $_POST["Edit_publisher_password"]);
    $Edit_signup_cpassword = mysqli_real_escape_string($conn, $_POST["Edit_signup_cpassword"]);

    if (!empty($Edit_publisher_password)) { 
        if ($Edit_publisher_password !== $Edit_signup_cpassword) {
            echo "<script>alert('Passwords do not match.');</script>";
        } else {
            // Hash new password
            $hashed_password = password_hash($Edit_publisher_password, PASSWORD_DEFAULT);
            $sql = "UPDATE addpublisher SET publisher_name=?, publisher_email=?, publisher_password=?, publisher_phone_number=? WHERE publisher_id=?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ssssi", $Edit_publisher_name, $Edit_publisher_email, $hashed_password, $Edit_publisher_phone_number, $publisher_id);
        }
    } else {
        // Update without changing password
        $sql = "UPDATE addpublisher SET publisher_name=?, publisher_email=?, publisher_phone_number=? WHERE publisher_id=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sssi", $Edit_publisher_name, $Edit_publisher_email, $Edit_publisher_phone_number, $publisher_id);
    }

    $result = mysqli_stmt_execute($stmt);

    if ($result) {
        echo "<script>alert('Profile updated successfully!'); window.location.reload();</script>";
    } else {
        echo "<script>alert('Update failed.');</script>";
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conn);
?>



<html>
<head>
    <title>Update Profile</title>
</head>
<body>

<div class="row">
    <div class="col-md-12">
        <div class="card">
        <form class="sign-up-form" method="post">
        <h2 class="title">Update Profile</h2>

        <div class="input-field">
            <i class="fas fa-user"></i>
            <input type="text" placeholder="Username" name="Edit_publisher_name" required value="<?php echo ($publisher_name); ?>" />
        </div>

        <div class="input-field">
            <i class="fas fa-envelope"></i>
            <input type="email" placeholder="Email" name="Edit_publisher_email" required value="<?php echo ($publisher_email); ?>" />
        </div>

        <div class="input-field">
            <i class="fas fa-lock"></i>
            <input type="password" id="passwordField" name="Edit_publisher_password" placeholder="New Password (Leave blank to keep old password)">
        </div>

        <div class="input-field">
            <i class="fas fa-lock"></i>
            <input type="password" id="confirmPasswordField" name="Edit_signup_cpassword" placeholder="Confirm New Password">
        </div>

        <div class="input-field">
            <i class="fas fa-phone"></i>
            <input type="tel" placeholder="WhatsApp Number" name="Edit_publisher_phone_number" required value="<?php echo ($publisher_phone_number); ?>" />
        </div>

        <input type="submit" class="btn" name="update_profile" value="Update Profile" />
    </form>
</div>
</div>
</div>


</body>
</html>
<script>
function togglePassword() {
    var passwordField = document.getElementById("passwordField");
    if (passwordField.type === "password") {
        passwordField.type = "text";
    } else {
        passwordField.type = "password";
    }
}
</script>