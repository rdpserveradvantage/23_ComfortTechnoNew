<?php header('Content-Type: application/json');

 include('db_connection.php'); 
 // 23 server
 $con = OpenCon();
 
 // 21 server
 $con21 = OpenNewCon();
 
 date_default_timezone_set('Asia/Kolkata');
 $today = date('Y-m-d');
 $yesterdayDate = date('Y-m-d',strtotime("-1 days"));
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

$atmid = isset($_REQUEST['atm_id']) ? $_REQUEST['atm_id'] : '';


/*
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

*/


    if($atmid!=''){
		$query = "SELECT s.ATMID,s.SiteAddress as unitName,s.City as city,s.State as state,CASE
        WHEN d.login_status = 0 THEN 'Online'
        ELSE 'Offline'
        END AS siteStatus,
    DATE_FORMAT(d.cdate, '%Y-%m-%d %H:%i:%s') AS lastDataReceived FROM sites s LEFT JOIN all_dvr_live AS d ON s.ATMID=d.atmid WHERE s.ATMID='".$atmid."' ";
		
	}else{
		$query = "SELECT s.ATMID,s.SiteAddress as unitName,s.City as city,s.State as state,CASE
        WHEN d.login_status = 0 THEN 'Online'
        ELSE 'Offline'
        END AS siteStatus,
    DATE_FORMAT(d.cdate, '%Y-%m-%d %H:%i:%s') AS lastDataReceived FROM sites s LEFT JOIN all_dvr_live AS d ON s.ATMID=d.atmid WHERE s.Customer='Hitachi' AND s.Bank LIKE 'SBI%' ";
	}
	
	$sql = mysqli_query($con21,$query);
	
	$_data = [];
	$code = 201;
	$total_site = mysqli_num_rows($sql);
    $data_arr = new stdClass();	
    if($total_site>0){
	    $_key = 0;
		while($sql_result = mysqli_fetch_assoc($sql)){
			$data_arr = [];
			$data_arr['ATM_ID'] = $sql_result['ATMID'];
			$data_arr['unitName'] = $sql_result['unitName'];
			$data_arr['city'] = $sql_result['city'];
			$data_arr['state'] = $sql_result['state'];
			$data_arr['siteStatus'] = $sql_result['siteStatus'];
			$data_arr['lastDataReceived'] = $sql_result['lastDataReceived'];
				
			array_push($_data,$data_arr);				
            $_key++; 
		}
		$code = 200;
	}
	
//	$sql_result = mysqli_fetch_assoc($sql);
//	echo '<pre>';print_r($_data);echo '</pre>';die;
	
	$total_site = $_key;



foreach($_data as $key => $atmData){
	//echo '<pre>';print_r($atmData);echo '</pre>';die;
	$downATM = $atmData['ATM_ID'];
	$checkdownsite_yesterday = "select * from daily_sbi_downsite_table where today_date='".$yesterdayDate."' AND ATMID='".$downATM."'";
	$checkdownsite_yesterday_sql = mysqli_query($con, $checkdownsite_yesterday);
	$yesterday_num_rows = mysqli_num_rows($checkdownsite_yesterday_sql);
	if($yesterday_num_rows>0){
		$sbi_atm_data = mysqli_fetch_assoc($checkdownsite_yesterday_sql);
		$_data[$key]['lastDataReceived'] = $sbi_atm_data['last_communication'];
		$_data[$key]['siteStatus'] = 'Offline';
		$_data[$key]['loginStatus'] = "1";
	}else{
		$_data[$key]['lastDataReceived'] = $today;
		$_data[$key]['siteStatus'] = 'Online';
		$_data[$key]['loginStatus'] = "0";
	}
	
}

$array = array('total_site' => $total_site,'Data'=>$_data);

echo json_encode(utf8ize($array));
//echo json_encode($array);
?>


