<?php include('db_connection.php');

header('Content-Type: application/json; charset=utf-8');

$atmid = $_REQUEST['atm_id'];

$con = OpenCon();


$port1 = 0;
$port2 = 0;
$port3 = 0;
$port4 = 0;

$cam1_url = "";
$cam2_url = "";
$cam3_url = "";
$cam4_url = "";

$live_sql = mysqli_query($con,"select * from ip_camera_details where ATMID='".$atmid."'");
if(mysqli_num_rows($live_sql)>0){
	$livesql_result = mysqli_fetch_assoc($live_sql);
	$cam1 = $livesql_result['cam1'];
	$cam2 = $livesql_result['cam2'];
	$cam3 = $livesql_result['cam3'];
	$cam4 = $livesql_result['cam4'];
	
	$port1 = $livesql_result['port1'];
	$port2 = $livesql_result['port2'];
	$port3 = $livesql_result['port3'];
	$port4 = $livesql_result['port4'];
	
	$username1 = $livesql_result['username1'];
	$username2 = $livesql_result['username2'];
	$username3 = $livesql_result['username3'];
	$username4 = $livesql_result['username4'];
	
	$password1 = $livesql_result['password1'];
	$password2 = $livesql_result['password2'];
	$password3 = $livesql_result['password3'];
	$password4 = $livesql_result['password4'];
	
	$dvrip = $livesql_result['DVRIP'];
	
}

$sql = mysqli_query($con,"select * from sites where ATMID='".$atmid."'");
if(mysqli_num_rows($sql)>0){
    $sql_result = mysqli_fetch_assoc($sql);
	$dvrip = $sql_result['DVRIP'];
	$dvr_model = $sql_result['DVRName'];
	$UserName = $sql_result['UserName'];
	$Password = $sql_result['Password'];
	if($port1==0){
		$username1 = $UserName;
		$password1 = $Password;
		$cam1 = $dvr_model;
		$port1 = "554";
	}
	if($port2==0){
		$username2 = $UserName;
		$password2= $Password;
		$cam2 = $dvr_model;
		$port2 = "554";
	}
	if($port3==0){
		$username3 = $UserName;
		$password3 = $Password;
		$cam3 = $dvr_model;
		$port3 = "554";
	}
	if($port4==0){
		$username4 = $UserName;
		$password4 = $Password;
		$cam4 = $dvr_model;
		$port4 = "554";
	}
}
CloseCon($con);
$sql_result['cam1'] = "Lobby Camera";
$sql_result['cam2'] = "Backroom Camera";
$sql_result['cam3'] = "Outdoor Camera";
$sql_result['cam4'] = "Lobby IP Camera";

    if($dvr_model=='uniview'){
		$cam_type = "nvr";
	}
	else if($dvr_model=='Hikvision_Nvr'){
		$cam_type = "nvr";
	}
	else{
		$cam_type = "dvr";
	}
	
	
	if($dvr_model=='UNV' || $dvr_model=='uniview'){
		
		$cam1_url = "rtsp://".$username1.":".$password1."@".$dvrip.":".$port1."/unicast/c1/s1/live";
		$cam2_url = "rtsp://".$username2.":".$password2."@".$dvrip.":".$port2."/unicast/c2/s1/live";
		$cam3_url = "rtsp://".$username3.":".$password3."@".$dvrip.":".$port3."/unicast/c3/s1/live";
		$cam4_url = "rtsp://".$username4.":".$password4."@".$dvrip.":".$port4."/unicast/c4/s1/live";
	}
	
	if($dvr_model=='Hikvision' || $dvr_model=='Hikvision_Nvr'){
		$cam1_url = "rtsp://".$username1.":".$password1."@".$dvrip.":".$port1."/Streaming/Channels/101/?transportmode=unicast";
		$cam2_url = "rtsp://".$username2.":".$password2."@".$dvrip.":".$port2."/Streaming/Channels/201/?transportmode=unicast";
		$cam3_url = "rtsp://".$username3.":".$password3."@".$dvrip.":".$port3."/Streaming/Channels/301/?transportmode=unicast";
		$cam4_url = "rtsp://".$username4.":".$password4."@".$dvrip.":".$port4."/Streaming/Channels/401/?transportmode=unicast";
	}
	
	if($dvr_model=='Dahuva' || $dvr_model=='CPPLUS'){
		
		$cam1_url = "rtsp://".$username1.":".$password1."@".$dvrip.":".$port1."/cam/realmonitor?channel=1&subtype=0";
		$cam2_url = "rtsp://".$username2.":".$password2."@".$dvrip.":".$port2."/cam/realmonitor?channel=2&subtype=0";
		$cam3_url = "rtsp://".$username3.":".$password3."@".$dvrip.":".$port3."/cam/realmonitor?channel=3&subtype=0";
		$cam4_url = "rtsp://".$username4.":".$password4."@".$dvrip.":".$port4."/cam/realmonitor?channel=4&subtype=0";
	}
	
	if($dvr_model=='CPPLUS_INDIGO'){
		
		$cam1_url = "rtsp://".$dvrip.":".$port1."/user=".$username1."&password=".$password1."&channel=1&stream=0.sdp?";
		$cam2_url = "rtsp://".$dvrip.":".$port2."/user=".$username2."&password=".$password2."&channel=2&stream=0.sdp?";
		$cam3_url = "rtsp://".$dvrip.":".$port3."/user=".$username3."&password=".$password3."&channel=3&stream=0.sdp?";
		$cam3_url = "rtsp://".$dvrip.":".$port4."/user=".$username4."&password=".$password4."&channel=4&stream=0.sdp?";
	}

/*
$cam1_url = "https://comfort.ifiber.in:5040/?name=".$username1."-".$password1."-".$dvrip."-".$port1."-".$dvr_model."-".$cam_type."-1";
$cam2_url = "https://comfort.ifiber.in:5041/?name=".$username2."-".$password2."-".$dvrip."-".$port2."-".$dvr_model."-".$cam_type."-2";
$cam3_url = "https://comfort.ifiber.in:5042/?name=".$username3."-".$password3."-".$dvrip."-".$port3."-".$dvr_model."-".$cam_type."-3";
$cam4_url = "https://comfort.ifiber.in:5043/?name=".$username4."-".$password4."-".$dvrip."-".$port4."-".$dvr_model."-".$cam_type."-4";
*/

$data = [];  
$data['cam1_url'] = $cam1_url;
$data['cam2_url'] = $cam2_url;
$data['cam3_url'] = $cam3_url;
$data['cam4_url'] = $cam4_url;
						
$array = array(['Code' => 200 , 'result' => $data]);
echo json_encode($array);
?>





