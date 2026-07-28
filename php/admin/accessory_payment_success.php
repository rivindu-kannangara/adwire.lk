<?php
include('sec.php');

// Validate GET parameters
$status = isset($_GET['status']) ? $_GET['status'] : null;
$publisher_id = isset($_GET['publisher_id']) ? (int)$_GET['publisher_id'] : null;

$admin_panel_url = "adminpanel.php";

// Only proceed if payment is successful
if ($status === 'success') {
    error_log("Payment Success - Publisher ID: $publisher_id");

    if (!isset($_SESSION['pending_accessory'])) {
        redirect($admin_panel_url, "No accessory data found for listing.");
    }

    $accessoryData = $_SESSION['pending_accessory'];
    $conn->begin_transaction();

    try {
        // File paths
        $imagesFinalDir = "../admin/assets/uploads/accessory/add_images/";
        $watermarkPath = 'watermark.png';

        if (!is_dir($imagesFinalDir)) {
            if (!mkdir($imagesFinalDir, 0755, true)) {
                throw new Exception("Failed to create images directory");
            }
        }

        // Move and watermark images
        $finalImages = [];
        if (!empty($accessoryData['images']) && is_array($accessoryData['images'])) {
            foreach ($accessoryData['images'] as $tempImgPath) {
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
        $slug = generateSlug($accessoryData['name'], $accessoryData['distric']);
        $slug = makeUniqueSlug($slug, $conn);

        // Insert into accessory table
        $query = "INSERT INTO accessory 
             (accessory_ad_category, price, name, accessory_ad_brand, district,  google_map_lat, google_map_lng, google_map_address, google_map_place_name, accessory_ad_nearest_town, accessory_ad_address, 
             accessory_ad_thumnail_image, accessory_ad_images,
             accessory_ad_other_detail, publisher_id, date_of_exp)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($query);
        if (!$stmt) {
            throw new Exception("Error preparing accessory statement: " . $conn->error);
        }

        $stmt->bind_param(
            'ssssssssssssssss',
            $accessoryData['accessory_ad_category'],
            $accessoryData['product_price'],
            $accessoryData['name'],
            $accessoryData['accessory_ad_brand'],
            $accessoryData['distric'],
            $accessoryData['google_map_lat'],
            $accessoryData['google_map_lng'],
            $accessoryData['google_map_address'],
            $accessoryData['google_map_place_name'],
            $accessoryData['accessory_ad_nearest_town'],
            $accessoryData['Address'],
            $newThumbnailPath, // The new thumbnail path
            $finalImagesString, // Comma-separated list of image paths
            $accessoryData['other_detail'],
            $accessoryData['publisher_id'],
            $accessoryData['expirationDate']
        );

        if (!$stmt->execute()) {
            throw new Exception("Error inserting into accessory table: " . $conn->error);
        }

        $accessory_id = $conn->insert_id;

        // **UPDATE PHONE NUMBERS IN addpublisher TABLE**
        if (!empty($accessoryData['phones']) && !empty($accessoryData['phone_display'])) {
            $phone_update_query = "UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?";
            
            $phone_update_stmt = $conn->prepare($phone_update_query);
            if (!$phone_update_stmt) {
                throw new Exception("Prepare error (phone update): " . $conn->error);
            }
            
            $phone_update_stmt->bind_param('ssi',
                $accessoryData['phones'],
                $accessoryData['phone_display'],
                $accessoryData['publisher_id']
            );
            
            if (!$phone_update_stmt->execute()) {
                throw new Exception("Phone update error: " . $phone_update_stmt->error);
            }
        }

        // Insert into allads table
        $allads_query = "INSERT INTO allads (publisher_id, each_category_id, category, category_code,slug) 
                         VALUES (?, ?, 'accessory', 'accessory',?)";
                         
        $allads_stmt = $conn->prepare($allads_query);
        if (!$allads_stmt) {
            throw new Exception("MySQL prepare error (allads): " . $conn->error);
        }

        $allads_stmt->bind_param(
            'iis',
            $accessoryData['publisher_id'], $accessory_id,$slug
        );
        if (!$allads_stmt->execute()) {
            throw new Exception("MySQL execution error (allads): " . $conn->error);
        }

        // Commit transaction
        $conn->commit();

        // Clear session data
        unset($_SESSION['pending_accessory']);
        
        // Redirect with success message
        redirect($admin_panel_url, "Accessory Ad Listing Successful!");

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
    if (isset($_SESSION['pending_accessory'])) {
        $accessoryData = $_SESSION['pending_accessory'];
        if (!empty($accessoryData['thumbnailImage']) && file_exists($accessoryData['thumbnailImage'])) {
            @unlink($accessoryData['thumbnailImage']);
        }
        if (!empty($accessoryData['images']) && is_array($accessoryData['images'])) {
            foreach ($accessoryData['images'] as $tempImage) {
                if (file_exists($tempImage)) {
                    @unlink($tempImage);
                }
            }
        }
        unset($_SESSION['pending_accessory']);
    }
    
    redirect($admin_panel_url, "Payment failed or canceled.");
}

/**
 * Redirect with message
 */

?>