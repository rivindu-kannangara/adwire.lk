<?php
include 'config.php';

if (isset($_GET["token"])) {
    $token = $_GET["token"];

    // Verify the token
    $sql = "SELECT * FROM addpublisher WHERE reset_token=? AND reset_token_expiry > NOW()";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $token);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['reset_password'])) {

            $new_password = mysqli_real_escape_string($conn, $_POST["new_password"]);
            $confirm_password = mysqli_real_escape_string($conn, $_POST["confirm_password"]);

            if ($new_password !== $confirm_password) {
                echo "<script>alert('Passwords do not match.');</script>";
            } else {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

                // Update password and remove token
                $update_sql = "UPDATE addpublisher SET publisher_password=?, reset_token=NULL, reset_token_expiry=NULL WHERE publisher_email=?";
                $stmt = mysqli_prepare($conn, $update_sql);
                mysqli_stmt_bind_param($stmt, "ss", $hashed_password, $row['publisher_email']);
                mysqli_stmt_execute($stmt);

                echo "<script>alert('Password updated successfully! You can now log in.'); window.location='login.php';</script>";
            }
        }
    } else {
        echo "<script>alert('Invalid or expired token.');</script>";
        exit();
    }
} else {
    echo "<script>alert('No token provided.');</script>";
    exit();
}
?>

<html>
<head><title>Reset Password</title></head>
<body>
    <form method="post">
        <h2>Reset Password</h2>
        <input type="password" name="new_password" placeholder="Enter new password" required>
        <input type="password" name="confirm_password" placeholder="Confirm new password" required>
        <input type="submit" name="reset_password" value="Update Password">
    </form>
</body>
</html>
