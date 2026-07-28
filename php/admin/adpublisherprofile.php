<?php include('includes/header.php'); ?>

<?php
include ('sec.php');
session_start();

header('Content-Type: text/html; charset=utf-8');
mysqli_set_charset($conn, "utf8mb4");

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

# ------------------- OTP SEND -------------------
if (isset($_POST['action']) && $_POST['action'] === 'send_otp') {
    ob_clean();
    header('Content-Type: application/json');

    $phone = $_POST['phone'];
    $otp = rand(100000, 999999);
    $_SESSION['otp'] = $otp;
    $_SESSION['otp_verified'] = 0;

    $message = urlencode("Your new AdWire verification code is: $otp");
    $url = "https://quicksend.lk/Client/api.php?FUN=SEND_SINGLE&with_get=true"
         . "&un=kkrsandipa@gmail.com"
         . "&up=13088544068b99e39cd341411849581"
         . "&senderID=Adwire.LK"
         . "&msg=$message"
         . "&to=$phone";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);

    echo json_encode(["status"=>"success","message"=>"OTP sent to $phone"]);
    exit;
}

# ------------------- OTP VERIFY -------------------
if (isset($_POST['action']) && $_POST['action'] === 'verify_otp') {
    ob_clean();
    header('Content-Type: application/json');

    $otp = $_POST['otp'] ?? '';
    if (!empty($_SESSION['otp']) && $otp == $_SESSION['otp']) {
        $_SESSION['otp_verified'] = 1;
        echo json_encode(["success"=>true, "message"=>"OTP verified"]);
    } else {
        echo json_encode(["success"=>false,"message"=>"Invalid OTP"]);
    }
    exit;
}

# ------------------- FETCH USER -------------------
$sql = "SELECT publisher_name, publisher_email, publisher_phone_number, profileimage, google_id 
        FROM addpublisher WHERE publisher_id = ?";
$stmt_select = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt_select, "i", $publisher_id);
mysqli_stmt_execute($stmt_select);
$result = mysqli_stmt_get_result($stmt_select);

if ($row = mysqli_fetch_assoc($result)) {
    $publisher_name = $row['publisher_name'];
    $profileimage = $row['profileimage'];
    $publisher_email = $row['publisher_email'];
    $publisher_phone_number = $row['publisher_phone_number'];
    $google_id = $row['google_id'];
    $is_google_user = !empty($google_id);
} else {
    $_SESSION['message'] = 'Error: User not found.';
    header("Location: ../adpublisherlogin.php");
    exit();
}
mysqli_stmt_close($stmt_select);

$message = '';
$current_profileimage = $profileimage;

# ------------------- UPDATE PROFILE -------------------
if (isset($_POST["update_profile"])) {
    $publisher_name_new = trim($_POST["publisher_name"]);
    $publisher_email_new = $publisher_email; 
    $publisher_phone_number_new = trim($_POST["publisher_phone_number"]);
    $publisher_password_new = trim($_POST["publisher_password"]);
    $signup_cpassword = trim($_POST["signup_cpassword"]);
    $profileimage_new = $current_profileimage; // Start with current image

    // Validate phone number change
    if ($publisher_phone_number_new !== $publisher_phone_number) {
        if (empty($_POST['otp_verified']) || $_POST['otp_verified'] != "1" || empty($_SESSION['otp_verified'])) {
            $message = "Please verify OTP before saving phone number.";
        }
    }

    # ------------------- HANDLE IMAGE UPLOAD -------------------
    if (empty($message) && isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $image = $_FILES['image'];
        $allowed_types = ['jpg', 'jpeg', 'png'];
        $extension = strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));

        if (!in_array($extension, $allowed_types)) {
            $message = "Invalid image format. Only JPG, JPEG, and PNG allowed.";
        } elseif ($image['size'] > 2 * 1024 * 1024) { // 2MB limit
            $message = "Image size must be less than 2MB";
        } else {
            $image_info = getimagesize($image['tmp_name']);
            if ($image_info === false) {
                $message = "Uploaded file is not a valid image";
            } else {
                $uploadDir = "../../images/adpublishersimg/";
                $relativePath = "images/adpublishersimg/";
                $filename = bin2hex(random_bytes(8)) . '.' . $extension;
                $newImagePath = $uploadDir . $filename;

                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                if (move_uploaded_file($image['tmp_name'], $newImagePath)) {
                    // Delete old image if it's not default and not a Google image
                    if (!empty($current_profileimage) 
                        && $current_profileimage !== 'images/adpublishersimg/defaultimg.png'
                        && strpos($current_profileimage, 'http') !== 0) {
                        $oldImagePath = '../../' . $current_profileimage;
                        if (file_exists($oldImagePath) && is_file($oldImagePath)) {
                            unlink($oldImagePath);
                        }
                    }
                    
                    $profileimage_new = $relativePath . $filename;
                } else {
                    $message = "Image upload failed. Please try again.";
                    error_log("Image upload failed. Check permissions on $uploadDir");
                }
            }
        }
    }

    # ------------------- UPDATE DATABASE -------------------
    if (empty($message)) {
        // Password update logic
        if (!empty($publisher_password_new)) {
            if ($publisher_password_new !== $signup_cpassword) {
                $message = 'Passwords do not match.';
            } else {
                $hashed_password = password_hash($publisher_password_new, PASSWORD_BCRYPT, ['cost' => 12]);
                $sql = "UPDATE addpublisher 
                        SET publisher_name=?, publisher_email=?, publisher_password=?, 
                            publisher_phone_number=?, profileimage=? 
                        WHERE publisher_id=?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "sssssi",
                    $publisher_name_new, $publisher_email_new, $hashed_password,
                    $publisher_phone_number_new, $profileimage_new, $publisher_id
                );
            }
        } else {
            // No password change
            $sql = "UPDATE addpublisher 
                    SET publisher_name=?, publisher_email=?, publisher_phone_number=?, profileimage=? 
                    WHERE publisher_id=?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ssssi",
                $publisher_name_new, $publisher_email_new,
                $publisher_phone_number_new, $profileimage_new, $publisher_id
            );
        }

        if (isset($stmt)) {
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['success_message'] = 'Profile updated successfully!';
                $_SESSION['auth_publisher']['publisher_name'] = $publisher_name_new;
                unset($_SESSION['otp_verified']); 
                
                // Update current values
                $publisher_name = $publisher_name_new;
                $publisher_phone_number = $publisher_phone_number_new;
                $profileimage = $profileimage_new;
                $current_profileimage = $profileimage_new;
                
                header("Location: " . $_SERVER['PHP_SELF']);
                exit();
            } else {
                $message = 'Update failed: ' . mysqli_error($conn);
            }
            mysqli_stmt_close($stmt);
        }
    }
}

if (isset($_SESSION['success_message'])) {
    $message = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}

mysqli_close($conn);

// Function to get profile image with fallback
function getProfileImage($profileimage) {
    if (empty($profileimage)) {
        return '../../images/adpublishersimg/defaultimg.png';
    }
    
    // External URL (Google image)
    if (strpos($profileimage, 'http') === 0) {
        return $profileimage;
    }
    
    // Local image - ensure proper path
    if (strpos($profileimage, '../../') === 0) {
        return $profileimage;
    }
    
    return '../../' . $profileimage;
}
?>

<head>
    <title>Update Profile | Adwire.lk</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/profile.css?v=<?= time() ?>">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>
<body>
<?php include('includes/adminnavbar.php'); ?>

<center>
    <div class="formgroup">
        <div class="row" id="row">
            <div class="col-md-12">
                <div class="profilecard">
                    <form class="sign-up-form" method="post" enctype="multipart/form-data" id="profileForm" accept-charset="UTF-8">
                        <h2 class="title">Update Profile</h2>

                        <div class="profile-image-container">
                            <div class="profile-image-wrapper">
                                <img src="<?php echo htmlspecialchars(getProfileImage($profileimage), ENT_QUOTES, 'UTF-8'); ?>" 
                                     alt="Profile Image" 
                                     class="profile-image" 
                                     id="profileImageDisplay"
                                     onerror="handleImageError(this)">
                            </div>
                            
                            <?php if ($is_google_user): ?>
                                <div class="google-badge">
                                    <i class="fab fa-google"></i> Google Account
                                </div>
                            <?php endif; ?>
                            
                            <div class="profile-image-upload">
                                <label for="profileImageUpload">
                                    <i class="fas fa-camera"></i> Change Photo
                                </label>
                                <input type="file" id="profileImageUpload" name="image" accept="image/jpeg,image/jpg,image/png">
                                <span class="image-hint">Max 2MB (JPG, PNG, JPEG)</span>
                            </div>
                        </div>

                        <div class="input-field">
                            <i class="fas fa-user"></i>
                            <input type="text" placeholder="Username" name="publisher_name" required 
                                   value="<?php echo htmlspecialchars($publisher_name, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>

                        <div class="input-field">
                            <i class="fas fa-envelope"></i>
                            <input type="email" placeholder="Email" name="publisher_email" 
                                   value="<?php echo htmlspecialchars($publisher_email, ENT_QUOTES, 'UTF-8'); ?>" readonly>
                        </div>

                        <div class="input-field">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="passwordField" name="publisher_password" 
                                   placeholder="New Password (Leave blank to keep old password)">
                            <i class="fas fa-eye toggle-password" onclick="togglePassword('passwordField')"></i>
                        </div>

                        <div class="input-field">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="confirmPasswordField" name="signup_cpassword" 
                                   placeholder="Confirm New Password">
                            <i class="fas fa-eye toggle-password" onclick="togglePassword('confirmPasswordField')"></i>
                        </div>

                        <div class="input-field">
                            <label for="publisher_phone_number"> <i class="fas fa-phone"></i></label>
                            <input type="text" id="publisher_phone_number" name="publisher_phone_number" 
                                   value="<?php echo htmlspecialchars($publisher_phone_number); ?>" readonly>
                            <button type="button" id="changeNumberBtn">Change Number</button>
                        </div>
                       
                        <div class="phone" style="display:none;" id="newPhoneArea">
                            <div class="input-field" style="display:flex;">
                                <label for="new_phone"> <i class="fas fa-phone"></i></label>
                                <input type="text" id="new_phone" placeholder="Enter new phone number">
                                <button type="button" id="sendOtpBtn">Send OTP</button>
                            </div>
                        </div>
                      
                        <div class="otp" style="display:none;" id="otpArea">
                            <div class="input-field" style="display:flex;">
                                <label for="otp_input"><i class="fa fa-unlock" aria-hidden="true"></i></label>
                                <input type="text" id="otp_input" placeholder="Enter OTP">
                                <button type="button" id="verifyOtpBtn">Click To Verify OTP</button>
                            </div>
                        </div>

                        <input type="hidden" name="otp_verified" id="otp_verified" value="0">

                        <input type="submit" class="updatebutton" name="update_profile" value="Update Profile">
                    </form>
                </div>
            </div>
        </div>
    </div>
</center>

<?php include('includes/footer.php'); ?>

<script>
<?php if (!empty($message)): ?>
    Swal.fire({
        title: '<?php echo strpos($message, "successfully") !== false ? "Success!" : "Error!"; ?>',
        text: '<?php echo addslashes($message); ?>',
        icon: '<?php echo strpos($message, "successfully") !== false ? "success" : "error"; ?>',
        confirmButtonText: 'OK'
    });
<?php endif; ?>

// Image preview with validation
document.getElementById('profileImageUpload').addEventListener('change', function(event) {
    const file = event.target.files[0];
    if (file) {
        // Validate file size (2MB)
        if (file.size > 2 * 1024 * 1024) {
            Swal.fire('Error', 'Image size must be less than 2MB', 'error');
            this.value = '';
            return;
        }
        
        // Validate file type
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        if (!allowedTypes.includes(file.type)) {
            Swal.fire('Error', 'Only JPG, JPEG, and PNG images are allowed', 'error');
            this.value = '';
            return;
        }
        
        // Preview image
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('profileImageDisplay').src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
});

// Handle image load errors with multiple fallback attempts
function handleImageError(img) {
    const currentSrc = img.src;
    
    // Try without ../../ prefix
    if (currentSrc.includes('../../')) {
        img.src = currentSrc.replace('../../', '');
        img.onerror = function() {
            // If that fails, try adding ../../
            this.src = '../../' + currentSrc.replace('../../', '');
            this.onerror = function() {
                // Final fallback to default
                this.src = '../../images/adpublishersimg/defaultimg.png';
                this.onerror = null; // Prevent infinite loop
            };
        };
    } else {
        // Try with ../../ prefix
        img.src = '../../' + currentSrc;
        img.onerror = function() {
            // Final fallback to default
            this.src = '../../images/adpublishersimg/defaultimg.png';
            this.onerror = null;
        };
    }
}

function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const icon = field.nextElementSibling;
    if (field.type === "password") {
        field.type = "text";
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        field.type = "password";
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

if (window.history.replaceState) {
    window.history.replaceState(null, null, window.location.href);
}

// Change number
document.getElementById("changeNumberBtn").addEventListener("click", () => {
    document.getElementById("newPhoneArea").style.display = "block";
});

// Send OTP
document.getElementById("sendOtpBtn").addEventListener("click", () => {
    let phone = document.getElementById("new_phone").value.trim();
    
    // Validate phone format
    const mobilePattern = /^07\d{8}$/;
    const landlinePattern = /^0(11|21|23|24|25|26|27|31|32|33|34|35|36|37|38|41|45|51|52|54|55|57|63|65|66|67|81|91)\d{7}$/;
    
    if (!phone) {
        Swal.fire("Error", "Please enter new phone number", "error");
        return;
    }
    
    if (!mobilePattern.test(phone) && !landlinePattern.test(phone)) {
        Swal.fire("Error", "Invalid phone number format. Use 07XXXXXXXX for mobile or 0XXYYYYYYY for landline", "error");
        return;
    }

    fetch(window.location.href, {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: "action=send_otp&phone=" + encodeURIComponent(phone)
    })
    .then(res => res.json())
    .then(data => {
        Swal.fire("Info", data.message, data.status || "info");
        document.getElementById("otpArea").style.display = "block";
    })
    .catch(err => {
        console.error("OTP Send Error:", err);
        Swal.fire("Error", "OTP could not be sent properly.", "error");
    });
});

// Verify OTP
document.getElementById("verifyOtpBtn").addEventListener("click", () => {
    let otp = document.getElementById("otp_input").value.trim();
    if (!otp) {
        Swal.fire("Error", "Please enter OTP", "error");
        return;
    }
    
    if (otp.length !== 6 || !/^\d+$/.test(otp)) {
        Swal.fire("Error", "OTP must be 6 digits", "error");
        return;
    }

    fetch(window.location.href, {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: "action=verify_otp&otp=" + encodeURIComponent(otp)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            Swal.fire("Success", "OTP verified!", "success");
            document.getElementById("otp_verified").value = "1";

            // Replace old number with new one
            let newPhone = document.getElementById("new_phone").value;
            document.getElementById("publisher_phone_number").value = newPhone;

            // Hide extra inputs
            document.getElementById("newPhoneArea").style.display = "none";
            document.getElementById("otpArea").style.display = "none";
        } else {
            Swal.fire("Error", data.message, "error");
        }
    })
    .catch(err => {
        console.error("OTP Verify Error:", err);
        Swal.fire("Error", "OTP verification failed.", "error");
    });
});
</script>
</body>
</html>