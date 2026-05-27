<?php include('db_connection.php'); $con = OpenCon();
date_default_timezone_set('Asia/Kolkata');
$today = date('Y-m-d');
$created_at = date('Y-m-d H:i:s');
$created_date = date('Y-m-d');

$split_created_at = explode(' ',$created_at);
$split_time = explode(":", $split_created_at[1]);
$nowtime_hour = $split_time[0];

function lastcommunicationdiff($datetime1,$datetime2){
	    $datetime2 = new DateTime($datetime2);
		$interval = $datetime1->diff($datetime2);
		
		$elapsedyear = $interval->format('%y');
		$elapsedmon = $interval->format('%m');
		$elapsed_day = $interval->format('%a');
		$elapsedhr = $interval->format('%h');
		$elapsedmin = $interval->format('%i');
		$not = 0;
		if($elapsedyear>0){$not=$not+1;}
		if($elapsedmon>0){$not=$not+1;}
		if($elapsed_day>0){$not=$not+1;}
		//if($elapsedhr>0){$not=$not+1;}
		$min = $elapsedmin;
		$hour = $elapsedhr;
		if($not>0){
			$return = 0;
		}else{
			if($hour<=24){
				$return = 1;
			}else{
				$return = 0;
			}
		}
				
		return $return;	   
  }

	$client = "Hitachi";
    $bank = "PNB";
	
	$yesterday = date('Y-m-d',strtotime("-1 days"));
	$lastmonth = date('Y-m-d',strtotime("-30 days"));
	
	// network_report_list_test
	$del_sql_qry = "delete from network_report_list where SN NOT IN (SELECT SN from sites where Customer='Hitachi' AND Bank='PNB' AND live='Y')";
	$del_sql = mysqli_query($con,$del_sql_qry); 
	
	$check_sql_qry = "select s.live,s.Customer,s.Bank,s.ATMID,s.SN,s.SiteAddress,s.DVRIP,s.PanelIP,s.RouterIp,s.ATMID_2
                 from sites s where s.Customer='".$client."' and s.Bank='".$bank."' and s.live='Y' AND s.SN NOT IN (SELECT SN from network_report_list)";
	$check_sql = mysqli_query($con,$check_sql_qry); 
	
	//echo mysqli_num_rows($check_sql);die;
	$total_insert = 0;
	if(mysqli_num_rows($check_sql)){
		while($sql_result = mysqli_fetch_assoc($check_sql)){
			$customer = $sql_result['Customer'];
			$bank = $sql_result['Bank'];
			$atm_id = $sql_result['ATMID'];
			$live = $sql_result['live'];
			
			$router_status = 0;
			$dvr_status = 0;
			$panel_status = 0;
			
			$dvr_online_count = 0;
			$dvr_offline_count = 0;
			$router_online_count = 0;
			$router_offline_count = 0;
			$panel_online_count = 0;
			$panel_offline_count = 0;
			
			$router_status_total = 0;
			$router_status_online = 0;
			$dvr_status_total = 0;
			$dvr_status_online = 0;
			$panel_status_total = 0;
			$panel_status_online = 0;
			$dvronlinepercent = 0;
			$routeronlinepercent = 0;
			$panelonlinepercent = 0;
			
			$site_address = $sql_result['SiteAddress'];
			$atm_id = $sql_result['ATMID'];$atm_id_2 = $sql_result['ATMID_2'];
			$dvrip = $sql_result['DVRIP'];
			$panelip = $sql_result['PanelIP'];
			$routerip = $sql_result['RouterIp'];
			$sn = $sql_result['SN'];
			
			
			$insert_sql = "insert into network_report_list (SN,Customer,Bank,ATMID,SiteAddress,router_status,router_ip,router_lastcommunication,router_online_count,router_tot_count,router_online_percent,dvr_status,dvr_ip,dvr_lastcommunication,dvr_online_count,dvr_tot_count,dvr_online_percent,panel_status,panel_ip,panel_lastcommunication,panel_online_count,panel_tot_count,panel_online_percent,created_at,last_action_date,live)
							  values('".$sn."','".$customer."','".$bank."','".$atm_id."','".$site_address."','".$router_status."','".$routerip."','".$created_at."','".$router_status_online."','".$router_status_total."','".$routeronlinepercent."','".$dvr_status."','".$dvrip."','".$created_at."','".$dvr_status_online."','".$dvr_status_total."','".$dvronlinepercent."','".$panel_status."','".$panelip."','".$created_at."','".$panel_status_online."','".$panel_status_total."','".$panelonlinepercent."','".$created_at."','".$yesterday."','".$live."')";
				//echo $insert_sql;die;
				$result=mysqli_query($con,$insert_sql) ;
				$total_insert = $total_insert + 1;
		}
	}
	
	echo 'Total Inserted : '.$total_insert;
	  CloseCon($con);
	?>
                      
