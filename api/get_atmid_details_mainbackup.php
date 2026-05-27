<?php header('Content-Type: application/json');
 date_default_timezone_set('Asia/Kolkata');
  function datetimediff($datetime){
	    $datetime1 = new DateTime();
		$datetime2 = new DateTime($datetime);
		$interval = $datetime1->diff($datetime2);
		//$elapsed = $interval->format('%y years %m months %a days %h hours %i minutes %s seconds');
		$elapsed = $interval->format('%i');
		return $elapsed;
  }
  function utf8ize($d) {
    if (is_array($d)) {
        foreach ($d as $k => $v) {
            $d[$k] = utf8ize($v);
        }
    } else if (is_string ($d)) {
        return utf8_encode($d);
    }
    return $d;
}

$atm_id = isset($_REQUEST['atm_id']) ? $_REQUEST['atm_id'] : null;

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
	
//$req = $json['re'];	
$key = $json['total_site'];	
$_data = $json['Data'];	
$array = array('total_site' => $key,'Data'=>$_data);

echo json_encode(utf8ize($array));
//echo json_encode($array);
?>


