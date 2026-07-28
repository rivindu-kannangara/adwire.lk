<?php include('includes/header.php'); ?>
<?php include('sec.php'); ?>

<head>
    <link rel="stylesheet" href="../../css/adminpanel.css?v=<?= time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <title>Dashboard | AdWire.LK</title>
    <style>
        :root {
            --primary-color: #383838ff;
            --danger-color: #e63946;
            --warning-color: #f4a261;
            --success-color: #2a9d8f;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --border-radius: 8px;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        .container {
            width: 100%;
            max-width: 1800px;
            margin: 0 auto;
            padding: 20px;
            position: relative;
            top: 2rem;
        }

        .alert {
            padding: 15px 20px;
            border-radius: var(--border-radius);
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideDown 0.3s ease;
        }

        .alert-danger {
            background-color: #fee;
            border: 1px solid var(--danger-color);
            color: #c00;
        }

        .alert-danger::before {
            content: "⚠️";
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .header {
            font-size: 28px;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 30px;
            padding-bottom: 15px;
            position: relative;
            top: 7rem;
        }

        .dark .header {
            color: var(--light-color);
        }

        .ads-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }

        .ad-card {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            border: 1px solid #e9ecef;
        }

        .ad-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }

        .ad-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            display: block;
        }

        .ad-card-body {
            padding: 20px;
        }

        .ad-card-body h5 {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 1px;
            color: var(--dark-color);
        }

        .ad-card-body p {
            margin-bottom: 10px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .ad-card-body strong {
            font-weight: 600;
            color: #495057;
            min-width: 80px;
        }

        .badge-status {
            display: inline-flex;
            align-items: center;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            gap: 6px;
        }

        .badge-status::before {
            content: '';
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
        }

        .badge-visible {
            background-color: rgba(42, 157, 143, 0.1);
            color: var(--success-color);
        }

        .badge-visible::before {
            background-color: var(--success-color);
        }

        .badge-hidden {
            background-color: rgba(230, 57, 70, 0.1);
            color: var(--danger-color);
        }

        .badge-hidden::before {
            background-color: var(--danger-color);
        }

        .badge-review {
            background-color: rgba(244, 162, 97, 0.15);
            color: #c47a1e;
        }

        .badge-review::before {
            background-color: var(--warning-color);
        }

        .ad-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #e9ecef;
        }

        .btns {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: var(--border-radius);
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: var(--transition);
            border: none;
            min-height: 40px;
            flex: 1;
            min-width: 90px;
        }

        .btns-sm {
            padding: 8px 14px;
            font-size: 13px;
            min-height: 36px;
        }

        .btns-primary {
            background-color: var(--primary-color);
            color: white;
        }

        .btns-primary:hover {
            background-color: #3a56d4;
            transform: scale(1.02);
        }

        .btns-warning {
            background-color: var(--warning-color);
            color: white;
        }

        .btns-warning:hover {
            background-color: #e98c3d;
            transform: scale(1.02);
        }

        .btns-danger {
            background-color: var(--danger-color);
            color: white;
        }

        .btns-danger:hover {
            background-color: #d32f3c;
            transform: scale(1.02);
        }

        form {
            display: inline;
            margin: 0;
            padding: 0;
        }

        .no-ads {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
            font-size: 18px;
            grid-column: 1 / -1;
        }

        .no-ads::before {
            content: "📭";
            font-size: 48px;
            display: block;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        /* Card buttons */
        .card-content button {
            background-image: linear-gradient(rgb(255, 162, 0), rgb(255, 140, 0));
            color: white;
            border: none;
            padding: 8px 12px;
            cursor: pointer;
            border-radius: 5px;
            transition: background 0.3s ease-in-out;
        }

        #view {
            background-image: linear-gradient(rgb(255, 162, 0), rgb(255, 140, 0));
        }

        #edit {
            background-image: linear-gradient(rgba(0, 47, 255, 1), rgba(0, 89, 255, 1));
        }

        #delete {
            background-image: linear-gradient(rgba(255, 68, 0, 1), rgba(255, 81, 0, 1));
        }

        /* Disabled-looking button — still clickable to show popup message */
        .btn-disabled {
            opacity: 0.6;
            filter: grayscale(15%);
            cursor: pointer;
        }

        /* Hidden view button — eye-slash style */
        #view-hidden {
            background-image: linear-gradient(rgb(150, 150, 150), rgb(120, 120, 120));
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .ads-grid {
                grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
                gap: 20px;
            }
        }

        @media (max-width: 768px) {
            .container {
                padding: 35px;
            }

            .ads-grid {
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
                gap: 15px;
            }

            .header {
                font-size: 24px;
                margin-bottom: 20px;
            }

            .ad-card-body {
                padding: 15px;
            }

            .btns {
                flex: 1 0 calc(50% - 10px);
                font-size: 13px;
            }
        }

        @media (max-width: 576px) {
            .ads-grid {
                grid-template-columns: 1fr;
            }

            .ad-buttons {
                flex-direction: column;
            }

            .btns {
                flex: 1 0 100%;
                width: 100%;
            }

            .ad-card-body p {
                flex-direction: column;
                align-items: flex-start;
                gap: 4px;
            }

            .ad-card-body strong {
                min-width: auto;
            }
        }

        @media (max-width: 375px) {
            .container {
                padding: 30px;
            }

            .ad-card img {
                height: 180px;
            }

            .btns {
                padding: 10px 12px;
                font-size: 12px;
            }
        }
    </style>
</head>

<body>
<?php include('includes/adminnavbar.php'); ?>
    <h4 class="header">Current Ads</h4>

<div class="container">
    <?= alertMessage(); ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger">
            <?= ($_SESSION['error']); unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <center>

    <div class="gallery">
        <?php
        $allAds = getAllADDS('allads');

        if ($allAds && mysqli_num_rows($allAds) > 0):
            $categories = [];
            while ($ad = mysqli_fetch_assoc($allAds)) {
                if (isset($ad['category_code'])) $categories[] = $ad['category_code'];
            }

            $uniqueCategories = array_unique($categories);

            foreach ($uniqueCategories as $categoryCode):
                $services = getAllADDScard('allads', $categoryCode);

                if ($services && mysqli_num_rows($services) > 0):
                    while ($item = mysqli_fetch_assoc($services)):
                        $imagesField = strtolower($item['category_code']) . '_ad_images';
                        $thumbnailPath = 'assets/images/no-image.png';

                        if (!empty($item[$imagesField])) {
                            $images = json_decode($item[$imagesField], true);

                            if (json_last_error() === JSON_ERROR_NONE && is_array($images)) {
                                if (!empty($images[0])) {
                                    $thumbnailPath = trim($images[0]);
                                }
                            } else {
                                $parts = explode(',', $item[$imagesField]);
                                if (!empty($parts[0])) {
                                    $thumbnailPath = trim($parts[0]);
                                }
                            }

                            $thumbnailPath = str_replace('../admin/', '', $thumbnailPath);

                            if (strpos($thumbnailPath, 'assets/') === false && !str_starts_with($thumbnailPath, 'http')) {
                                $thumbnailPath = 'assets/uploads/' . ltrim($thumbnailPath, '/');
                            }
                        }

                        // Promotion status flags
                        $hasTopAd      = !empty($item['is_top']);
                        $hasFeaturedAd = !empty($item['is_featured']);
                        $hasUrgentAd   = !empty($item['is_urgent']);

                        // Ad state flags
                        $isInReview = (($item['is_ad_active'] ?? 1) == 0);
                        $isHidden   = (!$isInReview && ($item['status'] ?? 0) == 1);
                        $isVisible  = (!$isInReview && !$isHidden);
        ?>
                        <div class="card">
                            <img src="<?= ($thumbnailPath); ?>" style="width:100%" class="cardimage">

                            <div class="card-content">

                                <?php if (isset($item['category_code'])): ?>
                                    <p><strong>Category:</strong> <?= ($item['category_code']); ?></p>
                                <?php endif; ?>

                                <p>
                                    <strong>Status:</strong>
                                    <?php if ($isInReview): ?>
                                        <span class="badge-status badge-review">In Review</span>
                                    <?php elseif ($isHidden): ?>
                                        <span class="badge-status badge-hidden">Hidden</span>
                                    <?php else: ?>
                                        <span class="badge-status badge-visible">Visible</span>
                                    <?php endif; ?>
                                </p>

                                <?php if (isset($item['date_of_exp'])): ?>
                                    <p><strong>End Date:</strong> <?= ($item['date_of_exp']); ?></p>
                                <?php endif; ?>

                                <div class="card-buttons">
                                    <?php if (isset($item['category_code'], $item['each_category_id'])): ?>

                                        <?php if ($isInReview): ?>
                                            <!-- ===== IN REVIEW: disabled View & Edit, allow Delete ===== -->
                                            <button type="button" class="card-button btn-edit btn-disabled" onclick="showInReviewPopup()">
                                                <i class="fa-solid fa-eye"></i> View
                                            </button>

                                            <button type="button" class="card-button btn-edit btn-disabled" onclick="showInReviewPopup()">
                                                <i class="fa-solid fa-pen-to-square"></i> Edit
                                            </button>

                                            <form action="<?= strtolower($item['category_code']); ?>_delete.php" method="post" onsubmit="return confirm('Are you sure you want to delete this item?');">
                                                <input type="hidden" name="cat_id" value="<?= $item['each_category_id']; ?>">
                                                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? ''; ?>">
                                                <button type="submit" class="card-button btn-delete" id="delete">
                                                    <i class="fa-solid fa-trash"></i> Delete
                                                </button>
                                            </form>

                                        <?php else: ?>
                                            <!-- ===== ACTIVE (Visible or Hidden): build view URL dynamically ===== -->
                                            <?php
                                                $each_id  = intval($item['each_category_id']);

                                                // ✅ FIX 1: Use actual category_code — not hardcoded 'vehicle'
                                                $cat_code = strtolower($item['category_code']);
                                                $category = strtolower($item['category'] ?? $cat_code);
                                                $slug     = '';

                                                $sqlA = "SELECT category, category_code, slug 
                                                         FROM allads 
                                                         WHERE each_category_id = $each_id 
                                                         AND category_code = '" . mysqli_real_escape_string($conn, $cat_code) . "' 
                                                         LIMIT 1";

                                                $resA = mysqli_query($conn, $sqlA);

                                                if ($resA && mysqli_num_rows($resA) > 0) {
                                                    $a = mysqli_fetch_assoc($resA);
                                                    if (!empty($a['category_code'])) $cat_code = strtolower($a['category_code']);
                                                    if (!empty($a['category']))      $category  = strtolower($a['category']);
                                                    if (!empty($a['slug']))          $slug      = $a['slug'];
                                                }

                                                // Build the view URL
                                                if (!empty($slug)) {
                                                    $viewUrl = "./../view_ad.php?slug=" . urlencode($slug);
                                                } else {
                                                    $viewUrl = "./../view_ad.php?" . rawurlencode($cat_code) . "_ad_id=" . rawurlencode($each_id)
                                                             . "&category="      . rawurlencode($category)
                                                             . "&category_code=" . rawurlencode($cat_code);
                                                }
                                            ?>

                                            <?php if ($isHidden): ?>
                                                <!-- ===== HIDDEN: View blocked, shows popup ===== -->
                                                <button type="button" class="card-button btn-edit btn-disabled" id="view-hidden" onclick="showHiddenPopup()">
                                                    <i class="fa-solid fa-eye-slash"></i> View
                                                </button>

                                            <?php else: ?>
                                                <!-- ===== VISIBLE: normal View link ===== -->
                                                <a href="<?= $viewUrl ?>" target="_blank" class="card-button btn-view">
                                                    <button type="button" class="card-button btn-edit" id="view">
                                                        <i class="fa-solid fa-eye"></i> View
                                                    </button>
                                                </a>

                                            <?php endif; ?>

                                            <!-- Edit — available for both Visible and Hidden ads -->
                                            <form action="<?= $category; ?>_ad-edit.php" method="post">
                                                <input type="hidden" name="cat_id" value="<?= ($item['each_category_id']); ?>">
                                                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? ''; ?>">
                                                <button type="submit" class="card-button btn-edit" id="edit">
                                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                                </button>
                                            </form>

                                            <!-- Delete — available for both Visible and Hidden ads -->
                                            <form action="<?= $cat_code; ?>_delete.php" method="post" onsubmit="return confirm('Are you sure you want to delete this item?');">
                                                <input type="hidden" name="cat_id" value="<?= $item['each_category_id']; ?>">
                                                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? ''; ?>">
                                                <button type="submit" class="card-button btn-delete" id="delete">
                                                    <i class="fa-solid fa-trash"></i> Delete
                                                </button>
                                            </form>

                                        <?php endif; // end $isInReview check ?>

                                    <?php endif; // end isset category_code check ?>
                                </div>
                            </div>
                        </div>
        <?php
                    endwhile;
                endif;
            endforeach;

        else:
            echo '<div class="no-ads">No ads found.</div>';
        endif;
        ?>
    </div>
</div>

</center>
<?php include('includes/footer.php'); ?>

<script>
function checkSession() {
    fetch('check_session.php')
        .then(res => res.json())
        .then(data => {
            if (!data.valid) window.location.href = 'login.php';
        });
}

window.onload = checkSession;
window.onpageshow = function(event) {
    if (event.persisted) checkSession();
};

// Shown when trying to View/Edit an 'In Review' ad
function showInReviewPopup() {
    alert('This ad is currently in review and cannot be viewed or edited until it is approved.');
}

// Shown when trying to View a 'Hidden' ad
function showHiddenPopup() {
    alert('Your ad is currently hidden and is not visible to the public. You can edit the ad to make it visible again.');
}
</script>

</body>
</html>