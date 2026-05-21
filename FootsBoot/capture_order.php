<?php

// Replace these placeholders with your own PayPal Sandbox Credentials
$client_id  = "YOUR_PAYPAL_CLIENT_ID";
$secret   = "YOUR_PAYPAL_SECRET_KEY";

$data = json_decode(file_get_contents("php://input"), true);
$order_id = $data['orderID']; // Capture orderID from Paypal

// Step 1: Get Access Token
$ch = curl_init("https://api-m.sandbox.paypal.com/v1/oauth2/token");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_USERPWD, $client_id  . ":" . $secret);
curl_setopt($ch, CURLOPT_POSTFIELDS, "grant_type=client_credentials");
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Accept: application/json",
    "Accept-Language: en_US"
]);

$response = json_decode(curl_exec($ch), true);
$accessToken = $response['access_token'];

// Step 2: Capture Order
$ch = curl_init("https://api-m.sandbox.paypal.com/v2/checkout/orders/$order_id/capture");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer $accessToken"
]);

echo curl_exec($ch);
?>