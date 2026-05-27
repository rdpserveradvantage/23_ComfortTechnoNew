<?php include('db_connection.php'); $con = OpenCon();
date_default_timezone_set('Asia/Kolkata');
$today = date('Y-m-d');
$created_at = date('Y-m-d H:i:s');
//echo $created_at;die;
$split_created_at = explode(' ',$created_at);
$split_time = explode(":", $split_created_at[1]);
$nowtime_hour = $split_time[0];
$total_hour_time = 0;
$lower_limit_arr = [0,3,6,9,12,15,18,21];
for($i=0;$i<count($lower_limit_arr);$i++){
	if($split_time[0]>=$lower_limit_arr[$i]){
		$total_hour_time = $total_hour_time + 1;
	}
}

 
$list=array();$list1=array();
$month = date('m');
$month = (int)$month;
$year = date('Y');

for($d=1; $d<=31; $d++)
{
    $time=mktime(12, 0, 0, $month, $d, $year);          
    if (date('m', $time)==$month){       
        $list[]=date('Y-m-d-D', $time);
		$list1[]=date('Y-m-d', $time);
	}
}

$yesterday = date('Y-m-d',strtotime("-1 days"));

$yester_date_split = explode("-",$yesterday);

$yester_date_month = $yester_date_split[1];

$mon_date = $yesterday;
$month= (int)$yester_date_month;
$year=$yester_date_split[0];

$mon_date = "2026-01-21";

$sql_qry = "SELECT * from `newnetwork_report_new` WHERE month_date='".$mon_date."' AND month='".$month."' AND year='".$year."'";
 
 $sql = mysqli_query($con,$sql_qry); 
 $yesterday = date('Y-m-d',strtotime("-1 days"));
	//$today = date('Y-m-d');
$count = 0; 
//echo mysqli_num_rows($sql);die;
if(mysqli_num_rows($sql)){
	while($sql_result = mysqli_fetch_assoc($sql)){
		$tbl_id = $sql_result['id'];
		$atm_id = $sql_result['atmid'];
		$_view = 1;

		if($_view == 1){
			
			$SN = $sql_result['SN'];
			$_ip = $sql_result['ip'];
			//$_ip = '25.25.3.29';
			$_mon_dt = $sql_result['month_date'];
			$site_up_date = $sql_result['month_date'];
			$total_time = 24;$net_his_not = 0;
			$tot_cnt = 0;
			$_isonline = 0;
			
			$check_site_online = "SELECT * FROM `dvr_history` WHERE ip='".$_ip."' AND CAST(cdate AS DATE)='".$_mon_dt."' AND status=1 ORDER BY `id` DESC LIMIT 1";
			//echo $check_site_online;die;
			$get_site_online_result = mysqli_query($con, $check_site_online);
			
			if(mysqli_num_rows($get_site_online_result)>0){
				$get_site_online_result_data = mysqli_fetch_assoc($get_site_online_result);
				$_online_last_cdate = $get_site_online_result_data['cdate'];
				$_online_last_id = $get_site_online_result_data['id'];
				$_isonline = 1;
			}
			//echo $_isonline;die;
			if($_isonline==1){
				$check_site_offline = "SELECT * FROM `dvr_history` WHERE id<'".$_online_last_id."' AND ip='".$_ip."' AND CAST(cdate AS DATE)='".$_mon_dt."' AND status=0 ORDER BY `id` DESC LIMIT 1";
			    $get_site_offline_result = mysqli_query($con, $check_site_offline);
				if(mysqli_num_rows($get_site_offline_result)>0){
					$get_site_offline_result_data = mysqli_fetch_assoc($get_site_offline_result);
					$_offline_last_cdate = $get_site_offline_result_data['cdate'];
					$_online_last_id = $get_site_offline_result_data['id'];
					$site_status = "Online";
					
					$datetime1 = new DateTime($_online_last_cdate);
					$datetime2 = new DateTime($_offline_last_cdate);
					$interval = $datetime1->diff($datetime2);
					
					$elapsedyear = $interval->format('%y');
					$elapsedmon = $interval->format('%m');
					$elapsed_day = $interval->format('%a');
					$elapsedhr = $interval->format('%h');
					$elapsedmin = $interval->format('%i');
					$elapsedsec = $interval->format('%s');
					
					$downtime = $elapsedhr;
					$uptime = 24 - $downtime;
				}else{
					$uptime = 24;
					$downtime = 0;
				}
			}else{
				$check_site_offline = "SELECT * FROM `dvr_history` WHERE ip='".$_ip."' AND CAST(cdate AS DATE)='".$_mon_dt."' AND status=0 ORDER BY `id` DESC LIMIT 1";
			    $get_site_offline_result = mysqli_query($con, $check_site_offline);
				$site_status = "Offline";
				$downtime = 24;
				$uptime = 0;
			}
		//	echo $uptime.' '.$downtime;die;
			$_update_qry = "UPDATE newnetwork_report_new SET uptime='".$uptime."' , downtime='".$downtime."' WHERE id='".$tbl_id."'";
			$_update_data = mysqli_query($con, $_update_qry);	
            $count = $count + 1;			
	
		}
	}
}
		CloseCon($con);
		echo $count;
	?>
                     