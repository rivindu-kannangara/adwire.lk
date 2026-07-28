<?php
include('sec.php');

// Validate GET parameters
$status = isset($_GET['status']) ? $_GET['status'] : null;
$publisher_id = isset($_GET['publisher_id']) ? (int)$_GET['publisher_id'] : null;

$admin_panel_url = "adminpanel.php";

// Only proceed if payment is successful
if ($status === 'success') {
    error_log("Payment Success - Publisher ID: $publisher_id");

    if (!isset($_SESSION['pending_vehicle'])) {
        redirect($admin_panel_url, "No vehicle data found for listing.");
    }

    $vehicleData = $_SESSION['pending_vehicle'];
    $conn->begin_transaction();

    try {
        // File paths
        $imagesFinalDir = "../admin/assets/uploads/vehicle/add_images/";
        $watermarkPath = 'watermark.png';


        if (!is_dir($imagesFinalDir)) {
            if (!mkdir($imagesFinalDir, 0755, true)) {
                throw new Exception("Failed to create images directory");
            }
        }


        // Move and watermark images
        $finalImages = [];
        
        if (!empty($vehicleData['images']) && is_array($vehicleData['images'])) {
            
            // --- FIX 1: Sort the array keys to ensure 0, 1, 2... order ---
            ksort($vehicleData['images']); 
        
            foreach ($vehicleData['images'] as $index => $tempImgPath) {
                if (file_exists($tempImgPath)) {
                    $ext = pathinfo($tempImgPath, PATHINFO_EXTENSION);
                    
                    // --- FIX 2: Include the index in the filename (optional but helpful) ---
                    // This makes it visually obvious in the folder which one is first
                    $newName = 'img_' . $index . '_' . uniqid() . '.' . $ext;
                    $newPath = $imagesFinalDir . $newName;
        
                    if (!rename($tempImgPath, $newPath)) {
                        throw new Exception("Failed to move image: $tempImgPath");
                    }
                    
                    // Apply watermark
                    add_image_watermark($newPath, $watermarkPath);
                    
                    // --- FIX 3: Force the position in the final array ---
                    $finalImages[$index] = $newPath;
                }
            }
            
            // Optional: Re-sort final array to be safe before DB insertion
            ksort($finalImages);
        }
        $finalImagesString = implode(',', $finalImages);
        $mannual_facilities_last_inserting = implode(',', $vehicleData['mannual_facilities_last'] ?? []);
        $auto_facilities_last_inserting    = implode(',', $vehicleData['auto_facilities_last'] ?? []);
        
        // Generate slug
        $slug = generateSlug($vehicleData['name'], $vehicleData['distric']);
        $slug = makeUniqueSlug($slug, $conn);
        
        
        // Insert into vehicle table
        $query = "INSERT INTO vehicle 
            (for_what, vehicle_ad_category, name, model, vehicle_ad_brand, Fuel_Type, Vehicle_Edition, price, district, google_map_lat, google_map_lng, google_map_address, google_map_place_name, vehicle_ad_nearest_town, vehicle_ad_address, 
             vehicle_ad_manufactured_year, vehicle_ad_condition, vehicle_ad_engine_capasity, vehicle_ad_milages, 
             vehicle_ad_transmission, vehicle_ad_images, vehicle_ad_color, mannual_facilities, auto_facilities,
             vehicle_ad_other_detail, publisher_id, date_of_exp)
            VALUES ('Vehicle For Sale',?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($query);
        if (!$stmt) {
            throw new Exception("Error preparing vehicle statement: " . $conn->error);
        }

        $stmt->bind_param(
            'ssssssssssssssssssssssssss',
            $vehicleData['vehicle_ad_category'],
            $vehicleData['name'],
            $vehicleData['model'],
            $vehicleData['brand'],
            $vehicleData['fuel_type'],
            $vehicleData['Vehicle_Edition'],
            $vehicleData['product_price'],
            $vehicleData['distric'],
            $vehicleData['google_map_lat'],
            $vehicleData['google_map_lng'],
            $vehicleData['google_map_address'],
            $vehicleData['google_map_place_name'],
            $vehicleData['vehicle_ad_nearest_town'],
            $vehicleData['Address'],
            $vehicleData['manufactured_year'],
            $vehicleData['condition'],
            $vehicleData['engine_capacity'],
            $vehicleData['Mileages'],
            $vehicleData['transmission'],
            $finalImagesString,
            $vehicleData['colour'],
            $mannual_facilities_last_inserting,
            $auto_facilities_last_inserting,
            $vehicleData['other_detail'],
            $vehicleData['publisher_id'],
            $vehicleData['expirationDate']
        );

        if (!$stmt->execute()) {
            throw new Exception("Error inserting into vehicle table: " . $conn->error);
        }

        $vehicle_id = $conn->insert_id;

        // **UPDATE PHONE NUMBERS IN addpublisher TABLE**
        if (!empty($vehicleData['phones']) && !empty($vehicleData['phone_display'])) {
            $phone_update_query = "UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?";
            
            $phone_update_stmt = $conn->prepare($phone_update_query);
            if (!$phone_update_stmt) {
                throw new Exception("Prepare error (phone update): " . $conn->error);
            }
            
            $phone_update_stmt->bind_param('ssi',
                $vehicleData['phones'],
                $vehicleData['phone_display'],
                $vehicleData['publisher_id']
            );
            
            if (!$phone_update_stmt->execute()) {
                throw new Exception("Phone update error: " . $phone_update_stmt->error);
            }
        }

        // Insert into allads table
        $allads_query = "INSERT INTO allads (publisher_id, each_category_id, category, category_code, slug) 
                         VALUES (?, ?, 'vehicle', 'vehicle', ?)";
        $allads_stmt = $conn->prepare($allads_query);
        if (!$allads_stmt) {
            throw new Exception("MySQL prepare error (allads): " . $conn->error);
        }

        $allads_stmt->bind_param(
            'iis',
            $vehicleData['publisher_id'], $vehicle_id, $slug
        );

        if (!$allads_stmt->execute()) {
            throw new Exception("MySQL execution error (allads): " . $conn->error);
        }

        // Commit transaction
        $conn->commit();

        // Clear session data
        unset($_SESSION['pending_vehicle']);
        
        // Redirect with success message
        redirect($admin_panel_url, "Vehicle For Sale Ad Listing Successful!");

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
    if (isset($_SESSION['pending_vehicle'])) {
        $vehicleData = $_SESSION['pending_vehicle'];
        if (!empty($vehicleData['thumbnailImage']) && file_exists($vehicleData['thumbnailImage'])) {
            @unlink($vehicleData['thumbnailImage']);
        }
        if (!empty($vehicleData['images']) && is_array($vehicleData['images'])) {
            foreach ($vehicleData['images'] as $tempImage) {
                if (file_exists($tempImage)) {
                    @unlink($tempImage);
                }
            }
        }
        unset($_SESSION['pending_vehicle']);
    }
    
    redirect($admin_panel_url, "Payment failed or canceled.");
}

/**
 * Redirect with message
 */

?>