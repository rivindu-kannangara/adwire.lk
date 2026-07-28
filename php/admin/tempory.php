<?php

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['otherupdateService'])) {
    try {
        $conn->begin_transaction();
        $serviceId = validate_int($_POST['other_ad_id']);
        $product_price = validate_string($_POST['product_price']);
        $name = validate_string($_POST['name']);
        $other_ad_brand = validate_string($_POST['other_ad_brand']);
        $distric = validate_string($_POST['distric']);
        $google_map_link = validate_url($_POST['google_map_link']);
        $other_ad_nearest_town = validate_string($_POST['other_ad_nearest_town']);
        $Address = validate_string($_POST['Address']);
        $status = isset($_POST['status']) ? '1' : '0';

        $other_detail = validate_string($_POST['other_detail']);
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail);
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");

        // Get existing thumbnail path
        $stmtThumb = $conn->prepare("SELECT other_ad_thumnail_image, other_ad_images FROM other WHERE other_ad_id = ?");
        $stmtThumb->bind_param("i", $serviceId);
        $stmtThumb->execute();
        $stmtThumb->bind_result($existingThumbnail, $existingImages);
        $stmtThumb->fetch();
        $stmtThumb->close();

        $finalthumbnailImage = $existingThumbnail ?? '';
        
        $existingImageArray = $existingImages ? explode(',', $existingImages) : [];

        // Handle Thumbnail Upload

        if (!empty($_FILES['thumbnailImage']['tmp_name'])) {
            $allowedMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
            $finalthumbnailImage = secure_upload($_FILES['thumbnailImage']['tmp_name'], "../admin/assets/uploads/other/thumbnail_image/", $allowedMime);

            // Delete old thumbnail
            if (!empty($existingThumbnail)) {
                $oldPath = str_replace("assets/uploads/", "../admin/assets/uploads/", $existingThumbnail);
                if (file_exists($oldPath)) @unlink($oldPath);
            }

            // Convert to relative path
            $finalthumbnailImage = str_replace("../admin/", "../admin/", $finalthumbnailImage);
        }

        // Handle Additional Images

        $removedImages = json_decode($_POST['removedImages'] ?? '[]', true);
        $removedImages = is_array($removedImages) ? $removedImages : [];

        foreach ($removedImages as $removedImg) {
            $fullPath = "../admin/" . ltrim($removedImg, '/');
            if (file_exists($fullPath)) @unlink($fullPath);
        }

        $remainingImages = array_diff($existingImageArray, $removedImages);
        $uploadedImages = [];

        if (!empty($_FILES['fileImg']['tmp_name'][0])) {
            $allowedMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
            $uploadDir = "../admin/assets/uploads/other/add_images/";
            $watermarkPath ='watermark.png'; 
            
            $maxFiles = 10;
            $maxTotalSize = 12 * 1024 * 1024; // 12MB in bytes
            
            $newImageCount = count($_FILES['fileImg']['tmp_name']);
            $currentImageCount = count($remainingImages);
            $totalImageCount = $currentImageCount + $newImageCount;
            
            if ($totalImageCount > $maxFiles) {
                throw new Exception("You can upload a maximum of $maxFiles images in total. You currently have $currentImageCount existing images.");
            }
            
            $totalUploadedSize = 0;
            foreach ($_FILES['fileImg']['tmp_name'] as $i => $tmpPath) {
                if (!empty($tmpPath)) {
                    $totalUploadedSize += filesize($tmpPath);
                }
            }
            
            if ($totalUploadedSize > $maxTotalSize) {
                throw new Exception("Total uploaded image size exceeds the 12MB limit.");
            }

            foreach ($_FILES['fileImg']['tmp_name'] as $i => $tmpPath) {
                if (!empty($tmpPath)) {
                    $path = secure_upload($tmpPath, $uploadDir, $allowedMime);
                    add_image_watermark($path, $watermarkPath);
                    $uploadedImages[] = str_replace("../admin/", "../admin/", $path);
                }
            }
        }

        $finalImages = array_merge($remainingImages, $uploadedImages);
        $finalImagesString = implode(',', $finalImages);

        // =====================
        // Update other table
        // =====================
        $stmt1 = $conn->prepare("UPDATE other SET 
           name=?, price=?, district=?, google_map=?, other_ad_nearest_town=?, other_ad_address=?,
            status=?, other_ad_other_detail=?, other_ad_thumnail_image=?, other_ad_images=? 
            WHERE other_ad_id=?");

        $stmt1->bind_param("ssssssssssi", 
           $name, $price, $distric, $google_map_link, $other_ad_nearest_town, $Address, 
           $status, $other_detail, $finalthumbnailImage, $finalImagesString, $otherId
        );
        $stmt1->execute();
        $stmt1->close();

        // =====================
        // Update allads table
        // =====================
        $stmt2 = $conn->prepare("UPDATE allads SET name=?, price=?, status=? WHERE each_category_id=? AND category='other'");
        $stmt2->bind_param("ssii", $name, $product_price, $status, $serviceId);
        $stmt2->execute();
        $stmt2->close();

        $conn->commit();
        redirect($admin_panel_url, "Service updated successfully.");
    } catch (Exception $e) {
    error_log("Error in other ad creation: " . $e->getMessage() . " in " . $e->getFile() . " on line " . $e->getLine());
    $_SESSION['error_message'] = $e->getMessage();
    header("Location: error.php?code=400");
    exit();
}
}


?>