<?php
			 include('db_connection.php');
             $con = OpenCon();
				$query = "SELECT * FROM `footage_details_available_start_zip` WHERE footage_status=0 order by id ASC LIMIT 1";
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
					$err_query = "UPDATE `footage_details_available_start_zip` SET footage_status='10' WHERE id='".$_tbl_id."'";
				    $err_sql = mysqli_query($con,$err_query);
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

				$query = "UPDATE `footage_details_available_start_zip` SET footage_status='1' WHERE id='".$_tbl_id."'";
				$sql = mysqli_query($con,$query);

			//	CloseCon($con);
				
				echo "Zip file created successfully!".'</br>';
				echo 'Footage Name : '.$atmid.'</br>';
				echo 'Footage Type : '.$footage_type; 

				//echo '1';

				}else{
					//echo "No Files Left for start zip";
					echo '2';
				}
			
			CloseCon($con);
			?>