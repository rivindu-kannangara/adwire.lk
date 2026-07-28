<?php
include('sec.php');

// Validate GET parameters
$status = $_GET['status'] ?? null;
$publisher_id = isset($_GET['publisher_id']) ? (int)$_GET['publisher_id'] : null;
$admin_panel_url = "adminpanel.php";

if ($status === 'success') {

    if (!isset($_SESSION['pending_property'])) {
        redirect($admin_panel_url, "No property data found for listing.");
    }

    $propertyData = $_SESSION['pending_property'];

    $conn->begin_transaction();

    try {
        // Setup folders
        $imagesFinalDir = "../admin/assets/uploads/property/add_images/";
        $watermarkPath = 'watermark.png';

        if (!is_dir($imagesFinalDir)) {
            mkdir($imagesFinalDir, 0755, true);
        }

        // Move uploaded images
        $finalImages = [];
        if (!empty($propertyData['images'])) {
            foreach ($propertyData['images'] as $tempImgPath) {

                if (file_exists($tempImgPath)) {

                    $ext = pathinfo($tempImgPath, PATHINFO_EXTENSION);
                    $newName = uniqid('img_', true) . '.' . $ext;
                    $newPath = $imagesFinalDir . $newName;

                    if (!rename($tempImgPath, $newPath)) {
                        throw new Exception("Failed to move $tempImgPath");
                    }

                    // Watermarking
                    add_image_watermark($newPath, $watermarkPath);

                    $finalImages[] = $newPath;
                }
            }
        }

        // Convert arrays to comma strings
        $finalImagesString = implode(',', $finalImages);
        $mannual_facilities_last_inserting = implode(',', $propertyData['mannual_facilities_last'] ?? []);
        $auto_facilities_last_inserting    = implode(',', $propertyData['auto_facilities_last'] ?? []);
        
        // Generate slug
        $slug = generateSlug($propertyData['name'], $propertyData['distric']);
        $slug = makeUniqueSlug($slug, $conn);

        // Insert property
        $query = "INSERT INTO property 
            (property_ad_category, name, price, property_ad_Land_size, property_ad_Property_Size, district, google_map_lat, google_map_lng, google_map_address, google_map_place_name,
             property_ad_nearest_town, property_ad_address, property_ad_images, roomcount, kitchencount, bathroomcount, numberoffloor,
             mannual_facilities, auto_facilities, property_ad_other_detail, publisher_id, date_of_exp)
            VALUES ('Annex For Rent', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($query);
        if (!$stmt) {
            throw new Exception("Prepare error: " . $conn->error);
        }

        $stmt->bind_param(
            'sssssssssssssssssssss',
            $propertyData['name'],
            $propertyData['product_price'],
            $propertyData['property_ad_Land_size'],
            $propertyData['property_ad_Property_Size'],
            $propertyData['distric'],
            $propertyData['google_map_lat'],
            $propertyData['google_map_lng'],
            $propertyData['google_map_address'],
            $propertyData['google_map_place_name'],
            $propertyData['property_ad_nearest_town'],
            $propertyData['Address'],
            $finalImagesString,
            $propertyData['roomcount'],
            $propertyData['kitchencount'],
            $propertyData['bathroomcount'],
            $propertyData['number_of_floors'],
            $mannual_facilities_last_inserting,
            $auto_facilities_last_inserting,
            $propertyData['other_detail'],
            $propertyData['publisher_id'],
            $propertyData['expirationDate']
        );

        if (!$stmt->execute()) {
            throw new Exception("Insert error: " . $stmt->error);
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

        // Insert into allads
        $allads_query = "INSERT INTO allads (publisher_id, each_category_id, category, category_code, slug) 
                         VALUES (?, ?, 'Annexforrent', 'property', ?)";

        $allads_stmt = $conn->prepare($allads_query);
        if (!$allads_stmt) {
            throw new Exception("Prepare error (allads): " . $conn->error);
        }

        $allads_stmt->bind_param('iis',
            $propertyData['publisher_id'],
            $property_id, $slug
        );

        if (!$allads_stmt->execute()) {
            throw new Exception("Execution error (allads): " . $allads_stmt->error);
        }

        // Commit
        $conn->commit();

        // Clear session
        unset($_SESSION['pending_property']);

        redirect($admin_panel_url, "Annex For Rent Ad Listing Successful!");

    } catch (Exception $e) {

        $conn->rollback();

        foreach ($finalImages as $path) {
            if (file_exists($path)) unlink($path);
        }

        redirect($admin_panel_url, "Error processing payment: " . $e->getMessage());
    }

} else {

    // PAYMENT FAILED → Delete temp files
    if (isset($_SESSION['pending_property'])) {
        $propertyData = $_SESSION['pending_property'];

        if (!empty($propertyData['images'])) {
            foreach ($propertyData['images'] as $temp) {
                if (file_exists($temp)) unlink($temp);
            }
        }

        unset($_SESSION['pending_property']);
    }

    redirect($admin_panel_url, "Payment failed or canceled.");
}

?>
