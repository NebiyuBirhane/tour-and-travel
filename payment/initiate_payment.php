<?php
$accessToken = 'a5FiNegQsUe8vPxC4tZwnon8i9Xf'; // Your OAuth Token
$url = 'https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest';

// Payment details
$businessShortCode = '174379'; // Test shortcode
$lipaNaMpesaOnlinePasskey = 'Z3NsMWFldDY5Y1BrQ2N1SnNKeFd4cm1TekhWMlBHTnhnNXFzc1pOT1ZTcGExR2ZTOmg0MGFSc2h0OXVMUjl4ckZZYUFtRVhTSDNvcUFBUEFzalhqSzVuZHhkNFBNalNHM3lYUmpJenl4ZjEybmhFRjY';
$amount = 1; // Set your desired amount here
$phoneNumber = '+251707570932'; // Customer's phone number in the format 254xxxxxxxxx
$callbackUrl = 'https://yourdomain.com/path-to-callback.php';
$accountReference = 'TestPayment';
$transactionDesc = 'Payment for Test Order';

// Timestamp and Password
$timestamp = date("YmdHis");
$password = base64_encode($businessShortCode . $lipaNaMpesaOnlinePasskey . $timestamp);

$curl_post_data = [
    'BusinessShortCode' => $businessShortCode,
    'Password' => $password,
    'Timestamp' => $timestamp,
    'TransactionType' => 'CustomerPayBillOnline',
    'Amount' => $amount,
    'PartyA' => $phoneNumber,
    'PartyB' => $businessShortCode,
    'PhoneNumber' => $phoneNumber,
    'CallBackURL' => $callbackUrl,
    'AccountReference' => $accountReference,
    'TransactionDesc' => $transactionDesc
];

$data_string = json_encode($curl_post_data);

$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $accessToken,
    'Content-Type: application/json'
]);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, $data_string);

$curl_response = curl_exec($curl);
curl_close($curl);

$response = json_decode($curl_response);

if (isset($response->errorCode)) {
    echo "Error: " . $response->errorMessage;
} else {
    echo "Payment initiated successfully!";
    print_r($response); // Optional: Print the response for debugging
}
?>