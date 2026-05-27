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
				
				$sensorname_array = ["comfort","comfort_diebold","comfort_hdfc","comfort_sbitom2"];
				
				echo '<pre>';print_r($sensorname_array);echo '</pre>';die;
				for($i=0;$i<count())
				
				$comfort_sql_update = "UPDATE comfort SET PRIORITY='Y' WHERE SensorName='Lobby PIR Motion sensor' AND PRIORITY='B'";
				$comfort_update_result = mysqli_query($con,$comfort_sql_update);
				
				$comfort_die_sql_update = "UPDATE comfort SET PRIORITY='Y' WHERE SensorName='Lobby PIR Motion sensor' AND PRIORITY='B'";
				$comfort_update_result = mysqli_query($con,$comfort_sql_update);
				
				CloseCon($con);
			
		 ?>
            
