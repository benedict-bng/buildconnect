<?php
$data = file_get_contents("php://input");
file_put_contents("mpesa_response.json", $data); // save for debugging

$response = json_decode($data, true);

// Check if payment was successful
$resultCode = $response['Body']['stkCallback']['ResultCode'];

if ($resultCode == 0) {
    // SUCCESSFUL PAYMENT
    $mpesaReceipt = $response['Body']['stkCallback']['CallbackMetadata']['Item'][1]['Value'];
    $amount = $response['Body']['stkCallback']['CallbackMetadata']['Item'][0]['Value'];
    $phone = $response['Body']['stkCallback']['CallbackMetadata']['Item'][4]['Value'];

    // Save to DB
    $conn = mysqli_connect("localhost","root","","buildconnect");
    mysqli_query($conn,
        "INSERT INTO mpesa_payments (receipt, phone, amount) 
         VALUES ('$mpesaReceipt','$phone','$amount')"
    );
}
?>
