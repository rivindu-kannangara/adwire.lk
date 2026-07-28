<?php
require './config/dbcon.php';

// Read PayHere POST data
$merchant_id = $_POST['merchant_id'] ?? '';
$order_id = $_POST['order_id'] ?? '';
$payhere_amount = $_POST['payhere_amount'] ?? 0;
$payhere_currency = $_POST['payhere_currency'] ?? '';
$status_code = $_POST['status_code'] ?? 0;
$method = $_POST['method'] ?? '';
$status_message = $_POST['status_message'] ?? '';

// Only insert if payment is complete
if ($status_code == 2) { // 2 = Payment completed successfully
    session_start();

    // Get data from session that was stored in payment.php
    $pending_order = $_SESSION['pending_order'] ?? [];
    
    $addcategory = $pending_order['addcategory'] ?? '';
    $pending_data = $pending_order['pending_data'] ?? [];

    $top_ad = $pending_data['top_ad'] ?? '0';
    $urgent_ad = $pending_data['urgent_ad'] ?? '0';
    $featured_ad = $pending_data['featured_ad'] ?? '0';
    $each_category_id = $pending_data['each_category_id'] ?? null;
    $top_ad_duration = $pending_data['top_ad_duration'] ?? 0;
    $urgent_ad_duration = $pending_data['urgent_ad_duration'] ?? 0;
    $featured_ad_duration = $pending_data['featured_ad_duration'] ?? 0;

    $currency = $payhere_currency;
    $amount = $payhere_amount;

    // Debug: Log the data (remove in production)
    error_log("Payment Notification Received - Order: $order_id, Amount: $amount, Category: $addcategory");

    $stmt = $conn->prepare("INSERT INTO payments 
        (order_id, amount, currency, category, each_category_id, top_ad, urgent_ad, featured_ad, 
         top_ad_duration, urgent_ad_duration, featured_ad_duration, process, payment_done, method, status_message) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'COMPLETED', 1, ?, ?)");

    if ($stmt) {
        $stmt->bind_param("sdssiiiiiiiss", 
            $order_id, 
            $amount, 
            $currency, 
            $addcategory, 
            $each_category_id, 
            $top_ad, 
            $urgent_ad, 
            $featured_ad,
            $top_ad_duration,
            $urgent_ad_duration,
            $featured_ad_duration,
            $method,
            $status_message
        );

        if ($stmt->execute()) {
            error_log("Payment record inserted successfully for order: $order_id");
            
            // Clear the pending session data
            unset($_SESSION['pending_order']);
            unset($_SESSION['pending_accessory']);
            unset($_SESSION['addcategory']);
            unset($_SESSION['totalPrice']);
        } else {
            error_log("Error inserting payment record: " . $stmt->error);
        }
        
        $stmt->close();
    } else {
        error_log("Error preparing statement: " . $conn->error);
    }

    // Respond to PayHere
    echo "SUCCESS";
} else {
    // Log other status codes for debugging
    error_log("Payment not completed. Status: $status_code, Order: $order_id");
    echo "SUCCESS"; // Still respond with SUCCESS to PayHere
}
?>