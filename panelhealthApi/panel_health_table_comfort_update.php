<?php include('db_connection.php'); 
 date_default_timezone_set('Asia/Kolkata');
 $created_at = date('Y-m-d H:i:s');
 $today_date = date('Y-m-d');
 
 function getPanelTable($panelName) {
    

    // Mapping of panel names to their respective tables
    $tableMapping = [
        'comfort' => 'comfort',
        'comfort_diebold' => 'comfort_diebold',
        'comfort_hdfc' => 'comfort_hdfc',
        'comfort_sbitom2' => 'comfort_sbitom2',
        'rass' => 'rass',
        'rass_boi' => 'rass_boi',
        'rass_cloud' => 'rass_cloud',
        'rass_pnb' => 'rass_pnb',
        'rass_sbi' => 'rass_sbi',
        'sec' => 'securico',
        'securico_gx4816' => 'securico_gx4816',
        'sec_sbi' => 'sec_sbi',
        'smart -i' => 'smarti',
        'smart-in' => 'smarti',
        'smarti_boi' => 'smarti_boi',
        'smarti_hdfc32' => 'smarti_hdfc32',
        'smarti_pnb' => 'smarti_pnb',
        'smarti_jupiter' => 'smarti_jupiter',
        'comfort_jupiter' => 'comfort_jupiter'
    ];
    
    return $tableMapping[strtolower($panelName)] ?? null;
}

// Function to get zone number for a sensor type from panel's table
function getSensorZone($con, $panelName, $sensorType) {
     $tableName = getPanelTable($panelName);
    // echo 'echo $tableName ' . $tableName ; 
    if (!$tableName) return null;
    
    $sensorType = mysqli_real_escape_string($con, $sensorType);
    $query = "SELECT ZONE FROM `$tableName` WHERE alert LIKE '%$sensorType%'";
    // echo "THIS : " . $query . "<br>"; // Debug output
    
    $result = mysqli_query($con, $query);
    if ($result && $row = mysqli_fetch_assoc($result)) {
        return $row['ZONE'];
    }
    return null;
}
 
    function datetimediff($datetime){
	    $datetime1 = new DateTime();
		$datetime2 = new DateTime($datetime);
		$interval = $datetime1->diff($datetime2);
		//$elapsed = $interval->format('%y years %m months %a days %h hours %i minutes %s seconds');
		$elapsed = $interval->format('%i');
		return $elapsed;
    }
    
?>
<?php 
$org_id_arr = [1,2,4,5,6,7,8,18,22,24,1003,1004];
$org_name_arr = ["CTS","Hitachi","Hitachi SBI TOM","Hitachi Writer","SBI TOM","BOI CTS EM","HDFC Diebold","AGS_HDFC","HDFC Euronet Revamp","BOI CTS","Euronet HDFC","PNB CTS"];
$_site_update = 0;
$con = OpenCon();
//$mac_id = $_POST['mac_id'];
$panel_health_api_response_sql = mysqli_query($con,"select * from panel_health_api_response");
if(mysqli_num_rows($panel_health_api_response_sql)>0){
    while($panel_health_api_access = mysqli_fetch_assoc($panel_health_api_response_sql)){
			$zone_config = $panel_health_api_access['zone_config'];
			$atmid = $panel_health_api_access['atmid'];
			$connection_display = $panel_health_api_access['connection_display'];
			//$zone_config_data = json_decode($zone_config);
			//echo '<pre>';print_r($zone_config_data);echo '</pre>';die;
			

		   $zoneConfig = json_decode($zone_config, true);
		   $zoneData = [];
		  // echo '<pre>';print_r($zoneConfig);echo '</pre>';die;
		   if (is_array($zoneConfig)) {
			   // Extract only zones from API response
			   foreach ($zoneConfig as $zone) {
				   $zoneNo = $zone['zone_no'];
				   $enabled = $zone['enabled'];
				   $armed = $zone['armed'];
				   $zoneType = $zone['type'];
				   $zonestatus = $zone['status'];
				   if($enabled==0){
					    $status = 2;
				   }else{
					    if($armed==0){
						  $status = 9;  
					    }else{
							if($zonestatus==0){
								$status = 0;
							}else{
								$status = 1;
							}
						}
				   }
				   
				   if ($zoneNo >= 1 && $zoneNo <= 37) {
					   $zoneData["zon$zoneNo"] = $status;
				   }
			   }
		   }
		   
		   // Always update connection_display and created_at too
		   $zoneData['status'] = $connection_display;
		   $zoneData['udate'] = $created_at;
		   
		   // Check if atmid exists
		   $checkQuery = "SELECT * FROM panel_health_new_data WHERE atmid = '$atmid' LIMIT 1";
		  // echo $checkQuery;die;
		   $_checkresult = mysqli_query($con, $checkQuery);
		   
		   if (mysqli_num_rows($_checkresult) > 0) {
			   // ATMID exists — update only found zones + status + udate
			   $setClauses = [];
			   foreach ($zoneData as $key => $val) {
				   $setClauses[] = "`$key` = '$val'";
			   }
			   $setClauseString = implode(", ", $setClauses);
		   
			   $updateQuery = "UPDATE panel_health_new_data SET $setClauseString WHERE atmid = '$atmid'";
			   mysqli_query($con, $updateQuery);
			   $_site_update = $_site_update + 1;
		   }else{
			   $sitecheckQuery = "SELECT * FROM sites WHERE ATMID = '$atmid' AND live='Y' LIMIT 1";
			   $site_result = mysqli_query($con, $sitecheckQuery);
			   
			   if (mysqli_num_rows($site_result) > 0) {
				   $site_access = mysqli_fetch_assoc($site_result);
				   $panel_make = $site_access['Panel_Make'];
				   $dvr_ip = $site_access['DVRIP'];
				   $panel_id = $site_access['NewPanelID'];
				   $unique_id = $site_access['unique_id'];
			   
				   $sql_panel_health = "INSERT INTO panel_health_new_data (`udate`, `panelName`, `ip`, `panelid`, `unique_id`, `atmid`) VALUES ('$created_at','$panel_make','$dvr_ip','$panel_id','$unique_id','$atmid')"; 
					  
				   $panel_health_result = mysqli_query($con, $sql_panel_health); 
				   
				   $setClauses = [];
				   foreach ($zoneData as $key => $val) {
					   $setClauses[] = "`$key` = '$val'";
				   }
				   $setClauseString = implode(", ", $setClauses);
			   
				   $updateQuery = "UPDATE panel_health_new_data SET $setClauseString WHERE atmid = '$atmid'";
				   mysqli_query($con, $updateQuery);
				   
				   $_site_update = $_site_update + 1;
			   }
		   }
		   

		}
}

    echo $_site_update;
?>





