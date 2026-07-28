<?php
session_start();

include 'config/dbcon.php';

date_default_timezone_set('Asia/Colombo');

// Your pricing data
$pricing = [
    'top_ad' => [3 => 500.00, 7 => 800.00, 14 => 1400.00],
    'urgent_ad' => [3 => 600.00, 7 => 1000.00, 14 => 1600.00],
    'featured_ad' => [3 => 800.00, 7 => 1400.00, 14 => 2500.00]
];

// Get these from your environment (GET, SESSION, or POST)

if (isset($_SESSION['promote_ad_id']) && isset($_SESSION['promote_category'])) {
    $each_category_id = $_SESSION['promote_ad_id'];
    $category = $_SESSION['promote_category'];
} else {
    die("Promotion session data not found.");
}

$already_boosted = [
    'top_ad' => false,
    'urgent_ad' => false,
    'featured_ad' => false
];

if ($each_category_id && $category) {


// Check top_ad table
$stmt = $conn->prepare("SELECT 1 FROM top_ad WHERE each_category_id = ? AND category = ?");
$stmt->bind_param("ss", $each_category_id, $category);
$stmt->execute();
$already_boosted['top_ad'] = (bool)$stmt->get_result()->fetch_row();
$stmt->close();

// Check featured_ad table
$stmt = $conn->prepare("SELECT 1 FROM featured_ad WHERE each_category_id = ? AND category = ?");
$stmt->bind_param("ss", $each_category_id, $category);
$stmt->execute();
$already_boosted['featured_ad'] = (bool)$stmt->get_result()->fetch_row();
$stmt->close();

// Check urgent_ad table
$stmt = $conn->prepare("SELECT 1 FROM urgent_ad WHERE each_category_id = ? AND category = ?");
$stmt->bind_param("ss", $each_category_id, $category);
$stmt->execute();
$already_boosted['urgent_ad'] = (bool)$stmt->get_result()->fetch_row();
$stmt->close();

$conn->close();
}

?>

<?php
include('header.php');
?>
<?php 
include('javascrpit.php');
 ?>
<head>
    <meta charset="UTF-8">
    <title>Promote Your Ad</title>
    <link rel="stylesheet" href="../css/payment.css?v<?php echo time() ?>">
</head>
<body>
    <?php
include('navbar.php');
?>
    <h2>Select Promotion Types</h2>

    <form method="POST" action="process_promotion.php" id="promoteForm" onsubmit="return validateForm()">
          <input type="hidden" name="each_category_id" value= <?= $each_category_id ?> >
            <input type="hidden" name="category" value=<?= $category ?> >
        <!-- TOP AD -->
        <div class="promotion-type">
            <label>
                <input type="checkbox" name="top_ad" id="check_top_ad" onclick="openModal('top_ad')"
                    <?= $already_boosted['top_ad'] ? 'disabled title="Already boosted"' : '' ?>>
                Top Ad <?= $already_boosted['top_ad'] ? '(Already Boosted)' : '' ?>
            </label>
            <input type="hidden" name="top_ad_duration" id="duration_top_ad">
            <input type="hidden" name="top_ad_price" id="price_top_ad">
        </div>
        <!-- URGENT AD -->
        <div class="promotion-type">
            <label>
                <input type="checkbox" name="urgent_ad" id="check_urgent_ad" onclick="openModal('urgent_ad')"
                    <?= $already_boosted['urgent_ad'] ? 'disabled title="Already boosted"' : '' ?>>
                Urgent Ad <?= $already_boosted['urgent_ad'] ? '(Already Boosted)' : '' ?>
            </label>
            <input type="hidden" name="urgent_ad_duration" id="duration_urgent_ad">
            <input type="hidden" name="urgent_ad_price" id="price_urgent_ad">
        </div>

        <!-- FEATURED AD -->
        <div class="promotion-type" id="featuread">
            <label>
                <input type="checkbox" name="featured_ad" id="check_featured_ad" onclick="openModal('featured_ad')"
                    <?= $already_boosted['featured_ad'] ? 'disabled title="Already boosted"' : '' ?>>
                Featured Ad <?= $already_boosted['featured_ad'] ? '(Already Boosted)' : '' ?>
            </label>
            <input type="hidden" name="featured_ad_duration" id="duration_featured_ad">
            <input type="hidden" name="featured_ad_price" id="price_featured_ad">
        </div>

        <div class="price-display">
            Total Price: Rs <span id="totalPrice" name="totalPrice">0.00</span>
        </div>

        <button id=submitbutton type="submit">Proceed to Payment</button>
    </form>

    <!-- MODALS -->
    <?php foreach ($pricing as $type => $options): ?>
        <div class="modal" id="modal_<?= $type ?>">
            <h3>Select duration for <?= ucwords(str_replace('_', ' ', $type)) ?></h3>
            <?php foreach ($options as $days => $price): ?>
                <label>
                    <input type="radio" name="select_<?= $type ?>" value="<?= $days ?>" data-price="<?= $price ?>"
                        onclick="setPromotion('<?= $type ?>', <?= $days ?>, <?= $price ?>)">
                    <?= $days ?> days - Rs <?= number_format($price, 2) ?>
                </label><br>
            <?php endforeach; ?>
            <br>
            <button type="button" onclick="closeModal('<?= $type ?>')">Close</button>
        </div>
    <?php endforeach; ?>

    <div class="overlay" id="overlay" onclick="closeAllModals()"></div>

    <script>
        let total = 0;
        let currentOpenModal = null;

        function openModal(type) {
            const checkbox = document.getElementById('check_' + type);

            if (checkbox.checked) {
                currentOpenModal = type;
                document.getElementById('modal_' + type).classList.add('active');
                document.getElementById('overlay').classList.add('active');

                // Clear previous selection
                const radios = document.querySelectorAll(`input[name="select_${type}"]`);
                radios.forEach(r => r.checked = false);
            } else {
                clearPromotion(type);
            }
        }

        function closeModal(type) {
            document.getElementById('modal_' + type).classList.remove('active');
            document.getElementById('overlay').classList.remove('active');

            const priceField = document.getElementById('price_' + type);
            if (!priceField.value) {
                document.getElementById('check_' + type).checked = false;
            }

            currentOpenModal = null;
        }

        function closeAllModals() {
            document.querySelectorAll('.modal').forEach(modal => {
                const type = modal.id.replace('modal_', '');
                closeModal(type);
            });
        }

        function setPromotion(type, days, price) {
            const prevPrice = parseFloat(document.getElementById('price_' + type).value || 0);

            // Only adjust if different
            if (prevPrice !== price) {
                total = total - prevPrice + price;
                updateTotal();
            }

            document.getElementById('duration_' + type).value = days;
            document.getElementById('price_' + type).value = price;

            closeModal(type);
        }

        function clearPromotion(type) {
            const prevPrice = parseFloat(document.getElementById('price_' + type).value || 0);
            total -= prevPrice;

            document.getElementById('duration_' + type).value = '';
            document.getElementById('price_' + type).value = '';

            const radios = document.querySelectorAll(`input[name="select_${type}"]`);
            radios.forEach(r => r.checked = false);

            updateTotal();
        }

        function updateTotal() {
            document.getElementById('totalPrice').innerText = total.toFixed(2);
        }

        function validateForm() {
            const hasPromotion = ['top_ad', 'urgent_ad', 'featured_ad'].some(type => {
                const checkbox = document.getElementById('check_' + type);
                const priceField = document.getElementById('price_' + type);
                return checkbox && priceField && checkbox.checked && priceField.value;
            });

            if (!hasPromotion) {
                alert("Please select at least one promotion and choose a duration.");
                return false;
            }

            return true;
        }

        document.getElementById('overlay').addEventListener('click', closeAllModals);
    </script>
    <script>
    // Force reload if coming back via Back/Forward button
    window.addEventListener("pageshow", function (event) {
        if (event.persisted) {
            window.location.reload();
        }
    });

    // Also disable browser cache (extra safety)
    if (performance.navigation.type === 2) {
        location.reload(true);
    }
</script>

    <?php
    include('footer.php');
    ?>

</body>
</html>
