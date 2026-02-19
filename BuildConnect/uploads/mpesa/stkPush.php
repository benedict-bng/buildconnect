<?php

date_default_timezone_set('Africa/Nairobi');

$phone = $_POST['phone'];
$amount = $_POST['amount'];

$consumerKey = "sOtrqtfgdI8nEmUXjL2bXAUVCEpRrwmJbvWLWDQ7wFohBEpQ";
$consumerSecret = "hUK0rRUs2HKh6tmOqdwjhEVxtYapODYs54nd3gRwHlMYAcOPx30RUznyjdkQTfVE";

$BusinessShortCode = "174379"; // default sandbox paybill
$Passkey = "YOUR_PASSKEY";

$timestamp = date('YmdHis');
$password = base64_encode($BusinessShortCode . $Passkey . $timestamp);

// GET ACCESS TOKEN
$credentials = base64_encode($consumerKey . ':' . $consumerSecret);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials');
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Basic ' . $credentials]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

$token = json_decode($response)->access_token;

// STK PUSH
$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, 'https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest');
curl_setopt($curl, CURLOPT_HTTPHEADER, [
    'Content-Type:application/json',
    'Authorization:Bearer ' . $token
]);

$payload = [
    "BusinessShortCode" => $BusinessShortCode,
    "Password" => $password,
    "Timestamp" => $timestamp,
    "TransactionType" => "CustomerPayBillOnline",
    "Amount" => $amount,
    "PartyA" => $phone,
    "PartyB" => $BusinessShortCode,
    "PhoneNumber" => $phone,
    "CallBackURL" => "https://YOUR_NGROK_URL/mpesa/callback.php",
    "AccountReference" => "Service Payment",
    "TransactionDesc" => "Booking Payment"
];

curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($curl);
curl_close($curl);

echo $response;
?>
