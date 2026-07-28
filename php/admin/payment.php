<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// --- Security and Session ---
include('sec.php');

// --- Strict Transport Security (HSTS) ---
if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
    header('Strict-Transport-Security: max-age=31536000; includeSubDomains; preload');
}

// --- Referrer Policy ---
header('Referrer-Policy: strict-origin-when-cross-origin');

// --- X-Frame-Options ---
header('X-Frame-Options: DENY');

// --- X-Content-Type-Options ---
header('X-Content-Type-Options: nosniff');

// --- X-XSS-Protection (for legacy browsers) ---
header('X-XSS-Protection: 1; mode=block');

// --- Payment Data Preparation ---
$addcategory = isset($_GET['addcategory']) ? $_GET['addcategory'] : 'Unknown Category';
$addcategoryadd = isset($_SESSION['pending_' . $addcategory]) ? $_SESSION['pending_' . $addcategory] : null;

// Default values
$publisher = '';
$publisher_email = '';
$publisher_phone_number = '';

if ($addcategoryadd) {
    $publisher_id = $addcategoryadd['publisher_id'];

    // Secure query with prepared statements
    $stmt = $conn->prepare("SELECT publisher_name, publisher_email, publisher_phone_number 
                            FROM addpublisher 
                            WHERE publisher_id = ?");
    $stmt->bind_param("i", $publisher_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $publisher = $row['publisher_name'];
        $publisher_email = $row['publisher_email'];
        $publisher_phone_number = $row['publisher_phone_number'];
    }
    $stmt->close();
}

// --- AJAX: Return Payment Data ---
if (isset($_GET['action']) && $_GET['action'] === 'getData') {
    header('Content-Type: application/json; charset=utf-8');

    if ($addcategoryadd) {
        $amount = $addcategoryadd['price'];

        $merchant_id = "243532";
        $order_id = uniqid();
        $merchant_secret = "ODAwNTY4ODEyNjY3NjE4MjcxMjMxMzYxODkyMjI4OTAxNzcxNw==";
        $currency = "LKR";
        $return_url = $addcategory . "_payment_success.php?publisher_id=" . urlencode($publisher_id) . "&order_id=" . urlencode($order_id) . "&status=success";

        $hash = strtoupper(
            md5(
                $merchant_id .
                $order_id .
                number_format($amount, 2, '.', '') .
                $currency .
                strtoupper(md5($merchant_secret))
            )
        );

        echo json_encode([
            "amount" => $amount,
            "merchant_id" => $merchant_id,
            "order_id" => $order_id,
            "currency" => $currency,
            "hash" => $hash,
            "items" => $addcategory,
            "first_name" => $publisher,
            "email" => $publisher_email,
            "return_url" => $return_url,
            "phone" => $publisher_phone_number,
            "last_name" => "dfds",
            "address" => "Colombo"
        ]);
    } else {
        echo json_encode([
            "error" => true,
            "message" => "No payment data found in session."
        ]);
    }
    exit;
}
?>

<?php include('includes/header.php'); ?>

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | AdWire.LK</title>
    <script type="text/javascript" src="https://www.payhere.lk/lib/payhere.js"></script>
    <link rel="stylesheet" href="../../css/defautladpayment.css?v=<?php echo time(); ?>">
    <script type="text/javascript" src="../../js/auto-logout.js?v=<?php echo time(); ?>"></script>
    <style>
        /* Overlay for success message */
        #payment-success-overlay {
            display: none;
            position: fixed;
            top:0;
            left:0;
            width:100%;
            height:100%;
            background: rgba(0,0,0,0.85);
            color: #fff;
            font-size: 24px;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            text-align: center;
            flex-direction: column;
            padding: 20px;
        }
    </style>
</head>
<body>
    <?php include('includes/adminnavbar.php'); ?>

<div class="checkout-container">
    <h2>Checkout Now</h2>
    <div class="row">
        <div class="column">
            <div class="order-summary">
                <h3>Order Summary</h3>
                <div class="summary-item">
                    <span>Ad Category</span>
                    <span><?php echo htmlspecialchars($addcategoryadd['subaddcategory']); ?></span>
                </div>
                <div class="summary-item">
                    <span>Ad Price</span>
                    <span><?php echo isset($addcategoryadd['price']) ? "LKR " . number_format($addcategoryadd['price'], 2) : 'N/A'; ?></span>
                </div>
                <div class="summary-item total">
                    <span>Total Price</span>
                    <span><?php echo isset($addcategoryadd['price']) ? "LKR " . number_format($addcategoryadd['price'], 2) : 'N/A'; ?></span>
                </div>
            </div>
            <button type="button" class="paymentsubmit" onclick="paymentGateway();">Checkout Now</button>
        </div>
    </div>
</div>

<!-- Success overlay -->
<div id="payment-success-overlay" style="display:none;">
    <p>Payment successful!</p>
    <p>Please wait, your ad is now listing.</p>
    <p>Do not refresh or leave this page.</p>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    function getUrlParam(name) {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get(name);
    }

    window.paymentGateway = function() {
        const addcategory = getUrlParam("addcategory") || "other";
        const xhttp = new XMLHttpRequest();

        xhttp.onreadystatechange = function () {
            if (xhttp.readyState === 4) {
                if (xhttp.status === 200) {
                    try {
                        const obj = JSON.parse(xhttp.responseText);

                        if (obj.error) {
                            alert(obj.message || "Payment data not found. Please try again.");
                            return;
                        }

                        // Show overlay on successful payment
                        payhere.onCompleted = function(orderId) {
                        // Show overlay only after payment success
                        const overlay = document.getElementById('payment-success-overlay');
                        overlay.style.display = 'flex'; // show it
                    
                        // Redirect after 3 seconds
                        setTimeout(function() {
                            window.location.href = obj["return_url"];
                        }, 10);
                       };

                        payhere.onDismissed = function() {
                            alert("Payment dismissed");
                        };

                        payhere.onError = function(error) {
                            alert("Payment error: " + error);
                        };

                        const payment = {
                            "sandbox": false,
                            "merchant_id": obj["merchant_id"],
                            "return_url": obj["return_url"],
                            "cancel_url": obj["return_url"],
                            "notify_url": "https://adwire.lk",
                            "order_id": obj["order_id"],
                            "items": obj["items"],
                            "amount": obj["amount"],
                            "currency": obj["currency"],
                            "hash": obj["hash"],
                            "first_name": obj["first_name"],
                            "last_name": obj["last_name"] || "",
                            "email": obj["email"],
                            "phone": obj["phone"],
                            "address": obj["address"] || "",
                            "city": "",
                            "country": "",
                            "delivery_address": "",
                            "delivery_city": "",
                            "delivery_country": ""
                        };

                        payhere.startPayment(payment);

                    } catch (e) {
                        console.error("JSON Parse Error:", e);
                        console.error("Response Text:", xhttp.responseText);
                        alert("Invalid response from server. Please try again.");
                    }
                } else {
                    console.error("HTTP Status:", xhttp.status);
                    alert("Failed to load payment data. Please refresh and try again.");
                }
            }
        };

        xhttp.open("GET", window.location.pathname + "?action=getData&addcategory=" + encodeURIComponent(addcategory), true);
        xhttp.send();
    };
});
</script>

<?php include('includes/footer.php'); ?>

</body>
</html>
