<?php
include 'config.php';

if (isset($_POST["forgot_password"])) {
    $email = mysqli_real_escape_string($conn, $_POST["email"]);

    // Check if the email exists
    $query = "SELECT * FROM addpublisher WHERE publisher_email=?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        $token = bin2hex(random_bytes(50)); // Generate a unique token
        $expiry = date("Y-m-d H:i:s", strtotime("+1 hour")); // Token valid for 1 hour

        // Store the token in the database
        $update_sql = "UPDATE addpublisher SET reset_token=?, reset_token_expiry=? WHERE publisher_email=?";
        $stmt = mysqli_prepare($conn, $update_sql);
        mysqli_stmt_bind_param($stmt, "sss", $token, $expiry, $email);
        mysqli_stmt_execute($stmt);

        // Send reset link via email
        $reset_link = "http://yourwebsite.com/reset_password.php?token=$token";
        $subject = "Password Reset Request";
        $message = "Click the link below to reset your password: \n\n$reset_link";
        $headers = "From: no-reply@yourwebsite.com";

        if (mail($email, $subject, $message, $headers)) {
            echo "<script>alert('Password reset link sent! Check your email.');</script>";
        } else {
            echo "<script>alert('Error sending email. Try again.');</script>";
        }
    } else {
        echo "<script>alert('Email not found.');</script>";
    }
}
?>

<html>
<head><title>Forgot Password</title></head>
<body>
    <form method="post">
        <h2>Forgot Password</h2>
        <input type="email" name="email" placeholder="Enter your email" required>
        <input type="submit" name="forgot_password" value="Send Reset Link">
    </form>
</body>
</html>
