<?php
include('sec.php');

// Validate GET parameters
$status = isset($_GET['status']) ? $_GET['status'] : null;
$publisher_id = isset($_GET['publisher_id']) ? (int)$_GET['publisher_id'] : null;

$admin_panel_url = "adminpanel.php";

// Only proceed if payment is successful
if ($status === 'success') {
    error_log("Payment Success - Publisher ID: $publisher_id");

    if (!isset($_SESSION['pending_property'])) {
        redirect($admin_panel_url, "No property data found for listing.");
    }

    $propertyData = $_SESSION['pending_property'];
    $conn->begin_transaction();

    try {
        // File paths
        $thumbFinalDir = "../admin/assets/uploads/property/thumbnail_image/";
        $imagesFinalDir = "../admin/assets/uploads/property/add_images/";
        $watermarkPath = 'watermark.png';

        // Create directories if they don't exist
       if (!is_dir($thumbFinalDir)){
            if (!mkdir($thumbFinalDir, 0755, true)) {
                throw new Exception("Failed to create thumbnail directory");
            }
        }
        if (!is_dir($imagesFinalDir)) {
            if (!mkdir($imagesFinalDir, 0755, true)) {
                throw new Exception("Failed to create images directory");
            }
        }

        // Move thumbnail
        $newThumbnailPath = null;
        if (!empty($propertyData['thumbnailImage']) && file_exists($propertyData['thumbnailImage'])) {
            $ext = pathinfo($propertyData['thumbnailImage'], PATHINFO_EXTENSION);
            $newName = uniqid('thumb_', true) . '.' . $ext;
            $newPath = $thumbFinalDir . $newName;
            
            if (!rename($propertyData['thumbnailImage'], $newPath)) {
                throw new Exception("Failed to move thumbnail image");
            }
            $newThumbnailPath = $newPath;
        }

        // Move and watermark images
        $finalImages = [];
        if (!empty($propertyData['images']) && is_array($propertyData['images'])) {
            foreach ($propertyData['images'] as $tempImgPath) {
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
        $slug = generateSlug($propertyData['name'], $propertyData['distric']);
        $slug = makeUniqueSlug($slug, $conn);

        // Insert into property table
        $query = "INSERT INTO property 
            (property_ad_category, name, price, property_ad_Land_size, property_ad_Property_Size, district, google_map, property_ad_nearest_town, property_ad_address, 
             property_ad_thumnail_image, property_ad_images, 
             property_ad_other_detail, publisher_id, date_of_exp)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($query);
        if (!$stmt) {
            throw new Exception("Error preparing property statement: " . $conn->error);
        }

        $stmt->bind_param(
            'ssssssssssssss',
            $propertyData['property_ad_category'],
            $propertyData['name'],
            $propertyData['product_price'],
            $propertyData['property_ad_Land_size'],
            $propertyData['property_ad_Property_Size'],
            $propertyData['distric'],
            $propertyData['google_map_link'],
            $propertyData['property_ad_nearest_town'],
            $propertyData['Address'],
            $newThumbnailPath, // The new thumbnail path
            $finalImagesString, // Comma-separated list of image paths
            $propertyData['other_detail'],
            $propertyData['publisher_id'],
            $propertyData['expirationDate']
        );

        if (!$stmt->execute()) {
            throw new Exception("Error inserting into property table: " . $conn->error);
        }

        $property_id = $conn->insert_id;

        // **UPDATE PHONE NUMBERS IN addpublisher TABLE**
        if (!empty($propertyData['phones']) && !empty($propertyData['phone_display'])) {
            $phone_update_query = "UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?";
            
            $phone_update_stmt = $conn->prepare($phone_update_query);
            if (!$phone_update_stmt) {
                throw new Exception("Prepare error (phone update): " . $conn->error);
            }
            
            $phone_update_stmt->bind_param('ssi',
                $propertyData['phones'],
                $propertyData['phone_display'],
                $propertyData['publisher_id']
            );
            
            if (!$phone_update_stmt->execute()) {
                throw new Exception("Phone update error: " . $phone_update_stmt->error);
            }
        }

        // Insert into allads table
        $allads_query = "INSERT INTO allads (publisher_id, each_category_id, category, name, price, thumbnailimage, date_of_exp, category_code) 
                             VALUES (?, ?, 'Properties', ?, ?, ?, ?, 'property')";

        $allads_stmt = $conn->prepare($allads_query);
        if (!$allads_stmt) {
            throw new Exception("MySQL prepare error (allads): " . $conn->error);
        }

        $allads_stmt->bind_param(
             'iissss',
                $propertyData['publisher_id'], $property_id, $propertyData['name'], $propertyData['product_price'], $newThumbnailPath,
                $propertyData['expirationDate']
            );

        if (!$allads_stmt->execute()) {
            throw new Exception("MySQL execution error (allads): " . $conn->error);
        }

        // Commit transaction
        $conn->commit();

        // Clear session data
        unset($_SESSION['pending_property']);
        
        // Redirect with success message
        redirect($admin_panel_url, "Property Ad Listing Successful!");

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
    if (isset($_SESSION['pending_property'])) {
        $propertyData = $_SESSION['pending_property'];
        if (!empty($propertyData['thumbnailImage']) && file_exists($propertyData['thumbnailImage'])) {
            @unlink($propertyData['thumbnailImage']);
        }
        if (!empty($propertyData['images']) && is_array($propertyData['images'])) {
            foreach ($propertyData['images'] as $tempImage) {
                if (file_exists($tempImage)) {
                    @unlink($tempImage);
                }
            }
        }
        unset($_SESSION['pending_property']);
    }
    
    redirect($admin_panel_url, "Payment failed or canceled.");
}

/**
 * Redirect with message
 */

?>