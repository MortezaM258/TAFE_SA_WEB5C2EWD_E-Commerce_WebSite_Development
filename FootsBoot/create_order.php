<?php

// Replace these placeholders with your own PayPal Sandbox Credentials
$client_id  = "YOUR_PAYPAL_CLIENT_ID";
$secret   = "YOUR_PAYPAL_SECRET_KEY";

// Step 1: Get Access Token
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://api-m.sandbox.paypal.com/v1/oauth2/token");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_USERPWD, $client_id  . ":" . $secret);
curl_setopt($ch, CURLOPT_POSTFIELDS, "grant_type=client_credentials");
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 

$headers = [
    "Accept: application/json",
    "Accept-Language: en_US"
];
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
$response = json_decode(curl_exec($ch), true);
$accessToken = $response['access_token'];

// Step 2: Create Order
$data = json_decode(file_get_contents("php://input"), true);

$order = [
    "intent" => "CAPTURE",
    "purchase_units" => [[
        "amount" => [
            "currency_code" => "AUD",
            "value" => $data['amount']
        ]
    ]]
];

$ch = curl_init("https://api-m.sandbox.paypal.com/v2/checkout/orders");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($order));
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer $accessToken"
]);

echo curl_exec($ch);
?>