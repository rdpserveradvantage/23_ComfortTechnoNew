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

$con = OpenNewCon();
$conn = OpenCon();

	$query = "SELECT * FROM sites WHERE ATMID IN ('U1BC012221297',
'U1BC012221215',
'U1BC012221399',
'CPCN05335',
'S1BB012221297',
'S1BW012221215',
'S1BW012221213')";
	$sql = mysqli_query($con,$query);
	$_data = [];
	$code = 201;
	$total_site = mysqli_num_rows($sql);
	$_site_added = 0;
    $data_arr = new stdClass();	
    if($total_site>0){
	    $key = 0;
		while($sql_result = mysqli_fetch_assoc($sql)){
			$data_arr = [];
			$ATMID = $sql_result['ATMID'];
			$Phase = $sql_result['Phase'];
			$Status = $sql_result['Status'];
			$Customer = $sql_result['Customer'];
			$Bank = $sql_result['Bank'];
            $ATMID_2 = $sql_result['ATMID_2'];
			$ATMID_3 = $sql_result['ATMID_3'];
			$ATMID_4 = $sql_result['ATMID_4'];
			$TrackerNo = $sql_result['TrackerNo'];
			$ATMShortName = $sql_result['ATMShortName'];
			$SiteAddress = $sql_result['SiteAddress'];
			$City = $sql_result['City'];
			$State = $sql_result['State'];
			$Zone = $sql_result['Zone'];
			$Panel_Make = $sql_result['Panel_Make'];
			$OldPanelID = $sql_result['OldPanelID'];
			$NewPanelID = $sql_result['NewPanelID'];
			$DVRIP = $sql_result['DVRIP'];
			$DVRName = $sql_result['DVRName'];
			$UserName = $sql_result['UserName'];
			$Password = $sql_result['Password'];
			$live = $sql_result['live'];
			
			$current_dt = $sql_result['current_dt'];
			$mailreceive_dt = $sql_result['mailreceive_dt'];
			$eng_name = $sql_result['eng_name'];
			$addedby = $sql_result['addedby'];
			$site_remark = $sql_result['site_remark'];
			$DVR_Model_num = $sql_result['DVR_Model_num'];
			$Router_Model_num = $sql_result['Router_Model_num'];
			$PanelIP = $sql_result['PanelIP'];
			$CTS_LocalBranch = $sql_result['CTS_LocalBranch'];
			$RouterIp = $sql_result['RouterIp'];
			$last_modified = $sql_result['last_modified'];
			$installationDate = $sql_result['installationDate'];
			$panel_power_connection = $sql_result['panel_power_connection'];
			$live_date = $sql_result['live_date'];
			$unique_id = $sql_result['unique_id'];
			
			$insertsql = "insert into sites(Status,Phase,Customer,Bank,ATMID,ATMID_2,ATMID_3,ATMID_4,TrackerNo,ATMShortName,SiteAddress,City,State,Zone,Panel_Make,OldPanelID,NewPanelID,DVRIP,DVRName,UserName,Password,live,current_dt,mailreceive_dt,eng_name,addedby,site_remark,DVR_Model_num,Router_Model_num,PanelIP,CTS_LocalBranch,RouterIp,last_modified,installationDate,panel_power_connection,live_date,unique_id)
					values('$Status','$Phase','$Customer','$Bank','$ATMID','$ATMID_2','$ATMID_3','$ATMID_4','$TrackerNo','$ATMShortName','$SiteAddress','$City','$State','$Zone','$Panel_Make','$OldPanelID','$NewPanelID','$DVRIP','$DVRName','$UserName','$Password','$live','$curentdt','$mailreceive_dt','$engname','$addedby','$remark','$DVR_Model_num','$Router_Model_num','$PanelIP','$CTS_LocalBranch','$RouterIp','$last_modified','$installationDate','$panel_power_connection', '$live_date','$unique_id)";
				
			$_ins_sql = mysqli_query($conn,$insertsql);
			$_site_added = $_site_added + 1;
		}
		$code = 200;
	}
	
//$array = array('total_site' => $key,'Data'=>$_data);
echo $_site_added;
CloseCon($con);
CloseCon($conn);
//echo json_encode(utf8ize($array));
//echo json_encode($array);
?>


