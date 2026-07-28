<?php

$server = "localhost";
$username = "u371860972_root";
$password = "Rivindu20050415Kannangara";
$dbname = "u371860972_adwire";

$conn = mysqli_connect($server, $username, $password, $dbname);
$conn->query("SET time_zone = '+05:30'");


date_default_timezone_set('Asia/Colombo');


if(!$conn){
    die("connection fail:".mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

?>