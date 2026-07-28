<?php
include 'config/function.php';
include 'config/auth.php';


if (isLoggedIn()) {
    redirect('index.php', 'You are already logged in');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = validate($_POST['username']);
    $password = validate($_POST['password']);
    
    if (authenticateUser($username, $password)) {
        redirect('index.php', 'Login successful');
    } else {
        $error = "Invalid username or password";
    }
}
?>

<script>
        // Nuclear option: Clear entire browser history
        window.history.replaceState({}, "", window.location.href);
    </script>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../css/auth.css">
</head>
<body>
    <div class="auth-container">
        <h2>Login</h2>
        <?php if (isset($error)): ?>
            <div class="alert error"><?= $error ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn">Login</button>
        </form>
        <p>Don't have an account? <a href="register.php">Register here</a></p>
    </div>
</body>
</html>