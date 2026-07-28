<?php
include('sec.php');

// Validate GET parameters
$status = isset($_GET['status']) ? $_GET['status'] : null;
$publisher_id = isset($_GET['publisher_id']) ? (int)$_GET['publisher_id'] : null;

$admin_panel_url = "adminpanel.php";

// Only proceed if payment is successful
if ($status === 'success') {
    error_log("Payment Success - Publisher ID: $publisher_id");

    if (!isset($_SESSION['pending_service'])) {
        redirect($admin_panel_url, "No service data found for listing.");
    }

    $serviceData = $_SESSION['pending_service'];
    $conn->begin_transaction();

    try {
        // File paths
        $imagesFinalDir = "../admin/assets/uploads/service/add_images/";
        $watermarkPath = 'watermark.png';

        if (!is_dir($imagesFinalDir)) {
            if (!mkdir($imagesFinalDir, 0755, true)) {
                throw new Exception("Failed to create images directory");
            }
        }

        // Move and watermark images
        $finalImages = [];
        if (!empty($serviceData['images']) && is_array($serviceData['images'])) {
            foreach ($serviceData['images'] as $tempImgPath) {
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
        $slug = generateSlug($serviceData['name'], $serviceData['distric']);
        $slug = makeUniqueSlug($slug, $conn);

        // Insert into service table
        $query = "INSERT INTO service 
            (service_ad_category, price, name, service_ad_Contact_number, district, google_map_lat, google_map_lng, google_map_address, google_map_place_name, service_ad_nearest_town, service_ad_address, 
             service_ad_images,
             service_ad_other_detail, publisher_id, date_of_exp)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";


        $stmt = $conn->prepare($query);
        if (!$stmt) {
            throw new Exception("Error preparing service statement: " . $conn->error);
        }

        $stmt->bind_param(
            'sssssssssssssss',
            $serviceData['service_ad_category'],
            $serviceData['product_price'],
            $serviceData['name'],
            $serviceData['Contact_number'],
            $serviceData['distric'],
            $serviceData['google_map_lat'],
            $serviceData['google_map_lng'],
            $serviceData['google_map_address'],
            $serviceData['google_map_place_name'],
            $serviceData['service_ad_nearest_town'],
            $serviceData['Address'],
            $finalImagesString, // Comma-separated list of image paths
            $serviceData['other_detail'],
            $serviceData['publisher_id'],
            $serviceData['expirationDate']
        );

        if (!$stmt->execute()) {
            throw new Exception("Error inserting into service table: " . $conn->error);
        }

        $service_id = $conn->insert_id;

        // **UPDATE PHONE NUMBERS IN addpublisher TABLE**
        if (!empty($serviceData['phones']) && !empty($serviceData['phone_display'])) {
            $phone_update_query = "UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?";
            
            $phone_update_stmt = $conn->prepare($phone_update_query);
            if (!$phone_update_stmt) {
                throw new Exception("Prepare error (phone update): " . $conn->error);
            }
            
            $phone_update_stmt->bind_param('ssi',
                $serviceData['phones'],
                $serviceData['phone_display'],
                $serviceData['publisher_id']
            );
            
            if (!$phone_update_stmt->execute()) {
                throw new Exception("Phone update error: " . $phone_update_stmt->error);
            }
        }

        // Insert into allads table
        $allads_query = "INSERT INTO allads (publisher_id, each_category_id, category, category_code, slug) 
                         VALUES (?, ?, 'service', 'service', ?)";
        $allads_stmt = $conn->prepare($allads_query);
        if (!$allads_stmt) {
            throw new Exception("MySQL prepare error (allads): " . $conn->error);
        }

        $allads_stmt->bind_param(
            'iis',
                $serviceData['publisher_id'], $service_id , $slug
            );

        if (!$allads_stmt->execute()) {
            throw new Exception("MySQL execution error (allads): " . $conn->error);
        }

        // Commit transaction
        $conn->commit();

        // Clear session data
        unset($_SESSION['pending_service']);
        
        // Redirect with success message
        redirect($admin_panel_url, "Service Ad Listing Successful!");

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
    if (isset($_SESSION['pending_service'])) {
        $serviceData = $_SESSION['pending_service'];
        if (!empty($serviceData['thumbnailImage']) && file_exists($serviceData['thumbnailImage'])) {
            @unlink($serviceData['thumbnailImage']);
        }
        if (!empty($serviceData['images']) && is_array($serviceData['images'])) {
            foreach ($serviceData['images'] as $tempImage) {
                if (file_exists($tempImage)) {
                    @unlink($tempImage);
                }
            }
        }
        unset($_SESSION['pending_service']);
    }
    
    redirect($admin_panel_url, "Payment failed or canceled.");
}

/**
 * Redirect with message
 */

?>