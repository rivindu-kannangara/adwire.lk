<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require '../config/function.php';


$paraResult = $_POST['cat_id'];
$admin_panel_url = "adminpanel.php";


if (is_numeric($paraResult)) {
    $serviceId = validate($paraResult);
    $service = getById('entertainment', $serviceId);

    if ($service['status'] == 200) {
        // Get publisher_id from service data
        $publisher_id = $service['data']['publisher_id'] ?? 0;
        $admin_panel_url = "adminpanel.php";
        
        // Verify database connection
        if (!$conn) {
            die("Database connection failed: " . mysqli_connect_error());
        }

        mysqli_begin_transaction($conn);

        try {
            error_log("Attempting to delete service ID: $serviceId");

            // 🔹 Delete from `entertainments`
            $query1 = "DELETE FROM entertainment WHERE entertainment_ad_id = ?";
            $stmt1 = mysqli_prepare($conn, $query1);
            if (!$stmt1) {
                throw new Exception("Prepare failed: " . mysqli_error($conn));
            }
            mysqli_stmt_bind_param($stmt1, "i", $serviceId);
            mysqli_stmt_execute($stmt1);
            $rowsAffected1 = mysqli_stmt_affected_rows($stmt1);
            error_log("Deleted $rowsAffected1 rows from entertainment");

            if ($rowsAffected1 == 0) {
                throw new Exception("No rows deleted from entertainment. Check if ID exists.");
            }

            // 🔹 Check if `each_category_id` exists in `allads`
            $queryCheck = "SELECT * FROM allads WHERE each_category_id = ? AND category_code = 'entertainment'";
            $stmtCheck = mysqli_prepare($conn, $queryCheck);
            if (!$stmtCheck) {
                throw new Exception("Prepare failed: " . mysqli_error($conn));
            }
            mysqli_stmt_bind_param($stmtCheck, "i", $serviceId);
            mysqli_stmt_execute($stmtCheck);
            mysqli_stmt_store_result($stmtCheck);

            if (mysqli_stmt_num_rows($stmtCheck) === 0) {
                error_log("No matching record found in allads with ID: $serviceId");
                // Continue anyway - maybe this is acceptable?
            }

            // 🔹 Delete from `allads`
            $query2 = "DELETE FROM allads WHERE each_category_id = ? AND category_code = 'entertainment'";
            $stmt2 = mysqli_prepare($conn, $query2);
            if (!$stmt2) {
                throw new Exception("Prepare failed: " . mysqli_error($conn));
            }
            mysqli_stmt_bind_param($stmt2, "i", $serviceId);
            mysqli_stmt_execute($stmt2);
            $rowsAffected2 = mysqli_stmt_affected_rows($stmt2);
            error_log("Deleted $rowsAffected2 rows from allads");

            if ($rowsAffected2 == 0) {
                // Changed to warning rather than error - maybe no matching record is acceptable
                error_log("Warning: No rows deleted from allads");
            }

            // ✅ Commit transaction
            mysqli_commit($conn);

            // 🔹 Delete thumbnail image
           $deleteImage = "" . $service['data']['entertainment_ad_thumnail_image'];
           if (is_file($deleteImage) && file_exists($deleteImage)) {
               if (!unlink($deleteImage)) {
                   error_log("Warning: Failed to delete image file: $deleteImage");
               } else {
                   error_log("Deleted image file: $deleteImage");
               }
           }

            // 🔹 Delete associated image
            $deleteImageData = $service['data']['entertainment_ad_images'];

            if (!empty($deleteImageData)) {
                // Detect if JSON or comma-separated
                if (is_array(json_decode($deleteImageData, true))) {
                    $imageArray = json_decode($deleteImageData, true);
                } else {
                    $imageArray = explode(',', $deleteImageData);
                }
            
                foreach ($imageArray as $img) {
                    $img = trim($img);
                    if (!empty($img)) {
                        $imagePath = './' . $img; // Adjust path to your folder
                        if (is_file($imagePath) && file_exists($imagePath)) {
                            if (!unlink($imagePath)) {
                                error_log("Warning: Failed to delete image file: $imagePath");
                            } else {
                                error_log("Deleted image file: $imagePath");
                            }
                        } else {
                            error_log("File not found: $imagePath");
                        }
                    }
                }
            }
            
            redirect($admin_panel_url, 'Service deleted successfully');

        } catch (Exception $e) {
            // ❌ Rollback if error occurs
            mysqli_rollback($conn);
            error_log("Error deleting service: " . $e->getMessage());
            redirect($admin_panel_url, 'Error: ' . $e->getMessage());
        }

    } else {
        redirect($admin_panel_url, $service['message']);
    }
} else {
    redirect($admin_panel_url, $paraResult);
}
?>