<?php
// google_phone_collect.php
session_start();

// Redirect if no Google data in session
if (!isset($_SESSION['google_signup_data'])) {
    header("Location: adpublisherlogin.php");
    exit();
}

include 'config/dbcon.php';
include('header.php');

$errors = [];
$google_data = $_SESSION['google_signup_data'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['csrf_token']) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("CSRF token validation failed");
    }
    
    $phone_number = preg_replace('/[^0-9]/', '', $_POST["publisher_phone_number"] ?? '');
    $agreed_terms = isset($_POST['terms']) && $_POST['terms'] == 'on' ? '1' : '0';
    
    // Validate phone number
    if (empty($phone_number)) {
        $errors[] = "Phone number is required";
    } elseif (
        !preg_match('/^07\d{8}$/', $phone_number) &&
        !preg_match('/^0(11|21|23|24|25|26|27|31|32|33|34|35|36|37|38|41|45|51|52|54|55|57|63|65|66|67|81|91)\d{7}$/', $phone_number)
    ) {
        $errors[] = "Invalid phone number. Use 07XXXXXXXX for mobile or 0XXYYYYYYY for landline.";
    }
    
    if ($agreed_terms !== '1') {
        $errors[] = "You must agree to the Terms and Conditions";
    }
    
    if (empty($errors)) {
        // Store signup data for OTP verification
        $_SESSION['pending_google_signup'] = [
            'publisher_name' => $google_data['name'],
            'publisher_email' => $google_data['email'],
            'publisher_phone_number' => $phone_number,
            'google_id' => $google_data['google_id'],
            'agreed_terms' => $agreed_terms,
            'profileimage' => $google_data['picture'] ?? 'images/adpublishersimg/defaultimg.png',
            'publisher_password' => null // No password for Google users
        ];
        
        // Generate and send OTP
        $otp = rand(100000, 999999);
        $_SESSION['otp'] = $otp;
        
        $phone = $phone_number;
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
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        
        $response = curl_exec($ch);
        $curl_error = curl_error($ch);
        curl_close($ch);
        
        if ($curl_error === "") {
            // Clear Google signup data as we've moved it to pending_google_signup
            unset($_SESSION['google_signup_data']);
            header("Location: newotp.php");
            exit();
        } else {
            $errors[] = "Failed to send OTP. Please try again later.";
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
    <link rel="stylesheet" href="../css/login.css?v=<?php echo time(); ?>" />
    <title>Complete Your Registration | Adwire.lk</title>
    <script src="https://kit.fontawesome.com/64d58efce2.js" crossorigin="anonymous"></script>
    <style>
        .phone-collection-container {
            max-width: 500px;
            margin: 50px auto;
            padding: 40px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            position: relative;
            top: 5.5rem;
        }
        
        .google-user-info {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .google-user-info img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin-bottom: 15px;
        }
        
        .google-user-info h3 {
            margin: 10px 0;
            color: #333;
        }
        
        .google-user-info p {
            color: #666;
            margin: 5px 0;
        }
        
        .form-title {
            text-align: center;
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #333;
        }
        
        .input-box {
            position: relative;
            margin: 20px 0;
        }
        
        .input-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
        }
        
        .input-box input[type="text"] {
            width: 100%;
            padding: 12px 12px 12px 45px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        
        .terms-box {
            margin: 20px 0;
            display: flex;
            align-items: center;
        }
        
        .terms-box input[type="checkbox"] {
            margin-right: 10px;
        }
        
        .submit-btn {
            width: 100%;
            padding: 12px;
            background-image:linear-gradient(rgb(255, 162, 0),rgb(255, 140, 0));
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 20px;
        }

        
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        
        .back-link a {
             color:linear-gradient(rgb(255, 162, 0),rgb(255, 140, 0));
             text-decoration: none;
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
    </style>
</head>
<body>
<?php include('navbar.php'); ?>

<div class="phone-collection-container">
    <div class="google-user-info">
        <?php if (!empty($google_data['picture'])): ?>
            <img src="<?php echo htmlspecialchars($google_data['picture']); ?>" alt="Profile Picture">
        <?php endif; ?>
        <h3><?php echo htmlspecialchars($google_data['name']); ?></h3>
        <p><?php echo htmlspecialchars($google_data['email']); ?></p>
    </div>
    
    <div class="form-title">Complete Your Registration</div>
    
    <p style="text-align: center; color: #666; margin-bottom: 30px;">
        Please provide your phone number to complete the registration process.
    </p>
    
    <?php display_errors($errors); ?>
    
    <form method="POST" action="">
        <div class="input-box">
            <i class="fas fa-phone"></i>
            <input type="text" 
                   placeholder="Phone Number (07XXXXXXXX)" 
                   name="publisher_phone_number" 
                   required 
                   pattern="^(07\d{8}|0(11|21|23|24|25|26|27|31|32|33|34|35|36|37|38|41|45|51|52|54|55|57|63|65|66|67|81|91)\d{7})$"
                   title="Enter a valid Sri Lankan mobile (07XXXXXXXX) or landline (0XXYYYYYYY) number">
        </div>
        
        <div class="terms-box">
            <input type="checkbox" name="terms" id="terms" required>
            <label for="terms">I accept all <a href="termsandcondition.php" target="_blank">Terms & Conditions</a></label>
        </div>
        
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
        
        <button type="submit" class="submit-btn">Send OTP & Continue</button>
    </form>
    
    <div class="back-link">
        <a href="adpublisherlogin.php">← Back to Login</a>
    </div>
</div>

<?php include('footer.php'); ?>
</body>
</html>