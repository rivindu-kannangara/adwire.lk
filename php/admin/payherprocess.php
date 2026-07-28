<?php

header("Location: payment.php");

$amount = 3000;
$merchant_id = "1230003";
$order_id = uniqid();
$merchant_secret = "MjA1MjExNjg2MTMxMzY2MzA3NDI2NzQ3OTkyNDcyNzExNjAzNzc4";
$currency = "LKR";

$hash = strtoupper(
    md5(
        $merchant_id . 
        $order_id . 
        number_format($amount, 2, '.', '') . 
        $currency .  
        strtoupper(md5($merchant_secret)) 
    ) 
);


$array = [];

$array["amount"] = $amount;
$array["merchant_id"] = $merchant_id;
$array["order_id"] = $order_id;
$array["currency"] = $currency;
$array["hash"] = $hash;
$array["items"] = "Door bell wireles";
$array["first_name"] = "Saman";
$array["last_name"] = "Perera";
$array["email"] = "samanp@gmail.com";
$array["phone"] = "0771234567";
$array["address"] = "No.1, Galle Road";

$jsonObj = json_encode($array);

echo $jsonObj;


?>

