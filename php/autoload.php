<?php
// autoload.php

include('./vendor/autoload.php');
// Define your Facebook configuration
$fbConfig = [
    'app_id' => '1111313557523816',
    'app_secret' => 'f61ab5bdca42dc4763054ff49898ff7b',
    'default_graph_version' => 'v18.0',
    'default_access_token' => 'EAAPyu9nUjWgBPE8e789GEfTZBFXCtvvQKSkG7zXJQlXCK8ddpb3RZB2bZBjuicZCGZCxDRZCxafCwHYDqlVYJuTeU8kXhV2N7bKJnWad9TqIQzJUNgge7Evyc363fSqab2eDwEnhMQYvLUdOpuPXGR2luxdgkuna2PePI0qTIOiLY8aN5swsSbSZBobjs6PH2dhNe3loGLUXq92DrkDSQm3pcO8zPhVuF8zovbmBB5hLwsZD'
];

// Function to initialize Facebook SDK
function getFacebookClient() {
    global $fbConfig;
    return new Facebook\Facebook($fbConfig);
}

// Function to share to Facebook
function shareToFacebook($adData, $each_category_id, $category) {
    try {
        $fb = getFacebookClient();
        
        $baseUrl = "https://yourdomain.com"; // Change to your actual domain
        $message = "🌟 New Featured Ad! 🌟\n\n";
        $message .= "🏷 Title: ".htmlspecialchars($adData['name'])."\n";
        $message .= "💰 Price: LKR ".htmlspecialchars($adData['price'])."\n";
        $message .= "📍 Location: ".htmlspecialchars($adData[$category.'_ad_nearest_town'])."\n\n";
        $message .= "🔗 View more: ".$baseUrl."/".$category."_ad.php?each_category_id=".$each_category_id;

        $response = $fb->post(
            '/707373445799301/feed',
            ['message' => $message],
            $fbConfig['default_access_token']
        );

        return $response->getGraphNode()->asArray();
    } catch(Facebook\Exceptions\FacebookResponseException $e) {
        error_log('Facebook Graph Error: ' . $e->getMessage());
        return false;
    } catch(Facebook\Exceptions\FacebookSDKException $e) {
        error_log('Facebook SDK Error: ' . $e->getMessage());
        return false;
    }
}