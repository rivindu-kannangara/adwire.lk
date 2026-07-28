<?php
require_once 'vendor/autoload.php'; // Twilio SDK

use Twilio\Rest\Client;

    function sendOTP($phoneNumber, $otp) {
    $apiKey = '706275440686c8ea71b72b411280747';
    $message = "Your OTP code is: $otp";
    
    $url = "https://quicksend.lk/api/send_sms"; // Example endpoint, update to the real one

    $data = [
        'apikey' => $apiKey,
        'to' => $phoneNumber,
        'message' => $message,
        // 'sender' => $senderId, // only if required
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    $response = curl_exec($ch);
    curl_close($ch);

    // Optional: handle response
    if (strpos($response, "SUCCESS") !== false) {
        return true;
    } else {
        error_log("SMS failed: " . $response);
        return false;
    }
}
?>
