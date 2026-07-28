<?php
session_start();

if (!isset($_SESSION['processing']) || empty($_SESSION['processing'])) {
    header('Location: adminpanel.php');
    exit();
}

// Check for expired processing sessions
$currentTime = time();
foreach ($_SESSION['processing'] as $id => $data) {
    if ($data['expires_at'] < $currentTime) {
        unset($_SESSION['processing'][$id]);
    }
}

// Check if we have a valid processing ID
$processingId = $_GET['id'] ?? null;
$processingData = null;

if ($processingId && isset($_SESSION['processing'][$processingId])) {
    $processingData = $_SESSION['processing'][$processingId];
    
    // Check if still valid
    if ($processingData['expires_at'] > $currentTime) {
        // Redirect to appropriate page
        $redirectUrl = $processingData['redirect_to'];
        if ($processingData['redirect_to'] === 'payment.php') {
            $redirectUrl .= '?addcategory=' . urlencode($processingData['addcategory']);
        } else {
            $redirectUrl .= '?status=success';
        }
        
        header("Location: $redirectUrl");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Submission Recovery</title>
</head>
<body>
    <h1>Ad Submission Status</h1>
    <?php if ($processingData): ?>
        <p>Your ad submission is being processed...</p>
        <p>Status: <?= htmlspecialchars($processingData['status']) ?></p>
        <p>Redirecting to: <?= htmlspecialchars($processingData['redirect_to']) ?></p>
        <script>
            // Auto-retry after 3 seconds
            setTimeout(() => {
                window.location.href = '<?= $processingData['redirect_to'] ?>';
            }, 3000);
        </script>
    <?php else: ?>
        <p>No active submissions found or session expired.</p>
        <a href="adminpanel.php">Return to Dashboard</a>
    <?php endif; ?>
</body>
</html>