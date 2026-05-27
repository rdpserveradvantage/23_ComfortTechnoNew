<?php session_start();include('db_connection.php'); $con = OpenCon();
date_default_timezone_set('Asia/Kolkata');
 
 $current_datetime = date('Y-m-d H:i:s');
 
        $id = $_SESSION['userid'];

//$month = $_GET['month'];
//$year = $_GET['year'];

function createDateRangeArray($strDateFrom,$strDateTo)
{
    // takes two dates formatted as YYYY-MM-DD and creates an
    // inclusive array of the dates between the from and to dates.

    // could test validity of dates here but I'm already doing
    // that in the main script

    $aryRange = [];

    $iDateFrom = mktime(1, 0, 0, substr($strDateFrom, 5, 2), substr($strDateFrom, 8, 2), substr($strDateFrom, 0, 4));
    $iDateTo = mktime(1, 0, 0, substr($strDateTo, 5, 2), substr($strDateTo, 8, 2), substr($strDateTo, 0, 4));

    if ($iDateTo >= $iDateFrom) {
        array_push($aryRange, date('Y-m-d', $iDateFrom)); // first entry
        while ($iDateFrom<$iDateTo) {
            $iDateFrom += 86400; // add 24 hours
            array_push($aryRange, date('Y-m-d', $iDateFrom));
        }
    }
    return $aryRange;
}

$start_date = $_GET['start_date'];
$end_date = $_GET['end_date'];
	//	$start_date = '2023-10-03';
	//	$end_date = '2023-10-03';

		$_dt_range = createDateRangeArray($start_date,$end_date);

		$today = date('Y-m-d');
		$today_split = explode("-",$today);
		$this_year = $today_split[0];
		$this_month = $today_split[1];
		$created_at = date('Y-m-d H:i:s');

		$split_created_at = explode(' ',$created_at);
		$split_time = explode(":", $split_created_at[1]);
		$nowtime_hour = $split_time[0];

		$current_mon = date('m');

		$site_monitoring_charges = "3550";

		
   $filters = "Daily Availability Report Filter Data ";
if(isset($_GET['atmid'])){
    $atmid = $_GET['atmid'];
}


$filters .= " Report Range Start Date : ".$start_date." And End Date : ".$end_date;



$list=array();$list1=array();

$month = date('m');
$year = date('Y');

$uptime_arr = array();
	$downtime_arr = array();
for($d=1; $d<=31; $d++)
{
    $time=mktime(12, 0, 0, $month, $d, $year);          
    if (date('m', $time)==$month){       
        $list[]=date('Y-m-d-D', $time);
		if($d==1){
			$_first_date_month = date('Y-m-d', $time);
		}
		$list1[]=date('Y-m-d', $time);
		$uptime_arr[] = 0;
		$downtime_arr[] = 0;
	}
}

if($atmid!=''){
	$sql_qry = "select s.ATMID,s.SN,s.SiteAddress,s.DVRIP,s.PanelIP,s.RouterIp,s.ATMID_2,s.ATMID_3,s.ATMID_4,s.live_date,s.Zone,s.State from sites s where s.ATMID='".$atmid."' and (s.live='Y' OR s.live='T') GROUP BY s.SN";
	
}else{
	$sql_qry = "select s.ATMID,s.SN,s.SiteAddress,s.DVRIP,s.PanelIP,s.RouterIp,s.ATMID_2,s.ATMID_3,s.ATMID_4,s.live_date,s.Zone,s.State,sc.Circle,sc.site_type from sites s where (s.live='Y' OR s.live='T') GROUP BY s.SN";
	
}

 //echo $sql_qry;die;
 $sql = mysqli_query($con,$sql_qry); 
 
 
?>
<div class="table-responsive">
                    <table id="order-listing" class="table">
                      <thead >
                        <tr>
						    <th>SI</th><th>ATMID</th><th>ATMID2</th><th>ATMID3</th><th>ATMID4</th>
							<th>ZONE</th>
							<th>State</th>
							<th>Location</th>
							<th>Total Sites Down in Hrs & Min</th>
							<th>Total Downtime in %</th>
							<th>Total Uptime in (%)</th>					
                        </tr>
                      </thead>
                      <tbody>
					    <?php $yesterday = date('Y-m-d',strtotime("-1 days"));
						      $today = date('Y-m-d');
							// $start_date = $_first_date_month;
							  
                              $last_date =  date("Y-m-t", strtotime($_first_date_month));
							 // $end_date = $last_date;
                        $count = 0; $tot_daycnt = 0;
						$tot_daycnt = count($_dt_range);
						if($end_date==$today){
							$total_timemonth = ($tot_daycnt - 1) * 24;
							$total_timemonth = $total_timemonth + $nowtime_hour;
							
						}else{
							$total_timemonth = $tot_daycnt * 24;
						}
						 if(mysqli_num_rows($sql)){
							while($sql_result = mysqli_fetch_assoc($sql)){
								$atm_id = $sql_result['ATMID'];
								$atm_id2 = $sql_result['ATMID_2'];
								$atm_id3 = $sql_result['ATMID_3'];
								$atm_id4 = $sql_result['ATMID_4'];
								$live_dt = $sql_result['live_date'];
								$site_type = $sql_result['site_type'];
								$live_dt_arr = explode("-",$live_dt);
								$live_dt_year = "";$live_dt_month = "";
								if(count($live_dt_arr)==3){
								  $live_dt_year = $live_dt_arr[0];
								  $live_dt_month = $live_dt_arr[1];
								}
								$_view = 0;
								if(count($_circle_name_array)==0){
									$_view = 1;
								}else{
									if(in_array($atm_id,$_circle_name_array)){
									   $_view = 1;
									}
								}
								
								if($_view == 1){
									$site_address = $sql_result['SiteAddress'];
									
									$_Zone = $sql_result['Zone'];
									$_circleName = $sql_result['Circle'];
									$sn = $sql_result['SN'];
									$site_live_date = $sql_result['live_date'];
									$_State = $sql_result['State'];
									
									$count++;
									
									$total_uptime = 0;$total_downtime = 0;
									$tot_cnt = 0; $is_lies = 0;
									// newnetwork_report_new_26082024  newnetwork_report_new
									$net_qry_sql = "SELECT uptime,downtime,month_date FROM `newnetwork_report_new` WHERE SN='".$sn."' AND month_date>='".$start_date."' AND month_date<='".$end_date."' group by month_date";
									$net_sql_res = mysqli_query($con,$net_qry_sql);
									$total_time = 0;
									$total_net_his = mysqli_num_rows($net_sql_res);
									$net_his_not = 0;
									$atlastmonthdate = '';
									if($total_net_his>0){
										while($net_his_sql_result = mysqli_fetch_assoc($net_sql_res)){
											$total_downtime = $total_downtime + $net_his_sql_result['downtime'];
											
										}
									}
									
									$tot_dwntime = $total_downtime;
									$total_uptime = $total_timemonth - $total_downtime;
								
										
															 
										 $downtime_percent = 0;
										 
										 if($total_timemonth>0){
										 $downtimepercent = ($total_downtime * 100)/$total_timemonth;
										 $downtime_percent = number_format((float)$downtimepercent, 2, '.', '');
										 
										 }
										 
										 $available_percent = 100 - $downtime_percent;
										// $downtime_percent_int = (int) $downtimepercent;
										 
										if($total_downtime>200){
											$tot_dwntime = $total_downtime;
											
										}else{
											$tot_dwntime = 0;
										}	
                                    
									
									?>
									   <tr>
									       <td><?php echo $count;?></td>
										   <td><?php echo $atm_id;?></td><td><?php echo $atm_id2;?></td>
										   <td><?php echo $atm_id3;?></td>
										   <td><?php echo $atm_id4;?></td> 
										   <td><?php echo $_Zone;?></td>
										   <td><?php echo $sql_result['State'];?></td>
										   <td><?php echo $site_address;?></td>
						                   <td><?php echo $total_downtime;?></td>
										   <td><?php echo $downtime_percent;?></td><td><?php echo $available_percent;?>
										   
										</tr>
								
								<?php   //}
									  }
								   }
								 }
								  CloseCon($con);
								?>
                      </tbody>
                    </table>
                  </div>

