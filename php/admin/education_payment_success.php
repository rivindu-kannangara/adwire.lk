<?php
include('sec.php');

// Validate GET parameters
$status = isset($_GET['status']) ? $_GET['status'] : null;
$publisher_id = isset($_GET['publisher_id']) ? (int)$_GET['publisher_id'] : null;

$admin_panel_url = "adminpanel.php";

// Only proceed if payment is successful
if ($status === 'success') {
    error_log("Payment Success - Publisher ID: $publisher_id");

    if (!isset($_SESSION['pending_education'])) {
        redirect($admin_panel_url, "No education data found for listing.");
    }

    $educationData = $_SESSION['pending_education'];
    $conn->begin_transaction();

    try {
        // File paths
        $imagesFinalDir = "../admin/assets/uploads/education/add_images/";
        $watermarkPath = 'watermark.png';

        if (!is_dir($imagesFinalDir)) {
            if (!mkdir($imagesFinalDir, 0755, true)) {
                throw new Exception("Failed to create images directory");
            }
        }

        // Move and watermark images
        $finalImages = [];
        if (!empty($educationData['images']) && is_array($educationData['images'])) {
            foreach ($educationData['images'] as $tempImgPath) {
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
        
        $slug = generateSlug($educationData['name'], $educationData['distric']);
        $slug = makeUniqueSlug($slug, $conn);

        // Insert into education table
        $query = "INSERT INTO education 
            (education_ad_category, name, price, education_ad_subject, district, google_map_lat, google_map_lng, google_map_address, google_map_place_name, education_ad_nearest_town, education_ad_address, 
             education_ad_thumnail_image, education_ad_images, 
             education_ad_other_detail, publisher_id, date_of_exp)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($query);
        if (!$stmt) {
            throw new Exception("Error preparing education statement: " . $conn->error);
        }

        $stmt->bind_param(
            'ssssssssssssssss',
            $educationData['education_ad_category'],
            $educationData['name'],
            $educationData['product_price'],
            $educationData['subject'],
            $educationData['distric'],
            $educationData['google_map_lat'],
            $educationData['google_map_lng'],
            $educationData['google_map_address'],
            $educationData['google_map_place_name'],
            $educationData['education_ad_nearest_town'],
            $educationData['Address'],
            $newThumbnailPath, // The new thumbnail path
            $finalImagesString, // Comma-separated list of image paths
            $educationData['other_detail'],
            $educationData['publisher_id'],
            $educationData['expirationDate']
        );

        if (!$stmt->execute()) {
            throw new Exception("Error inserting into education table: " . $conn->error);
        }

        $education_id = $conn->insert_id;

        // **UPDATE PHONE NUMBERS IN addpublisher TABLE**
        if (!empty($educationData['phones']) && !empty($educationData['phone_display'])) {
            $phone_update_query = "UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?";
            
            $phone_update_stmt = $conn->prepare($phone_update_query);
            if (!$phone_update_stmt) {
                throw new Exception("Prepare error (phone update): " . $conn->error);
            }
            
            $phone_update_stmt->bind_param('ssi',
                $educationData['phones'],
                $educationData['phone_display'],
                $educationData['publisher_id']
            );
            
            if (!$phone_update_stmt->execute()) {
                throw new Exception("Phone update error: " . $phone_update_stmt->error);
            }
        }

        // Insert into allads table
        $allads_query = "INSERT INTO allads (publisher_id, each_category_id, category, category_code, slug) 
                         VALUES (?, ?, 'education', 'education', ?)";
        $allads_stmt = $conn->prepare($allads_query);
        if (!$allads_stmt) {
            throw new Exception("MySQL prepare error (allads): " . $conn->error);
        }

        $allads_stmt->bind_param(
            'iis',
                $educationData['publisher_id'], $education_id, $slug
            );

        if (!$allads_stmt->execute()) {
            throw new Exception("MySQL execution error (allads): " . $conn->error);
        }

        // Commit transaction
        $conn->commit();

        // Clear session data
        unset($_SESSION['pending_education']);
        
        // Redirect with success message
        redirect($admin_panel_url, "Education Ad Listing Successful!");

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
    if (isset($_SESSION['pending_education'])) {
        $educationData = $_SESSION['pending_education'];
        if (!empty($educationData['thumbnailImage']) && file_exists($educationData['thumbnailImage'])) {
            @unlink($educationData['thumbnailImage']);
        }
        if (!empty($educationData['images']) && is_array($educationData['images'])) {
            foreach ($educationData['images'] as $tempImage) {
                if (file_exists($tempImage)) {
                    @unlink($tempImage);
                }
            }
        }
        unset($_SESSION['pending_education']);
    }
    
    redirect($admin_panel_url, "Payment failed or canceled.");
}

/**
 * Redirect with message
 */

?>