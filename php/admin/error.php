<?php
session_start();

// Default error message
$errorMessage = "An unexpected error occurred. Please try again later.";

// Optional: Show developer error message if set in session
if (isset($_SESSION['error_message'])) {
    $developerMessage = $_SESSION['error_message'];
    unset($_SESSION['error_message']); // Clear message after showing once
}

// Get error code from query string (optional)
$errorCode = isset($_GET['code']) ? htmlspecialchars($_GET['code']) : 'Unknown';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Error <?php echo $errorCode; ?></title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8d7da;
            color: #721c24;
            padding: 40px;
        }
        .error-box {
            background-color: #f5c6cb;
            border: 1px solid #f5c2c7;
            padding: 30px;
            border-radius: 8px;
        }
        .dev-message {
            margin-top: 15px;
            font-size: 0.9em;
            color: #856404;
            background-color: #fff3cd;
            padding: 15px;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="error-box">
        <h2>Error <?php echo $errorCode; ?></h2>
        <p><?php echo $errorMessage; ?></p>

        <?php if (isset($developerMessage)) : ?>
            <div class="dev-message">
                <strong>Debug Info:</strong> <?php echo htmlspecialchars($developerMessage); ?>
            </div>
        <?php endif; ?>

        <a href="index.php" class="btn btn-danger mt-3">Go to Homepage</a>
    </div>
</div>

</body>
</html>
