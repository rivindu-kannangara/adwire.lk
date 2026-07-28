<?php
include('sec.php');

// Validate GET parameters
$status = isset($_GET['status']) ? $_GET['status'] : null;
$publisher_id = isset($_GET['publisher_id']) ? (int)$_GET['publisher_id'] : null;

$admin_panel_url = "adminpanel.php";

// Only proceed if payment is successful
if ($status === 'success') {
    error_log("Payment Success - Publisher ID: $publisher_id");

    if (!isset($_SESSION['pending_job'])) {
        redirect($admin_panel_url, "No job data found for listing.");
    }

    $jobData = $_SESSION['pending_job'];
    $conn->begin_transaction();

    try {
        // Setup folders
        $imagesFinalDir = "../admin/assets/uploads/job/add_images/";
        $watermarkPath = 'watermark.png';

        if (!is_dir($imagesFinalDir)) {
            mkdir($imagesFinalDir, 0755, true);
        }

        // Move uploaded images
        $finalImages = [];
        if (!empty($jobData['images'])) {
            foreach ($jobData['images'] as $tempImgPath) {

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

        
        $finalImagesString = implode(',', $finalImages);
        $slug = generateSlug($jobData['name'], $jobData['distric']);
        $slug = makeUniqueSlug($slug, $conn);

        // Insert into job table
        $query = "INSERT INTO job 
            (job_ad_category, name, job_ad_vacancy, applicationurl, job_ad_Contact_No, price, district, google_map_lat, google_map_lng, google_map_address, google_map_place_name, job_ad_nearest_town, job_ad_address, 
             job_ad_deadline, job_ad_Required_work_experience, job_ad_Required_education,
             job_ad_images, 
             job_ad_other_detail, publisher_id, date_of_exp)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($query);
        if (!$stmt) {
            throw new Exception("Error preparing job statement: " . $conn->error);
        }

        $stmt->bind_param(
            'ssssssssssssssssssss',
            $jobData['job_ad_category'],
            $jobData['name'],
            $jobData['vacancy_for'],
            $jobData['applicationurl'],
            $jobData['Contact_No'],
            $jobData['Salary'],
            $jobData['distric'],
            $jobData['google_map_lat'],
            $jobData['google_map_lng'],
            $jobData['google_map_address'],
            $jobData['google_map_place_name'],
            $jobData['job_ad_nearest_town'],
            $jobData['Address'],
            $jobData['Deadlines'],
            $jobData['Required_working_experience'],
            $jobData['Required_education_limit'], 
            $finalImagesString,
            $jobData['other_detail'],
            $jobData['publisher_id'],
            $jobData['expirationDate']
        );

        if (!$stmt->execute()) {
            throw new Exception("Error inserting into job table: " . $conn->error);
        }

        $job_id = $conn->insert_id;

        // **UPDATE PHONE NUMBERS IN addpublisher TABLE**
        if (!empty($jobData['phones']) && !empty($jobData['phone_display'])) {
            $phone_update_query = "UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?";
            
            $phone_update_stmt = $conn->prepare($phone_update_query);
            if (!$phone_update_stmt) {
                throw new Exception("Prepare error (phone update): " . $conn->error);
            }
            
            $phone_update_stmt->bind_param('ssi',
                $jobData['phones'],
                $jobData['phone_display'],
                $jobData['publisher_id']
            );
            
            if (!$phone_update_stmt->execute()) {
                throw new Exception("Phone update error: " . $phone_update_stmt->error);
            }
        }

        // Insert into allads table
        $allads_query = "INSERT INTO allads (publisher_id, each_category_id, category, category_code,slug) 
                         VALUES (?, ?, 'job', 'job',?)";
        $allads_stmt = $conn->prepare($allads_query);
        if (!$allads_stmt) {
            throw new Exception("MySQL prepare error (allads): " . $conn->error);
        }

        $allads_stmt->bind_param(
            'iis',
                $jobData['publisher_id'], $job_id, $slug
            );

        if (!$allads_stmt->execute()) {
            throw new Exception("MySQL execution error (allads): " . $conn->error);
        }

        // Commit transaction
        $conn->commit();

        // Clear session data
        unset($_SESSION['pending_job']);
        
        // Redirect with success message
        redirect($admin_panel_url, "Job Ad Listing Successful!");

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
    if (isset($_SESSION['pending_job'])) {
        $jobData = $_SESSION['pending_job'];
        if (!empty($jobData['thumbnailImage']) && file_exists($jobData['thumbnailImage'])) {
            @unlink($jobData['thumbnailImage']);
        }
        if (!empty($jobData['images']) && is_array($jobData['images'])) {
            foreach ($jobData['images'] as $tempImage) {
                if (file_exists($tempImage)) {
                    @unlink($tempImage);
                }
            }
        }
        unset($_SESSION['pending_job']);
    }
    
    redirect($admin_panel_url, "Payment failed or canceled.");
}

/**
 * Redirect with message
 */

?>