<?php
include('sec.php');

// Validate GET parameters
$status = isset($_GET['status']) ? $_GET['status'] : null;
$publisher_id = isset($_GET['publisher_id']) ? (int)$_GET['publisher_id'] : null;

$admin_panel_url = "adminpanel.php";

// Only proceed if payment is successful
if ($status === 'success') {
    error_log("Payment Success - Publisher ID: $publisher_id");

    if (!isset($_SESSION['pending_pet'])) {
        redirect($admin_panel_url, "No pet data found for listing.");
    }

    $petData = $_SESSION['pending_pet'];
    $conn->begin_transaction();

    try {
        // File paths
        $imagesFinalDir = "../admin/assets/uploads/pet/add_images/";
        $watermarkPath = 'watermark.png';

        if (!is_dir($imagesFinalDir)) {
            if (!mkdir($imagesFinalDir, 0755, true)) {
                throw new Exception("Failed to create images directory");
            }
        }

        // Move and watermark images
        $finalImages = [];
        if (!empty($petData['images']) && is_array($petData['images'])) {
            foreach ($petData['images'] as $tempImgPath) {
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
        $slug = generateSlug($petData['name'], $petData['distric']);
        $slug = makeUniqueSlug($slug, $conn);

        // Insert into pet table
        $query = "INSERT INTO pet 
            (for_what, pet_prodouct, Accessory_name, name, price, district, google_map_lat, google_map_lng, google_map_address, google_map_place_name, pet_ad_nearest_town, pet_ad_address,
             accessory_condition, brand, pet_ad_images, 
             pet_ad_other_detail, publisher_id, date_of_exp)
            VALUES ('Pet Accessory','Pet Accessory', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($query);
        if (!$stmt) {
            throw new Exception("Error preparing pet statement: " . $conn->error);
        }

        $stmt->bind_param(
            'ssssssssssssssss',
            $petData['Accessory_name'],
            $petData['name'],
            $petData['product_price'],
            $petData['distric'],
            $petData['google_map_lat'],
            $petData['google_map_lng'],
            $petData['google_map_address'],
            $petData['google_map_place_name'],
            $petData['pet_ad_nearest_town'],
            $petData['Address'],
            $petData['condition'],
            $petData['brand'],
            $finalImagesString, // Comma-separated list of image paths
            $petData['other_detail'],
            $petData['publisher_id'],
            $petData['expirationDate']
        );

        if (!$stmt->execute()) {
            throw new Exception("Error inserting into pet table: " . $conn->error);
        }

        $pet_id = $conn->insert_id;

        // **UPDATE PHONE NUMBERS IN addpublisher TABLE**
        if (!empty($petData['phones']) && !empty($petData['phone_display'])) {
            $phone_update_query = "UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?";
            
            $phone_update_stmt = $conn->prepare($phone_update_query);
            if (!$phone_update_stmt) {
                throw new Exception("Prepare error (phone update): " . $conn->error);
            }
            
            $phone_update_stmt->bind_param('ssi',
                $petData['phones'],
                $petData['phone_display'],
                $petData['publisher_id']
            );
            
            if (!$phone_update_stmt->execute()) {
                throw new Exception("Phone update error: " . $phone_update_stmt->error);
            }
        }

        // Insert into allads table
        $allads_query = "INSERT INTO allads (publisher_id, each_category_id, category, category_code, slug) 
                             VALUES (?, ?,'pet_accessory','pet', ?)";
        $allads_stmt = $conn->prepare($allads_query);
        if (!$allads_stmt) {
            throw new Exception("MySQL prepare error (allads): " . $conn->error);
        }

        $allads_stmt->bind_param(
            'iis',
                $petData['publisher_id'], $pet_id , $slug
            );

        if (!$allads_stmt->execute()) {
            throw new Exception("MySQL execution error (allads): " . $conn->error);
        }

        // Commit transaction
        $conn->commit();

        // Clear session data
        unset($_SESSION['pending_pet']);
        
        // Redirect with success message
        redirect($admin_panel_url, "Pet Accessory Ad Listing Successful!");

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
    if (isset($_SESSION['pending_pet'])) {
        $petData = $_SESSION['pending_pet'];
        if (!empty($petData['thumbnailImage']) && file_exists($petData['thumbnailImage'])) {
            @unlink($petData['thumbnailImage']);
        }
        if (!empty($petData['images']) && is_array($petData['images'])) {
            foreach ($petData['images'] as $tempImage) {
                if (file_exists($tempImage)) {
                    @unlink($tempImage);
                }
            }
        }
        unset($_SESSION['pending_pet']);
    }
    
    redirect($admin_panel_url, "Payment failed or canceled.");
}

/**
 * Redirect with message
 */

?>