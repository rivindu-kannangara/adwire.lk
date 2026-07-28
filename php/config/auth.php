<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function authenticatePublisher($email, $password) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT publisher_id, publisher_email, publisher_password, publisher_name FROM addpublisher WHERE publisher_email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $publisher = $result->fetch_assoc();
        if (password_verify($password, $publisher['publisher_password'])) {
            // Set all publisher session data
            $_SESSION['auth'] = true;
            $_SESSION['auth_publisher'] = [
                'publisher_id' => $publisher['publisher_id'],
                'publisher_email' => $publisher['publisher_email'],
                'publisher_name' => $publisher['publisher_name'],
            ];
            return true;
        }
    }
    return false;
}


function isLoggedIn() {
    if (isset($_SESSION['auth']) && $_SESSION['auth'] === true) {
        return true;
    }
    return false;
}

function logoutPublisher() {
    // Only logout when user manually clicks logout
    session_destroy();
    $_SESSION = [];
    return true;
}

?>