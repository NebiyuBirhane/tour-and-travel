<?php
$consumerKey = 'gsl1aet69cPkCcuJsJxWxrmSzHV2PGNxg5qssZNOVSpa1GfS';
$consumerSecret = 'h40aRsht9uLR9xrFYaAmEXSH3oqAAPAsjXjK5ndxd4PMjSG3yXRjIzyxf12nhEF6';

$credentials = base64_encode($consumerKey . ':' . $consumerSecret);
$url = 'https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials';

$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_HTTPHEADER, ['Authorization: Basic ' . $credentials]);
curl_setopt($curl, CURLOPT_HEADER, false);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($curl);
$result = json_decode($response);

curl_close($curl);

if (isset($result->access_token)) {
    echo "Access Token: " . $result->access_token;
} else {
    echo "Error: Unable to generate access token";
}
?>