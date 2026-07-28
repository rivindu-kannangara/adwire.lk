<?php

session_start();
require '../config/function.php';
require '../config/dbcon.php';

// Check if user is logged in
if (!isset($_SESSION['auth_publisher']['publisher_id'])) {
    header("location: logi1n.php");
    exit();
}

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Get user ID from session
$publisher_id = $_SESSION['auth_publisher']['publisher_id'];

// Dynamic admin panel URL
$admin_panel_url = "adminpanel.php?publisher_id=" . urlencode((string) $publisher_id);

/**
 * Handle vehicle addition
 */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['vehicle_ad_category']) && !isset($_POST['updateService'])) {
    // Get form values for vehicle addition
    $vehicle_ad_category = $_POST['vehicle_ad_category']; // Category name manually entered
    $name = validate($_POST['name']);
    $addcategory = 'vehicle';
    $brand = validate($_POST['brand']);
    $product_price = validate($_POST['product_price']);
    $distric=validate_string_string($_POST['distric']);

           $google_map_link = validate_string_url($_POST['google_map_link']);
    $vehicle_ad_nearest_town = validate($_POST['vehicle_ad_nearest_town']);
    $Address = validate($_POST['Address']);
    $manufactured_year = validate($_POST['manufactured_year']);
    $condition = validate($_POST['condition']);
    $engine_capacity = validate($_POST['engine_capasity']);
    $Mileages = validate($_POST['Mileages']);
    $transmission = validate($_POST['transmission']);
    $colour = validate($_POST['colour']);
    $status = isset($_POST['status']) && $_POST['status'] == 'on' ? '1' : '0';
    $other_detail = validate($_POST['other_detail']); 
    $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); // Fix escaped new lines
    $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
    $date_of_exp = $_POST['date_of_exp'];

    $pricing = [
        'one_week'   => 400.00,  // $10 for 1 week
        'two_week'   => 750.00,  // $18 for 2 weeks
        'one_month'  => 1000.00,  // $30 for 1 month
        'two_month'  => 2000.00,  // $50 for 2 months
    ];
    
    // Get selected duration from form
    $selected_duration = $_POST['date_of_exp']; // 'one_week', 'two_week', etc.
    
    // Calculate price
    if (isset($pricing[$selected_duration])) {
        $price = $pricing[$selected_duration];
    } else {
        die("Invalid duration selected.");
    }

    // Calculate expiration date
    $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
    $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));

    $imagePaths = [];
    $uploadDir = "../admin/assets/uploads/vehicle/add_images/";
    $maxFileSize = 1024 * 1024 * 1024; // 1GB
    $allowedTypes = ['png', 'jpeg', 'jpg', 'svg', 'gif', 'webp'];
    $errors = [];
    
    $watermarkPath = "../admin/assets/uploads/watermark/watermark.png"; // Path to the watermark image
    
    /**
     * Function to apply a watermark to an image.
     */
    function applyWatermark($imagePath, $watermarkPath)
    {
        // Get the actual MIME type of the image
        $imageInfo = getimagesize($imagePath);
        if ($imageInfo === false) {
            return false; // Not a valid image file
        }
    
        $mimeType = $imageInfo['mime'];
    
        // Load the uploaded image based on detected type
        switch ($mimeType) {
            case 'image/jpeg':
                $image = imagecreatefromjpeg($imagePath);
                break;
            case 'image/png':
                $image = imagecreatefrompng($imagePath);
                break;
            default:
                return false; // Unsupported image type
        }
    
        if (!$image) return false;
    
        // Load the watermark image
        $watermark = imagecreatefrompng($watermarkPath);
        if (!$watermark) return false;
    
        // Get dimensions
        $imgWidth = imagesx($image);
        $imgHeight = imagesy($image);
        $wmWidth = imagesx($watermark);
        $wmHeight = imagesy($watermark);
    
        // Position the watermark at the bottom-right corner
        $destX = $imgWidth - $wmWidth - 10;
        $destY = $imgHeight - $wmHeight - 10;
    
        // Merge watermark onto image
        imagecopy($image, $watermark, $destX, $destY, 0, 0, $wmWidth, $wmHeight);
    
        // Save the watermarked image based on the detected type
        switch ($mimeType) {
            case 'image/jpeg':
                imagejpeg($image, $imagePath, 90);
                break;
            case 'image/png':
                imagepng($image, $imagePath);
                break;
        }
    
        // Free memory
        imagedestroy($image);
        imagedestroy($watermark);
    
        return true;
    }
    $tempThumbDir = "../admin/assets/uploads/temp_uploads/vehicle/thumbnail/";
    $tempImagesDir = "../admin/assets/uploads/temp_uploads/vehicle/add_images/";
    
        $directories = [$tempThumbDir, $tempImagesDir];
        foreach ($directories as $dir) {
            if (!file_exists($dir)) {
                mkdir($dir, 0755, true);
            }
        }
    // Thumbnail upload
$thumbnailImage = null;
if (!empty($_FILES['thumbnailImage']['tmp_name'])) {
    if ($_FILES['thumbnailImage']['size'] > 2 * 1024 * 1024) { // 2MB in bytes
        throw new Exception('Thumbnail image must be less than 2MB.');
    }
    $thumbnailImage = secure_upload(
        $_FILES['thumbnailImage']['tmp_name'],
        $tempThumbDir,
        [
            'jpg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp'
        ]
    );
}

    // Additional images
$imagePaths = [];
$maxTotalSize = 12 * 1024 * 1024; // 12MB in bytes
$totalSize = 0;

if (!empty($_FILES['images']['tmp_name'][0])) {
    if (count($_FILES['images']['tmp_name']) > 10) {
        throw new Exception('You can upload a maximum of 10 images.');
    }
    foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        $fileSize = $_FILES['images']['size'][$key];
        $totalSize += $fileSize;
        if ($totalSize > $maxTotalSize) {
            throw new Exception('The total size of all images must not exceed 12MB.');
        }
        if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
            $imagePaths[] = secure_upload(
                $tmpName,
                $tempImagesDir,
                [
                    'jpg' => 'image/jpeg',
                    'png' => 'image/png',
                    'webp' => 'image/webp'
                ]
            );
        }
    }
}   
 
  
    $_SESSION['pending_vehicle'] = [
        'vehicle_ad_category' => $vehicle_ad_category,
        'name' => $name,
        'brand' => $brand,
        'price' => $price,
        'product_price' => $product_price,
        'vehicle_ad_nearest_town' => $vehicle_ad_nearest_town,
        'Address' => $Address,
        'distric' => $distric,
        'google_map_link' => $google_map_link,
        'manufactured_year' => $manufactured_year,
        'condition' => $condition,
        'engine_capacity' => $engine_capacity,
        'Mileages' => $Mileages,
        'transmission' => $transmission,
        'thumbnailImage' => $thumbnailImage,
        'images' => $imagePaths,
        'colour' => $colour,
        'status' => $status,
        'other_detail' => $other_detail,
        'publisher_id' => $publisher_id,
        'expirationDate' => $expirationDate,
        'addcategory' => $addcategory,
    ];
  
    error_log("Pending vehicle Data Before Redirect: " . print_r($_SESSION['pending_vehicle'], true));
    header("Location: payment.php?addcategory=" . urldecode($addcategory));
    // Count the number of ads published by this publisher
    $query = "SELECT COUNT(*) as total FROM vehicle WHERE publisher_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $publisher_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $adcount = $row['total'];
    
    // Decide whether to redirect to payment or success page
    if ($adcount >= 3) {
        header("Location: payment.php?addcategory=" . urlencode($addcategory));
        exit();
    } else {
        header("Location: vehicle_payment_success.php?status=success");
        exit();
    }

    exit();

   
}
/**
 * Handle vehicle update
 */


 if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['updateService'])) {
    // Validate Input for update
    $serviceId = validate($_POST['vehicle_ad_id']);
    $vehicle_ad_category = validate($_POST['vehicle_ad_category']);
    $name = validate($_POST['name']);
    $brand = validate($_POST['brand']);
    $product_price = validate($_POST['product_price']);
    $price = validate($_POST['price']);
    $distric=validate_string_string($_POST['distric']);

            $google_map_link = validate_string_url($_POST['google_map_link']);
    $vehicle_ad_nearest_town = validate($_POST['vehicle_ad_nearest_town']);
    $Address = validate($_POST['Address']);
    $manufactured_year = validate($_POST['manufactured_year']);
    $condition = validate($_POST['condition']);
    $engine_capacity = validate($_POST['engine_capasity']);
    $Mileages = validate($_POST['Mileages']);
    $transmission = validate($_POST['transmission']);
    $colour = validate($_POST['colour']);
    $status = isset($_POST['status']) ? '1' : '0';
    $other_detail = validate($_POST['other_detail']); 
    $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); // Fix escaped new lines
    $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");

    // Get existing thumbnail path from database
    $queryFetchThumbnail = "SELECT vehicle_ad_thumnail_image FROM vehicle WHERE vehicle_ad_id=?";
    $stmtFetchThumbnail = mysqli_prepare($conn, $queryFetchThumbnail);
    mysqli_stmt_bind_param($stmtFetchThumbnail, "i", $serviceId);
    mysqli_stmt_execute($stmtFetchThumbnail);
    mysqli_stmt_bind_result($stmtFetchThumbnail, $existingThumbnail);
    mysqli_stmt_fetch($stmtFetchThumbnail);
    mysqli_stmt_close($stmtFetchThumbnail);

    $finalthumbnailImage = $existingThumbnail ?? '';

    // Handle thumbnail image upload
    if (!empty($_FILES['thumbnailImage']['name'])) {
        $uploadedFile = $_FILES['thumbnailImage'];
        $imgFileType = strtolower(pathinfo($uploadedFile['name'], PATHINFO_EXTENSION));

        // Validate file type
        if (!in_array($imgFileType, ['jpg', 'jpeg', 'png'])) {
            redirect("$table.php", 'Error: Only JPG, JPEG, and PNG files are allowed.');
            exit;
        }

        // Set upload directory
        $uploadDir = "../admin/assets/uploads/vehicle/thumbnail_image/";
        
        // Delete previous thumbnail if it exists
        if (!empty($existingThumbnail)) {
            // Convert database path to server path
            $thumbnailPath = str_replace('assets/uploads/', '../admin/assets/uploads/', $existingThumbnail);
            if (file_exists($thumbnailPath)) {
                if (!unlink($thumbnailPath)) {
                    error_log("Failed to delete old thumbnail: $thumbnailPath");
                }
            }
        }

        // Generate unique filename
        $filename = 'thumbnail_' . time() . '.' . $imgFileType;
        $newFilePath = $uploadDir . $filename;

        // Move uploaded file
        if (move_uploaded_file($uploadedFile['tmp_name'], $newFilePath)) {
            $finalthumbnailImage = "../admin/assets/uploads/vehicle/thumbnail_image/" . $filename;
        } else {
            redirect("$table.php", 'Error: Failed to upload thumbnail image');
            exit;
        }
    }

    // Handle additional images
    $queryFetchImages = "SELECT vehicle_ad_images FROM vehicle WHERE vehicle_ad_id=?";
    $stmtFetchImages = mysqli_prepare($conn, $queryFetchImages);
    mysqli_stmt_bind_param($stmtFetchImages, "i", $serviceId);
    mysqli_stmt_execute($stmtFetchImages);
    mysqli_stmt_bind_result($stmtFetchImages, $dbVehicleImages);
    mysqli_stmt_fetch($stmtFetchImages);
    mysqli_stmt_close($stmtFetchImages);

    $vehicleImages = !empty($dbVehicleImages) ? explode(',', $dbVehicleImages) : [];
    
    // Process removed images
    $removedImages = isset($_POST['removedImages']) ? json_decode($_POST['removedImages'], true) : [];
    if (!is_array($removedImages)) {
        $removedImages = [];
    }

    // Delete physically removed images
    foreach ($removedImages as $removedImage) {
        $fullPath = "../admin/" . ltrim($removedImage, '/');
        if (file_exists($fullPath)) {
            if (!unlink($fullPath)) {
                error_log("Failed to delete image: $fullPath");
            }
        }
    }

    $updatedImages = array_diff($vehicleImages, $removedImages);

    // Handle new image uploads
    $uploadedImages = [];
    if (!empty($_FILES['fileImg']['name'][0])) {
        $uploadDir = "../admin/assets/uploads/vehicle/add_images/";
        
        foreach ($_FILES['fileImg']['tmp_name'] as $key => $tmp_name) {
            $file_name = $_FILES['fileImg']['name'][$key];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            if (in_array($file_ext, ['jpg', 'jpeg', 'png'])) {
                $filename = 'img_' . time() . '_' . $key . '.' . $file_ext;
                $filePath = $uploadDir . $filename;

                if (move_uploaded_file($tmp_name, $filePath)) {
                    $uploadedImages[] = "../admin/assets/uploads/vehicle/add_images/" . $filename;
                }
            }
        }
    }

    // Combine remaining and new images
    $finalImages = array_merge($updatedImages, $uploadedImages);
    $finalImagesString = implode(',', $finalImages);

    // Start database transaction
    mysqli_begin_transaction($conn);

    try {
        // Update vehicle table
        $query1 = "UPDATE vehicle SET 
            vehicle_ad_category=?, name=?, district=?, google_map=?, vehicle_ad_brand=?, price=?, vehicle_ad_nearest_town=?, vehicle_ad_address=?,
            vehicle_ad_manufactured_year=?, vehicle_ad_condition=?, vehicle_ad_engine_capasity=?, 
            vehicle_ad_Mileages=?, vehicle_ad_transmission=?, vehicle_ad_color=?, 
            status=?, vehicle_ad_other_detail=?, vehicle_ad_thumnail_image=?, vehicle_ad_images=? 
            WHERE vehicle_ad_id=?";
        
        $stmt1 = mysqli_prepare($conn, $query1);
        if (!$stmt1) {
            throw new Exception("Error preparing statement for vehicle: " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param(
            $stmt1,
            'ssssssssssssssssssi',
            $vehicle_ad_category, $name, $distric, $google_map_link, $brand, $product_price, $vehicle_ad_nearest_town, $Address, $manufactured_year, 
            $condition, $engine_capacity, $Mileages, $transmission, 
            $colour, $status, $other_detail, $finalthumbnailImage, $finalImagesString, $serviceId
        );

        mysqli_stmt_execute($stmt1);

        // Update allads table
        $query2 = "UPDATE allads SET name=?, price=?, status=? WHERE each_category_id=? AND category='vehicle'";
        $stmt2 = mysqli_prepare($conn, $query2);
        if (!$stmt2) {
            throw new Exception("Error preparing statement for allads: " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param($stmt2, 'ssii', $name, $product_price, $status, $serviceId);
        mysqli_stmt_execute($stmt2);

        // Commit transaction
        mysqli_commit($conn);
        redirect($admin_panel_url, 'Service updated successfully.');
        exit;

    } catch (Exception $e) {
        // Rollback on error
        mysqli_rollback($conn);
        error_log("Update error: " . $e->getMessage());
        redirect($admin_panel_url, 'Error updating service: ' . $e->getMessage());
        exit;
    }
    exit();

}



//pet add

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['pet_ad_category']) && !isset($_POST['petupdateService'])) {

    $pet_ad_category = $_POST['pet_ad_category'];
    $name = validate($_POST['name']);
    $addcategory = 'pet';
    $product_price = validate($_POST['product_price']);
    $animal_age = validate($_POST['animal_age']);
    $distric=validate_string_string($_POST['distric']);

            $google_map_link = validate_string_url($_POST['google_map_link']);
    $pet_ad_nearest_town = validate($_POST['pet_ad_nearest_town']);
    $Address = validate($_POST['Address']);
    $other_detail = validate($_POST['other_detail']); 
    $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); // Fix escaped new lines
    $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");    $status = isset($_POST['status']) ? '1' : '0';
    $selected_duration = $_POST['date_of_exp'];

    // Pricing logic
    $pricing = [
        'one_week' => 500.00,
        'two_week' => 750.00,
        'one_month' => 1000.00,
        'two_month' => 2000.00,
    ];
    if (!isset($pricing[$selected_duration])) die("Invalid duration selected.");
    $price = $pricing[$selected_duration];

    // Expiration date
    $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
    $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));

    // Temporary folders
    $tempThumbDir = "../admin/assets/uploads/temp_uploads/pet/thumbnail/";
    $tempImagesDir = "../admin/assets/uploads/temp_uploads/pet/add_images/";
    
        $directories = [$tempThumbDir, $tempImagesDir];
        foreach ($directories as $dir) {
            if (!file_exists($dir)) {
                mkdir($dir, 0755, true);
            }
        }
    // Thumbnail upload
$thumbnailImage = null;
if (!empty($_FILES['thumbnailImage']['tmp_name'])) {
    if ($_FILES['thumbnailImage']['size'] > 2 * 1024 * 1024) { // 2MB in bytes
        throw new Exception('Thumbnail image must be less than 2MB.');
    }
    $thumbnailImage = secure_upload(
        $_FILES['thumbnailImage']['tmp_name'],
        $tempThumbDir,
        [
            'jpg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp'
        ]
    );
}

    // Additional images
$imagePaths = [];
$maxTotalSize = 12 * 1024 * 1024; // 12MB in bytes
$totalSize = 0;

if (!empty($_FILES['images']['tmp_name'][0])) {
    if (count($_FILES['images']['tmp_name']) > 10) {
        throw new Exception('You can upload a maximum of 10 images.');
    }
    foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        $fileSize = $_FILES['images']['size'][$key];
        $totalSize += $fileSize;
        if ($totalSize > $maxTotalSize) {
            throw new Exception('The total size of all images must not exceed 12MB.');
        }
        if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
            $imagePaths[] = secure_upload(
                $tmpName,
                $tempImagesDir,
                [
                    'jpg' => 'image/jpeg',
                    'png' => 'image/png',
                    'webp' => 'image/webp'
                ]
            );
        }
    }
}

    $_SESSION['pending_pet'] = [
        'pet_ad_category' => $pet_ad_category,
        'name' => $name,
        'product_price' => $product_price,
        'animal_age' => $animal_age,
        'pet_ad_nearest_town' => $pet_ad_nearest_town,
        'Address' => $Address,
        'distric' => $distric,
        'google_map_link' => $google_map_link,
        'other_detail' => $other_detail,
        'status' => $status,
        'price' => $price,
        'expirationDate' => $expirationDate,
        'publisher_id' => $publisher_id,
        'thumbnailImage' => $thumbnailImage,
        'images' => $imagePaths,
        'addcategory' => $addcategory,

    ];

    error_log("Pending pet Data Before Redirect: " . print_r($_SESSION['pending_pet'], true));
    header("Location: payment.php?addcategory=" . urldecode($addcategory));
    // Count the number of ads published by this publisher
    $query = "SELECT COUNT(*) as total FROM pet WHERE publisher_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $publisher_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $adcount = $row['total'];
    
    // Decide whether to redirect to payment or success page
    if ($adcount >= 3) {
        header("Location: payment.php?addcategory=" . urlencode($addcategory));
        exit();
    } else {
        header("Location: pet_payment_success.php?status=success");
        exit();
    }
    exit();

}

/**
 * Handle pet update
 */


 if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['petupdateService'])) {
    // Validate Input for update
    $serviceId = validate($_POST['pet_ad_id']);
    $pet_ad_category = validate($_POST['pet_ad_category']);
    $name = validate($_POST['name']);
    $product_price = validate($_POST['product_price']);
    $animal_age = validate($_POST['animal_age']);
    $distric=validate_string_string($_POST['distric']);

            $google_map_link = validate_string_url($_POST['google_map_link']);
    $pet_ad_nearest_town = validate($_POST['pet_ad_nearest_town']);
    $Address = validate($_POST['Address']);
    $status = isset($_POST['status']) ? '1' : '0';
    $other_detail = validate($_POST['other_detail']); 
    $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); // Fix escaped new lines
    $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");

    // Get existing thumbnail path from database
    $queryFetchThumbnail = "SELECT pet_ad_thumnail_image FROM pet WHERE pet_ad_id=?";
    $stmtFetchThumbnail = mysqli_prepare($conn, $queryFetchThumbnail);
    mysqli_stmt_bind_param($stmtFetchThumbnail, "i", $serviceId);
    mysqli_stmt_execute($stmtFetchThumbnail);
    mysqli_stmt_bind_result($stmtFetchThumbnail, $existingThumbnail);
    mysqli_stmt_fetch($stmtFetchThumbnail);
    mysqli_stmt_close($stmtFetchThumbnail);

    $finalthumbnailImage = $existingThumbnail ?? '';

    // Handle thumbnail image upload
    if (!empty($_FILES['thumbnailImage']['name'])) {
        $uploadedFile = $_FILES['thumbnailImage'];
        $imgFileType = strtolower(pathinfo($uploadedFile['name'], PATHINFO_EXTENSION));

        // Validate file type
        if (!in_array($imgFileType, ['jpg', 'jpeg', 'png'])) {
            redirect("$table.php", 'Error: Only JPG, JPEG, and PNG files are allowed.');
            exit;
        }

        // Set upload directory
        $uploadDir = "../admin/assets/uploads/pet/thumbnail_image/";
        
        // Delete previous thumbnail if it exists
        if (!empty($existingThumbnail)) {
            // Convert database path to server path
            $thumbnailPath = str_replace('assets/uploads/', '../admin/assets/uploads/', $existingThumbnail);
            if (file_exists($thumbnailPath)) {
                if (!unlink($thumbnailPath)) {
                    error_log("Failed to delete old thumbnail: $thumbnailPath");
                }
            }
        }

        // Generate unique filename
        $filename = 'thumbnail_' . time() . '.' . $imgFileType;
        $newFilePath = $uploadDir . $filename;

        // Move uploaded file
        if (move_uploaded_file($uploadedFile['tmp_name'], $newFilePath)) {
            $finalthumbnailImage = "../admin/assets/uploads/pet/thumbnail_image/" . $filename;
        } else {
            redirect("$table.php", 'Error: Failed to upload thumbnail image');
            exit;
        }
    }

    // Handle additional images
    $queryFetchImages = "SELECT pet_ad_image FROM pet WHERE pet_ad_id=?";
    $stmtFetchImages = mysqli_prepare($conn, $queryFetchImages);
    mysqli_stmt_bind_param($stmtFetchImages, "i", $serviceId);
    mysqli_stmt_execute($stmtFetchImages);
    mysqli_stmt_bind_result($stmtFetchImages, $dbpetImages);
    mysqli_stmt_fetch($stmtFetchImages);
    mysqli_stmt_close($stmtFetchImages);

    $petImages = !empty($dbpetImages) ? explode(',', $dbpetImages) : [];
    
    // Process removed images
    $removedImages = isset($_POST['removedImages']) ? json_decode($_POST['removedImages'], true) : [];
    if (!is_array($removedImages)) {
        $removedImages = [];
    }

    // Delete physically removed images
    foreach ($removedImages as $removedImage) {
        $fullPath = "../admin/" . ltrim($removedImage, '/');
        if (file_exists($fullPath)) {
            if (!unlink($fullPath)) {
                error_log("Failed to delete image: $fullPath");
            }
        }
    }

    $updatedImages = array_diff($petImages, $removedImages);

    // Handle new image uploads
    $uploadedImages = [];
    if (!empty($_FILES['fileImg']['name'][0])) {
        $uploadDir = "../admin/assets/uploads/pet/add_images/";
        
        foreach ($_FILES['fileImg']['tmp_name'] as $key => $tmp_name) {
            $file_name = $_FILES['fileImg']['name'][$key];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            if (in_array($file_ext, ['jpg', 'jpeg', 'png'])) {
                $filename = 'img_' . time() . '_' . $key . '.' . $file_ext;
                $filePath = $uploadDir . $filename;

                if (move_uploaded_file($tmp_name, $filePath)) {
                    $uploadedImages[] = "../admin/assets/uploads/pet/add_images/" . $filename;
                }
            }
        }
    }

    // Combine remaining and new images
    $finalImages = array_merge($updatedImages, $uploadedImages);
    $finalImagesString = implode(',', $finalImages);

    // Start database transaction
    mysqli_begin_transaction($conn);

    try {
        // Update pet table
        $query1 = "UPDATE pet SET 
            pet_ad_category=?, name=?, district=?, google_map=?, pet_age=?, price=?, pet_ad_nearest_town=?, pet_ad_address=?,
            status=?, pet_ad_other_detail=?, pet_ad_thumnail_image=?, pet_ad_image=? 
            WHERE pet_ad_id=?";
        
        $stmt1 = mysqli_prepare($conn, $query1);
        if (!$stmt1) {
            throw new Exception("Error preparing statement for pet: " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param(
            $stmt1,
            'ssssssssssssi',
            $pet_ad_category, $name, $distric, $google_map_link, $animal_age, $product_price, $pet_ad_nearest_town, $Address, 
           $status, $other_detail, $finalthumbnailImage, $finalImagesString, $serviceId
        );

        mysqli_stmt_execute($stmt1);

        // Update allads table
        $query2 = "UPDATE allads SET name=?, price=?, status=?, brand=? WHERE each_category_id=? AND category='pet'";
        $stmt2 = mysqli_prepare($conn, $query2);
        if (!$stmt2) {
            throw new Exception("Error preparing statement for allads: " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param($stmt2, 'ssisi', $pet_ad_category, $product_price, $status, $pet_ad_category, $serviceId);
        mysqli_stmt_execute($stmt2);

        // Commit transaction
        mysqli_commit($conn);
        redirect($admin_panel_url, 'Service updated successfully.');
        exit;

    } catch (Exception $e) {
        // Rollback on error
        mysqli_rollback($conn);
        error_log("Update error: " . $e->getMessage());
        redirect($admin_panel_url, 'Error updating service: ' . $e->getMessage());
        exit;
    }
   exit;
}

//handle property add

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['property_ad_category']) && !isset($_POST['propertyupdateService'])) {

$property_ad_category = $_POST['property_ad_category'];
$product_price = validate($_POST['product_price']);
$name = validate($_POST['name']);
$addcategory = 'property';
$property_ad_Land_size = validate($_POST['property_ad_Land_size']);
$property_ad_Property_Size = validate($_POST['property_ad_Property_Size']);
$distric=validate_string_string($_POST['distric']);

        $google_map_link = validate_string_url($_POST['google_map_link']);
$property_ad_nearest_town = validate($_POST['property_ad_nearest_town']);
$Address = validate($_POST['Address']);
$other_detail = validate($_POST['other_detail']); 
$other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); // Fix escaped new lines
$other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");$status = isset($_POST['status']) ? '1' : '0';
$selected_duration = $_POST['date_of_exp'];

// Pricing logic
$pricing = [
    'one_week' => 500.00,
    'two_week' => 750.00,
    'one_month' => 1000.00,
    'two_month' => 2000.00,
];
        if (!isset($pricing[$selected_duration])) {
            throw new InvalidArgumentException("Invalid duration selected");
        }
        
        $price = $pricing[$selected_duration];
        $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
        $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));

// Temporary folders
$tempThumbDir = "../admin/assets/uploads/temp_uploads/property/thumbnail/";
$tempImagesDir = "../admin/assets/uploads/temp_uploads/property/add_images/";

        $directories = [$tempThumbDir, $tempImagesDir];
        foreach ($directories as $dir) {
            if (!file_exists($dir)) {
                mkdir($dir, 0755, true);
            }
        }

// Thumbnail upload
$thumbnailImage = null;
if (!empty($_FILES['thumbnailImage']['tmp_name'])) {
    if ($_FILES['thumbnailImage']['size'] > 2 * 1024 * 1024) { // 2MB in bytes
        throw new Exception('Thumbnail image must be less than 2MB.');
    }
    $thumbnailImage = secure_upload(
        $_FILES['thumbnailImage']['tmp_name'],
        $tempThumbDir,
        [
            'jpg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp'
        ]
    );
}
// Additional images

$imagePaths = [];
$maxTotalSize = 12 * 1024 * 1024; // 12MB in bytes
$totalSize = 0;

if (!empty($_FILES['images']['tmp_name'][0])) {
    if (count($_FILES['images']['tmp_name']) > 10) {
        throw new Exception('You can upload a maximum of 10 images.');
    }
    foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        $fileSize = $_FILES['images']['size'][$key];
        $totalSize += $fileSize;
        if ($totalSize > $maxTotalSize) {
            throw new Exception('The total size of all images must not exceed 12MB.');
        }
        if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
            $imagePaths[] = secure_upload(
                $tmpName,
                $tempImagesDir,
                [
                    'jpg' => 'image/jpeg',
                    'png' => 'image/png',
                    'webp' => 'image/webp'
                ]
            );
        }
    }
}
$_SESSION['pending_property'] = [
    'property_ad_category' => $property_ad_category,
    'property_ad_Land_size' => $property_ad_Land_size,
    'property_ad_Property_Size' => $property_ad_Property_Size,
    'distric' => $distric,
    'name' => $name,
    'google_map_link' => $google_map_link,
    'property_ad_nearest_town' => $property_ad_nearest_town,
    'Address' => $Address,
    'other_detail' => $other_detail,
    'status' => $status,
    'product_price' => $product_price,
    'price' => $price,
    'expirationDate' => $expirationDate,
    'publisher_id' => $publisher_id,
    'thumbnailImage' => $thumbnailImage,
    'images' => $imagePaths,
    'addcategory' => $addcategory,
    ];
    
    error_log("Pending property Data Before Redirect: " . print_r($_SESSION['pending_property'], true));
    header("Location: payment.php?addcategory=" . urldecode($addcategory));
    // Count the number of ads published by this publisher
    $query = "SELECT COUNT(*) as total FROM property WHERE publisher_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $publisher_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $adcount = $row['total'];
    
    // Decide whether to redirect to payment or success page
    if ($adcount >= 3) {
        header("Location: payment.php?addcategory=" . urlencode($addcategory));
        exit();
    } else {
        header("Location: property_payment_success.php?status=success");
        exit();
    }
exit();

}

/**
* Handle property update
*/


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['propertyupdateService'])) {
// Validate Input for update
$serviceId = validate($_POST['property_ad_id']);
$property_ad_category = validate($_POST['property_ad_category']);
$name = validate($_POST['name']);
$property_ad_Land_size = validate($_POST['property_ad_Land_Size']);
$distric=validate_string_string($_POST['distric']);

        $google_map_link = validate_string_url($_POST['google_map_link']);
$property_ad_Property_Size = validate($_POST['property_ad_Property_Size']);
$price = validate($_POST['price']);
$property_ad_nearest_town = validate($_POST['property_ad_nearest_town']);
$Address = validate($_POST['Address']);
$status = isset($_POST['status']) ? '1' : '0';
$other_detail = validate($_POST['other_detail']); 
$other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); // Fix escaped new lines
$other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");

// Get existing thumbnail path from database
$queryFetchThumbnail = "SELECT property_ad_thumnail_image FROM property WHERE property_ad_id=?";
$stmtFetchThumbnail = mysqli_prepare($conn, $queryFetchThumbnail);
mysqli_stmt_bind_param($stmtFetchThumbnail, "i", $serviceId);
mysqli_stmt_execute($stmtFetchThumbnail);
mysqli_stmt_bind_result($stmtFetchThumbnail, $existingThumbnail);
mysqli_stmt_fetch($stmtFetchThumbnail);
mysqli_stmt_close($stmtFetchThumbnail);

$finalthumbnailImage = $existingThumbnail ?? '';

// Handle thumbnail image upload
if (!empty($_FILES['thumbnailImage']['name'])) {
    $uploadedFile = $_FILES['thumbnailImage'];
    $imgFileType = strtolower(pathinfo($uploadedFile['name'], PATHINFO_EXTENSION));

    // Validate file type
    if (!in_array($imgFileType, ['jpg', 'jpeg', 'png'])) {
        redirect("$table.php", 'Error: Only JPG, JPEG, and PNG files are allowed.');
        exit;
    }

    // Set upload directory
    $uploadDir = "../admin/assets/uploads/property/thumbnail_image/";
    
    // Delete previous thumbnail if it exists
    if (!empty($existingThumbnail)) {
        // Convert database path to server path
        $thumbnailPath = str_replace('assets/uploads/', '../admin/assets/uploads/', $existingThumbnail);
        if (file_exists($thumbnailPath)) {
            if (!unlink($thumbnailPath)) {
                error_log("Failed to delete old thumbnail: $thumbnailPath");
            }
        }
    }

    // Generate unique filename
    $filename = 'thumbnail_' . time() . '.' . $imgFileType;
    $newFilePath = $uploadDir . $filename;

    // Move uploaded file
    if (move_uploaded_file($uploadedFile['tmp_name'], $newFilePath)) {
        $finalthumbnailImage = "../admin/assets/uploads/property/thumbnail_image/" . $filename;
    } else {
        redirect("$table.php", 'Error: Failed to upload thumbnail image');
        exit;
    }
}

// Handle additional images
$queryFetchImages = "SELECT property_ad_images FROM property WHERE property_ad_id=?";
$stmtFetchImages = mysqli_prepare($conn, $queryFetchImages);
mysqli_stmt_bind_param($stmtFetchImages, "i", $serviceId);
mysqli_stmt_execute($stmtFetchImages);
mysqli_stmt_bind_result($stmtFetchImages, $dbpropertyImages);
mysqli_stmt_fetch($stmtFetchImages);
mysqli_stmt_close($stmtFetchImages);

$propertyImages = !empty($dbpropertyImages) ? explode(',', $dbpropertyImages) : [];

// Process removed images
$removedImages = isset($_POST['removedImages']) ? json_decode($_POST['removedImages'], true) : [];
if (!is_array($removedImages)) {
    $removedImages = [];
}

// Delete physically removed images
foreach ($removedImages as $removedImage) {
    $fullPath = "../admin/" . ltrim($removedImage, '/');
    if (file_exists($fullPath)) {
        if (!unlink($fullPath)) {
            error_log("Failed to delete image: $fullPath");
        }
    }
}

$updatedImages = array_diff($propertyImages, $removedImages);

// Handle new image uploads
$uploadedImages = [];
if (!empty($_FILES['fileImg']['name'][0])) {
    $uploadDir = "../admin/assets/uploads/property/add_images/";
    
    foreach ($_FILES['fileImg']['tmp_name'] as $key => $tmp_name) {
        $file_name = $_FILES['fileImg']['name'][$key];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        if (in_array($file_ext, ['jpg', 'jpeg', 'png'])) {
            $filename = 'img_' . time() . '_' . $key . '.' . $file_ext;
            $filePath = $uploadDir . $filename;

            if (move_uploaded_file($tmp_name, $filePath)) {
                $uploadedImages[] = "../admin/assets/uploads/property/add_images/" . $filename;
            }
        }
    }
}

// Combine remaining and new images
$finalImages = array_merge($updatedImages, $uploadedImages);
$finalImagesString = implode(',', $finalImages);

// Start database transaction
mysqli_begin_transaction($conn);

try {
    // Update property table
    $query1 = "UPDATE property SET 
        property_ad_category=?, name=?, district=?, google_map=?, property_ad_Land_size=?, property_ad_Property_Size=?, price=?, property_ad_nearest_town=?, property_ad_address=?,
        status=?, property_ad_other_detail=?, property_ad_thumnail_image=?, property_ad_images=? 
        WHERE property_ad_id=?";
    
    $stmt1 = mysqli_prepare($conn, $query1);
    if (!$stmt1) {
        throw new Exception("Error preparing statement for property: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $stmt1,
        'sssssssssssssi',
        $property_ad_category, $name, $distric, $google_map_link, $property_ad_Land_size, $property_ad_Property_Size, $price, $property_ad_nearest_town, $Address, 
       $status, $other_detail, $finalthumbnailImage, $finalImagesString, $serviceId
    );

    mysqli_stmt_execute($stmt1);

    // Update allads table
    $query2 = "UPDATE allads SET name=?, price=?, status=? WHERE each_category_id=? AND category='property'";
    $stmt2 = mysqli_prepare($conn, $query2);
    if (!$stmt2) {
        throw new Exception("Error preparing statement for allads: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt2, 'ssii', $property_ad_category, $price, $status, $serviceId);
    mysqli_stmt_execute($stmt2);

    // Commit transaction
    mysqli_commit($conn);
    redirect($admin_panel_url, 'Service updated successfully.');
    exit;

} catch (Exception $e) {
    // Rollback on error
    mysqli_rollback($conn);
    error_log("Update error: " . $e->getMessage());
    redirect($admin_panel_url, 'Error updating service: ' . $e->getMessage());
    exit;
}
exit;
}

//service handle

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['service_ad_category']) && !isset($_POST['serviceupdateService'])) {

    $service_ad_category = $_POST['service_ad_category'];
    $name = validate($_POST['name']);
    $product_price = validate($_POST['product_price']); 
    $product_price = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $product_price); // Fix escaped new lines
    $product_price = mb_convert_encoding($product_price, "UTF-8", "auto");    
    $Contact_number = validate($_POST['Contact_number']);
    $addcategory = 'service';
    $distric=validate_string_string($_POST['distric']);

            $google_map_link = validate_string_url($_POST['google_map_link']);
    $service_ad_nearest_town = validate($_POST['service_ad_nearest_town']);
    $Address = validate($_POST['Address']);
    $other_detail = validate($_POST['other_detail']); 
    $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); // Fix escaped new lines
    $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");    
    $status = isset($_POST['status']) ? '1' : '0';
    $selected_duration = $_POST['date_of_exp'];
    
    // Pricing logic
    $pricing = [
        'one_week' => 500.00,
        'two_week' => 750.00,
        'one_month' => 1000.00,
        'two_month' => 2000.00,
    ];
    if (!isset($pricing[$selected_duration])) die("Invalid duration selected.");
    $price = $pricing[$selected_duration];
    
    // Expiration date
    $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
    $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));
    
    // Temporary folders
    $tempThumbDir = "../admin/assets/uploads/temp_uploads/service/thumbnail/";
    $tempImagesDir = "../admin/assets/uploads/temp_uploads/service/add_images/";
    
        $directories = [$tempThumbDir, $tempImagesDir];
        foreach ($directories as $dir) {
            if (!file_exists($dir)) {
                mkdir($dir, 0755, true);
            }
        }    
    // Thumbnail upload
$thumbnailImage = null;
if (!empty($_FILES['thumbnailImage']['tmp_name'])) {
    if ($_FILES['thumbnailImage']['size'] > 2 * 1024 * 1024) { // 2MB in bytes
        throw new Exception('Thumbnail image must be less than 2MB.');
    }
    $thumbnailImage = secure_upload(
        $_FILES['thumbnailImage']['tmp_name'],
        $tempThumbDir,
        [
            'jpg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp'
        ]
    );
}
    
    // Additional images
$imagePaths = [];
$maxTotalSize = 12 * 1024 * 1024; // 12MB in bytes
$totalSize = 0;

if (!empty($_FILES['images']['tmp_name'][0])) {
    if (count($_FILES['images']['tmp_name']) > 10) {
        throw new Exception('You can upload a maximum of 10 images.');
    }
    foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        $fileSize = $_FILES['images']['size'][$key];
        $totalSize += $fileSize;
        if ($totalSize > $maxTotalSize) {
            throw new Exception('The total size of all images must not exceed 12MB.');
        }
        if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
            $imagePaths[] = secure_upload(
                $tmpName,
                $tempImagesDir,
                [
                    'jpg' => 'image/jpeg',
                    'png' => 'image/png',
                    'webp' => 'image/webp'
                ]
            );
        }
    }
}
    
    $_SESSION['pending_service'] = [
        'service_ad_category' => $service_ad_category,
        'name' => $name,
        'product_price' => $product_price,
        'Contact_number' => $Contact_number,
        'service_ad_nearest_town' => $service_ad_nearest_town,
        'Address' => $Address,
        'distric' => $distric,
        'google_map_link' => $google_map_link,
        'other_detail' => $other_detail,
        'status' => $status,
        'price' => $price,
        'expirationDate' => $expirationDate,
        'publisher_id' => $publisher_id,
        'thumbnailImage' => $thumbnailImage,
        'images' => $imagePaths,
        'addcategory' => $addcategory,
    ];
    
    error_log("Pending service Data Before Redirect: " . print_r($_SESSION['pending_service'], true));
    header("Location: payment.php?addcategory=" . urldecode($addcategory));
    // Count the number of ads published by this publisher
    $query = "SELECT COUNT(*) as total FROM service WHERE publisher_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $publisher_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $adcount = $row['total'];
    
    // Decide whether to redirect to payment or success page
    if ($adcount >= 3) {
        header("Location: payment.php?addcategory=" . urlencode($addcategory));
        exit();
    } else {
        header("Location: service_payment_success.php?status=success");
        exit();
    }
    exit();
    
    }
    
    /**
    * Handle service update
    */
    
    
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['serviceupdateService'])) {
    // Validate Input for update
    $serviceId = validate($_POST['service_ad_id']);
    $service_ad_category = $_POST['service_ad_category'];
    $name = validate($_POST['name']);
    $price = validate($_POST['price']); 
    $price = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $price); // Fix escaped new lines
    $price = mb_convert_encoding($price, "UTF-8", "auto");    
    $Contact_numbers = validate($_POST['Contact_numbers']);
    $addcategory = 'service';
    $distric=validate_string_string($_POST['distric']);

           $google_map_link = validate_string_url($_POST['google_map_link']);
   $service_ad_nearest_town = validate($_POST['service_ad_nearest_town']);
    $Address = validate($_POST['Address']);
    $other_detail = validate($_POST['other_detail']); 
    $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); // Fix escaped new lines
    $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");   
   $status = isset($_POST['status']) ? '1' : '0';

    // Get existing thumbnail path from database
    $queryFetchThumbnail = "SELECT service_ad_thumnail_image FROM service WHERE service_ad_id=?";
    $stmtFetchThumbnail = mysqli_prepare($conn, $queryFetchThumbnail);
    mysqli_stmt_bind_param($stmtFetchThumbnail, "i", $serviceId);
    mysqli_stmt_execute($stmtFetchThumbnail);
    mysqli_stmt_bind_result($stmtFetchThumbnail, $existingThumbnail);
    mysqli_stmt_fetch($stmtFetchThumbnail);
    mysqli_stmt_close($stmtFetchThumbnail);
    
    $finalthumbnailImage = $existingThumbnail ?? '';
    
    // Handle thumbnail image upload
    if (!empty($_FILES['thumbnailImage']['name'])) {
        $uploadedFile = $_FILES['thumbnailImage'];
        $imgFileType = strtolower(pathinfo($uploadedFile['name'], PATHINFO_EXTENSION));
    
        // Validate file type
        if (!in_array($imgFileType, ['jpg', 'jpeg', 'png'])) {
            redirect("$table.php", 'Error: Only JPG, JPEG, and PNG files are allowed.');
            exit;
        }
    
        // Set upload directory
        $uploadDir = "../admin/assets/uploads/service/thumbnail_image/";
        
        // Delete previous thumbnail if it exists
        if (!empty($existingThumbnail)) {
            // Convert database path to server path
            $thumbnailPath = str_replace('assets/uploads/', '../admin/assets/uploads/', $existingThumbnail);
            if (file_exists($thumbnailPath)) {
                if (!unlink($thumbnailPath)) {
                    error_log("Failed to delete old thumbnail: $thumbnailPath");
                }
            }
        }
    
        // Generate unique filename
        $filename = 'thumbnail_' . time() . '.' . $imgFileType;
        $newFilePath = $uploadDir . $filename;
    
        // Move uploaded file
        if (move_uploaded_file($uploadedFile['tmp_name'], $newFilePath)) {
            $finalthumbnailImage = "../admin/assets/uploads/service/thumbnail_image/" . $filename;
        } else {
            redirect("$table.php", 'Error: Failed to upload thumbnail image');
            exit;
        }
    }
    
    // Handle additional images
    $queryFetchImages = "SELECT service_ad_images FROM service WHERE service_ad_id=?";
    $stmtFetchImages = mysqli_prepare($conn, $queryFetchImages);
    mysqli_stmt_bind_param($stmtFetchImages, "i", $serviceId);
    mysqli_stmt_execute($stmtFetchImages);
    mysqli_stmt_bind_result($stmtFetchImages, $dbserviceImages);
    mysqli_stmt_fetch($stmtFetchImages);
    mysqli_stmt_close($stmtFetchImages);
    
    $serviceImages = !empty($dbserviceImages) ? explode(',', $dbserviceImages) : [];
    
    // Process removed images
    $removedImages = isset($_POST['removedImages']) ? json_decode($_POST['removedImages'], true) : [];
    if (!is_array($removedImages)) {
        $removedImages = [];
    }
    
    // Delete physically removed images
    foreach ($removedImages as $removedImage) {
        $fullPath = "../admin/" . ltrim($removedImage, '/');
        if (file_exists($fullPath)) {
            if (!unlink($fullPath)) {
                error_log("Failed to delete image: $fullPath");
            }
        }
    }
    
    $updatedImages = array_diff($serviceImages, $removedImages);
    
    // Handle new image uploads
    $uploadedImages = [];
    if (!empty($_FILES['fileImg']['name'][0])) {
        $uploadDir = "../admin/assets/uploads/service/add_images/";
        
        foreach ($_FILES['fileImg']['tmp_name'] as $key => $tmp_name) {
            $file_name = $_FILES['fileImg']['name'][$key];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            if (in_array($file_ext, ['jpg', 'jpeg', 'png'])) {
                $filename = 'img_' . time() . '_' . $key . '.' . $file_ext;
                $filePath = $uploadDir . $filename;
    
                if (move_uploaded_file($tmp_name, $filePath)) {
                    $uploadedImages[] = "../admin/assets/uploads/service/add_images/" . $filename;
                }
            }
        }
    }
    
    // Combine remaining and new images
    $finalImages = array_merge($updatedImages, $uploadedImages);
    $finalImagesString = implode(',', $finalImages);
    
    // Start database transaction
    mysqli_begin_transaction($conn);
    
    try {
        // Update service table
        $query1 = "UPDATE service SET 
            service_ad_category=?, name=?, district=?, google_map=?, price=?, service_ad_Contact_number=?, service_ad_nearest_town=?, service_ad_address=?,
            status=?, service_ad_other_detail=?, service_ad_thumnail_image=?, service_ad_images=? 
            WHERE service_ad_id=?";
        
        $stmt1 = mysqli_prepare($conn, $query1);
        if (!$stmt1) {
            throw new Exception("Error preparing statement for service: " . mysqli_error($conn));
        }
    
        mysqli_stmt_bind_param(
            $stmt1,
            'ssssssssssssi',
            $service_ad_category, $name, $distric, $google_map_link, $price, $Contact_numbers, $service_ad_nearest_town, $Address, 
           $status, $other_detail, $finalthumbnailImage, $finalImagesString, $serviceId
        );
    
        mysqli_stmt_execute($stmt1);
    
        // Update allads table
        $query2 = "UPDATE allads SET name=?, price='prices in list', status=? WHERE each_category_id=? AND category='service'";
        $stmt2 = mysqli_prepare($conn, $query2);
        if (!$stmt2) {
            throw new Exception("Error preparing statement for allads: " . mysqli_error($conn));
        }
    
        mysqli_stmt_bind_param($stmt2, 'sii', $service_ad_category, $status, $serviceId);
        mysqli_stmt_execute($stmt2);
    
        // Commit transaction
        mysqli_commit($conn);
        redirect($admin_panel_url, 'Service updated successfully.');
        exit;
    
    } catch (Exception $e) {
        // Rollback on error
        mysqli_rollback($conn);
        error_log("Update error: " . $e->getMessage());
        redirect($admin_panel_url, 'Error updating service: ' . $e->getMessage());
        exit;
    }
    exit;
    }
    
    
    //Handle accessories

    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['accessory_ad_category']) && !isset($_POST['accessoryupdateaccessory'])) {

        $accessory_ad_category = $_POST['accessory_ad_category'];
        $name = validate($_POST['name']);
        $product_price = validate($_POST['product_price']);
        $accessory_ad_brand = validate($_POST['accessory_ad_brand']);
        $addcategory = 'accessory';
        $distric=validate_string_string($_POST['distric']);

               $google_map_link = validate_string_url($_POST['google_map_link']);
       $accessory_ad_nearest_town = validate($_POST['accessory_ad_nearest_town']);
        $Address = validate($_POST['Address']);
        $other_detail = validate($_POST['other_detail']); 
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); // Fix escaped new lines
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");    $status = isset($_POST['status']) ? '1' : '0';
        $selected_duration = $_POST['date_of_exp'];
        
        // Pricing logic
        $pricing = [
            'one_week' => 500.00,
            'two_week' => 750.00,
            'one_month' => 1000.00,
            'two_month' => 2000.00,
        ];
        if (!isset($pricing[$selected_duration])) {
            throw new InvalidArgumentException("Invalid duration selected");
        }
        
        $price = $pricing[$selected_duration];
        $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
        $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));
   
        // Temporary folders
        $tempThumbDir = "../admin/assets/uploads/temp_uploads/accessory/thumbnail/";
        $tempImagesDir = "../admin/assets/uploads/temp_uploads/accessory/add_images/";
        
        $directories = [$tempThumbDir, $tempImagesDir];
        foreach ($directories as $dir) {
            if (!file_exists($dir)) {
                mkdir($dir, 0755, true);
            }
        }
        
        // Thumbnail upload
$thumbnailImage = null;
if (!empty($_FILES['thumbnailImage']['tmp_name'])) {
    if ($_FILES['thumbnailImage']['size'] > 2 * 1024 * 1024) { // 2MB in bytes
        throw new Exception('Thumbnail image must be less than 2MB.');
    }
    $thumbnailImage = secure_upload(
        $_FILES['thumbnailImage']['tmp_name'],
        $tempThumbDir,
        [
            'jpg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp'
        ]
    );
}
        
        // Additional images
$imagePaths = [];
$maxTotalSize = 12 * 1024 * 1024; // 12MB in bytes
$totalSize = 0;

if (!empty($_FILES['images']['tmp_name'][0])) {
    if (count($_FILES['images']['tmp_name']) > 10) {
        throw new Exception('You can upload a maximum of 10 images.');
    }
    foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        $fileSize = $_FILES['images']['size'][$key];
        $totalSize += $fileSize;
        if ($totalSize > $maxTotalSize) {
            throw new Exception('The total size of all images must not exceed 12MB.');
        }
        if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
            $imagePaths[] = secure_upload(
                $tmpName,
                $tempImagesDir,
                [
                    'jpg' => 'image/jpeg',
                    'png' => 'image/png',
                    'webp' => 'image/webp'
                ]
            );
        }
    }
}
        
        $_SESSION['pending_accessory'] = [
            'accessory_ad_category' => $accessory_ad_category,
            'name' => $name,
            'accessory_ad_brand' => $accessory_ad_brand,
            'accessory_ad_nearest_town' => $accessory_ad_nearest_town,
            'Address' => $Address,
            'distric' => $distric,
            'google_map_link' => $google_map_link,
            'other_detail' => $other_detail,
            'status' => $status,
            'price' => $price,
            'product_price' => $product_price,
            'expirationDate' => $expirationDate,
            'publisher_id' => $publisher_id,
            'thumbnailImage' => $thumbnailImage,
            'images' => $imagePaths,
            'addcategory' => $addcategory,
    ];
    
    error_log("Pending accessory Data Before Redirect: " . print_r($_SESSION['pending_accessory'], true));
    header("Location: payment.php?addcategory=" . urldecode($addcategory));
    // Count the number of ads published by this publisher
    $query = "SELECT COUNT(*) as total FROM accessory WHERE publisher_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $publisher_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $adcount = $row['total'];
    
    // Decide whether to redirect to payment or success page
    if ($adcount >= 3) {
        header("Location: payment.php?addcategory=" . urlencode($addcategory));
        exit();
    } else {
        header("Location: accessory_payment_success.php?status=success");
        exit();
    }
        exit();
        
        }
        
        /**
        * Handle accessory update
        */
        
        
        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['accessoryupdateaccessory'])) {
        // Validate Input for update
        $accessoryId = validate($_POST['accessory_ad_id']);
        $accessory_ad_category = $_POST['accessory_ad_category'];
        $name = validate($_POST['name']);
        $price = validate($_POST['price']);
        $accessory_ad_brand = validate($_POST['accessory_ad_brand']);
        $addcategory = 'accessory';
        $distric=validate_string_string($_POST['distric']);

                $google_map_link = validate_string_url($_POST['google_map_link']);
        $accessory_ad_nearest_town = validate($_POST['accessory_ad_nearest_town']);
        $Address = validate($_POST['Address']);
        $other_detail = validate($_POST['other_detail']); 
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); // Fix escaped new lines
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");    $status = isset($_POST['status']) ? '1' : '0';
      
        // Get existing thumbnail path from database
        $queryFetchThumbnail = "SELECT accessory_ad_thumnail_image FROM accessory WHERE accessory_ad_id=?";
        $stmtFetchThumbnail = mysqli_prepare($conn, $queryFetchThumbnail);
        mysqli_stmt_bind_param($stmtFetchThumbnail, "i", $accessoryId);
        mysqli_stmt_execute($stmtFetchThumbnail);
        mysqli_stmt_bind_result($stmtFetchThumbnail, $existingThumbnail);
        mysqli_stmt_fetch($stmtFetchThumbnail);
        mysqli_stmt_close($stmtFetchThumbnail);
        
        $finalthumbnailImage = $existingThumbnail ?? '';
        
        // Handle thumbnail image upload
        if (!empty($_FILES['thumbnailImage']['name'])) {
            $uploadedFile = $_FILES['thumbnailImage'];
            $imgFileType = strtolower(pathinfo($uploadedFile['name'], PATHINFO_EXTENSION));
        
            // Validate file type
            if (!in_array($imgFileType, ['jpg', 'jpeg', 'png'])) {
                redirect("$table.php", 'Error: Only JPG, JPEG, and PNG files are allowed.');
                exit;
            }
        
            // Set upload directory
            $uploadDir = "../admin/assets/uploads/accessory/thumbnail_image/";
            
            // Delete previous thumbnail if it exists
            if (!empty($existingThumbnail)) {
                // Convert database path to server path
                $thumbnailPath = str_replace('assets/uploads/', '../admin/assets/uploads/', $existingThumbnail);
                if (file_exists($thumbnailPath)) {
                    if (!unlink($thumbnailPath)) {
                        error_log("Failed to delete old thumbnail: $thumbnailPath");
                    }
                }
            }
        
            // Generate unique filename
            $filename = 'thumbnail_' . time() . '.' . $imgFileType;
            $newFilePath = $uploadDir . $filename;
        
            // Move uploaded file
            if (move_uploaded_file($uploadedFile['tmp_name'], $newFilePath)) {
                $finalthumbnailImage = "../admin/assets/uploads/accessory/thumbnail_image/" . $filename;
            } else {
                redirect("$table.php", 'Error: Failed to upload thumbnail image');
                exit;
            }
        }
        
        // Handle additional images
        $queryFetchImages = "SELECT accessory_ad_images FROM accessory WHERE accessory_ad_id=?";
        $stmtFetchImages = mysqli_prepare($conn, $queryFetchImages);
        mysqli_stmt_bind_param($stmtFetchImages, "i", $accessoryId);
        mysqli_stmt_execute($stmtFetchImages);
        mysqli_stmt_bind_result($stmtFetchImages, $dbaccessoryImages);
        mysqli_stmt_fetch($stmtFetchImages);
        mysqli_stmt_close($stmtFetchImages);
        
        $accessoryImages = !empty($dbaccessoryImages) ? explode(',', $dbaccessoryImages) : [];
        
        // Process removed images
        $removedImages = isset($_POST['removedImages']) ? json_decode($_POST['removedImages'], true) : [];
        if (!is_array($removedImages)) {
            $removedImages = [];
        }
        
        // Delete physically removed images
        foreach ($removedImages as $removedImage) {
            $fullPath = "../admin/" . ltrim($removedImage, '/');
            if (file_exists($fullPath)) {
                if (!unlink($fullPath)) {
                    error_log("Failed to delete image: $fullPath");
                }
            }
        }
        
        $updatedImages = array_diff($accessoryImages, $removedImages);
        
        // Handle new image uploads
        $uploadedImages = [];
        if (!empty($_FILES['fileImg']['name'][0])) {
            $uploadDir = "../admin/assets/uploads/accessory/add_images/";
            
            foreach ($_FILES['fileImg']['tmp_name'] as $key => $tmp_name) {
                $file_name = $_FILES['fileImg']['name'][$key];
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                
                if (in_array($file_ext, ['jpg', 'jpeg', 'png'])) {
                    $filename = 'img_' . time() . '_' . $key . '.' . $file_ext;
                    $filePath = $uploadDir . $filename;
        
                    if (move_uploaded_file($tmp_name, $filePath)) {
                        $uploadedImages[] = "../admin/assets/uploads/accessory/add_images/" . $filename;
                    }
                }
            }
        }
        
        // Combine remaining and new images
        $finalImages = array_merge($updatedImages, $uploadedImages);
        $finalImagesString = implode(',', $finalImages);
        
        // Start database transaction
        mysqli_begin_transaction($conn);
        
        try {
            // Update accessory table
            $query1 = "UPDATE accessory SET 
                accessory_ad_category=?, name=?, district=?, google_map=?, price=?, accessory_ad_brand=?, accessory_ad_nearest_town=?, accessory_ad_address=?,
                status=?, accessory_ad_other_detail=?, accessory_ad_thumnail_image=?, accessory_ad_images=? 
                WHERE accessory_ad_id=?";
            
            $stmt1 = mysqli_prepare($conn, $query1);
            if (!$stmt1) {
                throw new Exception("Error preparing statement for accessory: " . mysqli_error($conn));
            }
        
            mysqli_stmt_bind_param(
                $stmt1,
                'ssssssssssssi',
                $accessory_ad_category, $name, $distric, $google_map_link, $price, $accessory_ad_brand, $accessory_ad_nearest_town, $Address, 
               $status, $other_detail, $finalthumbnailImage, $finalImagesString, $accessoryId
            );
        
            mysqli_stmt_execute($stmt1);
        
            // Update allads table
            $query2 = "UPDATE allads SET name=?, price=?, status=? WHERE each_category_id=? AND category='accessory'";
            $stmt2 = mysqli_prepare($conn, $query2);
            if (!$stmt2) {
                throw new Exception("Error preparing statement for allads: " . mysqli_error($conn));
            }
        
            mysqli_stmt_bind_param($stmt2, 'ssii', $accessory_ad_category, $price, $status, $accessoryId);
            mysqli_stmt_execute($stmt2);
        
            // Commit transaction
            mysqli_commit($conn);
            redirect($admin_panel_url, 'accessory updated successfully.');
            exit;
        
        } catch (Exception $e) {
            // Rollback on error
            mysqli_rollback($conn);
            error_log("Update error: " . $e->getMessage());
            redirect($admin_panel_url, 'Error updating accessory: ' . $e->getMessage());
            exit;
        }
        exit;
        }
        
        //handle fashoin
        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['fashion_ad_category']) && !isset($_POST['fashionupdatefashion'])) {

            $fashion_ad_category = $_POST['fashion_ad_category'];
            $name = validate($_POST['name']);
            $product_price = validate($_POST['product_price']);
            $fashion_ad_brand = validate($_POST['fashion_ad_brand']);
            $addcategory = 'fashion';
            $distric=validate_string_string($_POST['distric']);

                    $google_map_link = validate_string_url($_POST['google_map_link']);
            $fashion_ad_nearest_town = validate($_POST['fashion_ad_nearest_town']);
            $Address = validate($_POST['Address']);
            $other_detail = validate($_POST['other_detail']); 
            $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); // Fix escaped new lines
            $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");    $status = isset($_POST['status']) ? '1' : '0';
            $selected_duration = $_POST['date_of_exp'];
            
            // Pricing logic
            $pricing = [
                'one_week' => 500.00,
                'two_week' => 750.00,
                'one_month' => 1000.00,
                'two_month' => 2000.00,
            ];
            if (!isset($pricing[$selected_duration])) die("Invalid duration selected.");
            $price = $pricing[$selected_duration];
            
            // Expiration date
            $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
            $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));
            
            // Temporary folders
            $tempThumbDir = "../admin/assets/uploads/temp_uploads/fashion/thumbnail/";
            $tempImagesDir = "../admin/assets/uploads/temp_uploads/fashion/add_images/";
            
            if (!is_dir($tempThumbDir)) mkdir($tempThumbDir, 0777, true);
            if (!is_dir($tempImagesDir)) mkdir($tempImagesDir, 0777, true);
            
            // Thumbnail upload
            $thumbnailImage = null;
            if (isset($_FILES['thumbnailImage']) && $_FILES['thumbnailImage']['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['thumbnailImage']['name'], PATHINFO_EXTENSION));
                $filename = uniqid('thumb_') . "." . $ext;
                $path = $tempThumbDir . $filename;
                if (move_uploaded_file($_FILES['thumbnailImage']['tmp_name'], $path)) {
                    $thumbnailImage = $path;
                }
            }
            
            // Additional images
            $imagePaths = [];
            if (!empty($_FILES['images']['name'][0])) {
                foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
                    if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
                        $ext = strtolower(pathinfo($_FILES['images']['name'][$key], PATHINFO_EXTENSION));
                        $filename = uniqid('img_') . "." . $ext;
                        $path = $tempImagesDir . $filename;
                        if (move_uploaded_file($tmpName, $path)) {
                            $imagePaths[] = $path;
                        }
                    }
                }
            }
            
            $_SESSION['pending_fashion'] = [
                'fashion_ad_category' => $fashion_ad_category,
                'name' => $name,
                'fashion_ad_brand' => $fashion_ad_brand,
                'fashion_ad_nearest_town' => $fashion_ad_nearest_town,
                'Address' => $Address,
                'distric' => $distric,
                'google_map_link' => $google_map_link,
                'other_detail' => $other_detail,
                'status' => $status,
                'price' => $price,
                'product_price' => $product_price,
                'expirationDate' => $expirationDate,
                'publisher_id' => $publisher_id,
                'thumbnailImage' => $thumbnailImage,
                'images' => $imagePaths,
              'addcategory' => $addcategory,
    ];
    
        error_log("Pending fashion Data Before Redirect: " . print_r($_SESSION['pending_fashion'], true));
        header("Location: payment.php?addcategory=" . urldecode($addcategory));
        // Count the number of ads published by this publisher
        $query = "SELECT COUNT(*) as total FROM fashion WHERE publisher_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $publisher_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $adcount = $row['total'];
        
        // Decide whether to redirect to payment or success page
        if ($adcount >= 3) {
            header("Location: payment.php?addcategory=" . urlencode($addcategory));
            exit();
        } else {
            header("Location: fashion_payment_success.php?status=success");
            exit();
        }
            exit();
            
            }
            
            /**
            * Handle fashion update
            */
            
            
            if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['fashionupdatefashion'])) {
            // Validate Input for update
            $fashionId = validate($_POST['fashion_ad_id']);
            $fashion_ad_category = $_POST['fashion_ad_category'];
            $name = validate($_POST['name']);
            $price = validate($_POST['price']);
            $fashion_ad_brand = validate($_POST['fashion_ad_brand']);
            $addcategory = 'fashion';
            $distric=validate_string_string($_POST['distric']);

                   $google_map_link = validate_string_url($_POST['google_map_link']);
          $fashion_ad_nearest_town = validate($_POST['fashion_ad_nearest_town']);
            $Address = validate($_POST['Address']);
            $other_detail = validate($_POST['other_detail']); 
            $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); // Fix escaped new lines
            $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");    $status = isset($_POST['status']) ? '1' : '0';
          
            // Get existing thumbnail path from database
            $queryFetchThumbnail = "SELECT fashion_ad_thumnail_image FROM fashion WHERE fashion_ad_id=?";
            $stmtFetchThumbnail = mysqli_prepare($conn, $queryFetchThumbnail);
            mysqli_stmt_bind_param($stmtFetchThumbnail, "i", $fashionId);
            mysqli_stmt_execute($stmtFetchThumbnail);
            mysqli_stmt_bind_result($stmtFetchThumbnail, $existingThumbnail);
            mysqli_stmt_fetch($stmtFetchThumbnail);
            mysqli_stmt_close($stmtFetchThumbnail);
            
            $finalthumbnailImage = $existingThumbnail ?? '';
            
            // Handle thumbnail image upload
            if (!empty($_FILES['thumbnailImage']['name'])) {
                $uploadedFile = $_FILES['thumbnailImage'];
                $imgFileType = strtolower(pathinfo($uploadedFile['name'], PATHINFO_EXTENSION));
            
                // Validate file type
                if (!in_array($imgFileType, ['jpg', 'jpeg', 'png'])) {
                    redirect("$table.php", 'Error: Only JPG, JPEG, and PNG files are allowed.');
                    exit;
                }
            
                // Set upload directory
                $uploadDir = "../admin/assets/uploads/fashion/thumbnail_image/";
                
                // Delete previous thumbnail if it exists
                if (!empty($existingThumbnail)) {
                    // Convert database path to server path
                    $thumbnailPath = str_replace('assets/uploads/', '../admin/assets/uploads/', $existingThumbnail);
                    if (file_exists($thumbnailPath)) {
                        if (!unlink($thumbnailPath)) {
                            error_log("Failed to delete old thumbnail: $thumbnailPath");
                        }
                    }
                }
            
                // Generate unique filename
                $filename = 'thumbnail_' . time() . '.' . $imgFileType;
                $newFilePath = $uploadDir . $filename;
            
                // Move uploaded file
                if (move_uploaded_file($uploadedFile['tmp_name'], $newFilePath)) {
                    $finalthumbnailImage = "../admin/assets/uploads/fashion/thumbnail_image/" . $filename;
                } else {
                    redirect("$table.php", 'Error: Failed to upload thumbnail image');
                    exit;
                }
            }
            
            // Handle additional images
            $queryFetchImages = "SELECT fashion_ad_images FROM fashion WHERE fashion_ad_id=?";
            $stmtFetchImages = mysqli_prepare($conn, $queryFetchImages);
            mysqli_stmt_bind_param($stmtFetchImages, "i", $fashionId);
            mysqli_stmt_execute($stmtFetchImages);
            mysqli_stmt_bind_result($stmtFetchImages, $dbfashionImages);
            mysqli_stmt_fetch($stmtFetchImages);
            mysqli_stmt_close($stmtFetchImages);
            
            $fashionImages = !empty($dbfashionImages) ? explode(',', $dbfashionImages) : [];
            
            // Process removed images
            $removedImages = isset($_POST['removedImages']) ? json_decode($_POST['removedImages'], true) : [];
            if (!is_array($removedImages)) {
                $removedImages = [];
            }
            
            // Delete physically removed images
            foreach ($removedImages as $removedImage) {
                $fullPath = "../admin/" . ltrim($removedImage, '/');
                if (file_exists($fullPath)) {
                    if (!unlink($fullPath)) {
                        error_log("Failed to delete image: $fullPath");
                    }
                }
            }
            
            $updatedImages = array_diff($fashionImages, $removedImages);
            
            // Handle new image uploads
            $uploadedImages = [];
            if (!empty($_FILES['fileImg']['name'][0])) {
                $uploadDir = "../admin/assets/uploads/fashion/add_images/";
                
                foreach ($_FILES['fileImg']['tmp_name'] as $key => $tmp_name) {
                    $file_name = $_FILES['fileImg']['name'][$key];
                    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                    
                    if (in_array($file_ext, ['jpg', 'jpeg', 'png'])) {
                        $filename = 'img_' . time() . '_' . $key . '.' . $file_ext;
                        $filePath = $uploadDir . $filename;
            
                        if (move_uploaded_file($tmp_name, $filePath)) {
                            $uploadedImages[] = "../admin/assets/uploads/fashion/add_images/" . $filename;
                        }
                    }
                }
            }
            
            // Combine remaining and new images
            $finalImages = array_merge($updatedImages, $uploadedImages);
            $finalImagesString = implode(',', $finalImages);
            
            // Start database transaction
            mysqli_begin_transaction($conn);
            
            try {
                // Update fashion table
                $query1 = "UPDATE fashion SET 
                    fashion_ad_category=?, name=?, district=?, google_map=?, price=?, fashion_ad_brand=?, fashion_ad_nearest_town=?, fashion_ad_address=?,
                    status=?, fashion_ad_other_detail=?, fashion_ad_thumnail_image=?, fashion_ad_images=? 
                    WHERE fashion_ad_id=?";
                
                $stmt1 = mysqli_prepare($conn, $query1);
                if (!$stmt1) {
                    throw new Exception("Error preparing statement for fashion: " . mysqli_error($conn));
                }
            
                mysqli_stmt_bind_param(
                    $stmt1,
                    'ssssssssssssi',
                    $fashion_ad_category, $name, $distric, $google_map_link, $price, $fashion_ad_brand, $fashion_ad_nearest_town, $Address, 
                   $status, $other_detail, $finalthumbnailImage, $finalImagesString, $fashionId
                );
            
                mysqli_stmt_execute($stmt1);
            
                // Update allads table
                $query2 = "UPDATE allads SET name=?, price=?, status=? WHERE each_category_id=? AND category='fashion'";
                $stmt2 = mysqli_prepare($conn, $query2);
                if (!$stmt2) {
                    throw new Exception("Error preparing statement for allads: " . mysqli_error($conn));
                }
            
                mysqli_stmt_bind_param($stmt2, 'ssii', $fashion_ad_category, $price, $status, $fashionId);
                mysqli_stmt_execute($stmt2);
            
                // Commit transaction
                mysqli_commit($conn);
                redirect($admin_panel_url, 'fashion updated successfully.');
                exit;
            
            } catch (Exception $e) {
                // Rollback on error
                mysqli_rollback($conn);
                error_log("Update error: " . $e->getMessage());
                redirect($admin_panel_url, 'Error updating fashion: ' . $e->getMessage());
                exit;
            }
            exit;
            }
            
        
        
       //handle electric
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['electric_ad_category']) && !isset($_POST['electricupdateelectric'])) {

    $electric_ad_category = $_POST['electric_ad_category'];
    $name = validate($_POST['name']);
    $product_price = validate($_POST['product_price']);
    $condition = validate($_POST['condition']);
    $electric_ad_brand = validate($_POST['electric_ad_brand']);
    $addcategory = 'electric';
    $distric=validate_string_string($_POST['distric']);

            $google_map_link = validate_string_url($_POST['google_map_link']);
    $electric_ad_nearest_town = validate($_POST['electric_ad_nearest_town']);
    $Address = validate($_POST['Address']);
    $other_detail = validate($_POST['other_detail']); 
    $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); // Fix escaped new lines
    $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");    $status = isset($_POST['status']) ? '1' : '0';
    $selected_duration = $_POST['date_of_exp'];
    
    // Pricing logic
    $pricing = [
        'one_week' => 500.00,
        'two_week' => 750.00,
        'one_month' => 1000.00,
        'two_month' => 2000.00,
    ];
    if (!isset($pricing[$selected_duration])) die("Invalid duration selected.");
    $price = $pricing[$selected_duration];
    
    // Expiration date
    $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
    $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));
    
    // Temporary folders
    $tempThumbDir = "../admin/assets/uploads/temp_uploads/electric/thumbnail/";
    $tempImagesDir = "../admin/assets/uploads/temp_uploads/electric/add_images/";
    
        $directories = [$tempThumbDir, $tempImagesDir];
        foreach ($directories as $dir) {
            if (!file_exists($dir)) {
                mkdir($dir, 0755, true);
            }
        }    
    // Thumbnail upload
$thumbnailImage = null;
if (!empty($_FILES['thumbnailImage']['tmp_name'])) {
    if ($_FILES['thumbnailImage']['size'] > 2 * 1024 * 1024) { // 2MB in bytes
        throw new Exception('Thumbnail image must be less than 2MB.');
    }
    $thumbnailImage = secure_upload(
        $_FILES['thumbnailImage']['tmp_name'],
        $tempThumbDir,
        [
            'jpg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp'
        ]
    );
}
    
    // Additional images
$imagePaths = [];
$maxTotalSize = 12 * 1024 * 1024; // 12MB in bytes
$totalSize = 0;

if (!empty($_FILES['images']['tmp_name'][0])) {
    if (count($_FILES['images']['tmp_name']) > 10) {
        throw new Exception('You can upload a maximum of 10 images.');
    }
    foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        $fileSize = $_FILES['images']['size'][$key];
        $totalSize += $fileSize;
        if ($totalSize > $maxTotalSize) {
            throw new Exception('The total size of all images must not exceed 12MB.');
        }
        if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
            $imagePaths[] = secure_upload(
                $tmpName,
                $tempImagesDir,
                [
                    'jpg' => 'image/jpeg',
                    'png' => 'image/png',
                    'webp' => 'image/webp'
                ]
            );
        }
    }
}
    
    $_SESSION['pending_electric'] = [
        'electric_ad_category' => $electric_ad_category,
        'name' => $name,
        'electric_ad_brand' => $electric_ad_brand,
        'electric_ad_nearest_town' => $electric_ad_nearest_town,
        'Address' => $Address,
        'condition' => $condition,
        'distric' => $distric,
        'google_map_link' => $google_map_link,
        'other_detail' => $other_detail,
        'status' => $status,
        'price' => $price, 
        'product_price' => $product_price,
        'expirationDate' => $expirationDate,
        'publisher_id' => $publisher_id,
        'thumbnailImage' => $thumbnailImage,
        'addcategory' => $addcategory,
    ];
    
    error_log("Pending electric Data Before Redirect: " . print_r($_SESSION['pending_electric'], true));
    header("Location: payment.php?addcategory=" . urldecode($addcategory));
    // Count the number of ads published by this publisher
    $query = "SELECT COUNT(*) as total FROM electric WHERE publisher_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $publisher_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $adcount = $row['total'];
    
    // Decide whether to redirect to payment or success page
    if ($adcount >= 3) {
        header("Location: payment.php?addcategory=" . urlencode($addcategory));
        exit();
    } else {
        header("Location: electric_payment_success.php?status=success");
        exit();
    }
    exit();
    
    }
    
    /**
    * update electric
    */
    
    
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['electricupdateelectric'])) {
    // Validate Input for update
    $electricId = validate($_POST['electric_ad_id']);
    $electric_ad_category = $_POST['electric_ad_category'];
    $name = validate($_POST['name']);
    $price = validate($_POST['price']);
    $condition = validate($_POST['condition']);
    $electric_ad_brand = validate($_POST['electric_ad_brand']);
    $addcategory = 'electric';
    $distric=validate_string_string($_POST['distric']);

            $google_map_link = validate_string_url($_POST['google_map_link']);
    $electric_ad_nearest_town = validate($_POST['electric_ad_nearest_town']);
    $Address = validate($_POST['Address']);
    $other_detail = validate($_POST['other_detail']); 
    $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); // Fix escaped new lines
    $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");    $status = isset($_POST['status']) ? '1' : '0';
  
    // Get existing thumbnail path from database
    $queryFetchThumbnail = "SELECT electric_ad_thumnail_image FROM electric WHERE electric_ad_id=?";
    $stmtFetchThumbnail = mysqli_prepare($conn, $queryFetchThumbnail);
    mysqli_stmt_bind_param($stmtFetchThumbnail, "i", $electricId);
    mysqli_stmt_execute($stmtFetchThumbnail);
    mysqli_stmt_bind_result($stmtFetchThumbnail, $existingThumbnail);
    mysqli_stmt_fetch($stmtFetchThumbnail);
    mysqli_stmt_close($stmtFetchThumbnail);
    
    $finalthumbnailImage = $existingThumbnail ?? '';
    
    // Handle thumbnail image upload
    if (!empty($_FILES['thumbnailImage']['name'])) {
        $uploadedFile = $_FILES['thumbnailImage'];
        $imgFileType = strtolower(pathinfo($uploadedFile['name'], PATHINFO_EXTENSION));
    
        // Validate file type
        if (!in_array($imgFileType, ['jpg', 'jpeg', 'png'])) {
            redirect("$table.php", 'Error: Only JPG, JPEG, and PNG files are allowed.');
            exit;
        }
    
        // Set upload directory
        $uploadDir = "../admin/assets/uploads/electric/thumbnail_image/";
        
        // Delete previous thumbnail if it exists
        if (!empty($existingThumbnail)) {
            // Convert database path to server path
            $thumbnailPath = str_replace('assets/uploads/', '../admin/assets/uploads/', $existingThumbnail);
            if (file_exists($thumbnailPath)) {
                if (!unlink($thumbnailPath)) {
                    error_log("Failed to delete old thumbnail: $thumbnailPath");
                }
            }
        }
    
        // Generate unique filename
        $filename = 'thumbnail_' . time() . '.' . $imgFileType;
        $newFilePath = $uploadDir . $filename;
    
        // Move uploaded file
        if (move_uploaded_file($uploadedFile['tmp_name'], $newFilePath)) {
            $finalthumbnailImage = "../admin/assets/uploads/electric/thumbnail_image/" . $filename;
        } else {
            redirect("$table.php", 'Error: Failed to upload thumbnail image');
            exit;
        }
    }
    
    // Handle additional images
    $queryFetchImages = "SELECT electric_ad_images FROM electric WHERE electric_ad_id=?";
    $stmtFetchImages = mysqli_prepare($conn, $queryFetchImages);
    mysqli_stmt_bind_param($stmtFetchImages, "i", $electricId);
    mysqli_stmt_execute($stmtFetchImages);
    mysqli_stmt_bind_result($stmtFetchImages, $dbelectricImages);
    mysqli_stmt_fetch($stmtFetchImages);
    mysqli_stmt_close($stmtFetchImages);
    
    $electricImages = !empty($dbelectricImages) ? explode(',', $dbelectricImages) : [];
    
    // Process removed images
    $removedImages = isset($_POST['removedImages']) ? json_decode($_POST['removedImages'], true) : [];
    if (!is_array($removedImages)) {
        $removedImages = [];
    }
    
    // Delete physically removed images
    foreach ($removedImages as $removedImage) {
        $fullPath = "../admin/" . ltrim($removedImage, '/');
        if (file_exists($fullPath)) {
            if (!unlink($fullPath)) {
                error_log("Failed to delete image: $fullPath");
            }
        }
    }
    
    $updatedImages = array_diff($electricImages, $removedImages);
    
    // Handle new image uploads
    $uploadedImages = [];
    if (!empty($_FILES['fileImg']['name'][0])) {
        $uploadDir = "../admin/assets/uploads/electric/add_images/";
        
        foreach ($_FILES['fileImg']['tmp_name'] as $key => $tmp_name) {
            $file_name = $_FILES['fileImg']['name'][$key];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            if (in_array($file_ext, ['jpg', 'jpeg', 'png'])) {
                $filename = 'img_' . time() . '_' . $key . '.' . $file_ext;
                $filePath = $uploadDir . $filename;
    
                if (move_uploaded_file($tmp_name, $filePath)) {
                    $uploadedImages[] = "../admin/assets/uploads/electric/add_images/" . $filename;
                }
            }
        }
    }
    
    // Combine remaining and new images
    $finalImages = array_merge($updatedImages, $uploadedImages);
    $finalImagesString = implode(',', $finalImages);
    
    // Start database transaction
    mysqli_begin_transaction($conn);
    
    try {
        // Update electric table
        $query1 = "UPDATE electric SET 
            electric_ad_category=?, name=?, district=?, electric_ad_condition=?, google_map=?, price=?, electric_ad_brand=?, electric_ad_nearest_town=?, electric_ad_address=?,
            status=?, electric_ad_other_detail=?, electric_ad_thumnail_image=?, electric_ad_images=? 
            WHERE electric_ad_id=?";
        
        $stmt1 = mysqli_prepare($conn, $query1);
        if (!$stmt1) {
            throw new Exception("Error preparing statement for electric: " . mysqli_error($conn));
        }
    
        mysqli_stmt_bind_param(
            $stmt1,
            'sssssssssssssi',
            $electric_ad_category, $name, $distric, $condition, $google_map_link, $price, $electric_ad_brand, $electric_ad_nearest_town, $Address, 
           $status, $other_detail, $finalthumbnailImage, $finalImagesString, $electricId
        );
    
        mysqli_stmt_execute($stmt1);
    
        // Update allads table
        $query2 = "UPDATE allads SET name=?, price=?, status=? WHERE each_category_id=? AND category='electric'";
        $stmt2 = mysqli_prepare($conn, $query2);
        if (!$stmt2) {
            throw new Exception("Error preparing statement for allads: " . mysqli_error($conn));
        }
    
        mysqli_stmt_bind_param($stmt2, 'ssii', $electric_ad_category, $price, $status, $electricId);
        mysqli_stmt_execute($stmt2);
    
        // Commit transaction
        mysqli_commit($conn);
        redirect($admin_panel_url, 'electric updated successfully.');
        exit;
    
    } catch (Exception $e) {
        // Rollback on error
        mysqli_rollback($conn);
        error_log("Update error: " . $e->getMessage());
        redirect($admin_panel_url, 'Error updating electric: ' . $e->getMessage());
        exit;
    }
    exit;
    }
        
        

    //handle entertainment
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['entertainment_ad_category']) && !isset($_POST['entertainmentupdateentertainment'])) {

    $entertainment_ad_category = $_POST['entertainment_ad_category'];
    $name = validate($_POST['name']);
    $product_price = validate($_POST['product_price']);
    $entertainment_ad_brand = validate($_POST['entertainment_ad_brand']);
    $addcategory = 'entertainment';
    $distric=validate_string_string($_POST['distric']);

           $google_map_link = validate_string_url($_POST['google_map_link']);
   $entertainment_ad_nearest_town = validate($_POST['entertainment_ad_nearest_town']);
    $Address = validate($_POST['Address']);
    $other_detail = validate($_POST['other_detail']); 
    $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); // Fix escaped new lines
    $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");    $status = isset($_POST['status']) ? '1' : '0';
    $selected_duration = $_POST['date_of_exp'];
    
    // Pricing logic
    $pricing = [
        'one_week' => 500.00,
        'two_week' => 750.00,
        'one_month' => 1000.00,
        'two_month' => 2000.00,
    ];
    if (!isset($pricing[$selected_duration])) die("Invalid duration selected.");
    $price = $pricing[$selected_duration];
    
    // Expiration date
    $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
    $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));
    
    // Temporary folders
    $tempThumbDir = "../admin/assets/uploads/temp_uploads/entertainment/thumbnail/";
    $tempImagesDir = "../admin/assets/uploads/temp_uploads/entertainment/add_images/";
    
        $directories = [$tempThumbDir, $tempImagesDir];
        foreach ($directories as $dir) {
            if (!file_exists($dir)) {
                mkdir($dir, 0755, true);
            }
        }    
    // Thumbnail upload
$thumbnailImage = null;
if (!empty($_FILES['thumbnailImage']['tmp_name'])) {
    if ($_FILES['thumbnailImage']['size'] > 2 * 1024 * 1024) { // 2MB in bytes
        throw new Exception('Thumbnail image must be less than 2MB.');
    }
    $thumbnailImage = secure_upload(
        $_FILES['thumbnailImage']['tmp_name'],
        $tempThumbDir,
        [
            'jpg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp'
        ]
    );
}
    
    // Additional images
$imagePaths = [];
$maxTotalSize = 12 * 1024 * 1024; // 12MB in bytes
$totalSize = 0;

if (!empty($_FILES['images']['tmp_name'][0])) {
    if (count($_FILES['images']['tmp_name']) > 10) {
        throw new Exception('You can upload a maximum of 10 images.');
    }
    foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        $fileSize = $_FILES['images']['size'][$key];
        $totalSize += $fileSize;
        if ($totalSize > $maxTotalSize) {
            throw new Exception('The total size of all images must not exceed 12MB.');
        }
        if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
            $imagePaths[] = secure_upload(
                $tmpName,
                $tempImagesDir,
                [
                    'jpg' => 'image/jpeg',
                    'png' => 'image/png',
                    'webp' => 'image/webp'
                ]
            );
        }
    }
}
    
    $_SESSION['pending_entertainment'] = [
        'entertainment_ad_category' => $entertainment_ad_category,
        'name' => $name,
        'entertainment_ad_brand' => $entertainment_ad_brand,
        'entertainment_ad_nearest_town' => $entertainment_ad_nearest_town,
        'Address' => $Address,
        'distric' => $distric,
        'google_map_link' => $google_map_link,
        'other_detail' => $other_detail,
        'status' => $status,
        'price' => $price,
        'product_price' => $product_price,
        'expirationDate' => $expirationDate,
        'publisher_id' => $publisher_id,
        'thumbnailImage' => $thumbnailImage,
        'images' => $imagePaths,
        'addcategory' => $addcategory,
    ];
    
    error_log("Pending entertainment Data Before Redirect: " . print_r($_SESSION['pending_entertainment'], true));
    header("Location: payment.php?addcategory=" . urldecode($addcategory));
    // Count the number of ads published by this publisher
    $query = "SELECT COUNT(*) as total FROM entertainment WHERE publisher_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $publisher_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $adcount = $row['total'];
    
    // Decide whether to redirect to payment or success page
    if ($adcount >= 3) {
        header("Location: payment.php?addcategory=" . urlencode($addcategory));
        exit();
    } else {
        header("Location: entertainment_payment_success.php?status=success");
        exit();
    }
    exit();
    
    }
    
    /**
    * Handle entertainment update
    */
    
    
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['entertainmentupdateentertainment'])) {
    // Validate Input for update
    $entertainmentId = validate($_POST['entertainment_ad_id']);
    $entertainment_ad_category = $_POST['entertainment_ad_category'];
    $name = validate($_POST['name']);
    $price = validate($_POST['price']);
    $entertainment_ad_brand = validate($_POST['entertainment_ad_brand']);
    $addcategory = 'entertainment';
    $distric=validate_string_string($_POST['distric']);

            $google_map_link = validate_string_url($_POST['google_map_link']);
    $entertainment_ad_nearest_town = validate($_POST['entertainment_ad_nearest_town']);
    $Address = validate($_POST['Address']);
    $other_detail = validate($_POST['other_detail']); 
    $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); // Fix escaped new lines
    $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");    $status = isset($_POST['status']) ? '1' : '0';
  
    // Get existing thumbnail path from database
    $queryFetchThumbnail = "SELECT entertainment_ad_thumnail_image FROM entertainment WHERE entertainment_ad_id=?";
    $stmtFetchThumbnail = mysqli_prepare($conn, $queryFetchThumbnail);
    mysqli_stmt_bind_param($stmtFetchThumbnail, "i", $entertainmentId);
    mysqli_stmt_execute($stmtFetchThumbnail);
    mysqli_stmt_bind_result($stmtFetchThumbnail, $existingThumbnail);
    mysqli_stmt_fetch($stmtFetchThumbnail);
    mysqli_stmt_close($stmtFetchThumbnail);
    
    $finalthumbnailImage = $existingThumbnail ?? '';
    
    // Handle thumbnail image upload
    if (!empty($_FILES['thumbnailImage']['name'])) {
        $uploadedFile = $_FILES['thumbnailImage'];
        $imgFileType = strtolower(pathinfo($uploadedFile['name'], PATHINFO_EXTENSION));
    
        // Validate file type
        if (!in_array($imgFileType, ['jpg', 'jpeg', 'png'])) {
            redirect("$table.php", 'Error: Only JPG, JPEG, and PNG files are allowed.');
            exit;
        }
    
        // Set upload directory
        $uploadDir = "../admin/assets/uploads/entertainment/thumbnail_image/";
        
        // Delete previous thumbnail if it exists
        if (!empty($existingThumbnail)) {
            // Convert database path to server path
            $thumbnailPath = str_replace('assets/uploads/', '../admin/assets/uploads/', $existingThumbnail);
            if (file_exists($thumbnailPath)) {
                if (!unlink($thumbnailPath)) {
                    error_log("Failed to delete old thumbnail: $thumbnailPath");
                }
            }
        }
    
        // Generate unique filename
        $filename = 'thumbnail_' . time() . '.' . $imgFileType;
        $newFilePath = $uploadDir . $filename;
    
        // Move uploaded file
        if (move_uploaded_file($uploadedFile['tmp_name'], $newFilePath)) {
            $finalthumbnailImage = "../admin/assets/uploads/entertainment/thumbnail_image/" . $filename;
        } else {
            redirect("$table.php", 'Error: Failed to upload thumbnail image');
            exit;
        }
    }
    
    // Handle additional images
    $queryFetchImages = "SELECT entertainment_ad_images FROM entertainment WHERE entertainment_ad_id=?";
    $stmtFetchImages = mysqli_prepare($conn, $queryFetchImages);
    mysqli_stmt_bind_param($stmtFetchImages, "i", $entertainmentId);
    mysqli_stmt_execute($stmtFetchImages);
    mysqli_stmt_bind_result($stmtFetchImages, $dbentertainmentImages);
    mysqli_stmt_fetch($stmtFetchImages);
    mysqli_stmt_close($stmtFetchImages);
    
    $entertainmentImages = !empty($dbentertainmentImages) ? explode(',', $dbentertainmentImages) : [];
    
    // Process removed images
    $removedImages = isset($_POST['removedImages']) ? json_decode($_POST['removedImages'], true) : [];
    if (!is_array($removedImages)) {
        $removedImages = [];
    }
    
    // Delete physically removed images
    foreach ($removedImages as $removedImage) {
        $fullPath = "../admin/" . ltrim($removedImage, '/');
        if (file_exists($fullPath)) {
            if (!unlink($fullPath)) {
                error_log("Failed to delete image: $fullPath");
            }
        }
    }
    
    $updatedImages = array_diff($entertainmentImages, $removedImages);
    
    // Handle new image uploads
    $uploadedImages = [];
    if (!empty($_FILES['fileImg']['name'][0])) {
        $uploadDir = "../admin/assets/uploads/entertainment/add_images/";
        
        foreach ($_FILES['fileImg']['tmp_name'] as $key => $tmp_name) {
            $file_name = $_FILES['fileImg']['name'][$key];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            if (in_array($file_ext, ['jpg', 'jpeg', 'png'])) {
                $filename = 'img_' . time() . '_' . $key . '.' . $file_ext;
                $filePath = $uploadDir . $filename;
    
                if (move_uploaded_file($tmp_name, $filePath)) {
                    $uploadedImages[] = "../admin/assets/uploads/entertainment/add_images/" . $filename;
                }
            }
        }
    }
    
    // Combine remaining and new images
    $finalImages = array_merge($updatedImages, $uploadedImages);
    $finalImagesString = implode(',', $finalImages);
    
    // Start database transaction
    mysqli_begin_transaction($conn);
    
    try {
        // Update entertainment table
        $query1 = "UPDATE entertainment SET 
            entertainment_ad_category=?, name=?, district=?, google_map=?, price=?, entertainment_ad_brand=?, entertainment_ad_nearest_town=?, entertainment_ad_address=?,
            status=?, entertainment_ad_other_detail=?, entertainment_ad_thumnail_image=?, entertainment_ad_images=? 
            WHERE entertainment_ad_id=?";
        
        $stmt1 = mysqli_prepare($conn, $query1);
        if (!$stmt1) {
            throw new Exception("Error preparing statement for entertainment: " . mysqli_error($conn));
        }
    
        mysqli_stmt_bind_param(
            $stmt1,
            'ssssssssssssi',
            $entertainment_ad_category, $name, $distric, $google_map_link, $price, $entertainment_ad_brand, $entertainment_ad_nearest_town, $Address, 
           $status, $other_detail, $finalthumbnailImage, $finalImagesString, $entertainmentId
        );
    
        mysqli_stmt_execute($stmt1);
    
        // Update allads table
        $query2 = "UPDATE allads SET name=?, price=?, status=? WHERE each_category_id=? AND category='entertainment'";
        $stmt2 = mysqli_prepare($conn, $query2);
        if (!$stmt2) {
            throw new Exception("Error preparing statement for allads: " . mysqli_error($conn));
        }
    
        mysqli_stmt_bind_param($stmt2, 'ssii', $entertainment_ad_category, $price, $status, $entertainmentId);
        mysqli_stmt_execute($stmt2);
    
        // Commit transaction
        mysqli_commit($conn);
        redirect($admin_panel_url, 'entertainment updated successfully.');
        exit;
    
    } catch (Exception $e) {
        // Rollback on error
        mysqli_rollback($conn);
        error_log("Update error: " . $e->getMessage());
        redirect($admin_panel_url, 'Error updating entertainment: ' . $e->getMessage());
        exit;
    }
    exit;
    }
        



/**
 * Handle job addition
 */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['job_ad_category']) && !isset($_POST['jobupdatejob'])) {
    // Get form values for job addition
    $job_ad_category = $_POST['job_ad_category']; // Category name manually entered
    $name = validate($_POST['name']);
    $Contact_No = validate($_POST['Contact_No']);
    $addcategory = 'job';
    $vacancy_for = validate($_POST['vacancy_for']);
    $applicationurl = validate($_POST['applicationurl']);
    $Salary = validate($_POST['Salary']);
    $distric=validate_string_string($_POST['distric']);

            $google_map_link = validate_string_url($_POST['google_map_link']);
    $job_ad_nearest_town = validate($_POST['job_ad_nearest_town']);
    $Address = validate($_POST['Address']);
    $Deadlines = validate($_POST['Deadlines']);
    $Required_working_experience = validate($_POST['Required_working_experience']);
    $Required_working_experience = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $Required_working_experience); // Fix escaped new lines
    $Required_working_experience = mb_convert_encoding($Required_working_experience, "UTF-8", "auto");
    $Required_education_limit = validate($_POST['Required_education_limit']);
    $Required_education_limit = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $Required_education_limit); // Fix escaped new lines
    $Required_education_limit = mb_convert_encoding($Required_education_limit, "UTF-8", "auto");
    $status = isset($_POST['status']) && $_POST['status'] == 'on' ? '1' : '0';
    $other_detail = validate($_POST['other_detail']); 
    $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); // Fix escaped new lines
    $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
    $date_of_exp = $_POST['date_of_exp'];

    $pricing = [
        'one_week'   => 400.00,  // $10 for 1 week
        'two_week'   => 750.00,  // $18 for 2 weeks
        'one_month'  => 1000.00,  // $30 for 1 month
        'two_month'  => 2000.00,  // $50 for 2 months
    ];
    
    // Get selected duration from form
    $selected_duration = $_POST['date_of_exp']; // 'one_week', 'two_week', etc.
    
    // Calculate price
    if (isset($pricing[$selected_duration])) {
        $price = $pricing[$selected_duration];
    } else {
        die("Invalid duration selected.");
    }

    // Calculate expiration date
    $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
    $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));

    $imagePaths = [];
    $uploadDir = "../admin/assets/uploads/job/add_images/";
    $maxFileSize = 1024 * 1024 * 1024; // 1GB
    $allowedTypes = ['png', 'jpeg', 'jpg', 'svg', 'gif', 'webp'];
    $errors = [];
    
    $watermarkPath = "../admin/assets/uploads/watermark/watermark.png"; // Path to the watermark image
    
    /**
     * Function to apply a watermark to an image.
     */
    function applyWatermark($imagePath, $watermarkPath)
    {
        // Get the actual MIME type of the image
        $imageInfo = getimagesize($imagePath);
        if ($imageInfo === false) {
            return false; // Not a valid image file
        }
    
        $mimeType = $imageInfo['mime'];
    
        // Load the uploaded image based on detected type
        switch ($mimeType) {
            case 'image/jpeg':
                $image = imagecreatefromjpeg($imagePath);
                break;
            case 'image/png':
                $image = imagecreatefrompng($imagePath);
                break;
            default:
                return false; // Unsupported image type
        }
    
        if (!$image) return false;
    
        // Load the watermark image
        $watermark = imagecreatefrompng($watermarkPath);
        if (!$watermark) return false;
    
        // Get dimensions
        $imgWidth = imagesx($image);
        $imgHeight = imagesy($image);
        $wmWidth = imagesx($watermark);
        $wmHeight = imagesy($watermark);
    
        // Position the watermark at the bottom-right corner
        $destX = $imgWidth - $wmWidth - 10;
        $destY = $imgHeight - $wmHeight - 10;
    
        // Merge watermark onto image
        imagecopy($image, $watermark, $destX, $destY, 0, 0, $wmWidth, $wmHeight);
    
        // Save the watermarked image based on the detected type
        switch ($mimeType) {
            case 'image/jpeg':
                imagejpeg($image, $imagePath, 90);
                break;
            case 'image/png':
                imagepng($image, $imagePath);
                break;
        }
    
        // Free memory
        imagedestroy($image);
        imagedestroy($watermark);
    
        return true;
    }

    $tempThumbDir = "../admin/assets/uploads/temp_uploads/job/thumbnail/";
    
    if (!is_dir($tempThumbDir)) mkdir($tempThumbDir, 0777, true);

    // Thumbnail upload
$thumbnailImage = null;
if (!empty($_FILES['thumbnailImage']['tmp_name'])) {
    if ($_FILES['thumbnailImage']['size'] > 2 * 1024 * 1024) { // 2MB in bytes
        throw new Exception('Thumbnail image must be less than 2MB.');
    }
    $thumbnailImage = secure_upload(
        $_FILES['thumbnailImage']['tmp_name'],
        $tempThumbDir,
        [
            'jpg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp'
        ]
    );
}


  
    $_SESSION['pending_job'] = [
        'job_ad_category' => $job_ad_category,        
        'job_ad_nearest_town' => $job_ad_nearest_town,
        'name' => $name,
        'Salary' => $Salary,
        'applicationurl' => $applicationurl,
        'vacancy_for' => $vacancy_for,
        'Address' => $Address,
        'Contact_No' => $Contact_No,
        'distric' => $distric,
        'google_map_link' => $google_map_link,
        'Deadlines' => $Deadlines,
        'Required_working_experience' => $Required_working_experience,
        'Required_education_limit' => $Required_education_limit,
        'thumbnailImage' => $thumbnailImage,
        'colour' => $colour,
        'price' => $price,
        'status' => $status,
        'other_detail' => $other_detail,
        'publisher_id' => $publisher_id,
        'expirationDate' => $expirationDate, // Calculated expiration date
        'addcategory' => $addcategory,
    ];
    
    error_log("Pending job Data Before Redirect: " . print_r($_SESSION['pending_job'], true));
    header("Location: payment.php?addcategory=" . urldecode($addcategory));
    // Count the number of ads published by this publisher
    $query = "SELECT COUNT(*) as total FROM job WHERE publisher_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $publisher_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $adcount = $row['total'];
    
    // Decide whether to redirect to payment or success page
    if ($adcount >= 3) {
        header("Location: payment.php?addcategory=" . urlencode($addcategory));
        exit();
    } else {
        header("Location: job_payment_success.php?status=success");
        exit();
    }
    exit();

   
}
/**
 * Handle job update
 */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['jobupdatejob'])) {

 $serviceId = validate($_POST['job_ad_id']);
 $job_ad_category = $_POST['job_ad_category']; // Category name manually entered
 $name = validate($_POST['name']);
 $Contact_No = validate($_POST['Contact_No']);
 $addcategory = 'job';
 $vacancy_for = validate($_POST['vacancy_for']);
 $applicationurl = validate($_POST['applicationurl']);
 $Salary = validate($_POST['Salary']);
 $distric=validate_string_string($_POST['distric']);

         $google_map_link = validate_string_url($_POST['google_map_link']);
 $job_ad_nearest_town = validate($_POST['job_ad_nearest_town']);
 $Address = validate($_POST['Address']);
 $Deadlines = validate($_POST['Deadlines']);
 $Required_working_experience = validate($_POST['Required_working_experience']);
 $Required_working_experience = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $Required_working_experience); // Fix escaped new lines
 $Required_working_experience = mb_convert_encoding($Required_working_experience, "UTF-8", "auto");
 $Required_education_limit = validate($_POST['Required_education_limit']);
 $Required_education_limit = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $Required_education_limit); // Fix escaped new lines
 $Required_education_limit = mb_convert_encoding($Required_education_limit, "UTF-8", "auto");
 $status = isset($_POST['status']) && $_POST['status'] == 'on' ? '1' : '0';
 $other_detail = validate($_POST['other_detail']); 
 $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); // Fix escaped new lines
 $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
 
 
 // Get existing thumbnail path from database
 $queryFetchThumbnail = "SELECT job_ad_images FROM job WHERE job_ad_id=?";
 $stmtFetchThumbnail = mysqli_prepare($conn, $queryFetchThumbnail);
 mysqli_stmt_bind_param($stmtFetchThumbnail, "i", $serviceId);
 mysqli_stmt_execute($stmtFetchThumbnail);
 mysqli_stmt_bind_result($stmtFetchThumbnail, $existingThumbnail);
 mysqli_stmt_fetch($stmtFetchThumbnail);
 mysqli_stmt_close($stmtFetchThumbnail);
 
 $finalthumbnailImage = $existingThumbnail ?? '';
 
 // Handle thumbnail image upload
 if (!empty($_FILES['thumbnailImage']['name'])) {
     $uploadedFile = $_FILES['thumbnailImage'];
     $imgFileType = strtolower(pathinfo($uploadedFile['name'], PATHINFO_EXTENSION));
 
     // Validate file type
     if (!in_array($imgFileType, ['jpg', 'jpeg', 'png'])) {
         redirect("$table.php", 'Error: Only JPG, JPEG, and PNG files are allowed.');
         exit;
     }
 
     // Set upload directory
     $uploadDir = "../admin/assets/uploads/job/thumbnail_image/";
     
     // Delete previous thumbnail if it exists
     if (!empty($existingThumbnail)) {
         // Convert database path to server path
         $thumbnailPath = str_replace('assets/uploads/', '../admin/assets/uploads/', $existingThumbnail);
         if (file_exists($thumbnailPath)) {
             if (!unlink($thumbnailPath)) {
                 error_log("Failed to delete old thumbnail: $thumbnailPath");
             }
         }
     }
 
     // Generate unique filename
     $filename = 'thumbnail_' . time() . '.' . $imgFileType;
     $newFilePath = $uploadDir . $filename;
 
     // Move uploaded file
     if (move_uploaded_file($uploadedFile['tmp_name'], $newFilePath)) {
         $finalthumbnailImage = "../admin/assets/uploads/job/thumbnail_image/" . $filename;
     } else {
         redirect("$table.php", 'Error: Failed to upload thumbnail image');
         exit;
     }
 }

 
 // Start database transaction
 mysqli_begin_transaction($conn);
 
 try {
     // Update job table
     $query1 = "UPDATE job SET 
         job_ad_category=?, name=?, job_ad_vacancy=?, price=?, job_ad_Contact_No=?, applicationurl=?, district=?, google_map=?, job_ad_nearest_town=?, job_ad_address=?,
         job_ad_deadline=?, job_ad_Required_work_experience=?, job_ad_Required_education=?, status=?, job_ad_other_detail=?, job_ad_images=? 
         WHERE job_ad_id=?";
     
     $stmt1 = mysqli_prepare($conn, $query1);
     if (!$stmt1) {
         throw new Exception("Error preparing statement for job: " . mysqli_error($conn));
     }
 
     mysqli_stmt_bind_param(
         $stmt1,
         'ssssssssssssssssi',
         $job_ad_category, $name, $vacancy_for, $Salary, $Contact_No, $applicationurl, $distric, $google_map_link, $job_ad_nearest_town, $Address, $Deadlines, $Required_working_experience,
         $Required_education_limit,
         $status, $other_detail, $finalthumbnailImage, $serviceId
     );
 
     mysqli_stmt_execute($stmt1);
 
     // Update allads table
     $query2 = "UPDATE allads SET name=?, price='salary in here', status=? WHERE each_category_id=? AND category='job'";
     $stmt2 = mysqli_prepare($conn, $query2);
     if (!$stmt2) {
         throw new Exception("Error preparing statement for allads: " . mysqli_error($conn));
     }
 
     mysqli_stmt_bind_param($stmt2, 'sii', $job_ad_category, $status, $serviceId);
     mysqli_stmt_execute($stmt2);
 
     // Commit transaction
     mysqli_commit($conn);
     redirect($admin_panel_url, 'Service updated successfully.');
     exit;
 
 } catch (Exception $e) {
     // Rollback on error
     mysqli_rollback($conn);
     error_log("Update error: " . $e->getMessage());
     redirect($admin_panel_url, 'Error updating service: ' . $e->getMessage());
     exit;
 }
 exit;
 }

//handle education add

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['education_ad_category']) && !isset($_POST['educationupdateService'])) {

    $education_ad_category = $_POST['education_ad_category'];
    $product_price = validate($_POST['product_price']);
    $addcategory = 'education';
    $subject = validate($_POST['subject']);
    $distric=validate_string_string($_POST['distric']);

           $google_map_link = validate_string_url($_POST['google_map_link']);
  $education_ad_nearest_town = validate($_POST['education_ad_nearest_town']);
    $Address = validate($_POST['Address']);
    $other_detail = validate($_POST['other_detail']); 
    $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); // Fix escaped new lines
    $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");$status = isset($_POST['status']) ? '1' : '0';
    $selected_duration = $_POST['date_of_exp'];
    
    // Pricing logic
    $pricing = [
        'one_week' => 500.00,
        'two_week' => 750.00,
        'one_month' => 1000.00,
        'two_month' => 2000.00,
    ];
    if (!isset($pricing[$selected_duration])) die("Invalid duration selected.");
    $price = $pricing[$selected_duration];
    
    // Expiration date
    $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
    $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));
    
    // Temporary folders
    $tempThumbDir = "../admin/assets/uploads/temp_uploads/education/thumbnail/";
    $tempImagesDir = "../admin/assets/uploads/temp_uploads/education/add_images/";
    
        $directories = [$tempThumbDir, $tempImagesDir];
        foreach ($directories as $dir) {
            if (!file_exists($dir)) {
                mkdir($dir, 0755, true);
            }
        }    
    // Thumbnail upload
$thumbnailImage = null;
if (!empty($_FILES['thumbnailImage']['tmp_name'])) {
    if ($_FILES['thumbnailImage']['size'] > 2 * 1024 * 1024) { // 2MB in bytes
        throw new Exception('Thumbnail image must be less than 2MB.');
    }
    $thumbnailImage = secure_upload(
        $_FILES['thumbnailImage']['tmp_name'],
        $tempThumbDir,
        [
            'jpg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp'
        ]
    );
}
    
    // Additional images
$imagePaths = [];
$maxTotalSize = 12 * 1024 * 1024; // 12MB in bytes
$totalSize = 0;

if (!empty($_FILES['images']['tmp_name'][0])) {
    if (count($_FILES['images']['tmp_name']) > 10) {
        throw new Exception('You can upload a maximum of 10 images.');
    }
    foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        $fileSize = $_FILES['images']['size'][$key];
        $totalSize += $fileSize;
        if ($totalSize > $maxTotalSize) {
            throw new Exception('The total size of all images must not exceed 12MB.');
        }
        if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
            $imagePaths[] = secure_upload(
                $tmpName,
                $tempImagesDir,
                [
                    'jpg' => 'image/jpeg',
                    'png' => 'image/png',
                    'webp' => 'image/webp'
                ]
            );
        }
    }
}
    
    $_SESSION['pending_education'] = [
        'education_ad_category' => $education_ad_category,
        'subject' => $subject,
        'education_ad_nearest_town' => $education_ad_nearest_town,
        'Address' => $Address,
        'distric' => $distric,
        'google_map_link' => $google_map_link,
        'other_detail' => $other_detail,
        'status' => $status,
        'price' => $price,
        'product_price' => $product_price,
        'expirationDate' => $expirationDate,
        'publisher_id' => $publisher_id,
        'thumbnailImage' => $thumbnailImage,
        'images' => $imagePaths,
           'addcategory' => $addcategory,
    ];
    
    error_log("Pending education Data Before Redirect: " . print_r($_SESSION['pending_education'], true));
    header("Location: payment.php?addcategory=" . urldecode($addcategory));
    // Count the number of ads published by this publisher
    $query = "SELECT COUNT(*) as total FROM education WHERE publisher_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $publisher_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $adcount = $row['total'];
    
    // Decide whether to redirect to payment or success page
    if ($adcount >= 3) {
        header("Location: payment.php?addcategory=" . urlencode($addcategory));
        exit();
    } else {
        header("Location: education_payment_success.php?status=success");
        exit();
    }
    exit();
    
    }
    
    /**
    * Handle education update
    */
    
    
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['educationupdateService'])) {
    // Validate Input for update
    $serviceId = validate($_POST['education_ad_id']);
    $education_ad_category = validate($_POST['education_ad_category']);
    $subject = validate($_POST['subject']);
    $price = validate($_POST['price']);
    $distric=validate_string_string($_POST['distric']);

           $google_map_link = validate_string_url($_POST['google_map_link']);
  $education_ad_nearest_town = validate($_POST['education_ad_nearest_town']);
    $Address = validate($_POST['Address']);
    $status = isset($_POST['status']) ? '1' : '0';
    $other_detail = validate($_POST['other_detail']); 
    $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); // Fix escaped new lines
    $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
    
    // Get existing thumbnail path from database
    $queryFetchThumbnail = "SELECT education_ad_thumnail_image FROM education WHERE education_ad_id=?";
    $stmtFetchThumbnail = mysqli_prepare($conn, $queryFetchThumbnail);
    mysqli_stmt_bind_param($stmtFetchThumbnail, "i", $serviceId);
    mysqli_stmt_execute($stmtFetchThumbnail);
    mysqli_stmt_bind_result($stmtFetchThumbnail, $existingThumbnail);
    mysqli_stmt_fetch($stmtFetchThumbnail);
    mysqli_stmt_close($stmtFetchThumbnail);
    
    $finalthumbnailImage = $existingThumbnail ?? '';
    
    // Handle thumbnail image upload
    if (!empty($_FILES['thumbnailImage']['name'])) {
        $uploadedFile = $_FILES['thumbnailImage'];
        $imgFileType = strtolower(pathinfo($uploadedFile['name'], PATHINFO_EXTENSION));
    
        // Validate file type
        if (!in_array($imgFileType, ['jpg', 'jpeg', 'png'])) {
            redirect("$table.php", 'Error: Only JPG, JPEG, and PNG files are allowed.');
            exit;
        }
    
        // Set upload directory
        $uploadDir = "../admin/assets/uploads/education/thumbnail_image/";
        
        // Delete previous thumbnail if it exists
        if (!empty($existingThumbnail)) {
            // Convert database path to server path
            $thumbnailPath = str_replace('assets/uploads/', '../admin/assets/uploads/', $existingThumbnail);
            if (file_exists($thumbnailPath)) {
                if (!unlink($thumbnailPath)) {
                    error_log("Failed to delete old thumbnail: $thumbnailPath");
                }
            }
        }
    
        // Generate unique filename
        $filename = 'thumbnail_' . time() . '.' . $imgFileType;
        $newFilePath = $uploadDir . $filename;
    
        // Move uploaded file
        if (move_uploaded_file($uploadedFile['tmp_name'], $newFilePath)) {
            $finalthumbnailImage = "../admin/assets/uploads/education/thumbnail_image/" . $filename;
        } else {
            redirect("$table.php", 'Error: Failed to upload thumbnail image');
            exit;
        }
    }
    
    // Handle additional images
    $queryFetchImages = "SELECT education_ad_images FROM education WHERE education_ad_id=?";
    $stmtFetchImages = mysqli_prepare($conn, $queryFetchImages);
    mysqli_stmt_bind_param($stmtFetchImages, "i", $serviceId);
    mysqli_stmt_execute($stmtFetchImages);
    mysqli_stmt_bind_result($stmtFetchImages, $dbeducationImages);
    mysqli_stmt_fetch($stmtFetchImages);
    mysqli_stmt_close($stmtFetchImages);
    
    $educationImages = !empty($dbeducationImages) ? explode(',', $dbeducationImages) : [];
    
    // Process removed images
    $removedImages = isset($_POST['removedImages']) ? json_decode($_POST['removedImages'], true) : [];
    if (!is_array($removedImages)) {
        $removedImages = [];
    }
    
    // Delete physically removed images
    foreach ($removedImages as $removedImage) {
        $fullPath = "../admin/" . ltrim($removedImage, '/');
        if (file_exists($fullPath)) {
            if (!unlink($fullPath)) {
                error_log("Failed to delete image: $fullPath");
            }
        }
    }
    
    $updatedImages = array_diff($educationImages, $removedImages);
    
    // Handle new image uploads
    $uploadedImages = [];
    if (!empty($_FILES['fileImg']['name'][0])) {
        $uploadDir = "../admin/assets/uploads/education/add_images/";
        
        foreach ($_FILES['fileImg']['tmp_name'] as $key => $tmp_name) {
            $file_name = $_FILES['fileImg']['name'][$key];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            if (in_array($file_ext, ['jpg', 'jpeg', 'png'])) {
                $filename = 'img_' . time() . '_' . $key . '.' . $file_ext;
                $filePath = $uploadDir . $filename;
    
                if (move_uploaded_file($tmp_name, $filePath)) {
                    $uploadedImages[] = "../admin/assets/uploads/education/add_images/" . $filename;
                }
            }
        }
    }
    
    // Combine remaining and new images
    $finalImages = array_merge($updatedImages, $uploadedImages);
    $finalImagesString = implode(',', $finalImages);
    
    // Start database transaction
    mysqli_begin_transaction($conn);
    
    try {
        // Update education table
        $query1 = "UPDATE education SET 
            education_ad_category=?, education_ad_subject=?, price=?, district=?, google_map=?, education_ad_nearest_town=?, education_ad_address=?,
            status=?, education_ad_other_detail=?, education_ad_thumnail_image=?, education_ad_images=? 
            WHERE education_ad_id=?";
        
        $stmt1 = mysqli_prepare($conn, $query1);
        if (!$stmt1) {
            throw new Exception("Error preparing statement for education: " . mysqli_error($conn));
        }
    
        mysqli_stmt_bind_param(
            $stmt1,
            'sssssssssssi',
            $education_ad_category, $subject, $price, $distric, $google_map_link, $education_ad_nearest_town, $Address, 
           $status, $other_detail, $finalthumbnailImage, $finalImagesString, $serviceId
        );
    
        mysqli_stmt_execute($stmt1);
    
        // Update allads table
        $query2 = "UPDATE allads SET name=?, price=?, status=? WHERE each_category_id=? AND category='education'";
        $stmt2 = mysqli_prepare($conn, $query2);
        if (!$stmt2) {
            throw new Exception("Error preparing statement for allads: " . mysqli_error($conn));
        }
    
        mysqli_stmt_bind_param($stmt2, 'ssii', $education_ad_category, $price, $status, $serviceId);
        mysqli_stmt_execute($stmt2);
    
        // Commit transaction
        mysqli_commit($conn);
        redirect($admin_panel_url, 'Service updated successfully.');
        exit;
    
    } catch (Exception $e) {
        // Rollback on error
        mysqli_rollback($conn);
        error_log("Update error: " . $e->getMessage());
        redirect($admin_panel_url, 'Error updating service: ' . $e->getMessage());
        exit;
    }
    exit;
    }

    //handle agriculture
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['agriculture_ad_category']) && !isset($_POST['agricultureupdateagriculture'])) {

    $agriculture_ad_category = $_POST['agriculture_ad_category'];
    $name = validate($_POST['name']);
    $product_price = validate($_POST['product_price']);
    $agriculture_ad_brand = validate($_POST['agriculture_ad_brand']);
    $addcategory = 'agriculture';
    $distric=validate_string_string($_POST['distric']);

            $google_map_link = validate_string_url($_POST['google_map_link']);
    $agriculture_ad_nearest_town = validate($_POST['agriculture_ad_nearest_town']);
    $Address = validate($_POST['Address']);
    $other_detail = validate($_POST['other_detail']); 
    $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); // Fix escaped new lines
    $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");    $status = isset($_POST['status']) ? '1' : '0';
    $selected_duration = $_POST['date_of_exp'];
    
    // Pricing logic
    $pricing = [
        'one_week' => 500.00,
        'two_week' => 750.00,
        'one_month' => 1000.00,
        'two_month' => 2000.00,
    ];
    if (!isset($pricing[$selected_duration])) die("Invalid duration selected.");
    $price = $pricing[$selected_duration];
    
    // Expiration date
    $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
    $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));
    
    // Temporary folders
    $tempThumbDir = "../admin/assets/uploads/temp_uploads/agriculture/thumbnail/";
    $tempImagesDir = "../admin/assets/uploads/temp_uploads/agriculture/add_images/";
    
        $directories = [$tempThumbDir, $tempImagesDir];
        foreach ($directories as $dir) {
            if (!file_exists($dir)) {
                mkdir($dir, 0755, true);
            }
        }    
    // Thumbnail upload
$thumbnailImage = null;
if (!empty($_FILES['thumbnailImage']['tmp_name'])) {
    if ($_FILES['thumbnailImage']['size'] > 2 * 1024 * 1024) { // 2MB in bytes
        throw new Exception('Thumbnail image must be less than 2MB.');
    }
    $thumbnailImage = secure_upload(
        $_FILES['thumbnailImage']['tmp_name'],
        $tempThumbDir,
        [
            'jpg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp'
        ]
    );
}
    
    // Additional images
$imagePaths = [];
$maxTotalSize = 12 * 1024 * 1024; // 12MB in bytes
$totalSize = 0;

if (!empty($_FILES['images']['tmp_name'][0])) {
    if (count($_FILES['images']['tmp_name']) > 10) {
        throw new Exception('You can upload a maximum of 10 images.');
    }
    foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        $fileSize = $_FILES['images']['size'][$key];
        $totalSize += $fileSize;
        if ($totalSize > $maxTotalSize) {
            throw new Exception('The total size of all images must not exceed 12MB.');
        }
        if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
            $imagePaths[] = secure_upload(
                $tmpName,
                $tempImagesDir,
                [
                    'jpg' => 'image/jpeg',
                    'png' => 'image/png',
                    'webp' => 'image/webp'
                ]
            );
        }
    }
}
    
    $_SESSION['pending_agriculture'] = [
        'agriculture_ad_category' => $agriculture_ad_category,
        'name' => $name,
        'agriculture_ad_brand' => $agriculture_ad_brand,
        'agriculture_ad_nearest_town' => $agriculture_ad_nearest_town,
        'Address' => $Address,
        'distric' => $distric,
        'google_map_link' => $google_map_link,
        'other_detail' => $other_detail,
        'status' => $status,
        'price' => $price,
        'product_price' => $product_price,        
        'expirationDate' => $expirationDate,
        'publisher_id' => $publisher_id,
        'thumbnailImage' => $thumbnailImage,
        'images' => $imagePaths,
        'addcategory' => $addcategory,
    ];
    
    error_log("Pending agriculture Data Before Redirect: " . print_r($_SESSION['pending_agriculture'], true));
    header("Location: payment.php?addcategory=" . urldecode($addcategory));
    // Count the number of ads published by this publisher
    $query = "SELECT COUNT(*) as total FROM agriculture WHERE publisher_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $publisher_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $adcount = $row['total'];
    
    // Decide whether to redirect to payment or success page
    if ($adcount >= 3) {
        header("Location: payment.php?addcategory=" . urlencode($addcategory));
        exit();
    } else {
        header("Location: agriculture_payment_success.php?status=success");
        exit();
    }
    exit();
    
    }
    
    /**
    * Handle agriculture update
    */
    
    
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['agricultureupdateagriculture'])) {
    // Validate Input for update
    $agricultureId = validate($_POST['agriculture_ad_id']);
    $agriculture_ad_category = $_POST['agriculture_ad_category'];
    $name = validate($_POST['name']);
    $price = validate($_POST['price']);
    $distric=validate_string_string($_POST['distric']);

           $google_map_link = validate_string_url($_POST['google_map_link']);
    $agriculture_ad_brand = validate($_POST['agriculture_ad_brand']);
    $addcategory = 'agriculture';
    $agriculture_ad_nearest_town = validate($_POST['agriculture_ad_nearest_town']);
    $Address = validate($_POST['Address']);
    $other_detail = validate($_POST['other_detail']); 
    $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); // Fix escaped new lines
    $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");    $status = isset($_POST['status']) ? '1' : '0';
  
    // Get existing thumbnail path from database
    $queryFetchThumbnail = "SELECT agriculture_ad_thumnail_image FROM agriculture WHERE agriculture_ad_id=?";
    $stmtFetchThumbnail = mysqli_prepare($conn, $queryFetchThumbnail);
    mysqli_stmt_bind_param($stmtFetchThumbnail, "i", $agricultureId);
    mysqli_stmt_execute($stmtFetchThumbnail);
    mysqli_stmt_bind_result($stmtFetchThumbnail, $existingThumbnail);
    mysqli_stmt_fetch($stmtFetchThumbnail);
    mysqli_stmt_close($stmtFetchThumbnail);
    
    $finalthumbnailImage = $existingThumbnail ?? '';
    
    // Handle thumbnail image upload
    if (!empty($_FILES['thumbnailImage']['name'])) {
        $uploadedFile = $_FILES['thumbnailImage'];
        $imgFileType = strtolower(pathinfo($uploadedFile['name'], PATHINFO_EXTENSION));
    
        // Validate file type
        if (!in_array($imgFileType, ['jpg', 'jpeg', 'png'])) {
            redirect("$table.php", 'Error: Only JPG, JPEG, and PNG files are allowed.');
            exit;
        }
    
        // Set upload directory
        $uploadDir = "../admin/assets/uploads/agriculture/thumbnail_image/";
        
        // Delete previous thumbnail if it exists
        if (!empty($existingThumbnail)) {
            // Convert database path to server path
            $thumbnailPath = str_replace('assets/uploads/', '../admin/assets/uploads/', $existingThumbnail);
            if (file_exists($thumbnailPath)) {
                if (!unlink($thumbnailPath)) {
                    error_log("Failed to delete old thumbnail: $thumbnailPath");
                }
            }
        }
    
        // Generate unique filename
        $filename = 'thumbnail_' . time() . '.' . $imgFileType;
        $newFilePath = $uploadDir . $filename;
    
        // Move uploaded file
        if (move_uploaded_file($uploadedFile['tmp_name'], $newFilePath)) {
            $finalthumbnailImage = "../admin/assets/uploads/agriculture/thumbnail_image/" . $filename;
        } else {
            redirect("$table.php", 'Error: Failed to upload thumbnail image');
            exit;
        }
    }
    
    // Handle additional images
    $queryFetchImages = "SELECT agriculture_ad_images FROM agriculture WHERE agriculture_ad_id=?";
    $stmtFetchImages = mysqli_prepare($conn, $queryFetchImages);
    mysqli_stmt_bind_param($stmtFetchImages, "i", $agricultureId);
    mysqli_stmt_execute($stmtFetchImages);
    mysqli_stmt_bind_result($stmtFetchImages, $dbagricultureImages);
    mysqli_stmt_fetch($stmtFetchImages);
    mysqli_stmt_close($stmtFetchImages);
    
    $agricultureImages = !empty($dbagricultureImages) ? explode(',', $dbagricultureImages) : [];
    
    // Process removed images
    $removedImages = isset($_POST['removedImages']) ? json_decode($_POST['removedImages'], true) : [];
    if (!is_array($removedImages)) {
        $removedImages = [];
    }
    
    // Delete physically removed images
    foreach ($removedImages as $removedImage) {
        $fullPath = "../admin/" . ltrim($removedImage, '/');
        if (file_exists($fullPath)) {
            if (!unlink($fullPath)) {
                error_log("Failed to delete image: $fullPath");
            }
        }
    }
    
    $updatedImages = array_diff($agricultureImages, $removedImages);
    
    // Handle new image uploads
    $uploadedImages = [];
    if (!empty($_FILES['fileImg']['name'][0])) {
        $uploadDir = "../admin/assets/uploads/agriculture/add_images/";
        
        foreach ($_FILES['fileImg']['tmp_name'] as $key => $tmp_name) {
            $file_name = $_FILES['fileImg']['name'][$key];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            if (in_array($file_ext, ['jpg', 'jpeg', 'png'])) {
                $filename = 'img_' . time() . '_' . $key . '.' . $file_ext;
                $filePath = $uploadDir . $filename;
    
                if (move_uploaded_file($tmp_name, $filePath)) {
                    $uploadedImages[] = "../admin/assets/uploads/agriculture/add_images/" . $filename;
                }
            }
        }
    }
    
    // Combine remaining and new images
    $finalImages = array_merge($updatedImages, $uploadedImages);
    $finalImagesString = implode(',', $finalImages);
    
    // Start database transaction
    mysqli_begin_transaction($conn);
    
    try {
        // Update agriculture table
        $query1 = "UPDATE agriculture SET 
            agriculture_ad_category=?, name=?, price=?, district=?, google_map=?, agriculture_ad_brand=?, agriculture_ad_nearest_town=?, agriculture_ad_address=?,
            status=?, agriculture_ad_other_detail=?, agriculture_ad_thumnail_image=?, agriculture_ad_images=? 
            WHERE agriculture_ad_id=?";
        
        $stmt1 = mysqli_prepare($conn, $query1);
        if (!$stmt1) {
            throw new Exception("Error preparing statement for agriculture: " . mysqli_error($conn));
        }
    
        mysqli_stmt_bind_param(
            $stmt1,
            'ssssssssssssi',
            $agriculture_ad_category, $name, $price, $distric, $google_map_link, $agriculture_ad_brand, $agriculture_ad_nearest_town, $Address, 
           $status, $other_detail, $finalthumbnailImage, $finalImagesString, $agricultureId
        );
    
        mysqli_stmt_execute($stmt1);
    
        // Update allads table
        $query2 = "UPDATE allads SET name=?, price=?, status=? WHERE each_category_id=? AND category='agriculture'";
        $stmt2 = mysqli_prepare($conn, $query2);
        if (!$stmt2) {
            throw new Exception("Error preparing statement for allads: " . mysqli_error($conn));
        }
    
        mysqli_stmt_bind_param($stmt2, 'ssii', $agriculture_ad_category, $price, $status, $agricultureId);
        mysqli_stmt_execute($stmt2);
    
        // Commit transaction
        mysqli_commit($conn);
        redirect($admin_panel_url, 'agriculture updated successfully.');
        exit;
    
    } catch (Exception $e) {
        // Rollback on error
        mysqli_rollback($conn);
        error_log("Update error: " . $e->getMessage());
        redirect($admin_panel_url, 'Error updating agriculture: ' . $e->getMessage());
        exit;
    }
    exit;
    }

    //handle other
if ($_SERVER["REQUEST_METHOD"] === "POST" && !isset($_POST['otherupdateother'])) {

    $name = validate($_POST['name']);
    $product_price = validate($_POST['product_price']);
    $addcategory = 'other';
    $distric=validate_string_string($_POST['distric']);

            $google_map_link = validate_string_url($_POST['google_map_link']);
    $other_ad_nearest_town = validate($_POST['other_ad_nearest_town']);
    $Address = validate($_POST['Address']);
    $other_detail = validate($_POST['other_detail']); 
    $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); // Fix escaped new lines
    $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");    $status = isset($_POST['status']) ? '1' : '0';
    $selected_duration = $_POST['date_of_exp'];
    
    // Pricing logic
    $pricing = [
        'one_week' => 500.00,
        'two_week' => 750.00,
        'one_month' => 1000.00,
        'two_month' => 2000.00,
    ];
    if (!isset($pricing[$selected_duration])) die("Invalid duration selected.");
    $price = $pricing[$selected_duration];
    
    // Expiration date
    $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
    $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));
    
    // Temporary folders
    $tempThumbDir = "../admin/assets/uploads/temp_uploads/other/thumbnail/";
    $tempImagesDir = "../admin/assets/uploads/temp_uploads/other/add_images/";
    
        $directories = [$tempThumbDir, $tempImagesDir];
        foreach ($directories as $dir) {
            if (!file_exists($dir)) {
                mkdir($dir, 0755, true);
            }
        }    
    // Thumbnail upload
$thumbnailImage = null;
if (!empty($_FILES['thumbnailImage']['tmp_name'])) {
    if ($_FILES['thumbnailImage']['size'] > 2 * 1024 * 1024) { // 2MB in bytes
        throw new Exception('Thumbnail image must be less than 2MB.');
    }
    $thumbnailImage = secure_upload(
        $_FILES['thumbnailImage']['tmp_name'],
        $tempThumbDir,
        [
            'jpg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp'
        ]
    );
}
    
    // Additional images
$imagePaths = [];
$maxTotalSize = 12 * 1024 * 1024; // 12MB in bytes
$totalSize = 0;

if (!empty($_FILES['images']['tmp_name'][0])) {
    if (count($_FILES['images']['tmp_name']) > 10) {
        throw new Exception('You can upload a maximum of 10 images.');
    }
    foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        $fileSize = $_FILES['images']['size'][$key];
        $totalSize += $fileSize;
        if ($totalSize > $maxTotalSize) {
            throw new Exception('The total size of all images must not exceed 12MB.');
        }
        if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
            $imagePaths[] = secure_upload(
                $tmpName,
                $tempImagesDir,
                [
                    'jpg' => 'image/jpeg',
                    'png' => 'image/png',
                    'webp' => 'image/webp'
                ]
            );
        }
    }
}
    
    $_SESSION['pending_other'] = [
        'name' => $name,
        'other_ad_nearest_town' => $other_ad_nearest_town,
        'Address' => $Address,
        'distric' => $distric,
        'google_map_link' => $google_map_link,
        'other_detail' => $other_detail,
        'status' => $status,
        'price' => $price,
        'product_price' => $product_price,        
        'expirationDate' => $expirationDate,
        'publisher_id' => $publisher_id,
        'thumbnailImage' => $thumbnailImage,
        'images' => $imagePaths,
        'addcategory' => $addcategory,
    ];
    
    error_log("Pending other Data Before Redirect: " . print_r($_SESSION['pending_other'], true));
    header("Location: payment.php?addcategory=" . urldecode($addcategory));
    // Count the number of ads published by this publisher
    $query = "SELECT COUNT(*) as total FROM other WHERE publisher_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $publisher_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $adcount = $row['total'];
    
    // Decide whether to redirect to payment or success page
    if ($adcount >= 3) {
        header("Location: payment.php?addcategory=" . urlencode($addcategory));
        exit();
    } else {
        header("Location: other_payment_success.php?status=success");
        exit();
    }
    
    exit();
    
    }
    
    /**
    * Handle other update
    */
    
    
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['otherupdateother'])) {
    // Validate Input for update
    $otherId = validate($_POST['other_ad_id']);
    $name = validate($_POST['name']);
    $price = validate($_POST['price']);
    
    $addcategory = 'other';
    $distric=validate_string_string($_POST['distric']);

           $google_map_link = validate_string_url($_POST['google_map_link']);
  $other_ad_nearest_town = validate($_POST['other_ad_nearest_town']);
    $Address = validate($_POST['Address']);
    $other_detail = validate($_POST['other_detail']); 
    $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); // Fix escaped new lines
    $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");    $status = isset($_POST['status']) ? '1' : '0';
  
    // Get existing thumbnail path from database
    $queryFetchThumbnail = "SELECT other_ad_thumnail_image FROM other WHERE other_ad_id=?";
    $stmtFetchThumbnail = mysqli_prepare($conn, $queryFetchThumbnail);
    mysqli_stmt_bind_param($stmtFetchThumbnail, "i", $otherId);
    mysqli_stmt_execute($stmtFetchThumbnail);
    mysqli_stmt_bind_result($stmtFetchThumbnail, $existingThumbnail);
    mysqli_stmt_fetch($stmtFetchThumbnail);
    mysqli_stmt_close($stmtFetchThumbnail);
    
    $finalthumbnailImage = $existingThumbnail ?? '';
    
    // Handle thumbnail image upload
    if (!empty($_FILES['thumbnailImage']['name'])) {
        $uploadedFile = $_FILES['thumbnailImage'];
        $imgFileType = strtolower(pathinfo($uploadedFile['name'], PATHINFO_EXTENSION));
    
        // Validate file type
        if (!in_array($imgFileType, ['jpg', 'jpeg', 'png'])) {
            redirect("$table.php", 'Error: Only JPG, JPEG, and PNG files are allowed.');
            exit;
        }
    
        // Set upload directory
        $uploadDir = "../admin/assets/uploads/other/thumbnail_image/";
        
        // Delete previous thumbnail if it exists
        if (!empty($existingThumbnail)) {
            // Convert database path to server path
            $thumbnailPath = str_replace('assets/uploads/', '../admin/assets/uploads/', $existingThumbnail);
            if (file_exists($thumbnailPath)) {
                if (!unlink($thumbnailPath)) {
                    error_log("Failed to delete old thumbnail: $thumbnailPath");
                }
            }
        }
    
        // Generate unique filename
        $filename = 'thumbnail_' . time() . '.' . $imgFileType;
        $newFilePath = $uploadDir . $filename;
    
        // Move uploaded file
        if (move_uploaded_file($uploadedFile['tmp_name'], $newFilePath)) {
            $finalthumbnailImage = "../admin/assets/uploads/other/thumbnail_image/" . $filename;
        } else {
            redirect("$table.php", 'Error: Failed to upload thumbnail image');
            exit;
        }
    }
    
    // Handle additional images
    $queryFetchImages = "SELECT other_ad_images FROM other WHERE other_ad_id=?";
    $stmtFetchImages = mysqli_prepare($conn, $queryFetchImages);
    mysqli_stmt_bind_param($stmtFetchImages, "i", $otherId);
    mysqli_stmt_execute($stmtFetchImages);
    mysqli_stmt_bind_result($stmtFetchImages, $dbotherImages);
    mysqli_stmt_fetch($stmtFetchImages);
    mysqli_stmt_close($stmtFetchImages);
    
    $otherImages = !empty($dbotherImages) ? explode(',', $dbotherImages) : [];
    
    // Process removed images
    $removedImages = isset($_POST['removedImages']) ? json_decode($_POST['removedImages'], true) : [];
    if (!is_array($removedImages)) {
        $removedImages = [];
    }
    
    // Delete physically removed images
    foreach ($removedImages as $removedImage) {
        $fullPath = "../admin/" . ltrim($removedImage, '/');
        if (file_exists($fullPath)) {
            if (!unlink($fullPath)) {
                error_log("Failed to delete image: $fullPath");
            }
        }
    }
    
    $updatedImages = array_diff($otherImages, $removedImages);
    
    // Handle new image uploads
    $uploadedImages = [];
    if (!empty($_FILES['fileImg']['name'][0])) {
        $uploadDir = "../admin/assets/uploads/other/add_images/";
        
        foreach ($_FILES['fileImg']['tmp_name'] as $key => $tmp_name) {
            $file_name = $_FILES['fileImg']['name'][$key];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            if (in_array($file_ext, ['jpg', 'jpeg', 'png'])) {
                $filename = 'img_' . time() . '_' . $key . '.' . $file_ext;
                $filePath = $uploadDir . $filename;
    
                if (move_uploaded_file($tmp_name, $filePath)) {
                    $uploadedImages[] = "../admin/assets/uploads/other/add_images/" . $filename;
                }
            }
        }
    }
    
    // Combine remaining and new images
    $finalImages = array_merge($updatedImages, $uploadedImages);
    $finalImagesString = implode(',', $finalImages);
    
    // Start database transaction
    mysqli_begin_transaction($conn);
    
    try {
        // Update other table
        $query1 = "UPDATE other SET 
            name=?, price=?, district=?, google_map=?, other_ad_nearest_town=?, other_ad_address=?,
            status=?, other_ad_other_detail=?, other_ad_thumnail_image=?, other_ad_images=? 
            WHERE other_ad_id=?";
        
        $stmt1 = mysqli_prepare($conn, $query1);
        if (!$stmt1) {
            throw new Exception("Error preparing statement for other: " . mysqli_error($conn));
        }
    
        mysqli_stmt_bind_param(
            $stmt1,
            'ssssssssssi',
             $name, $price, $distric, $google_map_link, $other_ad_nearest_town, $Address, 
           $status, $other_detail, $finalthumbnailImage, $finalImagesString, $otherId
        );
    
        mysqli_stmt_execute($stmt1);
    
        // Update allads table
        $query2 = "UPDATE allads SET name=?, price=?, status=? WHERE each_category_id=? AND category='other'";
        $stmt2 = mysqli_prepare($conn, $query2);
        if (!$stmt2) {
            throw new Exception("Error preparing statement for allads: " . mysqli_error($conn));
        }
    
        mysqli_stmt_bind_param($stmt2, 'ssii', $name, $price, $status, $otherId);
        mysqli_stmt_execute($stmt2);
    
        // Commit transaction
        mysqli_commit($conn);
        redirect($admin_panel_url, 'other updated successfully.');
        exit;
    
    } catch (Exception $e) {
        // Rollback on error
        mysqli_rollback($conn);
        error_log("Update error: " . $e->getMessage());
        redirect($admin_panel_url, 'Error updating other: ' . $e->getMessage());
        exit;
    }
    exit;
    }


      ?>
        
      
      
      
      
      
      
    
    
    
    
    
    
    





