<?php
session_start();
require '../config/dbcon.php';
require '../config/function.php';

if (isset($_GET['id'])) {
    $vehicle_id = $_GET['id'];

    // Step 1: Get image paths before deleting the database record
    $query = "SELECT vehicle_ad_thumnail_image, vehicle_ad_images FROM vehicle WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'i', $vehicle_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) > 0) {
        $vehicle = mysqli_fetch_assoc($result);
        $thumbnailImage = $vehicle['vehicle_ad_thumnail_image'];
        $imagePaths = explode(',', $vehicle['vehicle_ad_images']);

        // Step 2: Delete the record from `vehicle` table
        $deleteQuery = "DELETE FROM vehicle WHERE id = ?";
        $deleteStmt = mysqli_prepare($conn, $deleteQuery);
        mysqli_stmt_bind_param($deleteStmt, 'i', $vehicle_id);
        if (mysqli_stmt_execute($deleteStmt)) {

            // Step 3: Delete from allads table too
            $deleteAds = "DELETE FROM allads WHERE each_category_id = ? AND category = 'vehicle'";
            $adsStmt = mysqli_prepare($conn, $deleteAds);
            mysqli_stmt_bind_param($adsStmt, 'i', $vehicle_id);
            mysqli_stmt_execute($adsStmt);

            // Step 4: Delete thumbnail image
            if ($thumbnailImage && file_exists($thumbnailImage)) {
                unlink($thumbnailImage);
            }

            // Step 5: Delete other uploaded images
            foreach ($imagePaths as $path) {
                if (!empty($path) && file_exists($path)) {
                    unlink($path);
                }
            }

            // Step 6: Redirect with success message
            redirect("adminpanel.php", "Vehicle and images deleted successfully!");
        } else {
            redirect("adminpanel.php", "Error deleting vehicle.");
        }
    } else {
        redirect("adminpanel.php", "Vehicle not found.");
    }
} else {
    redirect("adminpanel.php", "No vehicle ID provided.");
}
?>
