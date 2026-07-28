<?php


// Only proceed if sessions started successfully
if (session_status() === PHP_SESSION_ACTIVE) {
    // Auto-delete check (runs once per day)
    if (!isset($_SESSION['last_auto_delete']) || 
        (time() - $_SESSION['last_auto_delete'] > 86400)) {
        
        // Skip for AJAX requests
        if (!isset($_SERVER['HTTP_X_REQUESTED_WITH']) || 
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) !== 'xmlhttprequest') {
            
            // Make sure the function exists
            if (function_exists('autoDeleteExpiredRecords')) {
                try {
                    autoDeleteExpiredRecords();
                    $_SESSION['last_auto_delete'] = time();
                } catch (Exception $e) {
                    error_log("Auto-delete failed: " . $e->getMessage());
                }
            } else {
                error_log("Function autoDeleteExpiredRecords() not found");
            }
        }
    }
}


?>


<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="facebook-domain-verification" content="a2fd3zuqt8uwg8pthozx4i2safo2or" />

    <meta name="author" content="Adwire.lk">
    <link rel="icon" type="image/png" sizes="48x48" href="../images/titlelogo.png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    
    <link rel="stylesheet" href="../css/index.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../css/navbar.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../css/footer.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../css/scrollbar.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../css/card-container.css?v=<?php echo time(); ?>">
    <!--darkmode css link-->
    <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <script type="module" src="https://cdn.jsdelivr.net/npm/@ionic/core/dist/ionic/ionic.esm.js"></script>
    <script src="https://animatedicons.co/scripts/embed-animated-icons.js"></script>
    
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
    
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('signup_success') && urlParams.get('signup_success') === '1') {
        fbq('track', 'CompleteRegistration');
        
        // Clean up the URL so it doesn't fire again on refresh (Optional but recommended)
        const newUrl = window.location.protocol + "//" + window.location.host + window.location.pathname;
        window.history.replaceState({path: newUrl}, '', newUrl);
    }
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=842805858460932&ev=PageView&noscript=1"
    /></noscript>
    <!-- End Meta Pixel Code -->
    
    
</head>

