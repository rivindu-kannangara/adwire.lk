<?php
session_start();
require '../config/function.php';
require '../config/dbcon.php';

// Check if user is logged in
if (!isset($_SESSION['worker_id'])) {
    header("location: login.php");
    exit();
}

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

$worker_id = $_SESSION['worker_id'];

// Fetch user details (optional, for other use)
$query = "SELECT * FROM workers WHERE worker_id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $worker_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Handle vehicle addition
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['updateUser'])) {
    $status = isset($_POST['Checked_status']) && $_POST['Checked_status'] === 'on' ? 1 : 0;
    $enquaryId = validate($_POST['enquaryId']);
    $Special_notes = validate($_POST['Special_notes']); 
    $Special_notes = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $Special_notes); // Fix escaped new lines
    $Special_notes = mb_convert_encoding($Special_notes, "UTF-8", "auto");

    $updateQuery = "UPDATE enquaries SET Checked_status = ?, checked_worker_id = ?, Special_notes = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $updateQuery);
    mysqli_stmt_bind_param($stmt, "iisi", $status, $worker_id, $Special_notes, $enquaryId);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        // ✅ Redirect on success
        header("Location: enquaries.php");
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>
