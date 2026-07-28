<?php
$apiKey = "9f1f3e8431e0f23003177db2d36e48c7-c8fae938-6e95-476b-b4ae-7ffc9f35041e";
$baseUrl = "https://8kw519.api.infobip.com";

// Use the correct endpoint with multipart/form-data
$url = $baseUrl . "/email/2/send";

echo "<h3>Testing Infobip Email API v2 with Multipart Form Data</h3>";
echo "<p><strong>URL:</strong> " . $url . "</p>";

// Prepare multipart form data
$postData = array(
    'from' => 'AdWire <noreply@adwire.lk>',
    'to' => 'adwirelk@gmail.com',
    'subject' => 'Test Email from AdWire',
    'text' => 'This is a test email.',
    'html' => '<html><body><h1>Test Email</h1><p>This is a test email from AdWire.</p></body></html>'
);

echo "<p><strong>Payload:</strong></p>";
echo "<pre>" . print_r($postData, true) . "</pre>";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'Authorization: App ' . $apiKey,
    // Let curl set the Content-Type for multipart
));
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "<hr>";
echo "<p><strong>HTTP Code:</strong> " . $httpCode . "</p>";
echo "<p><strong>Response:</strong></p>";
echo "<pre>" . ($response) . "</pre>";
if ($error) {
    echo "<p><strong>cURL Error:</strong> " . ($error) . "</p>";
}

$responseData = json_decode($response, true);
echo "<p><strong>Decoded Response:</strong></p>";
echo "<pre>" . print_r($responseData, true) . "</pre>";

// Alternative: Try with different endpoint version if v2 doesn't work
echo "<hr><h3>Alternative: Try v3 endpoint</h3>";

$url3 = $baseUrl . "/email/3/send";
$postData3 = array(
    'from' => 'AdWire <noreply@adwire.lk>',
    'to' => 'adwirelk@gmail.com',
    'subject' => 'Test Email from AdWire v3',
    'text' => 'This is a test email using v3 endpoint.',
    'html' => '<html><body><h1>Test Email v3</h1><p>This is a test using v3 endpoint.</p></body></html>'
);

$ch3 = curl_init();
curl_setopt($ch3, CURLOPT_URL, $url3);
curl_setopt($ch3, CURLOPT_HTTPHEADER, array(
    'Authorization: App ' . $apiKey,
));
curl_setopt($ch3, CURLOPT_POST, 1);
curl_setopt($ch3, CURLOPT_POSTFIELDS, $postData3);
curl_setopt($ch3, CURLOPT_RETURNTRANSFER, true);

$response3 = curl_exec($ch3);
$httpCode3 = curl_getinfo($ch3, CURLINFO_HTTP_CODE);
curl_close($ch3);

echo "<p><strong>HTTP Code:</strong> " . $httpCode3 . "</p>";
echo "<p><strong>Response:</strong></p>";
echo "<pre>" . ($response3) . "</pre>";

$responseData3 = json_decode($response3, true);
echo "<p><strong>Decoded Response:</strong></p>";
echo "<pre>" . print_r($responseData3, true) . "</pre>";

// Additional check: Verify the base URL and API key
echo "<hr><h3>API Configuration Check</h3>";
echo "<p><strong>Base URL:</strong> " . $baseUrl . "</p>";
echo "<p><strong>API Key Format:</strong> " . (strlen($apiKey) > 20 ? "Valid length" : "Invalid length") . "</p>";

// Check if we can reach the Infobip server
$testUrl = $baseUrl . "/account/1/balance";
$chTest = curl_init();
curl_setopt($chTest, CURLOPT_URL, $testUrl);
curl_setopt($chTest, CURLOPT_HTTPHEADER, array(
    'Authorization: App ' . $apiKey,
    'Accept: application/json'
));
curl_setopt($chTest, CURLOPT_RETURNTRANSFER, true);
curl_setopt($chTest, CURLOPT_TIMEOUT, 10);

$testResponse = curl_exec($chTest);
$testHttpCode = curl_getinfo($chTest, CURLINFO_HTTP_CODE);
curl_close($chTest);

echo "<p><strong>Balance Check HTTP Code:</strong> " . $testHttpCode . "</p>";
if ($testHttpCode === 200) {
    echo "<p><strong>API Connection:</strong> Successful</p>";
} else {
    echo "<p><strong>API Connection:</strong> Failed - Please check your base URL and API key</p>";
}
?>