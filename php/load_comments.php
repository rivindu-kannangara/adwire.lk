<?php
include 'config/function.php';

$each_category_id = validate($_GET['each_category_id']);

$commentQuery = "SELECT * FROM vehicle_comment WHERE each_category_id = '$each_category_id' ORDER BY created_at DESC";
$commentResult = mysqli_query($conn, $commentQuery);

while ($comment = mysqli_fetch_assoc($commentResult)) {
    echo "<div class='comment-box'>";
    echo "<strong>" . htmlspecialchars($comment['user_name']) . ":</strong>";
    echo "<p>" . htmlspecialchars($comment['comment']) . "</p>";
    echo "<span class='comment-time'>" . $comment['created_at'] . "</span>";
    echo "</div>";
}
?>
