<?php
session_start();

// Remove specific session data
unset($_SESSION['auth_publisher']);
unset($_SESSION['auth']);

// Destroy session cookie properly
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), 
        '', 
        time() - 3600,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// Destroy session completely
session_destroy();

// ❗ RESTART a clean session AFTER destruction
session_start();
session_regenerate_id(true); // now safe

// Disable cache
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

header("Location: ../adpublisherlogin.php");
exit;
?>
