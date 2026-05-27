<?php include('db_connection.php');
    $conn = OpenNew38serverCon();


$TCP_HOST = "192.168.100.38"; 
$TCP_PORT = 9002;
$TIMEOUT = 300; 


$atmid = $_REQUEST['atmid'];
$dvrname = $_REQUEST['dvrname'];
$ip = $_REQUEST['ip'];

if($dvrname=='CPPLUS_INDIGO'){
    $TCP_PORT = 9001;
}


$socket = @fsockopen($TCP_HOST, $TCP_PORT, $errno, $errstr, 5);

if (!$socket) {
    http_response_code(500);
    echo json_encode(["error" => "Could not connect to TCP server", "details" => "$errstr ($errno)"]);
    exit;
}

stream_set_timeout($socket, $TIMEOUT);
fwrite($socket, $ip . "\r\n");

$response = fgets($socket);
$info = stream_get_meta_data($socket);
fclose($socket);

if ($info['timed_out']) {
    http_response_code(504);
    echo json_encode(["error" => "TCP request timed out",'Code'=>201,'response'=>false]);
    exit;
}


$message = "Reply from server";


mysqli_query($conn,"INSERT INTO refresh_history(atmid,ip,dvrname,response,created_at,created_by) 
VALUES('".$atmid."','".$ip."','".$dvrname."','".$response."','".$datetime."','".$username."')");

$array = array(['Code'=> 200,'response'=>trim($response),'message'=>$message]);
	CloseCon($conn);
	echo json_encode($array);