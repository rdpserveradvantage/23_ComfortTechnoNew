<?php include('db_connection.php');
		        $con = OpenCon();
		        date_default_timezone_set("Asia/Calcutta"); 
               // $current_date = date('Y-m-d');
				$current_date = date('Y-m-d', strtotime('-1 days'));
                $current_datetime = date('Y-m-d H:i:s');

$dvr_sql = "SELECT dvrip FROM dvr_files GROUP BY dvrip";
$dvr_res = mysqli_query($con,$dvr_sql);

if(mysqli_num_rows($dvr_res)>0){
    while($dvr_row = mysqli_fetch_assoc($dvr_res)){
		$unique_dvrip = $dvr_row['dvrip'];
		$sql = "SELECT file_starttime,file_endtime,channel FROM dvr_files WHERE dvrip='".$unique_dvrip."' AND CAST(file_starttime AS DATE) = '".$current_date."' ORDER BY id ASC;";

		$_res = mysqli_query($con, $sql);

		if(mysqli_num_rows($_res)>0){
			$prev_endtime = "";
			$current_starttime = "";
			$i = 0;
			while($row = mysqli_fetch_assoc($_res)){
				$i = $i + 1;
				$channel = $row['channel'];
				$current_starttime = $row['file_starttime'];
				if($prev_endtime!=""){
					if($prev_endtime==$current_starttime){
						  //echo $i.'_';
					}else{   
						$email_sql = "INSERT INTO `dvr_missed_records`( `dvrip`,`fromtime`, `totime`, `channel`) VALUES ('".$unique_dvrip."','".$prev_endtime."','".$current_starttime."','".$channel."') ";
				        $email_result = mysqli_query($con,$email_sql); 
					}
				}
				
				$prev_endtime = $row['file_endtime'];
			}
		}
	}
}