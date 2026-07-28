<?php
// otp_verify.php - Updated to handle both regular and Google signups
session_start();

// Check if user has pending signup (regular or Google)
if (!isset($_SESSION['pending_signup']) && !isset($_SESSION['pending_google_signup'])) {
    header("Location: login.php");
    exit();
}

include 'config/dbcon.php';
include('header.php');

$errors = [];
$is_google_signup = isset($_SESSION['pending_google_signup']);
$signup_data = $is_google_signup ? $_SESSION['pending_google_signup'] : $_SESSION['pending_signup'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['csrf_token']) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("CSRF token validation failed");
    }
    
    if (isset($_POST['verify_otp'])) {
        $entered_otp = preg_replace('/[^0-9]/', '', $_POST['otp'] ?? '');
        
        if (empty($entered_otp)) {
            $errors[] = "Please enter the OTP";
        } elseif ($entered_otp != $_SESSION['otp']) {
            $errors[] = "Invalid OTP. Please try again.";
        } else {
            // OTP is correct - create the account
            $publisher_name = $signup_data['publisher_name'];
            $publisher_email = $signup_data['publisher_email'];
            $publisher_phone_number = $signup_data['publisher_phone_number'];
            $agreed_terms = $signup_data['agreed_terms'];
            $profileimage = $signup_data['profileimage'];
            $publisher_password = $signup_data['publisher_password'];
            $google_id = $is_google_signup ? $signup_data['google_id'] : null;
            
            // Insert into database
            if ($is_google_signup) {
                // Google signup - no password required
                $insert_query = "INSERT INTO addpublisher (publisher_name, publisher_email, publisher_phone_number, 
                                 agreed_terms, profileimage, google_id, created_at) 
                                 VALUES (?, ?, ?, ?, ?, ?, NOW())";
                $stmt = mysqli_prepare($conn, $insert_query);
                mysqli_stmt_bind_param($stmt, "sssiss", 
                    $publisher_name, 
                    $publisher_email, 
                    $publisher_phone_number, 
                    $agreed_terms, 
                    $profileimage,
                    $google_id
                );
            } else {
                // Regular signup - with password
                $insert_query = "INSERT INTO addpublisher (publisher_name, publisher_email, publisher_phone_number, 
                                 publisher_password, agreed_terms, profileimage, created_at) 
                                 VALUES (?, ?, ?, ?, ?, ?, NOW())";
                $stmt = mysqli_prepare($conn, $insert_query);
                mysqli_stmt_bind_param($stmt, "sssiss", 
                    $publisher_name, 
                    $publisher_email, 
                    $publisher_phone_number, 
                    $publisher_password, 
                    $agreed_terms, 
                    $profileimage
                );
            }
            
            if (mysqli_stmt_execute($stmt)) {
                $publisher_id = mysqli_insert_id($conn);
                
                // Set session
                $_SESSION['auth_publisher'] = [
                    'publisher_id' => $publisher_id,
                    'publisher_name' => $publisher_name,
                    'publisher_email' => $publisher_email,
                    'login_time' => time()
                ];
                
                // Clean up
                unset($_SESSION['pending_signup']);
                unset($_SESSION['pending_google_signup']);
                unset($_SESSION['otp']);
                unset($_SESSION['google_signup_data']);
                
                mysqli_stmt_close($stmt);
                
                session_regenerate_id(false);
                $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'];
                $_SESSION['ip_address'] = $_SERVER['REMOTE_ADDR'];
                
                header("Location: admin/adminpanel.php");
                exit();
            } else {
                $errors[] = "Registration failed. Please try again.";
                error_log("Insert failed: " . mysqli_error($conn));
                mysqli_stmt_close($stmt);
            }
        }
    }
    
    if (isset($_POST['resend_otp'])) {
        // Resend OTP
        $otp = rand(100000, 999999);
        $_SESSION['otp'] = $otp;
        
        $phone = $signup_data['publisher_phone_number'];
        if (preg_match('/^0\d{9}$/', $phone)) {
            $phone = '94' . substr($phone, 1);
        }
        
        $msg = urlencode("Your AdWire OTP is $otp");
        
        $url = "https://quicksend.lk/Client/api.php?FUN=SEND_SINGLE&with_get=true"
             . "&un=kkrsandipa@gmail.com"
             . "&up=13088544068b99e39cd341411849581"
             . "&senderID=Adwire.LK"
             . "&msg=$msg"
             . "&to=$phone";
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        
        $response = curl_exec($ch);
        $curl_error = curl_error($ch);
        curl_close($ch);
        
        if ($curl_error === "") {
            $success_message = "OTP has been resent to your phone number.";
        } else {
            $errors[] = "Failed to resend OTP. Please try again.";
        }
    }
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function display_errors($errors) {
    if (!empty($errors)) {
        echo '<div class="alert alert-danger">';
        foreach ($errors as $error) {
            echo htmlspecialchars($error) . '<br>';
        }
        echo '</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Verification | Adwire.lk</title>
    <link rel="stylesheet" href="../css/login.css?v=<?php echo time(); ?>" />
    <script src="https://kit.fontawesome.com/64d58efce2.js" crossorigin="anonymous"></script>
    <style>
        .otp-container {
            max-width: 450px;
            margin: 80px auto;
            padding: 40px;
            background: white;
            position: relative;
            top: 3rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .otp-title {
            text-align: center;
            font-size: 26px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #333;
        }
        
        .otp-subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        
        .otp-input-box {
            margin: 25px 0;
        }
        
        .otp-input-box input {
            width: 100%;
            padding: 15px;
            font-size: 24px;
            letter-spacing: 10px;
            text-align: center;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-weight: 600;
        }
        
        .otp-input-box input:focus {
            outline: none;
            border-color: #4285f4;
        }
        
        .verify-btn {
            width: 100%;
            padding: 14px;
            background-image:linear-gradient(rgb(255, 162, 0),rgb(255, 140, 0));
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 20px;
        }

        .resend-section {
            text-align: center;
            margin-top: 25px;
            color: #666;
        }
        
        .resend-btn {
            background: none;
            border: none;
            color: #4285f4;
            cursor: pointer;
            font-size: 14px;
            text-decoration: underline;
            padding: 5px;
        }
        
        .resend-btn:hover {
            color: #357ae8;
        }
        
        .alert {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .phone-display {
            text-align: center;
            font-weight: 600;
            color: #4285f4;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
<?php include('navbar.php'); ?>

<div class="otp-container">
    <div class="otp-title">
        <i class="fas fa-mobile-alt" style="color: #4285f4;"></i> Verify OTP
    </div>
    
    <div class="otp-subtitle">
        We've sent a 6-digit verification code to
    </div>
    
    <div class="phone-display">
        <?php echo htmlspecialchars($signup_data['publisher_phone_number']); ?>
    </div>
    
    <?php 
    display_errors($errors); 
    if (isset($success_message)) {
        echo '<div class="alert alert-success">' . htmlspecialchars($success_message) . '</div>';
    }
    ?>
    
    <form method="POST" action="">
        <div class="otp-input-box">
            <input type="text" 
                   name="otp" 
                   placeholder="000000" 
                   maxlength="6" 
                   pattern="[0-9]{6}"
                   required 
                   autofocus
                   autocomplete="off">
        </div>
        
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
        
        <button type="submit" name="verify_otp" class="verify-btn">
            <i class="fas fa-check-circle"></i> Verify & Continue
        </button>
    </form>
    
    <div class="resend-section">
        Didn't receive the code?
        <form method="POST" action="" style="display: inline;">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
            <button type="submit" name="resend_otp" class="resend-btn">
                Resend OTP
            </button>
        </form>
    </div>
    
    <div style="text-align: center; margin-top: 20px;">
        <a href="login.php" style="color: #666; text-decoration: none; font-size: 14px;">
            ← Back to Login
        </a>
    </div>
</div>

<?php include('footer.php'); ?>

<script>
// Auto-format OTP input
document.querySelector('input[name="otp"]').addEventListener('input', function(e) {
    this.value = this.value.replace(/[^0-9]/g, '');
});
</script>
</body>
</html>