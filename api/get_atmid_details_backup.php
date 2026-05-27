<?php include('db_connection.php'); 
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
?>
<?php 

$atmid = $_REQUEST['atm_id'];
//$client = "Hitachi";
//$userid = 24;
$con = OpenCon();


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
    DATE_FORMAT(d.cdate, '%Y-%m-%d %H:%i:%s') AS lastDataReceived FROM sites s LEFT JOIN all_dvr_live AS d ON s.ATMID=d.atmid WHERE s.Bank='SBI' OR s.Bank='SBI TOM 2' ";
	}
	
	$sql = mysqli_query($con,$query);
	$_data = [];
	$code = 201;
	$total_site = mysqli_num_rows($sql);
    $data_arr = new stdClass();	
    if($total_site>0){
	    $key = 0;
		while($sql_result = mysqli_fetch_assoc($sql)){
			$data_arr = [];
			$data_arr['ATM_ID'] = $sql_result['ATMID'];
			$data_arr['unitName'] = $sql_result['unitName'];
			$data_arr['city'] = $sql_result['city'];
			$data_arr['state'] = $sql_result['state'];
			$data_arr['siteStatus'] = $sql_result['siteStatus'];
			$data_arr['lastDataReceived'] = $sql_result['lastDataReceived'];
				
			array_push($_data,$data_arr);				
            $key++; 
		}
		$code = 200;
	}
	
$array = array('total_site' => $key,'Data'=>$_data);

CloseCon($con);
echo json_encode(utf8ize($array));
//echo json_encode($array);
?>


