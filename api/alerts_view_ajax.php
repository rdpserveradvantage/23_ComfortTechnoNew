<?php include('db_connection.php'); 
    date_default_timezone_set('Asia/Kolkata');
    $today = date('Y-m-d');
    $con = OpenCon();
	// --- Preload panel descriptions once to avoid repeated queries ---
	$panelTables = [
		"SMART -I" => "smarti",
		"SMART-IN" => "smartinew",
		"smarti_boi" => "smarti_boi",
		"smarti_hdfc32" => "smarti_hdfc32",
		"smarti_hdfc" => "smarti_hdfc32",
		"smarti_pnb" => "smarti_jupiter",
		"smarti_jupiter" => "smarti_jupiter",
		"SEC" => "securico",
		"sec_sbi" => "sec_sbi",
		"RASS" => "rass",
		"rass_cloud" => "rass_cloud",
		"rass_sbi" => "rass_sbi",
		"rass_boi" => "rass_boi",
		"rass_pnb" => "rass_pnb",
		"securico_gx4816" => "securico_gx4816",
		"comfort" => "comfort",
		"comfort_diebold" => "comfort_diebold",
		"comfort_axis" => "comfort_axis",
		"comfort_hdfc" => "comfort_hdfc",
		"comfort_jupiter" => "comfort_jupiter",
		"comfort_sbitom2" => "comfort_sbitom2"
	];

    
function endsWith($haystack, $needle) {
    $length = strlen($needle);
    return ($length === 0) || (substr($haystack, -$length) === $needle);
}

	$panelDescriptions = [];
	foreach ($panelTables as $panelName => $tableName) {
		$sql = "SELECT Zone, SCODE, SensorName, Camera FROM $tableName";
		$res = mysqli_query($con, $sql);
		if($res){
			while ($r = mysqli_fetch_assoc($res)) {
				$panelDescriptions[$panelName][$r['Zone'] . '_' . $r['SCODE']] = $r;
			}
		}
	}
	
	$_atm_ids = $_POST['atm_list'];
   
    $atms = explode(",",$_atm_ids);
	$atmidarray = [];
	for($i=0;$i<count($atms);$i++){
		array_push($atmidarray,$atms[$i]);
	}	   
    $atmidarray=json_encode($atmidarray);
	$atmidarray=str_replace( array('[',']','"') , ''  , $atmidarray);
	$atmarr=explode(',',$atmidarray);
	$atmidarray = "'" . implode ( "', '", $atmarr )."'";

	$start = $today;
	$end = $today;
	$portal = $_POST['portal'];
	


	if($portal=="All"){
		$_sql = "SELECT  a.Customer,a.Bank,a.ATMID,a.ATMShortName,a.SiteAddress,a.DVRIP,a.Panel_make,a.zone as zon,a.City,a.State,b.id,b.panelid,b.createtime,b.receivedtime,b.comment,b.zone,b.alarm,b.closedBy,b.closedtime FROM sites a,`alerts` b WHERE a.NewPanelID=b.panelid AND a.live='Y' AND a.ATMID IN (".$atmidarray.") AND CAST(createtime AS DATE)='".$today."' ORDER BY b.id DESC";
        $_sql21server = "SELECT  a.Customer,a.Bank,a.ATMID,a.ATMShortName,a.SiteAddress,a.DVRIP,a.Panel_make,a.zone as zon,a.City,a.State,b.id,b.panelid,b.createtime,b.receivedtime,b.comment,b.zone,b.alarm,b.closedBy,b.closedtime FROM sites a,`alerts_backup` b WHERE a.NewPanelID=b.panelid AND a.live='Y' AND a.ATMID IN (".$atmidarray.") AND CAST(createtime AS DATE)='".$today."' ORDER BY b.id DESC";
	}else{
		if($portal=="Open"){
			$_sql = "SELECT  a.Customer,a.Bank,a.ATMID,a.ATMShortName,a.SiteAddress,a.DVRIP,a.Panel_make,a.zone as zon,a.City,a.State,b.id,b.panelid,b.createtime,b.receivedtime,b.comment,b.zone,b.alarm,b.closedBy,b.closedtime FROM sites a,`alerts` b WHERE a.NewPanelID=b.panelid AND a.live='Y' AND a.ATMID IN (".$atmidarray.") AND CAST(createtime AS DATE)>='".$start."' AND CAST(createtime AS DATE)<='".$end."' AND b.status='O' ORDER BY id DESC";
			$_sql21server = "SELECT  a.Customer,a.Bank,a.ATMID,a.ATMShortName,a.SiteAddress,a.DVRIP,a.Panel_make,a.zone as zon,a.City,a.State,b.id,b.panelid,b.createtime,b.receivedtime,b.comment,b.zone,b.alarm,b.closedBy,b.closedtime FROM sites a,`alerts_backup` b WHERE a.NewPanelID=b.panelid AND a.live='Y' AND a.ATMID IN (".$atmidarray.") AND CAST(createtime AS DATE)>='".$start."' AND CAST(createtime AS DATE)<='".$end."' AND b.status='O' ORDER BY id DESC";
		}else{
			$_sql = "SELECT  a.Customer,a.Bank,a.ATMID,a.ATMShortName,a.SiteAddress,a.DVRIP,a.Panel_make,a.zone as zon,a.City,a.State,b.id,b.panelid,b.createtime,b.receivedtime,b.comment,b.zone,b.alarm,b.closedBy,b.closedtime FROM sites a,`alerts` b WHERE a.NewPanelID=b.panelid AND a.live='Y' AND a.ATMID IN (".$atmidarray.") AND CAST(createtime AS DATE)>='".$start."' AND CAST(createtime AS DATE)<='".$end."' AND b.status='C' ORDER BY id DESC";
		    $_sql21server = "SELECT  a.Customer,a.Bank,a.ATMID,a.ATMShortName,a.SiteAddress,a.DVRIP,a.Panel_make,a.zone as zon,a.City,a.State,b.id,b.panelid,b.createtime,b.receivedtime,b.comment,b.zone,b.alarm,b.closedBy,b.closedtime FROM sites a,`alerts_backup` b WHERE a.NewPanelID=b.panelid AND a.live='Y' AND a.ATMID IN (".$atmidarray.") AND CAST(createtime AS DATE)>='".$start."' AND CAST(createtime AS DATE)<='".$end."' AND b.status='C' ORDER BY id DESC";
		}
	}
    $sql = mysqli_query($con,$_sql);
	$count = 1 ; 
		$dataArray = array();
		  if(mysqli_num_rows($sql)>0){
			  while($sql_result = mysqli_fetch_assoc($sql)){
				    $alarm = $sql_result['alarm'];
					$_panelMake = $sql_result["Panel_make"];
					$key = $sql_result["zone"] . '_' . $sql_result["alarm"];
					$alarmmsg = "";
					if (array_key_exists($key, $panelDescriptions[$_panelMake])) {
						$descRow = $panelDescriptions[$_panelMake][$key] ?? ['SensorName' => '', 'Camera' => ''];

						// Check if event is Restoral
						$isRestoral = endsWith($alarm, "R");  // or endsWith($key,"R")

						$alarmmsg = $isRestoral ? $descRow["SensorName"] . ' Restoral' : $descRow["SensorName"];
					}
				  
					  $zone = $sql_result['zone'];
					  
					   $panelid = $sql_result['panelid'];
					   $_site_atmid = $sql_result['ATMShortName'];
					  // $_site_atmid = getsitedetail('ATMShortName',$panelid,$con);
					   $createdatetime = $sql_result['createtime'];
					   $closedatetime = $sql_result['closedtime'];
					   $duration = "";
					   if($createdatetime!='' && $closedatetime!=''){
						$datetime1 = new DateTime($closedatetime);
						$datetime2 = new DateTime($createdatetime);
						$interval = $datetime1->diff($datetime2);
						
						$elapsedyear = $interval->format('%y');
						$elapsedmon = $interval->format('%m');
						$elapsed_day = $interval->format('%a');
						$elapsedhr = $interval->format('%h');
						$elapsedmin = $interval->format('%i');
						$elapsedsec = $interval->format('%s');
						if($elapsedhr<10){
							$elapsedhr = "0".$elapsedhr;
						}
						if($elapsedmin<10){
							$elapsedmin = "0".$elapsedmin;
						}
						$duration = $elapsedhr.":".$elapsedmin;
					   }
					   $_newdata = array();
					   $_newdata['atmid'] = $sql_result['ATMID'];
					   $_newdata['panelid'] = $panelid;
					 //  $_newdata['location'] = $_site_atmid;
					//   $_newdata['address'] = $sql_result['SiteAddress']; 
					   $_newdata['state'] = $sql_result['State'];
					   $_newdata['city'] = $sql_result['City'];
					   $_newdata['branch_code'] = $_site_atmid;
					   $_newdata['alert_type'] = $alarmmsg;
						$_newdata['alarm'] = $sql_result['alarm'];
						$_newdata['zone'] = $zone;
						$_newdata['createdatetime'] = $createdatetime;
						$_newdata['closedatetime'] = $closedatetime;
						$_newdata['duration'] = $duration;
						$_newdata['dvrip'] = $sql_result['DVRIP']; 
						$_newdata['comment'] = $sql_result['comment'];
						$_newdata['id'] = $sql_result['id'];
						$_newdata['closedby'] = $sql_result['closedBy'];
						array_push($dataArray,$_newdata);
				}
		  }else{
			$newserverCon = OpenNewCon();
			$newserversql = mysqli_query($newserverCon,$_sql21server);
			
			if(mysqli_num_rows($newserversql)>0){
			  while($newsql_result = mysqli_fetch_assoc($newserversql)){
				    $alarm = $newsql_result['alarm'];
					$_panelMake = $newsql_result["Panel_make"];
					$key = $newsql_result["zone"] . '_' . $newsql_result["alarm"];
					$alarmmsg = "";
					if (array_key_exists($key, $panelDescriptions[$_panelMake])) {
						$descRow = $panelDescriptions[$_panelMake][$key] ?? ['SensorName' => '', 'Camera' => ''];

						// Check if event is Restoral
						$isRestoral = endsWith($alarm, "R");  // or endsWith($key,"R")

						$alarmmsg = $isRestoral ? $descRow["SensorName"] . ' Restoral' : $descRow["SensorName"];
					}
				  
					  $zone = $newsql_result['zone'];
					  
					   $panelid = $newsql_result['panelid'];
					   $_site_atmid = $newsql_result['ATMShortName'];
					  // $_site_atmid = getsitedetail('ATMShortName',$panelid,$con);
					   $createdatetime = $newsql_result['createtime'];
					   $closedatetime = $newsql_result['closedtime'];
					   $duration = "";
					   if($createdatetime!='' && $closedatetime!=''){
						$datetime1 = new DateTime($closedatetime);
						$datetime2 = new DateTime($createdatetime);
						$interval = $datetime1->diff($datetime2);
						
						$elapsedyear = $interval->format('%y');
						$elapsedmon = $interval->format('%m');
						$elapsed_day = $interval->format('%a');
						$elapsedhr = $interval->format('%h');
						$elapsedmin = $interval->format('%i');
						$elapsedsec = $interval->format('%s');
						if($elapsedhr<10){
							$elapsedhr = "0".$elapsedhr;
						}
						if($elapsedmin<10){
							$elapsedmin = "0".$elapsedmin;
						}
						$duration = $elapsedhr.":".$elapsedmin;
					   }
					   $_newdata = array();
					   $_newdata['atmid'] = $newsql_result['ATMID'];
					   $_newdata['panelid'] = $panelid;
					 //  $_newdata['location'] = $_site_atmid;
					//   $_newdata['address'] = $sql_result['SiteAddress']; 
					   $_newdata['state'] = $newsql_result['State'];
					   $_newdata['city'] = $newsql_result['City'];
					   $_newdata['branch_code'] = $_site_atmid;
					   $_newdata['alert_type'] = $alarmmsg;
						$_newdata['alarm'] = $newsql_result['alarm'];
						$_newdata['zone'] = $zone;
						$_newdata['createdatetime'] = $createdatetime;
						$_newdata['closedatetime'] = $closedatetime;
						$_newdata['duration'] = $duration;
						$_newdata['dvrip'] = $newsql_result['DVRIP']; 
						$_newdata['comment'] = $newsql_result['comment'];
						$_newdata['id'] = $newsql_result['id'];
						$_newdata['closedby'] = $newsql_result['closedBy'];
						array_push($dataArray,$_newdata);
				}
		    }
			
			CloseCon($newserverCon);
			
		  }
						  
if(count($dataArray)>0){
	$array = array(['Code'=>200,'res_data'=>$dataArray]);
}else{
	$array = array(['Code'=>201,'sql'=>$_sql]);
}


CloseCon($con);
echo json_encode($array);
?>
