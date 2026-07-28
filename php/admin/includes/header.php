<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="facebook-domain-verification" content="a2fd3zuqt8uwg8pthozx4i2safo2or" />

    <meta charset="UTF-8">
    <link rel="icon" type="image/png" sizes="32x32" href="../../images/titlelogo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <script type="module" src="https://cdn.jsdelivr.net/npm/@ionic/core/dist/ionic/ionic.esm.js"></script>
    <link rel="stylesheet" href="../../css/index.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../css/navbar.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../css/footer.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../css/scrollbar.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../css/card-container.css?v=<?php echo time(); ?>">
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

    // 2. Universal Handler for Success Events
    (function() {
        const params = new URLSearchParams(window.location.search);

        // Handle Registration Success
        if (params.get('signup_success') === '1') {
            fbq('track', 'CompleteRegistration');
            cleanUrl();
        }

        // Handle Ad Posting Success (Lead)
        if (params.get('ad_success') === '1') {
            fbq('track', 'Lead', {
                content_name: 'Ad Published',
                content_category: 'Classifieds'
            });
            cleanUrl();
        }

        // Function to remove parameters from URL so they don't re-fire on refresh
        function cleanUrl() {
            if (window.history.replaceState) {
                const clean = window.location.protocol + "//" + window.location.host + window.location.pathname;
                window.history.replaceState({path: clean}, '', clean);
            }
        }
    })();
</script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=842805858460932&ev=PageView&noscript=1"
    /></noscript>
    <!-- End Meta Pixel Code -->
</head>

<!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/68ef1d8017b5211951235303/1j7j0mfuh';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->