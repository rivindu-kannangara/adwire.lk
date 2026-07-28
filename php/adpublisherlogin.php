<?php
session_set_cookie_params([
    'lifetime' => 86400,
    'path' => '/',
    'domain' => 'adwire.lk', 
    'secure' => true,   
    'httponly' => true,
    'samesite' => 'None' 
]);

include 'config/auth.php';
header("Strict-Transport-Security: max-age=63072000; includeSubDomains; preload");
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: DENY");
header("X-XSS-Protection: 1; mode=block");
header("Referrer-Policy: strict-origin-when-cross-origin");
header("Permissions-Policy: geolocation=(), microphone=(), camera=(), payment=()");
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

header("Content-Security-Policy: "
    . "default-src 'self'; "
    // Added https://connect.facebook.net for the fbevents.js script
    . "script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://ajax.googleapis.com https://unpkg.com https://kit.fontawesome.com https://maxcdn.bootstrapcdn.com https://accounts.google.com https://apis.google.com https://connect.facebook.net; "
    . "style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://fonts.googleapis.com https://cdnjs.cloudflare.com https://unpkg.com; "
    // Added https://www.facebook.com to allow the noscript tracking pixel
    . "img-src 'self' data: https: https://www.facebook.com; "
    . "font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com https://kit.fontawesome.com https://unpkg.com https://cdn.jsdelivr.net; "
    // Added https://www.facebook.com to allow the script to send event data to Meta
    . "connect-src 'self' https://cdn.jsdelivr.net https://ajax.googleapis.com https://accounts.google.com https://oauth2.googleapis.com https://www.facebook.com; "
    . "frame-src 'self' https://accounts.google.com; "
    . "object-src 'none'; "
    . "base-uri 'self'; "
    . "form-action 'self';"
);
header("Permissions-Policy: interest-cohort=()");

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

include('header.php');
include 'config/function.php';
include 'config/dbcon.php';

// Google OAuth Configuration
define('GOOGLE_CLIENT_ID', '994172103276-mov99d7cp7mv5qjifafbcpb3afktcm2m.apps.googleusercontent.com');
define('GOOGLE_CLIENT_SECRET', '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');
define('GOOGLE_REDIRECT_URI', 'https://adwire.lk/php/google_callback.php');

$errors = [];
$input_values = [
    'publisher_name' => '',
    'publisher_email' => '',
    'publisher_phone_number' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['csrf_token']) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("CSRF token validation failed");
    }

       if (isset($_POST["signup"])) {
        $input_values = [
            'publisher_name' => htmlspecialchars(trim($_POST["publisher_name"] ?? '')),
            'publisher_email' => filter_var(trim($_POST["publisher_email"] ?? ''), FILTER_SANITIZE_EMAIL),
            'publisher_phone_number' => preg_replace('/[^0-9]/', '', $_POST["publisher_phone_number"] ?? '')
        ];

        $_SESSION['redirect_after_otp'] = $_POST['redirect_url'] ?? $_SERVER['HTTP_REFERER'] ?? 'index.php';
        $publisher_password = $_POST["publisher_password"] ?? '';
        $signup_cpassword = $_POST["signup_cpassword"] ?? '';
        $agreed_terms = isset($_POST['terms']) && $_POST['terms'] == 'on' ? '1' : '0';

        if (empty($input_values['publisher_name'])) {
            $errors[] = "Username is required";
        } elseif (strlen($input_values['publisher_name']) < 1) {
            $errors[] = "Username must be at least 1 characters";
        }

        if (empty($input_values['publisher_email'])) {
            $errors[] = "Email is required";
        } elseif (!filter_var($input_values['publisher_email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email format";
        }

        if (empty($publisher_password)) {
            $errors[] = "Password is required";
        } elseif (strlen($publisher_password) < 4) {
            $errors[] = "Password must be at least 4 characters";
        } elseif ($publisher_password !== $signup_cpassword) {
            $errors[] = "Passwords do not match";
        }

        if (empty($input_values['publisher_phone_number'])) {
            $errors[] = "Phone number is required";
        } elseif (
        !preg_match('/^07\d{8}$/', $input_values['publisher_phone_number']) &&
        !preg_match('/^0(11|21|23|24|25|26|27|31|32|33|34|35|36|37|38|41|45|51|52|54|55|57|63|65|66|67|81|91)\d{7}$/', $input_values['publisher_phone_number']) // Landline
         ) {
             $errors[] = "Invalid phone number. Use 07XXXXXXXX for mobile or 0XXYYYYYYY for landline.";
         }

        if ($agreed_terms !== '1') {
            $errors[] = "You must agree to the Terms and Conditions";
        }

        if (empty($errors)) {
            $check_email_query = "SELECT publisher_email FROM addpublisher WHERE publisher_email=?";
            $stmt = mysqli_prepare($conn, $check_email_query);
            mysqli_stmt_bind_param($stmt, "s", $input_values['publisher_email']);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);
            
            if (mysqli_stmt_num_rows($stmt) > 0) {
                $errors[] = "Email already exists. Please use another.";
            }
            mysqli_stmt_close($stmt);
        }

        $finalImage = "images/adpublishersimg/defaultimg.png";
        if (empty($errors) && isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $image = $_FILES['image'];
            $allowed_types = ['jpg', 'jpeg', 'png'];
            $extension = strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));

            if (!in_array($extension, $allowed_types)) {
                $errors[] = "Invalid image format. Only jpg, jpeg, and png allowed.";
            } elseif ($image['size'] > 2 * 1024 * 1024) { // 2MB limit
                $errors[] = "Image size must be less than 2MB";
            } else {
                $image_info = getimagesize($image['tmp_name']);
                if ($image_info === false) {
                    $errors[] = "Uploaded file is not a valid image";
                } else {
                    $uploadDir = "../images/adpublishersimg/";
                    $relativePath = "images/adpublishersimg/";
                    $filename = bin2hex(random_bytes(8)) . '.' . $extension;
                    $newImagePath = $uploadDir . $filename;

                    if (!file_exists($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }

                    if (move_uploaded_file($image['tmp_name'], $newImagePath)) {
                        $finalImage = $relativePath . $filename;
                    } else {
                        error_log("Image upload failed. Check permissions on $uploadDir");
                        $errors[] = "Image upload failed. Please try again.";
                    }
                }
            }
        }

       if (empty($errors)) {
    $_SESSION['pending_signup'] = [
        'publisher_name' => $input_values['publisher_name'],
        'publisher_email' => $input_values['publisher_email'],
        'publisher_phone_number' => $input_values['publisher_phone_number'],
        'agreed_terms' => $agreed_terms,
        'profileimage' => $finalImage,
        'publisher_password' => password_hash($publisher_password, PASSWORD_BCRYPT, ['cost' => 12])
    ];


    $otp = rand(100000, 999999);
    $_SESSION['otp'] = $otp;
    
    $phone = $input_values['publisher_phone_number'];
    if (preg_match('/^0\d{9}$/', $phone)) {
        $phone = '94' . substr($phone, 1);
    }
    
    $msg = urlencode("Your AdWire OTP is $otp");
    
    $username = 'kkrsandipa@gmail.com';
    $password = '706275440686c8ea71b72b411280747';
    
    $data = [
        "to" => $phone,
        "text" => $message,
        "from" => "AdWire"
    ];
    
    $url = "https://quicksend.lk/Client/api.php?FUN=SEND_SINGLE&with_get=true"
         . "&un=kkrsandipa@gmail.com"
         . "&up=13088544068b99e39cd341411849581"
         . "&senderID=Adwire.LK"
         . "&msg=$msg"
         . "&to=$phone";
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_USERPWD, "$username:$password");
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_error = curl_error($ch);
    curl_close($ch);
    
    
        if ($curl_error === "") {
            header("Location: otp_verify.php");
            exit();
        } else {
            die("Failed to send OTP. Please try again later.");
        }
        header("Location: otp_verify.php");
        exit();
    }
    }
    
  if (isset($_POST["signin"])) {
    $publisher_email = filter_var(trim($_POST["publisher_email"] ?? ''), FILTER_SANITIZE_EMAIL);
    $publisher_password = $_POST["publisher_password"] ?? '';
    
    if (empty($publisher_email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($publisher_email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    if (empty($publisher_password)) {
        $errors[] = "Password is required";
    }
    
    if (empty($errors)) {
        if (!isset($_SESSION['login_attempts'])) {
            $_SESSION['login_attempts'] = 0;
            $_SESSION['last_login_attempt'] = time();
        }
        
        if ($_SESSION['login_attempts'] > 5 && (time() - $_SESSION['last_login_attempt']) < 300) {
            $errors[] = "Too many login attempts. Please try again later.";
        } else {
            if (authenticatePublisher($publisher_email, $publisher_password)) {
                unset($_SESSION['login_attempts']);
                unset($_SESSION['last_login_attempt']);
                
                // Don't destroy old session - allows multi-device
                session_regenerate_id(false);
                
                $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'];
                $_SESSION['ip_address'] = $_SERVER['REMOTE_ADDR'];
                
                header("Location: admin/adminpanel.php");
                exit();
            } else {
                $_SESSION['login_attempts']++;
                $_SESSION['last_login_attempt'] = time();
                $errors[] = "Invalid email or password.";
            }
        }
    }
}

}

if (!function_exists('authenticatePublisher')) {
    function authenticatePublisher($email, $password) {
        global $conn;
        
        $query = "SELECT publisher_id, publisher_name, publisher_email, publisher_password 
                  FROM addpublisher WHERE publisher_email = ? LIMIT 1";
        $stmt = mysqli_prepare($conn, $query);
        
        if (!$stmt) {
            error_log("MySQL prepare failed: " . mysqli_error($conn));
            return false;
        }
        
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if ($user = mysqli_fetch_assoc($result)) {
            if (password_verify($password, $user['publisher_password'])) {
                $_SESSION['auth_publisher'] = [
                    'publisher_id' => $user['publisher_id'],
                    'publisher_name' => $user['publisher_name'],
                    'publisher_email' => $user['publisher_email'],
                    'login_time' => time()
                ];
                
                mysqli_stmt_close($stmt);
                return true;
            }
        }
        
        mysqli_stmt_close($stmt);
        return false;
    }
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
    <meta name="facebook-domain-verification" content="a2fd3zuqt8uwg8pthozx4i2safo2or" />

    <link rel="stylesheet" href="../css/login.css?v=<?php echo time(); ?>" />
    <link rel="stylesheet" href="../css/footer.css?v=<?php echo time(); ?>" />
    <title>Sign Up | Sign In | Adwire.lk</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@48,400,0,0" />
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script src="https://kit.fontawesome.com/64d58efce2.js" crossorigin="anonymous"></script>
    <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet">
    
    <!-- Google Sign-In API -->
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    
    <!-- Meta Pixel Code -->
    <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '842805858460932');
    fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=842805858460932&ev=PageView&noscript=1"
    /></noscript>
    <!-- End Meta Pixel Code -->
    
    <style>
        .google-signin-container {
            margin: 15px 0;
            text-align: center;
        }
        
        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 20px 0;
        }
        
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #ddd;
        }
        
        .divider span {
            padding: 0 10px;
            color: #666;
            font-size: 14px;
        }
        
        #g_id_onload {
            display: block;
        }
    </style>
</head>
<body>

<?php include('loginnav.php'); ?>



<div class="container" style="top:7rem; background: rgb(39, 38, 38); box-shadow: 0 5px 10px rgba(0,0,0,0.2);">
    <input type="checkbox" id="flip">
    <div class="cover">
        <div class="front">
            <div class="text">
                <img src="../images/loginimage.png" alt="Login Background" class="backImg">
            </div>
        </div>
    </div>
    <div class="forms">
        <div class="form-content">
            <!-- LOGIN FORM -->
            <div class="login-form">
                <div class="title">Login To Post Ad</div>
                <?php display_errors($errors); ?>
                
                <!-- Google Sign-In Button for Login -->
                <div class="google-signin-container">
                    <div id="g_id_onload"
                         data-client_id="<?php echo GOOGLE_CLIENT_ID; ?>"
                         data-context="signin"
                         data-ux_mode="redirect"
                         data-login_uri="<?php echo GOOGLE_REDIRECT_URI; ?>"
                         data-auto_prompt="false">
                    </div>
                    <div class="g_id_signin"
                         data-type="standard"
                         data-shape="rectangular"
                         data-theme="outline"
                         data-text="signin_with"
                         data-size="large"
                         data-logo_alignment="left">
                    </div>
                </div>
                
                <div class="divider">
                    <span>OR</span>
                </div>
                
                <form action="#" class="sign-in-form" method="post">
                    <div class="input-boxes">
                        <div class="input-box">
                            <i class="fas fa-envelope"></i>
                            <input type="text" placeholder="Email" name="publisher_email" value="<?php echo htmlspecialchars($_POST['publisher_email'] ?? ''); ?>" required />
                        </div>
                        <div class="input-box">
                           <i class="fas fa-lock"></i>
                           <input type="password" placeholder="Password" name="publisher_password" required id="signin-password" />
                           <span class="toggle-password" toggle="#signin-password"><i class="fas fa-eye"></i></span>
                        </div>
                        <div class="button input-box">
                            <input type="submit" value="Login" name="signin" />
                        </div>
                        <div class="text">
                            <a href="forgot_password.php" class="forgot-link">Forgot Password?</a>
                        </div>
                        <input type="hidden" name="csrf_token" value="<?php echo isset($_SESSION['csrf_token']) ? htmlspecialchars($_SESSION['csrf_token']) : ''; ?>">                    
                        <div class="text sign-up-text">Don't have an account? <label for="flip">Register now</label></div>
                    </div>
                </form>
            </div>

            <!-- SIGNUP FORM -->
            <div class="signup-form">
                <div class="title">Register</div>
                <?php display_errors($errors); ?>
                
                <!-- Google Sign-In Button for Signup -->
                <div class="google-signin-container">
                    <div class="g_id_signin"
                         data-type="standard"
                         data-shape="rectangular"
                         data-theme="outline"
                         data-text="signup_with"
                         data-size="large"
                         data-logo_alignment="left">
                    </div>
                </div>
                
                <div class="divider">
                    <span>OR</span>
                </div>
                
                <form action="#" class="sign-up-form" method="post" enctype="multipart/form-data">
                    <!-- Existing signup form fields remain the same -->
                    <div class="input-box">
                        <i class="fas fa-user"></i>
                        <input type="text" placeholder="Username (required)" name="publisher_name" value="<?php echo htmlspecialchars($input_values['publisher_name']); ?>" required />
                    </div>
                    <div class="input-box">
                        <i class="fas fa-envelope"></i>
                        <input type="email" placeholder="Email (required)" name="publisher_email" value="<?php echo htmlspecialchars($input_values['publisher_email']); ?>" required/>
                    </div>
                    <div class="input-box">
                        <i class="fas fa-phone"></i>
                         <input type="text" placeholder="Phone Number (required)" name="publisher_phone_number" 
                             value="<?php echo htmlspecialchars($input_values['publisher_phone_number']); ?>" 
                             required 
                             pattern="^(07\d{8}|0(11|21|23|24|25|26|27|31|32|33|34|35|36|37|38|41|45|51|52|54|55|57|63|65|66|67|81|91)\d{7})$"
                             title="Enter a valid Sri Lankan mobile (07XXXXXXXX) or landline (0XXYYYYYYY) number" />
                    </div>
                    <div class="input-box">
                        <i class="fas fa-lock"></i>
                        <input type="password" placeholder="Password (required)" name="publisher_password" required id="signup-password" />
                        <span class="toggle-password" toggle="#signup-password"><i class="fas fa-eye"></i></span>
                    </div>
                    <small class="password-hint">Minimum 4 characters want</small>
                    <div class="input-box">
                        <i class="fas fa-lock"></i>
                        <input type="password" placeholder="Confirm Password (required)" name="signup_cpassword" required id="signup-cpassword" />
                        <span class="toggle-password" toggle="#signup-cpassword"><i class="fas fa-eye"></i></span>
                    </div>
                    <div class="row-3">
                        <div class="col-md-12">
                            <span class="img">Profile Image</span> 
                            <input type="file" name="image" id="image" class="form-control" accept="image/*" onchange="previewImage(event)">
                            <small class="image-hint">Max 2MB (JPG, PNG, JPEG)</small>
                            <div id="imagePreviewContainer" style="display: none; margin-top: 10px; position: relative;">
                                <img id="imagePreview" src="#" alt="Preview" style="max-width: 200px; max-height: 200px;">
                                <button type="button" id="removeImageBtn">×</button>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="input">
                        <input type="checkbox" name="terms" id="terms" required>
                        <div class="term"> I accept all <a href="termsandcondition.php" class="termlink">Terms & Conditions</a></div>
                    </div>
                    <input type="hidden" name="csrf_token" value="<?php echo isset($_SESSION['csrf_token']) ? htmlspecialchars($_SESSION['csrf_token']) : ''; ?>">                    
                    <div class="button input-box">
                        <input type="submit" name="signup" value="Register" />
                    </div>
                    <div class="text sign-up-text">Already have an account? <label for="flip">Login now</label></div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="help">
        <div class="head">
            <h3>දැන්වීම් පළ කිරීමට අපහසුද?</h3>
            <p><b>0769933219</b> අංකයට වට්ස් ඇප් පණිවිඩයක් යොමු කරන්න. <br>
            <p>අපි ඔබගේ දැන්වීම පළ කරවා දෙන්නෙමු.</p>
             <a href="https://wa.me/94769933219" 
                 class="whtasapphelp" 
                 target="_blank">
                  <i class="fab fa-whatsapp"></i>
                  <span>ක්ලික් කරන්න</span>
              </a>
        </div>
    </div>


<?php include('footer.php'); ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Existing JavaScript code remains the same
    
    // Toggle password visibility
    document.querySelectorAll('.toggle-password').forEach(function(toggle) {
        toggle.addEventListener('click', function() {
            const input = document.querySelector(this.getAttribute('toggle'));
            if (input) {
                if (input.type === 'password') {
                    input.type = 'text';
                    this.innerHTML = '<i class="fas fa-eye-slash"></i>';
                } else {
                    input.type = 'password';
                    this.innerHTML = '<i class="fas fa-eye"></i>';
                }
            }
        });
    });
    
    // Image preview
    const imageInput = document.getElementById('image');
    if (imageInput) {
        imageInput.addEventListener('change', previewImage);
    }
});

function previewImage(event) {
    const input = event.target;
    const previewContainer = document.getElementById('imagePreviewContainer');
    const preview = document.getElementById('imagePreview');
    const removeBtn = document.getElementById('removeImageBtn');

    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            previewContainer.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }

    removeBtn.onclick = function() {
        input.value = '';
        preview.src = '#';
        previewContainer.style.display = 'none';
    };
}

window.addEventListener('DOMContentLoaded', () => {
    const urlParams = new URLSearchParams(window.location.search);
    const success = urlParams.get('signup_success');
    const message = urlParams.get('message');

    if (success === '1' && message) {
        alert(decodeURIComponent(message));
        // Optionally, remove the parameters from URL after showing the alert
        const cleanUrl = window.location.origin + window.location.pathname;
        window.history.replaceState({}, document.title, cleanUrl);
    }
});


</script>
<script src="../js/script.js"></script>
</body>
</html>