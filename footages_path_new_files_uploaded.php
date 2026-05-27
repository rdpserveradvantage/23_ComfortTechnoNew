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
				
			if($count_file==1){	
			 //   echo $count_file;die;
				$dt = $foot_date_val;
				$footage_type = $footage_type;

				$query = "SELECT * FROM `footage_details_available_start_zip_new` WHERE dt='".$dt."' AND footage_type='".$footage_type."' AND footage_status=0 order by id DESC LIMIT 1";
				$sql = mysqli_query($con,$query);
				if(mysqli_num_rows($sql)>0){
				$sql_result = mysqli_fetch_assoc($sql);
				//echo '<pre>';print_r($sql_result);echo '</pre>';die;
				$footage_type = $sql_result['footage_type'];
				$_tbl_id = $sql_result['id'];
				$ftp_server_path = $sql_result['ftp_server_path'];
				$atmid = $sql_result['atmid'];
				$zipFile = 'D:/'.$ftp_server_path.'/'.$atmid.'.zip';

				$folderPath = 'D:/'.$ftp_server_path;


				//$folderPath = 'path/to/your/folder'; // Specify your folder path
				//$zipFile = 'D:/Footage_Upload/2025/24Hrs/January/2025_01_20/B1009400_12-01-2025_17.10_to_17.45/B1009400_12-01-2025_17.10_to_17.45.zip'; // Specify the desired zip file path

				//$folderPath = "D:/Footage_Upload/2025/24Hrs/January/2025_01_20/B1009400_12-01-2025_17.10_to_17.45";

				$folderPath = str_replace("/","\\\\",$folderPath);

				// Create a new ZipArchive instance
				$zip = new ZipArchive();

				// Try to open the zip file for writing
				if ($zip->open($zipFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
					exit("Unable to open or create zip file: $zipFile");
				}

				// Get all video files from the folder
				$videoExtensions = ['mp4', 'avi', 'mkv', 'mov', 'flv', 'dav', 'ts']; // Add more extensions if needed
				$files = scandir($folderPath);

				foreach ($files as $file) {
					$filePath = $folderPath . DIRECTORY_SEPARATOR . $file;
					
					// Check if it's a file and has a valid video extension
					if (is_file($filePath)) {
						$fileExtension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
						
						// If the file is a video, add it to the zip
						if (in_array($fileExtension, $videoExtensions)) {
							$zip->addFile($filePath, basename($filePath));
						}
					}
				}

				// Close the zip archive
				$zip->close();

				$query = "UPDATE `footage_details_available_start_zip_new` SET footage_status='1' WHERE id='".$_tbl_id."'";
				$sql = mysqli_query($con,$query);

				CloseCon($con);
				/*
				echo "Zip file created successfully!".'</br>';
				echo 'Footage Name : '.$atmid.'</br>';
				echo 'Footage Type : '.$footage_type; */

				echo '1';

				}else{
					//echo "No Files Left for start zip";
					echo '2';
				}
			}
		 ?>
            
