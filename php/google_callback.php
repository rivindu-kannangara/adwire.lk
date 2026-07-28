<?php
// google_callback.php
session_start();

include 'config/dbcon.php';

// Google OAuth Configuration
define('GOOGLE_CLIENT_ID', '994172103276-mov99d7cp7mv5qjifafbcpb3afktcm2m.apps.googleusercontent.com');
define('GOOGLE_CLIENT_SECRET', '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');
define('GOOGLE_REDIRECT_URI', 'https://adwire.lk/php/google_callback.php');

function verifyGoogleToken($credential) {
    $client_id = GOOGLE_CLIENT_ID;
    
    // Verify the JWT token with Google
    $ch = curl_init('https://oauth2.googleapis.com/tokeninfo?id_token=' . $credential);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($http_code !== 200) {
        return false;
    }
    
    $data = json_decode($response, true);
    
    // Verify the token is for our app
    if (!isset($data['aud']) || $data['aud'] !== $client_id) {
        return false;
    }
    
    // Verify token hasn't expired
    if (!isset($data['exp']) || $data['exp'] < time()) {
        return false;
    }
    
    return $data;
}

function handleGoogleAuth($google_data) {
    global $conn;
    
    $email = mysqli_real_escape_string($conn, $google_data['email']);
    $name = mysqli_real_escape_string($conn, $google_data['name']);
    $google_id = mysqli_real_escape_string($conn, $google_data['sub']);
    $picture = isset($google_data['picture']) ? mysqli_real_escape_string($conn, $google_data['picture']) : null;
    
    // Check if user exists
    $check_query = "SELECT * FROM addpublisher WHERE publisher_email = ? OR google_id = ?";
    $stmt = mysqli_prepare($conn, $check_query);
    mysqli_stmt_bind_param($stmt, "ss", $email, $google_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if ($user = mysqli_fetch_assoc($result)) {
        // User exists - update google_id if not set
        if (empty($user['google_id'])) {
            $update_query = "UPDATE addpublisher SET google_id = ? WHERE publisher_id = ?";
            $update_stmt = mysqli_prepare($conn, $update_query);
            mysqli_stmt_bind_param($update_stmt, "si", $google_id, $user['publisher_id']);
            mysqli_stmt_execute($update_stmt);
            mysqli_stmt_close($update_stmt);
        }
        
        // Log in the user
        $_SESSION['auth_publisher'] = [
            'publisher_id' => $user['publisher_id'],
            'publisher_name' => $user['publisher_name'],
            'publisher_email' => $user['publisher_email'],
            'login_time' => time()
        ];
        
        mysqli_stmt_close($stmt);
        return true;
        
    } else {
        // New user - need to collect phone number
        mysqli_stmt_close($stmt);
        
        // Store Google data in session for phone number collection
        $_SESSION['google_signup_data'] = [
            'email' => $email,
            'name' => $name,
            'google_id' => $google_id,
            'picture' => $picture
        ];
        
        // Redirect to phone number collection page
        header("Location: phonenumber.php");
        exit();
    }
}

// Handle the callback
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['credential'])) {
    // Google Sign-In button callback
    $credential = $_POST['credential'];
    
    $google_data = verifyGoogleToken($credential);
    
    if ($google_data) {
        if (handleGoogleAuth($google_data)) {
            session_regenerate_id(false);
            $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'];
            $_SESSION['ip_address'] = $_SERVER['REMOTE_ADDR'];
            
            header("Location: admin/adminpanel.php");
            exit();
        }
    } else {
        $_SESSION['error'] = "Google authentication failed. Please try again.";
        header("Location: adpublisherlogin.php");
        exit();
    }
    
} elseif (isset($_GET['code'])) {
    // OAuth2 flow callback (if using redirect mode)
    $code = $_GET['code'];
    
    // Exchange code for access token
    $token_url = 'https://oauth2.googleapis.com/token';
    $token_data = [
        'code' => $code,
        'client_id' => GOOGLE_CLIENT_ID,
        'client_secret' => GOOGLE_CLIENT_SECRET,
        'redirect_uri' => GOOGLE_REDIRECT_URI,
        'grant_type' => 'authorization_code'
    ];
    
    $ch = curl_init($token_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($token_data));
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($http_code === 200) {
        $token_info = json_decode($response, true);
        $id_token = $token_info['id_token'];
        
        $google_data = verifyGoogleToken($id_token);
        
        if ($google_data) {
            if (handleGoogleAuth($google_data)) {
                session_regenerate_id(false);
                $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'];
                $_SESSION['ip_address'] = $_SERVER['REMOTE_ADDR'];
                
                header("Location: admin/adminpanel.php");
                exit();
            }
        }
    }
    
    $_SESSION['error'] = "Google authentication failed. Please try again.";
    header("Location: adpublisherlogin.php");
    exit();
    
} else {
    header("Location: adpublisherlogin.php");
    exit();
}
?>