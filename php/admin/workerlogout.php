
<?php
// logout_publisher.php

// Start session only if not already started
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Clear only the publisher-specific session data
if (isset($_SESSION['worker_id'])) {
    unset($_SESSION['worker_id']);
}



// Regenerate session ID to prevent session fixation
session_regenerate_id(true);

// Set immediate expiration headers
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// JavaScript-assisted redirect to handle cases where headers might fail
echo '<script>
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
    window.location.replace("workerslogin.php");
</script>';

// Standard PHP redirect
header("Location: workerslogin.php");
exit();
?>