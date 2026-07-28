<?php
include('sec.php');

// Validate GET parameters
$status = isset($_GET['status']) ? $_GET['status'] : null;
$publisher_id = isset($_GET['publisher_id']) ? (int)$_GET['publisher_id'] : null;

$admin_panel_url = "adminpanel.php";

// Only proceed if payment is successful
if ($status === 'success') {
    error_log("Payment Success - Publisher ID: $publisher_id");

    if (!isset($_SESSION['pending_agriculture'])) {
        redirect($admin_panel_url, "No agriculture data found for listing.");
    }

    $agricultureData = $_SESSION['pending_agriculture'];
    $conn->begin_transaction();

    try {
        // File paths
        $imagesFinalDir = "../admin/assets/uploads/agriculture/add_images/";
        $watermarkPath = 'watermark.png';

        if (!is_dir($imagesFinalDir)) {
            if (!mkdir($imagesFinalDir, 0755, true)) {
                throw new Exception("Failed to create images directory");
            }
        }

        // Move and watermark images
        $finalImages = [];
        if (!empty($agricultureData['images']) && is_array($agricultureData['images'])) {
            foreach ($agricultureData['images'] as $tempImgPath) {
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
        
        // Generate slug
        $slug = generateSlug($agricultureData['name'], $agricultureData['distric']);
        $slug = makeUniqueSlug($slug, $conn);

        // Insert into agriculture table
        $query = "INSERT INTO agriculture 
            (agriculture_ad_category, price, name, agriculture_ad_brand, district, google_map_lat, google_map_lng, google_map_address, google_map_place_name, agriculture_ad_nearest_town, agriculture_ad_address, 
             agriculture_ad_thumnail_image, agriculture_ad_images,
             agriculture_ad_other_detail, publisher_id, date_of_exp)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($query);
        if (!$stmt) {
            throw new Exception("Error preparing agriculture statement: " . $conn->error);
        }

        $stmt->bind_param(
            'ssssssssssssssss',
            $agricultureData['agriculture_ad_categories'],
            $agricultureData['product_price'],
            $agricultureData['name'],
            $agricultureData['agriculture_ad_brand'],
            $agricultureData['distric'],
            $agricultureData['google_map_lat'],
            $agricultureData['google_map_lng'],
            $agricultureData['google_map_address'],
            $agricultureData['google_map_place_name'],
            $agricultureData['agriculture_ad_nearest_town'],
            $agricultureData['Address'],
            $newThumbnailPath, // The new thumbnail path
            $finalImagesString, // Comma-separated list of image paths
            $agricultureData['other_detail'],
            $agricultureData['publisher_id'],
            $agricultureData['expirationDate']
        );

        if (!$stmt->execute()) {
            throw new Exception("Error inserting into agriculture table: " . $conn->error);
        }

        $agriculture_id = $conn->insert_id;

        // **UPDATE PHONE NUMBERS IN addpublisher TABLE**
        if (!empty($agricultureData['phones']) && !empty($agricultureData['phone_display'])) {
            $phone_update_query = "UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?";
            
            $phone_update_stmt = $conn->prepare($phone_update_query);
            if (!$phone_update_stmt) {
                throw new Exception("Prepare error (phone update): " . $conn->error);
            }
            
            $phone_update_stmt->bind_param('ssi',
                $agricultureData['phones'],
                $agricultureData['phone_display'],
                $agricultureData['publisher_id']
            );
            
            if (!$phone_update_stmt->execute()) {
                throw new Exception("Phone update error: " . $phone_update_stmt->error);
            }
        }

        // Insert into allads table
        $allads_query = "INSERT INTO allads (publisher_id, each_category_id, category, category_code,slug) 
                         VALUES (?, ?, 'agriculture', 'agriculture',?)";

        $allads_stmt = $conn->prepare($allads_query);
        if (!$allads_stmt) {
            throw new Exception("MySQL prepare error (allads): " . $conn->error);
        }

        $allads_stmt->bind_param(
            'iis',
                $agricultureData['publisher_id'], $agriculture_id, $slug
            );

        if (!$allads_stmt->execute()) {
            throw new Exception("MySQL execution error (allads): " . $conn->error);
        }

        // Commit transaction
        $conn->commit();

        // Clear session data
        unset($_SESSION['pending_agriculture']);
        
        // Redirect with success message
        redirect($admin_panel_url, "Agriculture Ad Listing Successful!");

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
    if (isset($_SESSION['pending_agriculture'])) {
        $agricultureData = $_SESSION['pending_agriculture'];
        if (!empty($agricultureData['thumbnailImage']) && file_exists($agricultureData['thumbnailImage'])) {
            @unlink($agricultureData['thumbnailImage']);
        }
        if (!empty($agricultureData['images']) && is_array($agricultureData['images'])) {
            foreach ($agricultureData['images'] as $tempImage) {
                if (file_exists($tempImage)) {
                    @unlink($tempImage);
                }
            }
        }
        unset($_SESSION['pending_agriculture']);
    }
    
    redirect($admin_panel_url, "Payment failed or canceled.");
}

/**
 * Redirect with message
 */

?>