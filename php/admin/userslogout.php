<?php
session_start();

// Completely wipe session
$_SESSION = [];
session_unset();
session_destroy();

// Prevent page caching
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1
header("Pragma: no-cache"); // HTTP 1.0
header("Expires: 0"); // Proxies

// Redirect to login
header("Location: ../userslogin.php");
exit();
?>