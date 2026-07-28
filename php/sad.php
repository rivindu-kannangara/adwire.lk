<?php
include 'dbcon.php';

$result = mysqli_query($conn, "SELECT NOW() AS mysql_time");
$row = mysqli_fetch_assoc($result);

echo "PHP Time: " . date('Y-m-d H:i:s') . "<br>";
echo "MySQL Time: " . $row['mysql_time'];
?>