<?php
// Include files with proper path concatenation
include 'config/function.php';
include 'config/dbcon.php';

// Check if the request is POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Validate all input fields
    $category = validate($_POST['category'] ?? '');
    $each_category_id = validate($_POST['each_category_id'] ?? '');
    $name = validate($_POST['name'] ?? '');
    $topic = validate($_POST['topic'] ?? '');
    $email = validate($_POST['email'] ?? '');
    $phone_number = validate($_POST['phone_number'] ?? '');
   
    $message = validate($_POST['message']); 
    $message = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $message); // Fix escaped new lines
    $message = mb_convert_encoding($message, "UTF-8", "auto");
    // Check for empty required fields
    if (empty($category) || empty($each_category_id) || empty($name) || 
        empty($email) || empty($phone_number) || empty($topic) || empty($message)) {
        die("All fields are required.");
    }

    // Normalize message line endings
  

    // Insert into database
    $query = "INSERT INTO enquaries (category, each_category_id, name, email, phone_number, topic, message)
              VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $query);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sssssss", $category, $each_category_id, $name, $email, $phone_number, $topic, $message);
        
        if (mysqli_stmt_execute($stmt)) {
            // Return JSON response for AJAX handling
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Enquiry submitted successfully.']);
        } else {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Error executing query: ' . mysqli_stmt_error($stmt)]);
        }
        mysqli_stmt_close($stmt);
    } else {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Error preparing query: ' . mysqli_error($conn)]);
    }
} else {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}

exit();
?>