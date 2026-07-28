<?php
session_start();
require './config/dbcon.php';

// ================== AJAX Handler for DB Insert ==================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'insert_payment') {
    header('Content-Type: application/json');
    $response = [];

    try {
        $order_id = $_POST['order_id'];
        $payhere_amount = $_POST['amount'];
        $payhere_currency = $_POST['currency'];
        $method = $_POST['method'] ?? 'PayHere';
        $status_message = $_POST['status_message'] ?? 'COMPLETED';

        // Session data
        $addcategory = $_SESSION['addcategory'] ?? null;
        $pending_data = $_SESSION['pending_accessory'] ?? [];

        $top_ad = (int)($pending_data['top_ad'] ?? 0);
        $urgent_ad = (int)($pending_data['urgent_ad'] ?? 0);
        $featured_ad = (int)($pending_data['featured_ad'] ?? 0);
        $each_category_id = (int)($pending_data['each_category_id'] ?? 0);
        $top_ad_duration = (int)($pending_data['top_ad_duration'] ?? 0);
        $urgent_ad_duration = (int)($pending_data['urgent_ad_duration'] ?? 0);
        $featured_ad_duration = (int)($pending_data['featured_ad_duration'] ?? 0);

        $stmt = $conn->prepare("INSERT INTO payments 
            (order_id, amount, currency, category, each_category_id, top_ad, urgent_ad, featured_ad, 
             top_ad_duration, urgent_ad_duration, featured_ad_duration, process, payment_done) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'PENDING', 1)");

        if (!$stmt) {
            throw new Exception($conn->error);
        }

        $stmt->bind_param(
        "sdssiiiiiii",
        $order_id,
        $payhere_amount,
        $payhere_currency,
        $addcategory,
        $each_category_id,
        $top_ad,
        $urgent_ad,
        $featured_ad,
        $top_ad_duration,
        $urgent_ad_duration,
        $featured_ad_duration
     );


        if ($stmt->execute()) {
            $response = ['status' => 'success'];
        } else {
            $response = ['status' => 'error', 'message' => $stmt->error];
        }

        $stmt->close();
    } catch (Exception $e) {
        $response = ['status' => 'error', 'message' => $e->getMessage()];
    }

    echo json_encode($response);
    exit;
}

// ================== Normal Page Load ==================
$addcategory = $_SESSION['addcategory'] ?? null;
$totalPrice = $_SESSION['totalPrice'] ?? null;
$pending_data = $_SESSION['pending_accessory'] ?? [];
$top_ad = (int)($pending_data['top_ad'] ?? 0);
$urgent_ad = (int)($pending_data['urgent_ad'] ?? 0);
$featured_ad = (int)($pending_data['featured_ad'] ?? 0);
$each_category_id = (int)($pending_data['each_category_id'] ?? 0);
$top_ad_duration = (int)($pending_data['top_ad_duration'] ?? 0);
$urgent_ad_duration = (int)($pending_data['urgent_ad_duration'] ?? 0);
$featured_ad_duration = (int)($pending_data['featured_ad_duration'] ?? 0);
$amount = $totalPrice;

if (!$addcategory || !$amount) {
    echo "<h3 style='color:red;'>Payment session expired. Please go back and try again.</h3>";
    exit;
}

// Generate payment values
$merchant_id = "243532";
$order_id = uniqid();
$merchant_secret = "ODAwNTY4ODEyNjY3NjE4MjcxMjMxMzYxODkyMjI4OTAxNzcxNw==";
$currency = "LKR";
$return_url = "payment_success.php?order_id=" . urlencode($order_id) . "&status=success";

$hash = strtoupper(
    md5(
        $merchant_id .
        $order_id .
        number_format($amount, 2, '.', '') .
        $currency .
        strtoupper(md5($merchant_secret))
    )
);

// Store order data in session (optional)
$_SESSION['pending_order'] = [
    'order_id' => $order_id,
    'addcategory' => $addcategory,
    'pending_data' => $pending_data
];

$payment_data = [
    "amount" => $amount,
    "merchant_id" => $merchant_id,
    "order_id" => $order_id,
    "currency" => $currency,
    "hash" => $hash,
    "items" => $addcategory,
    "first_name" => 'John',
    "last_name" => 'Doe',
    "email" => 'publisher_email@gmail.com',
    "phone" => '0771234567',
    "address" => '123 Main Street',
    "return_url" => $return_url
];
?>

<?php include('header.php'); ?>
<head>
    <meta charset="UTF-8">
    <title>PayHere Payment | Adwire.LK</title>
    <script type="text/javascript" src="https://www.payhere.lk/lib/payhere.js"></script>
    <link rel="stylesheet" href="../css/checkout.css?v=<?php echo time(); ?>">
</head>
<body>
<?php include('navbar.php'); ?>

<div class="checkout-container">
    <h2>Checkout Now</h2>
    <div class="row">
        <div class="column">
            <div class="order-summary">
                <h3>Order Summary</h3>
                <div class="summary-item">
                    <span>Ad Category</span>
                    <span><?php echo htmlspecialchars($addcategory); ?></span>
                </div>

                <?php if ($top_ad == 1): ?>
                <div class="summary-item">
                    <span>Top Ad (<?php echo $top_ad_duration; ?> days)</span>
                    <span>Lkr <?php echo number_format($pending_data['top_ad_price'] ?? 0, 2); ?></span>
                </div>
                <?php endif; ?>

                <?php if ($urgent_ad == 1): ?>
                <div class="summary-item">
                    <span>Urgent Ad (<?php echo $urgent_ad_duration; ?> days)</span>
                    <span>Lkr <?php echo number_format($pending_data['urgent_ad_price'] ?? 0, 2); ?></span>
                </div>
                <?php endif; ?>

                <?php if ($featured_ad == 1): ?>
                <div class="summary-item">
                    <span>Featured Ad (<?php echo $featured_ad_duration; ?> days)</span>
                    <span>Lkr <?php echo number_format($pending_data['featured_ad_price'] ?? 0, 2); ?></span>
                </div>
                <?php endif; ?>

                <div class="summary-item total">
                    <span>Total Price:</span>
                    <span>Lkr <?php echo number_format($amount, 2); ?></span>
                </div>
            </div>
            <button type="submit" class="checkoutbtn" onclick="paymentGateway();">Checkout Now</button>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>

<script>
const paymentData = <?php echo json_encode($payment_data); ?>;

function paymentGateway() {
    payhere.onCompleted = function (orderId) {
        console.log("Payment completed. OrderID:" + orderId);

        // Insert payment into DB
        fetch('payment.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({
                action: 'insert_payment',
                order_id: paymentData.order_id,
                amount: paymentData.amount,
                currency: paymentData.currency,
                method: 'PayHere',
                status_message: 'COMPLETED'
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                // Show success modal
                const overlay = document.createElement("div");
                overlay.style.position = "fixed";
                overlay.style.top = "0";
                overlay.style.left = "0";
                overlay.style.width = "100%";
                overlay.style.height = "100%";
                overlay.style.backgroundColor = "rgba(0,0,0,0.5)";
                overlay.style.display = "flex";
                overlay.style.alignItems = "center";
                overlay.style.justifyContent = "center";
                overlay.style.zIndex = "9999";

                const modal = document.createElement("div");
                modal.style.backgroundColor = "#fff";
                modal.style.padding = "30px";
                modal.style.borderRadius = "10px";
                modal.style.boxShadow = "0 0 20px rgba(0,0,0,0.2)";
                modal.style.textAlign = "center";
                modal.style.maxWidth = "400px";
                modal.style.fontSize = "18px";
                modal.innerHTML = `
                    <div style="color:green;font-size:22px;font-weight:bold;">✅ Payment successful!</div>
                    <p style="margin-top:10px;color:black;">
                        This may take a few seconds...<br>
                        You're now boosting your ad.<br>
                        Please do not refresh the page.
                    </p>
                `;
                overlay.appendChild(modal);
                document.body.appendChild(overlay);

                setTimeout(() => {
                    window.location.href = paymentData.return_url;
                }, 10);
            } else {
                alert("Payment succeeded but DB insert failed: " + data.message);
            }
        })
        .catch(err => {
            console.error("AJAX error:", err);
            alert("Payment succeeded but something went wrong. Please contact support.");
        });
    };

    payhere.onDismissed = function () { console.log("Payment dismissed"); };
    payhere.onError = function (error) { console.log("Payment error:", error); };

    payhere.startPayment({
        sandbox: false,
        merchant_id: paymentData.merchant_id,
        return_url: paymentData.return_url,
        cancel_url: paymentData.return_url,
        notify_url: "https://www.adwire.lk/php/payhere_notify.php",
        order_id: paymentData.order_id,
        items: paymentData.items,
        amount: paymentData.amount,
        currency: paymentData.currency,
        hash: paymentData.hash,
        first_name: paymentData.first_name,
        last_name: paymentData.last_name,
        email: paymentData.email,
        phone: paymentData.phone,
        address: paymentData.address,
        city: "Colombo",
        country: "Sri Lanka",
        delivery_address: "No. 46, Galle road, Kalutara South",
        delivery_city: "Kalutara",
        delivery_country: "Sri Lanka"
    });
}
</script>
</body>
</html>
