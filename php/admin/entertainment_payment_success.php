<?php
include('sec.php');

// Validate GET parameters
$status = isset($_GET['status']) ? $_GET['status'] : null;
$publisher_id = isset($_GET['publisher_id']) ? (int)$_GET['publisher_id'] : null;

$admin_panel_url = "adminpanel.php";

// Only proceed if payment is successful
if ($status === 'success') {
    error_log("Payment Success - Publisher ID: $publisher_id");

    if (!isset($_SESSION['pending_entertainment'])) {
        redirect($admin_panel_url, "No entertainment data found for listing.");
    }

    $entertainmentData = $_SESSION['pending_entertainment'];
    $conn->begin_transaction();

    try {
        // File paths
        $imagesFinalDir = "../admin/assets/uploads/entertainment/add_images/";
        $watermarkPath = 'watermark.png';

        // Create directories if they don't exist
        if (!is_dir($imagesFinalDir)) {
            if (!mkdir($imagesFinalDir, 0755, true)) {
                throw new Exception("Failed to create images directory");
            }
        }

        // Move and watermark images
        $finalImages = [];
        if (!empty($entertainmentData['images']) && is_array($entertainmentData['images'])) {
            foreach ($entertainmentData['images'] as $tempImgPath) {
                if (file_exists($tempImgPath)) {
                    $ext = pathinfo($tempImgPath, PATHINFO_EXTENSION);
                    $newName = uniqid('img_', true) . '.' . $ext;
                    $newPath = $imagesFinalDir . $newName;

                    if (!rename($tempImgPath, $newPath)) {
                        throw new Exception("Failed to move image: $tempImgPath");
                    }
                    
                    // Apply watermark
                    add_image_watermark($newPath, $watermarkPath);
                    $finalImages[] = $newPath;
                }
            }
        }
        $finalImagesString = implode(',', $finalImages);
        
        $slug = generateSlug($entertainmentData['name'], $entertainmentData['distric']);
        $slug = makeUniqueSlug($slug, $conn);

        // Insert into entertainment table
        $query = "INSERT INTO entertainment 
            (entertainment_ad_category, price, entertainment_ad_brand, name, district, google_map_lat, google_map_lng, google_map_address, google_map_place_name, entertainment_ad_nearest_town, entertainment_ad_address, 
             entertainment_ad_thumnail_image, entertainment_ad_images,
             entertainment_ad_other_detail, publisher_id, date_of_exp)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($query);
        if (!$stmt) {
            throw new Exception("Error preparing entertainment statement: " . $conn->error);
        }

        $stmt->bind_param(
            'ssssssssssssssss',
            $entertainmentData['entertainment_ad_category'],
            $entertainmentData['product_price'],
            $entertainmentData['entertainment_ad_brand'],
            $entertainmentData['name'],
            $entertainmentData['distric'],
            $entertainmentData['google_map_lat'],
            $entertainmentData['google_map_lng'],
            $entertainmentData['google_map_address'],
            $entertainmentData['google_map_place_name'],
            $entertainmentData['entertainment_ad_nearest_town'],
            $entertainmentData['Address'],
            $newThumbnailPath, // The new thumbnail path
            $finalImagesString, // Comma-separated list of image paths
            $entertainmentData['other_detail'],
            $entertainmentData['publisher_id'],
            $entertainmentData['expirationDate']
        );

        if (!$stmt->execute()) {
            throw new Exception("Error inserting into entertainment table: " . $conn->error);
        }

        $entertainment_id = $conn->insert_id;

        // **UPDATE PHONE NUMBERS IN addpublisher TABLE**
        if (!empty($entertainmentData['phones']) && !empty($entertainmentData['phone_display'])) {
            $phone_update_query = "UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?";
            
            $phone_update_stmt = $conn->prepare($phone_update_query);
            if (!$phone_update_stmt) {
                throw new Exception("Prepare error (phone update): " . $conn->error);
            }
            
            $phone_update_stmt->bind_param('ssi',
                $entertainmentData['phones'],
                $entertainmentData['phone_display'],
                $entertainmentData['publisher_id']
            );
            
            if (!$phone_update_stmt->execute()) {
                throw new Exception("Phone update error: " . $phone_update_stmt->error);
            }
        }

        // Insert into allads table
        $allads_query = "INSERT INTO allads (publisher_id, each_category_id, category, category_code, slug) 
                         VALUES (?, ?, 'entertainment', 'entertainment', ?)";
        $allads_stmt = $conn->prepare($allads_query);
        if (!$allads_stmt) {
            throw new Exception("MySQL prepare error (allads): " . $conn->error);
        }

        $allads_stmt->bind_param(
            'iis',
                $entertainmentData['publisher_id'], $entertainment_id, $slug
            );

        if (!$allads_stmt->execute()) {
            throw new Exception("MySQL execution error (allads): " . $conn->error);
        }

        // Commit transaction
        $conn->commit();

        // Clear session data
        unset($_SESSION['pending_entertainment']);
        
        // Redirect with success message
        redirect($admin_panel_url, "Entertainment Ad Listing Successful!");

    } catch (Exception $e) {
        // Roll back transaction
        $conn->rollback();
        
        // Clean up any moved files
        if (isset($newThumbnailPath) && file_exists($newThumbnailPath)) {
            @unlink($newThumbnailPath);
        }
        if (isset($finalImages) && is_array($finalImages)) {
            foreach ($finalImages as $imagePath) {
                if (file_exists($imagePath)) {
                    @unlink($imagePath);
                }
            }
        }
        
        error_log("Error in payment processing: " . $e->getMessage());
        redirect($admin_panel_url, "Error processing payment: " . $e->getMessage());
    }
} else {
    // Payment failed or canceled
    error_log("Payment failed or canceled for publisher ID: $publisher_id");
    
    // Clean up any temporary files that might have been uploaded
    if (isset($_SESSION['pending_entertainment'])) {
        $entertainmentData = $_SESSION['pending_entertainment'];
        if (!empty($entertainmentData['thumbnailImage']) && file_exists($entertainmentData['thumbnailImage'])) {
            @unlink($entertainmentData['thumbnailImage']);
        }
        if (!empty($entertainmentData['images']) && is_array($entertainmentData['images'])) {
            foreach ($entertainmentData['images'] as $tempImage) {
                if (file_exists($tempImage)) {
                    @unlink($tempImage);
                }
            }
        }
        unset($_SESSION['pending_entertainment']);
    }
    
    redirect($admin_panel_url, "Payment failed or canceled.");
}

/**
 * Redirect with message
 */

?>