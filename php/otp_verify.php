<?php
session_start();
include 'config/dbcon.php';

// Redirect if session data missing
if (!isset($_SESSION['pending_signup']) || !isset($_SESSION['otp'])) {
    header("Location: adpublisherlogin.php");
    exit();
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle OTP input from multiple inputs named otp[]
    if (isset($_POST['otp']) && is_array($_POST['otp'])) {
        $entered_otp = trim(implode('', $_POST['otp']));
    } else {
        $entered_otp = trim($_POST['otp'] ?? '');
    }

    if ($entered_otp === strval($_SESSION['otp'])) {
        // OTP correct, insert user data into DB
        $data = $_SESSION['pending_signup'];

        $stmt = mysqli_prepare($conn, "INSERT INTO addpublisher (publisher_name, publisher_email, publisher_password, publisher_phone_number, agreed_terms, profileimage) VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssssis", $data['publisher_name'], $data['publisher_email'], $data['publisher_password'], $data['publisher_phone_number'], $data['agreed_terms'], $data['profileimage']);

        if (mysqli_stmt_execute($stmt)) {
            // Get saved redirect URL
            $redirect = $_SESSION['redirect_after_otp'] ?? 'index.php';
            
            // Clear session data
            unset($_SESSION['pending_signup']);
            unset($_SESSION['otp']);
            unset($_SESSION['redirect_after_otp']);

            // Redirect with success parameter to auto-open modal
            $redirect_with_params = $redirect . (strpos($redirect, '?') !== false ? '&' : '?') . 'signup_success=1&message=' . urlencode('Signup successful! Please log in.');
            
            header("Location: $redirect_with_params");
            exit();
        } else {
            $errors[] = "Database error. Try again.";
        }
    } else {
        $errors[] = "Invalid OTP. Please try again.";
    }
}

// Handle resend OTP request
if (isset($_GET['resend']) && isset($_SESSION['pending_signup'])) {
    $otp = rand(100000, 999999);
    $_SESSION['otp'] = $otp;

    $data = $_SESSION['pending_signup'];
    $phone = $data['publisher_phone_number'];

    // Convert to international format if needed
    if (preg_match('/^0\d{9}$/', $phone)) {
        $phone = '94' . substr($phone, 1);
    }

    $message = urlencode("Your new AdWire verification code is: $otp");

    $url = "https://quicksend.lk/Client/api.php?FUN=SEND_SINGLE&with_get=true"
         . "&un=kkrsandipa@gmail.com"
         . "&up=13088544068b99e39cd341411849581"
         . "&senderID=Adwire.LK"
         . "&msg=$message"
         . "&to=$phone";

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_error = curl_error($ch);
    curl_close($ch);

    if (!$curl_error && strpos($response, "Success") !== false) {
        echo "<script>alert('OTP has been resent to your mobile number.');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verify OTP</title>
    <link rel="stylesheet" href="../css/otp.css">
</head>
<body>
<?php include("header.php");?>
<?php include("navbar.php");?>
<div class="otpcontainer">
    <?php
    if (!empty($errors)) {
        echo '<div class="alert alert-danger">';
        foreach ($errors as $e) echo htmlspecialchars($e) . "<br>";
        echo '</div>';
    }
    ?>
    <form method="POST" class="otpform">
        <div class="parts" id="imgpart">
            <img src="../images/otp4.jpg" alt="">
        </div>
        <div class="parts" id="formpart">
            <label for="otp">Verify Your Mobile Number</label><br>
            <label for="otp">Enter the 6-digit OTP sent to your mobile</label><br>
            <div class="otp-inputs">
                <input type="text" name="otp[]" maxlength="1" pattern="\d" inputmode="numeric" required>
                <input type="text" name="otp[]" maxlength="1" pattern="\d" inputmode="numeric" required>
                <input type="text" name="otp[]" maxlength="1" pattern="\d" inputmode="numeric" required>
                <input type="text" name="otp[]" maxlength="1" pattern="\d" inputmode="numeric" required>
                <input type="text" name="otp[]" maxlength="1" pattern="\d" inputmode="numeric" required>
                <input type="text" name="otp[]" maxlength="1" pattern="\d" inputmode="numeric" required>
            </div>        
            <button type="submit" class="verifybtn">Verify</button>
            <a href="otp_verify.php?resend=1" class="resendotp">Resend OTP</a>
        </div>
    </form>
</div>
<?php include("footer.php");?>

<script>
const inputs = document.querySelectorAll('.otp-inputs input');

inputs.forEach((input, index) => {
    input.addEventListener('input', () => {
        if (input.value.length === 1 && index < inputs.length - 1) {
            inputs[index + 1].focus();
        }
    });

    input.addEventListener('keydown', (e) => {
        if (e.key === 'Backspace' && input.value === '' && index > 0) {
            inputs[index - 1].focus();
        }
    });
});
</script>
</body>
</html>