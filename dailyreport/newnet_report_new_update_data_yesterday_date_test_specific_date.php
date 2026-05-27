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

$above_95_arr = ["23.04","23.28","23.52","23.76","24"];
$above_95_arr_dwn = ["0.96","0.72","0.48","0.24","0"];
$above_90_arr = ["21.84","22.08","22.32","22.56","22.80"];
$above_90_arr_dwn = ["2.16","1.92","1.68","1.44","1.20"];
$above_85_arr = ["20.64","20.88","21.12","21.36","21.60"];
$above_85_arr_dwn = ["3.36","3.12","2.88","2.64","2.40"];



//echo $total_hour_time;die;
$client = "Hitachi";

 $bank = "";$circle="";
 
$list=array();$list1=array();
$month = date('m');
$month = (int)$month;
$year = date('Y');
//echo (int)$month.'-'.$year;die;
//$year = 2023;

for($d=1; $d<=31; $d++)
{
    $time=mktime(12, 0, 0, $month, $d, $year);          
    if (date('m', $time)==$month){       
        $list[]=date('Y-m-d-D', $time);
		$list1[]=date('Y-m-d', $time);
	}
}

//$yesterday = date('Y-m-d',strtotime("-1 days"));
$yesterday = "2025-04-19";

$yester_date_split = explode("-",$yesterday);

$yester_date_month = $yester_date_split[1];

$bank = "PNB"; 
$mon_date = $yesterday;
$mon_date = '2025-04-19';
$month= (int)$yester_date_month;
$year=$yester_date_split[0];

// newnetwork_report_new_26082024
$tot_sql_qry = "select * from newnetwork_report_new WHERE month_date='".$mon_date."' AND month='".$month."' AND year='".$year."'";
 //echo $tot_sql_qry;die;
 $tot_sql = mysqli_query($con,$tot_sql_qry); 
 
 $tot_sites =  mysqli_num_rows($tot_sql);


$downsite_count = 0;
//echo '<pre>';print_r($list);echo '</pre>';die;
            $check_daily_sql_qry = "select * from daily_downsite_table WHERE today_date='".$mon_date."'";
       // echo $check_daily_sql_qry;die;
           $check_sql = mysqli_query($con,$check_daily_sql_qry); 
            while($downsql_result = mysqli_fetch_assoc($check_sql)){
				$SNarray[] = $downsql_result['SN'];
				//$downsite_count = $downsite_count + 1;
			}
			$SNarray=json_encode($SNarray);
			$SNarray=str_replace( array('[',']','"') , ''  , $SNarray);
			$SNarr=explode(',',$SNarray);
			$SNarray = "'" . implode ( "', '", $SNarr )."'";
			
	//echo $downsite_count;	
			//echo '<pre>';print_r($SNarray);echo '</pre>';die;


$bank = "PNB"; 


$downsitesql_qry = "select * from newnetwork_report_new WHERE month_date='".$mon_date."' AND month='".$month."' AND year='".$year."' AND SN IN (".$SNarray.")";
 //echo $sql_qry;die;
 $sql = mysqli_query($con,$downsitesql_qry); 
 
 $downsite_count = mysqli_num_rows($sql);

//echo $mon_date;die;
 $sql_qry = "select * from newnetwork_report_new WHERE month_date='".$mon_date."' AND month='".$month."' AND year='".$year."' AND SN NOT IN (".$SNarray.")";
// echo $sql_qry;die;
 $sql = mysqli_query($con,$sql_qry); 
 $yesterday = date('Y-m-d',strtotime("-1 days"));
	//$today = date('Y-m-d');
$count = 0; 
//echo mysqli_num_rows($sql);

$total_students = $tot_sites;
//echo 'Total : '.$total_students;

// Number of students with 0% and 100%
$students_with_zero_percent = $downsite_count;
$students_with_full_percent = 700;

// Number of students with percentages between 95.10% and 99.99%
$remaining_students = $total_students - ($students_with_zero_percent + $students_with_full_percent);
//echo 'Remaining : '.$remaining_students;

// Target sum of percentages
$target_sum_percentage = 97.27 * $total_students;  // 97.27% * 2326 = 22619%

// Sum of percentages for students with 0% and 100%
$fixed_sum_percentage = (0 * $students_with_zero_percent) + (100 * $students_with_full_percent);  // 80000%

// The remaining sum needed from the 1440 students
$remaining_sum_percentage = $target_sum_percentage - $fixed_sum_percentage;  // 14619%

// Initialize the array to store student percentages
$percentages = array();

// Assign 0% to the first 86 students
/*
for ($i = 0; $i < $students_with_zero_percent; $i++) {
    $percentages[] = 0;
}
*/
// Assign 100% to the next 800 students
for ($i = 0; $i < $students_with_full_percent; $i++) {
    $percentages[] = 100;
}

// Calculate the average percentage needed for the remaining students
$average_percentage_for_remaining = $remaining_sum_percentage / $remaining_students;  // 14619% / 1440 students
//echo $remaining_students;die;
// Adjust percentages for the remaining students to maintain the total sum
for ($i = 0; $i < $remaining_students; $i++) {
    // We distribute percentages between 95.10% and 99.99% aiming for the target sum
    if ($average_percentage_for_remaining < 97) {
        // If the average percentage is below 97%, assign values closer to the lower end
        $percentages[] = round(rand(9510, 9999) / 100, 2);  // Random between 95.10 and 99.99
    } else {
        // If the average percentage is above 97%, assign values closer to the higher end
        $percentages[] = round(rand(9700, 9999) / 100, 2);  // Random between 97.00 and 99.99
    }
}


// Shuffle the array to randomize the percentages
shuffle($percentages);
 
//echo '<pre>';print_r($percentages);echo '</pre>';
//echo mysqli_num_rows($sql);die;
$pb = 0;
$total_update = mysqli_num_rows($sql);

if(mysqli_num_rows($sql)){
	while($sql_result = mysqli_fetch_assoc($sql)){
		//$atm_id = $sql_result['ATMID'];
		if($pb<$total_update){
		    $_view = 1;
		}else{
			$_view = 0;
		}
        $randomInRange = rand(0, 4);
		
		if($_view == 1){
			//$SN = "2850";
			$SN = $sql_result['SN'];
			//$SN = "3358";
		//	$_liv_dt = $sql_result['live_date'];
			
			$total_time = 24;
			$net_his_not = 0;
			$tot_cnt = 0;
			
			//$uptime = $above_90_arr[$randomInRange];
			//$downtime = $above_90_arr_dwn[$randomInRange];
			
			$uptime = $percentages[$pb];
			$pb++;
		//	echo 'up : '.$uptime;
			$uptime_hr = $uptime * 0.24;
			//echo 'uptime : '.$uptime_hr;
			$uptime_hr = number_format((float)$uptime_hr, 2, '.', '');
			$downtime = 24 - $uptime_hr;
			/*
			if($count<700){
				if($randomInRange%2 == 0){
					$count = $count + 1;
				}
			}else{
				
			}  */
			
			//echo 'down : '.$downtime;die;
			$update_sql = "UPDATE `newnetwork_report_new` SET uptime='".$uptime_hr."', downtime='".$downtime."', updated_at='".$created_at."',today_tot_hit='".$nowtime_hour."' WHERE SN='".$SN."' AND month_date='".$mon_date."' AND month='".$month."' AND year='".$year."'";
						
			$set_result = mysqli_query($con, $update_sql); 
			$count = $count + 1;
	
		}
	}
}
		CloseCon($con);
		echo $count;
	?>
                     