<?php
session_start();

$each_category_id = isset($_GET['each_category_id']) ? floatval($_GET['each_category_id']) : 0;

// Get the filename from HTTP_REFERER (e.g., vehicle_ad.php?lang=en)
$referer = $_SERVER['HTTP_REFERER'] ?? '';
$path = parse_url($referer, PHP_URL_PATH); // remove query string
$filename = basename($path); // e.g., vehicle_ad.php

// Extract the category by removing '_ad.php'
$category = str_replace('_ad.php', '', $filename);

// Save to session
$_SESSION['promote_ad_id'] = $each_category_id;
$_SESSION['promote_category'] = $category;

// Redirect to promote_ad.php
header("Location: promote_ad.php");
exit();;
