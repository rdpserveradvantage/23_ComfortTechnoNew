<?php session_start();include('db_connection.php'); $con = OpenCon();
date_default_timezone_set('Asia/Kolkata');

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
	//	$start_date = '2024-12-23';
	//	$end_date = '2025-01-13';

		$_dt_range = createDateRangeArray($start_date,$end_date);
		
	//	echo '<pre>';print_r($_dt_range);echo '</pre>';die;

		$today = date('Y-m-d');
		$today_split = explode("-",$today);
		$this_year = $today_split[0];
		$this_month = $today_split[1];
		$created_at = date('Y-m-d H:i:s');

		$split_created_at = explode(' ',$created_at);
		$split_time = explode(":", $split_created_at[1]);
		$nowtime_hour = $split_time[0];

		$current_mon = date('m');

?>
        <div class="table-responsive">
                    <table id="order-listing" class="table">
                      <thead >
                        <tr>
						    <th>SNo.</th><th>Date</th>
							<th>24 Hrs Start Zipped Done</th>
							<th>24 Hrs Start Zipped Not Done</th>
							<th>Rejected Start Zipped Done</th>
							<th>Rejected Start Zipped Not Done</th>
							<th>Dispute Start Zipped Done</th>
							<th>Dispute Start Zipped Not Done</th>
							<!-- <th>Last Zipped Time</th> -->				
                        </tr>
                      </thead>
                      <tbody>
					    <?php 
						
							$count = 0;
							for($i=0;$i<count($_dt_range);$i++){	
								$live_dt = $_dt_range[$i];
								$_date_check = str_replace("-","_",$live_dt);
								
								// newnetwork_report_new_26082024  newnetwork_report_new
								$net_qry_sql = "SELECT id,footage_status,footage_type,created_at FROM `footage_details_available_start_zip` WHERE dt='".$_date_check."'";
								$net_sql_res = mysqli_query($con,$net_qry_sql);
								$total_24Hrs_Done = 0; $total_24Hrs_NotDone = 0;
								$total_net_his = mysqli_num_rows($net_sql_res);
								$total_Rejected_Done = 0; $total_Rejected_NotDone = 0;
								$total_Dispute_Done = 0; $total_Dispute_NotDone = 0;
								if($total_net_his>0){
									while($net_his_sql_result = mysqli_fetch_assoc($net_sql_res)){
										$_footage_type = $net_his_sql_result['footage_type'];
										$_footage_status = $net_his_sql_result['footage_status'];
										if($_footage_type=='24Hrs'){
											if($_footage_status==1){
												$total_24Hrs_Done = $total_24Hrs_Done + 1;
											}else{
												$total_24Hrs_NotDone = $total_24Hrs_NotDone + 1;
											}
										}
										if($_footage_type=='Rejected'){
											if($_footage_status==1){
												$total_Rejected_Done = $total_Rejected_Done + 1;
											}else{
												$total_Rejected_NotDone = $total_Rejected_NotDone + 1;
											}
										}
										if($_footage_type=='Dispute'){
											if($_footage_status==1){
												$total_Dispute_Done = $total_Dispute_Done + 1;
											}else{
												$total_Dispute_NotDone = $total_Dispute_NotDone + 1;
											}
										}
									}
								}
									
									$count++;
									
									?>
									   <tr>
									       <td><?php echo $count;?></td>
										   <td><?php echo $live_dt;?></td>
										   <td><?php echo $total_24Hrs_Done;?></td>
										   <td><?php echo $total_24Hrs_NotDone;?></td>
										   <td><?php echo $total_Rejected_Done;?></td>
										   <td><?php echo $total_Rejected_NotDone;?></td>
						                   <td><?php echo $total_Dispute_Done;?></td><td><?php echo $total_Dispute_NotDone;?></td>
										   
										</tr>
								
								<?php  
								   }
								
								  CloseCon($con);
								?>
                      </tbody>
                    </table>
                  </div>

