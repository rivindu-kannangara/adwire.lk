<?php
require '../config/function.php';
require '../config/dbcon.php';
// Get the current date
$currentDate = date("Y-m-d");

// Delete expired records
$query = "DELETE FROM vehicle WHERE expiration_date <= ?";
$stmt = mysqli_prepare($conn, $query);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, 's', $currentDate);
    $result = mysqli_stmt_execute($stmt);

    if ($result) {
        echo "Expired listings deleted successfully.\n";
    } else {
        error_log("Error deleting expired listings: " . mysqli_error($conn));
    }

    mysqli_stmt_close($stmt);
} else {
    error_log("Database error: " . mysqli_error($conn));
}

mysqli_close($conn);
?>
