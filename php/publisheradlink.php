<?php
session_start();
include 'config/function.php';
include 'config/dbcon.php';

// Use session if publisher_id is not in GET
if (isset($_GET['publisher_id'])) {
    $publisher_id = (int)$_GET['publisher_id'];
} elseif (isset($_SESSION['view_publisher_id'])) {
    $publisher_id = (int)$_SESSION['view_publisher_id'];
} else {
    die("Invalid publisher.");
}
// ...rest of your code...