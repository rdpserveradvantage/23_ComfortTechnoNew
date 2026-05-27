         <?php include('db_connection.php');
		        $con = OpenCon();
		        date_default_timezone_set("Asia/Calcutta"); 
                $current_datetime = date('Y-m-d H:i:s');
				
				function send_email($total_24hrs, $total_rejected){
					$to = "prabir.d06@gmail.com";
					$msg = "Total 24Hrs Footage Done : ".$total_24hrs." AND Total Rejected Footage Done : ".$total_rejected;
					$subject = "Footage Start Zip";
					$curl = curl_init();
									
					curl_setopt_array($curl, array(
					  CURLOPT_URL => 'https://sarsspl.com/SarMailor_APIS/sendnewmails.php',
					  CURLOPT_RETURNTRANSFER => true,
					  CURLOPT_SSL_VERIFYPEER => false,
					  CURLOPT_SSL_VERIFYHOST => false,
					  CURLOPT_ENCODING => '',
					  CURLOPT_MAXREDIRS => 10,
					  CURLOPT_TIMEOUT => 0,
					  CURLOPT_FOLLOWLOCATION => true,
					  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
					  CURLOPT_CUSTOMREQUEST => 'POST',
					  CURLOPT_POSTFIELDS => array(
							  'to' => $to,
							  'subject' => $subject,
							  'message' => $msg,
							  //'cc' => ''
						    ),
					));

					$response = curl_exec($curl);
					if(curl_error($curl)) {  
						$response = curl_error($curl);  
					} 
					//echo '<pre>';print_r($response);echo '</pre>';die;
					return $response;
				}
				
				$today_date = date('Y-m-d');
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
				
				$subject = "Footage Start Zip";
				$check_email = "SELECT * FROM `email_send_reports` WHERE subject='".$subject."' AND today_date='".$today_date."' AND hour_hit<='".$nowtime_hour."'";
				$check_email_res = mysqli_query($con, $check_email);
				
				if(mysqli_num_rows($check_email_res)>0){
					$check_email_result = mysqli_fetch_assoc($check_email_res);
					$email_send_id = $check_email_result['id'];
					$email_hour_hit = $check_email_result['hour_hit'];
					$email_sql_update = "UPDATE email_send_reports SET last_communication='".$created_at."',hour_hit='".$nowtime_hour."' WHERE id='".$email_send_id."'";
				    $email_update_result = mysqli_query($con,$email_sql_update);
					
					if($email_hour_hit<$nowtime_hour){
						$check_footage_24hrs = "SELECT * FROM `footage_details_available_start_zip` WHERE CAST(created_at AS DATE)='".$today_date."' AND footage_type='24Hrs' AND footage_status=1";
						$check_footage_res_24hrs = mysqli_query($con, $check_footage_24hrs);
						$total_24hrs_count = mysqli_num_rows($check_footage_res_24hrs);
						
						$check_footage_Rejected = "SELECT * FROM `footage_details_available_start_zip` WHERE CAST(created_at AS DATE)='".$today_date."' AND footage_type='Rejected' AND footage_status=1";
						$check_footage_res_rejected = mysqli_query($con, $check_footage_Rejected);
						$total_Rejected_count = mysqli_num_rows($check_footage_res_rejected);
						
					//	send_email($total_24hrs_count, $total_Rejected_count);
					}
					
				}else{
					$email_sql = "INSERT INTO `email_send_reports`( `subject`,`last_communication`, `hour_hit`, `today_date`) VALUES ('".$subject."','".$created_at."','".$nowtime_hour."','".$today_date."') ";
				    $email_result = mysqli_query($con,$email_sql);
					
					$check_footage_24hrs = "SELECT * FROM `footage_details_available_start_zip` WHERE CAST(created_at AS DATE)='".$today_date."' AND footage_type='24Hrs' AND footage_status=1";
					$check_footage_res_24hrs = mysqli_query($con, $check_footage_24hrs);
					$total_24hrs_count = mysqli_num_rows($check_footage_res_24hrs);
					
					$check_footage_Rejected = "SELECT * FROM `footage_details_available_start_zip` WHERE CAST(created_at AS DATE)='".$today_date."' AND footage_type='Rejected' AND footage_status=1";
				    $check_footage_res_rejected = mysqli_query($con, $check_footage_Rejected);
					$total_Rejected_count = mysqli_num_rows($check_footage_res_rejected);
					
					//send_email($total_24hrs_count, $total_Rejected_count);
				}
				
                $now   = time();
           			
				$today_date_split = explode("-",$today_date);
				$_yr = $today_date_split[0];
				$mon = $today_date_split[1];
				$dt = $today_date_split[2];
				
				$month_array = ["January","February","March","April","May","June","July","August","September","October","November","December"];
				$mon = (int)$mon;
				//$mon = 1;
                $mon_key = $mon - 1;
                $_month = $month_array[$mon_key];
                
			//	$yr = (int)$yr;
                if($mon==1){
					$prev_mon_key = 11;
					$_prev_yr = $_yr - 1;
				}else{				
					$prev_mon_key = $mon - 2;
					$_prev_yr = $_yr;
				}		
                $_prev_month = $month_array[$prev_mon_key];					
                $month_value_arr = [];$year_value_arr = [];
                array_push($month_value_arr,$_month,$_prev_month);	
                array_push($year_value_arr,$_yr,$_prev_yr);				
				
				$count_file = 0;
				$footage_type = "24Hrs";
				
				$newfolder_path = "Footage_Upload"; 

                $path = 'D:\Footage_Upload'; 	

            for($p=0;$p<count($month_value_arr);$p++){	
       			$yr = $year_value_arr[$p];
				$month = $month_value_arr[$p];
		        $fromimage_dir = $path.'/'.$yr.'/'.$footage_type.'/'.$month;
                $server_path = $newfolder_path.'/'.$yr.'/'.$footage_type.'/'.$month;				
							
                $newfile_list = array();							
                //echo $fromimage_dir;die;	
                if(is_dir($fromimage_dir)){ 				
				$newfile_list = scandir($fromimage_dir);
				}
				//echo '<pre>';print_r($newfile_list);echo '</pre>';die;
				$month_array_data = array();
				
				if(count($newfile_list)>0){ 
					$count_file = 0;
					for($j=0;$j<count($newfile_list);$j++){
						$ftp_server_path = $newfile_list[$j];
						//$split_atm_image = explode("/",$newfile_list[$j]);
						if($ftp_server_path!='.' && $ftp_server_path!='..'){
						  array_push($month_array_data, $ftp_server_path); 
						}
					}
				}
		      //  echo '<pre>';print_r($month_array_data);echo '</pre>';die;
				$footage_array_data = array();
				if(count($month_array_data)>0){
					for($i=0;$i<count($month_array_data);$i++){
						$date_val = $month_array_data[$i];
						$dir_path = $fromimage_dir.'/'.$date_val;
						$_server_path_dir = $server_path.'/'.$date_val;
						$foot_file_list = scandir($dir_path);
						if(count($foot_file_list)>0){ 
							
							for($j=0;$j<count($foot_file_list);$j++){
								$ftp_footage_path = $foot_file_list[$j];
								
								if($ftp_footage_path!='.' && $ftp_footage_path!='..'){
								  $_atmid_imageval = $ftp_footage_path;
								  $server_path_dir = $_server_path_dir.'/'.$_atmid_imageval;
								  $check_footage = "SELECT * FROM `footage_details_available_start_zip` WHERE year='".$yr."' AND month='".$month."' AND dt='".$date_val."' AND atmid='".$_atmid_imageval."' AND footage_type='".$footage_type."'";
						          
								  $check_footage_res = mysqli_query($con, $check_footage);
								  if(mysqli_num_rows($check_footage_res)==0){
									  
									echo 'Last Run Script : '.$current_datetime.' Footage : '.$footage_type;  
									  
									$count_file = $count_file + 1;  
									$foot_date_val = $date_val;
									$remarks = '';
								    $set_sql = "INSERT INTO `footage_details_available_start_zip`( `year`,`month`, `dt`,`atmid`, `created_at`, `updated_at`, `created_by`, `footage_type`, `ftp_server_path`, `local_path`, `remarks`) VALUES ('".$yr."','".$month."','".$date_val."','".$_atmid_imageval."','".$current_datetime."','".$current_datetime."','24','".$footage_type."','".$server_path_dir."','".$server_path_dir."','".$remarks."') ";
									$set_result = mysqli_query($con,$set_sql); 
	
									break;
								  }
								 
								}
							}
						}
						
					}
				}
			}
			
			$footage_type = "Rejected";
			for($p=0;$p<count($month_value_arr);$p++){	
       			$yr = $year_value_arr[$p];
				$month = $month_value_arr[$p];
		        $fromimage_dir = $path.'/'.$yr.'/'.$footage_type.'/'.$month;
                $server_path = $newfolder_path.'/'.$yr.'/'.$footage_type.'/'.$month;				
							
                $newfile_list = array();							
				if(is_dir($fromimage_dir)){ 				
				$newfile_list = scandir($fromimage_dir);
				}
				
				$month_array_data = array();
				
				if(count($newfile_list)>0){ 
					$count_file = 0;
					for($j=0;$j<count($newfile_list);$j++){
						$ftp_server_path = $newfile_list[$j];
						//$split_atm_image = explode("/",$newfile_list[$j]);
						if($ftp_server_path!='.' && $ftp_server_path!='..'){
						  array_push($month_array_data, $ftp_server_path); 
						}
					}
				}
		       // echo '<pre>';print_r($month_array_data);echo '</pre>';
				$footage_array_data = array();
				if(count($month_array_data)>0){
					for($i=0;$i<count($month_array_data);$i++){
						$date_val = $month_array_data[$i];
						$dir_path = $fromimage_dir.'/'.$date_val;
						$_server_path_dir = $server_path.'/'.$date_val;
						$foot_file_list = scandir($dir_path);
						if(count($foot_file_list)>0){ 
							
							for($j=0;$j<count($foot_file_list);$j++){
								$ftp_footage_path = $foot_file_list[$j];
								
								if($ftp_footage_path!='.' && $ftp_footage_path!='..'){
								  $_atmid_imageval = $ftp_footage_path;
								  $server_path_dir = $_server_path_dir.'/'.$_atmid_imageval;
								  $check_footage = "SELECT * FROM `footage_details_available_start_zip` WHERE year='".$yr."' AND month='".$month."' AND dt='".$date_val."' AND atmid='".$_atmid_imageval."' AND footage_type='".$footage_type."'";
						          
								  $check_footage_res = mysqli_query($con, $check_footage);
								  if(mysqli_num_rows($check_footage_res)==0){
									  
									echo 'Last Run Script : '.$current_datetime.' Footage : '.$footage_type;  
									  
									$count_file = $count_file + 1;  
									$foot_date_val = $date_val;
									$remarks = '';
								    $set_sql = "INSERT INTO `footage_details_available_start_zip`( `year`,`month`, `dt`,`atmid`, `created_at`, `updated_at`, `created_by`, `footage_type`, `ftp_server_path`, `local_path`, `remarks`) VALUES ('".$yr."','".$month."','".$date_val."','".$_atmid_imageval."','".$current_datetime."','".$current_datetime."','24','".$footage_type."','".$server_path_dir."','".$server_path_dir."','".$remarks."') ";
									$set_result = mysqli_query($con,$set_sql); 
	
									break;
								  }
								 
								}
							}
						}
						
					}
				}
			}
				CloseCon($con);
			
		 ?>
            
