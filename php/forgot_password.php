<?php
session_start();
include 'config/dbcon.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    } else {
        $query = "SELECT * FROM addpublisher WHERE publisher_email = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) === 1) {
            $otp = rand(100000, 999999);
            $_SESSION['reset_email'] = $email;
            $_SESSION['reset_otp'] = $otp;

            // ==========================
            // Infobip Email API Settings  
            // ==========================
            $apiKey = "9f1f3e8431e0f23003177db2d36e48c7-c8fae938-6e95-476b-b4ae-7ffc9f35041e";
            $baseUrl = "https://8kw519.api.infobip.com";
            $from = "AdWire <noreply@adwire.lk>"; // Use your verified domain
            $url = $baseUrl . "/email/3/send";

            // Use multipart/form-data approach
            $postFields = [
                'from' => $from,
                'to' => $email,
                'subject' => 'Your OTP For Password Reset',
                'replyTo' => 'kkrsandipa@gmail.com', // Users can reply to your Gmail
                'text' => "Hello,\n\nWe received a request to reset your AdWire account password.\n\nYour OTP is: $otp\n\nThis code is valid for 10 minutes.\n\nIf you did not request this, please ignore this email.\n\nBest regards,\nAdWire Team",
                'html' => "<h3>Hello,</h3><p>We received a request to reset your AdWire account password.</p><p><strong>Your OTP is: $otp</strong></p><p>This code is valid for 10 minutes.</p><p>If you did not request this, please ignore this email.</p><p>Best regards,<br>AdWire Team</p>"
            ];

            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $postFields,
                CURLOPT_HTTPHEADER => [
                    "Authorization: App " . $apiKey,
                    "Accept: application/json"
                ],
                CURLOPT_TIMEOUT => 30,
                CURLOPT_CONNECTTIMEOUT => 10,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_FOLLOWLOCATION => true
            ]);

            $response = curl_exec($ch);
            $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curl_error = curl_error($ch);

           if ($curl_error) {
               $errors[] = "Email sending failed: " . $curl_error;
           } elseif ($httpcode >= 200 && $httpcode < 300) {
               // Direct redirect, no success message
               echo "<script>window.location.href='reset_otp_verify.php';</script>";
           } else {
               $errors[] = "Failed to send OTP email. Please try again.";
           }

            curl_close($ch);

        } else {
            $errors[] = "No account found with this email.";
        }
    }
}
?>
<?php include('header.php'); ?>
<head><title>Forgot Password</title>
<link rel="stylesheet" href="../css/forgot.css?v=<?php echo time(); ?>">
</head>
<body>
<?php include('loginnav.php'); ?>
    <div class="forgotpasscontainer">
        <h2>Forgot Password</h2>
        
        <?php 
        if (!empty($errors)) {
            foreach ($errors as $error) {
                echo "<div class='error'>$error</div>";
            }
        }
        if (!empty($success)) {
            echo "<div class='success'>$success</div>";
        }
        ?>
        
        <form method="post" action="" class="forgotform">
            <input class="forgotemail" type="email" name="email" placeholder="Enter your registered email address" required>
            <button class="otpbtn" type="submit">Send OTP</button>
        </form>
        
        <div class="login-link">
            Remember your password? <a href="adpublisherlogin.php">Login here</a>
        </div>
    </div>

<?php include('footer.php'); ?>
</body>
</html>