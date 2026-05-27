         <?php include('db_connection.php');
		        date_default_timezone_set("Asia/Calcutta"); 
                $current_datetime = date('Y-m-d H:i:s');
                $now   = time();
           	    $today_date = date('Y-m-d');
					
				$today_date_split = explode("-",$today_date);
				$yr = $today_date_split[0];
				$mon = $today_date_split[1];
				$dt = $today_date_split[2];
				
				$month_array = ["January","February","March","April","May","June","July","August","September","October","November","December"];
				$mon = (int)$mon;
                $mon_key = $mon - 1;
                $month = $month_array[$mon_key];				
				
	            $con = OpenCon();
				/* 
				$getimagesql = "SELECT * FROM `footage_details_available_start_zip` WHERE footage_status=1 AND month='".$mon."' AND dt='".$dt."' AND footage_type='Rejected'"; 
				
				$getimagesdata = mysqli_query($con,$getimagesql);
				$check_arr = array();
				*/
				$count_file = 0;
				$footage_type = "24Hrs";
				
				$newfolder_path = "Footage_Upload_New"; 

                $path = 'D:\Footage_Upload_New'; 		
		        $fromimage_dir = $path.'/'.$yr.'/'.$footage_type.'/'.$month;
                $server_path = $newfolder_path.'/'.$yr.'/'.$footage_type.'/'.$month;				
												
				$newfile_list = scandir($fromimage_dir);
				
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
								  $check_footage = "SELECT * FROM `footage_details_available_start_zip_new` WHERE year='".$yr."' AND month='".$month."' AND dt='".$date_val."' AND atmid='".$_atmid_imageval."' AND footage_type='".$footage_type."'";
						          
								  $check_footage_res = mysqli_query($con, $check_footage);
								  if(mysqli_num_rows($check_footage_res)==0){
									$count_file = $count_file + 1;  
									$foot_date_val = $date_val;
									$remarks = '';
								    $set_sql = "INSERT INTO `footage_details_available_start_zip_new`( `year`,`month`, `dt`,`atmid`, `created_at`, `updated_at`, `created_by`, `footage_type`, `ftp_server_path`, `local_path`, `remarks`) VALUES ('".$yr."','".$month."','".$date_val."','".$_atmid_imageval."','".$current_datetime."','".$current_datetime."','24','".$footage_type."','".$server_path_dir."','".$server_path_dir."','".$remarks."') ";
									$set_result = mysqli_query($con,$set_sql); 
	
									break;
								  }
								 
								}
							}
						}
						
					}
				}
				CloseCon($con);
			
		 ?>
            
