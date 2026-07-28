<?php
require '../config/function.php';

// Verify database connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Get current date in the same format as your date_of_exp field
$currentDate = date('Y-m-d');

// Start transaction
mysqli_begin_transaction($conn);

try {
    // 1. First get all expired vehicle records
    $query = "SELECT vehicle_ad_id, publisher_id, image FROM vehicle WHERE date_of_exp <= ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $currentDate);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $expiredRecords = mysqli_fetch_all($result, MYSQLI_ASSOC);
    
    if (count($expiredRecords) > 0) {
        error_log("Found " . count($expiredRecords) . " expired vehicle records to delete");
        
        // 2. Delete from vehicle table
        $query1 = "DELETE FROM vehicle WHERE date_of_exp <= ?";
        $stmt1 = mysqli_prepare($conn, $query1);
        mysqli_stmt_bind_param($stmt1, "s", $currentDate);
        mysqli_stmt_execute($stmt1);
        $rowsAffected1 = mysqli_stmt_affected_rows($stmt1);
        
        // 3. Delete from allads table
        $query2 = "DELETE FROM allads WHERE each_category_id IN (
                    SELECT vehicle_ad_id FROM vehicle WHERE date_of_exp <= ?
                  ) AND category = 'vehicle'";
        $stmt2 = mysqli_prepare($conn, $query2);
        mysqli_stmt_bind_param($stmt2, "s", $currentDate);
        mysqli_stmt_execute($stmt2);
        $rowsAffected2 = mysqli_stmt_affected_rows($stmt2);
        
        // Commit transaction
        mysqli_commit($conn);
        
        // Delete associated images
        foreach ($expiredRecords as $record) {
            $deleteImage = "../" . $record['image'];
            if (is_file($deleteImage) && file_exists($deleteImage)) {
                if (!unlink($deleteImage)) {
                    error_log("Warning: Failed to delete image file: $deleteImage");
                }
            }
        }
        
        error_log("Auto-deleted $rowsAffected1 expired vehicle records and $rowsAffected2 allads records");
    } else {
        error_log("No expired vehicle records found");
    }
    
} catch (Exception $e) {
    mysqli_rollback($conn);
    error_log("Error in auto-deletion: " . $e->getMessage());
}
?>