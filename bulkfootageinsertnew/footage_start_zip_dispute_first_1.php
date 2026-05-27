<?php
include('db_connection.php');
$month_array = ["January","February","March","April","May","June","July","August","September","October","November","December"];
function curl_get_file_contents($URL)
    {
        $c = curl_init();
        curl_setopt($c, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($c, CURLOPT_URL, $URL);
        $contents = curl_exec($c);
        curl_close($c);

        if ($contents) return $contents;
        else return FALSE;
    }
function create_zip($files = array(),$destination = '',$overwrite = false) {
	$count_file = count($files);
	//if the zip file already exists and overwrite is false, return false
	if(file_exists($destination) && !$overwrite) { return false; }
	//vars
	$valid_files = array();
	//if files were passed in...
	if(is_array($files)) {
		//cycle through each file
		foreach($files as $file) {
			//make sure the file exists
			if(file_exists($file)) {
				$valid_files[] = $file;
			}
		}
	}
	//if we have good files...
	if(count($valid_files)) {
		//create the archive
		$zip = new ZipArchive();
		if($zip->open($destination,$overwrite ? ZIPARCHIVE::OVERWRITE : ZIPARCHIVE::CREATE) !== true) {
			return false;
		}
		//add the files
		foreach($valid_files as $file) {
			$zip->addFile($file,$file);
		}
		//debug
		//echo 'The zip archive contains ',$zip->numFiles,' files with a status of ',$zip->status;
		
		//close the zip -- done!
		$zip->close();
		
		//check to make sure the file exists
		if($zip->numFiles==$count_file)
		   return file_exists($destination);
	}
	else
	{
		return false;
	}
}	
	
 
	    date_default_timezone_set("Asia/Calcutta"); 
		$current_datetime = date('Y-m-d H:i:s');
		$today_date = date('Y-m-d');
		
		$dt = $_POST['dt'];
		$yr = $_POST['yr'];
		//$dt = '2025_03_01';
		//$yr = '2025';
		$date_split = explode('_',$dt);
		$mon_split_val = $date_split[1];
		$month_tbl = (int)$mon_split_val;
		
	    $mon = $month_array[$month_tbl - 1];
		
		$con = OpenCon();
     /* 
	    $atm_val = $_POST['atm_val'];
        $atmimagepath = $_POST['atmid'];
		$mon_dt_arr = explode("/",$atmimagepath);
		$fol_mon = $mon_dt_arr[0];
		$fol_dt = $mon_dt_arr[1];
	 */	
       // $fileName = $atm_val.'.zip';
	    $finalimagesdata_array = array();
		$filenamedata_array = array();	
        $foldernamedata_array = array();		
	//	$ftp_conn_local = OpenComfortFTPLocalCon();
	//	$ftp_pasv_local = ftp_pasv($ftp_conn_local,true);
		
		$footage_type = "Dispute";
		
        $newfolder_path = "Footage_Upload/".$yr."/Dispute/".$mon."/".$dt; 	
		//echo $newfolder_path;die;
        $newfolder_dt_month = $mon."/".$dt; 

        $path = 'D:\Footage_Upload'; 		
		$fromimage_dir = $path."/".$yr."/Dispute/".$mon."/".$dt; 
		
		$newfile_list = scandir($fromimage_dir);
		//$newfile_list = ftp_nlist($ftp_conn_local, $newfolder_path);
		//$newfile_list = ftp_nlist($ftp_conn_local, "/Footage_Upload/2024/24Hrs");
		//echo '<pre>';print_r($newfile_list);echo '</pre>';
		$cnt = 0; $tot_cnt = 0; $tot_foot_done = 0; $tot_foot_notdone = 0;
		if(count($newfile_list)>0){ 
			$count_file = 0;
			for($j=0;$j<count($newfile_list);$j++){
				$ftp_server_path = $newfile_list[$j];
				if($ftp_server_path!='.' && $ftp_server_path!='..'){
					
						$imagesdata_array = array(); 
						$_atmid_imageval = $newfile_list[$j];
						//echo $_atmid_imageval;
						$check_footage = "SELECT * FROM `footage_details_available_start_zip_new` WHERE month='".$mon."' AND dt='".$dt."' AND atmid='".$_atmid_imageval."' AND footage_type='".$footage_type."'";
						$check_footage_res = mysqli_query($con, $check_footage);
						
						$_tot_cnt = mysqli_num_rows($check_footage_res);
						//echo $_tot_cnt;die;
						//$tot_cnt = $tot_cnt + $_tot_cnt;
						if($_tot_cnt==0){
							array_push($filenamedata_array,$_atmid_imageval);
							$tempnewfolder_path = $newfolder_path."/".$_atmid_imageval;
							$_temp_folder_path = $newfolder_dt_month."/".$_atmid_imageval;
							$local_file_dir = "D:/Footage_Upload/".$yr."/Dispute/".$_temp_folder_path;
							//$local_path = "24Hrs/".$_temp_folder_path;
							$local_path = "Dispute/".$newfolder_dt_month;
							$local_path = str_replace("/","\\\\",$local_path);
							//echo $local_file_dir;
							$local_file_dir = str_replace("/","\\\\",$local_file_dir);
							array_push($foldernamedata_array,$local_file_dir);
							//$ftp_server_path = '';
							
							$remarks = "";
							$set_sql = "INSERT INTO `footage_details_available_start_zip_new`( `year`,`month`, `dt`,`atmid`, `created_at`, `updated_at`, `created_by`, `footage_type`, `ftp_server_path`, `local_path`, `remarks`) VALUES ('".$yr."','".$mon."','".$dt."','".$_atmid_imageval."','".$current_datetime."','".$current_datetime."','24','".$footage_type."','".$ftp_server_path."','".$local_path."','".$remarks."') ";
						//	echo $set_sql;die;
							$set_result = mysqli_query($con,$set_sql); 	
							$cnt = $cnt + 1;
							//$tot_cnt = $tot_cnt + 1;
							
						}else{
							$_footage_data = mysqli_fetch_assoc($check_footage_res);
							$_footage_data_status = $_footage_data['footage_status'];
							if($_footage_data_status=='1'){
								$tot_foot_done = $tot_foot_done + 1;
							}else{
								$tot_foot_notdone = $tot_foot_notdone + 1;
							}
						}
						
				}
			}
			
		}
		CloseCon($con);
		//echo $cnt;
		echo $tot_cnt.'_'.$tot_foot_done.'_'.$tot_foot_notdone;
		
?>
