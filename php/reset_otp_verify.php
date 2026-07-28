<?php
session_start();
include 'config/dbcon.php';
include('header.php');

$errors = [];
$success = '';
$otp_input = '';
$new_password = '';
$confirm_password = '';

if (!isset($_SESSION['reset_email']) || !isset($_SESSION['reset_otp'])) {
    header("Location: forgot_password.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $otp_input = trim($_POST['otp'] ?? '');
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validate OTP
    if (empty($otp_input)) {
        $errors[] = "OTP is required.";
    } elseif ($otp_input !== strval($_SESSION['reset_otp'])) {
        $errors[] = "Incorrect OTP.";
    }

    // Validate new password
    if (empty($new_password) || strlen($new_password) < 4) {
        $errors[] = "Password must be at least 4 characters.";
    } elseif ($new_password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    // If no errors, update password
    if (empty($errors)) {
        $hashed_password = password_hash($new_password, PASSWORD_BCRYPT, ['cost' => 12]);
        $email = $_SESSION['reset_email'];

        $update_query = "UPDATE addpublisher SET publisher_password = ? WHERE publisher_email = ?";
        $stmt = mysqli_prepare($conn, $update_query);
        mysqli_stmt_bind_param($stmt, "ss", $hashed_password, $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        // Clear session variables
        unset($_SESSION['reset_email']);
        unset($_SESSION['reset_otp']);

        $success = "<h3>Password reset successfully</h3><a href='adpublisherlogin.php'> <u>You can now login to your account</u></a>.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <link rel="stylesheet" href="../css/resetpass.css?v=<?php echo time(); ?>">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body>
<?php include('loginnav.php'); ?>

<div class="container">
    <?php if ($success): ?>
        <div class="success"><p><?php echo $success; ?></p></div>
    <?php else: ?>
        <h2>Reset Your Password</h2>
        <p>(Please check your email, including spam or junk folder)</p>

        <?php if (!empty($errors)): ?>
            <div class="error">
                <?php foreach ($errors as $e) echo "<p style='color:red;'>$e</p>"; ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <label for="otp">Enter OTP:</label>
            <input type="text" name="otp" id="otp" required value="<?php echo htmlspecialchars($otp_input); ?>">

            <label for="new_password">New Password:</label>
            <div style="position: relative;">
                <input type="password" name="new_password" id="new_password" required value="<?php echo htmlspecialchars($new_password); ?>">
                <i class="fa-solid fa-eye" onclick="togglePassword('new_password', this)" 
                   style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;"></i>
            </div>

            <label for="confirm_password">Confirm New Password:</label>
            <div style="position: relative;">
                <input type="password" name="confirm_password" id="confirm_password" required value="<?php echo htmlspecialchars($confirm_password); ?>">
                <i class="fa-solid fa-eye" onclick="togglePassword('confirm_password', this)" 
                   style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;"></i>
            </div>

            <button type="submit" class="resetbtn">Reset Password</button>
        </form>

        <script>
        function togglePassword(inputId, icon) {
            const input = document.getElementById(inputId);
            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = "password";
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
        </script>
    <?php endif; ?>
</div>

<?php include('footer.php'); ?>
</body>
</html>
