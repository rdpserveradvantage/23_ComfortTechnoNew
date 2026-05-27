<?php
header('Content-Type: application/json');

// Get atm_id from request
$atm_id = isset($_REQUEST['atm_id']) ? $_REQUEST['atm_id'] : null;
/*
if (!$atm_id) {
    echo json_encode([
        'status' => 'error',
        'message' => 'atm_id is required'
    ]);
    exit;
}
*/

// API URL
$apiUrl = "http://192.168.100.38:8080/dvr/api/get_siteatm_details.php";

// Initialize cURL
$ch = curl_init($apiUrl);

// Set cURL options to send POST request
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, [
    'atm_id' => $atm_id
]);

// Execute the request
$response = curl_exec($ch);

// Handle cURL error
if (curl_errno($ch)) {
    echo json_encode([
        'success' => false,
        'message' => 'cURL error: ' . curl_error($ch)
    ]);
    curl_close($ch);
    exit;
}

curl_close($ch);

$json = json_decode($response, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid JSON response",
        "raw" => $response
    ]);
    exit;
}

echo json_encode([
    "success" => true,
    "data" => $json
], JSON_PRETTY_PRINT);
?>
