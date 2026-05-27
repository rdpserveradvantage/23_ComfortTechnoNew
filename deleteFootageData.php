<?php session_start();
include('db_connection.php');

date_default_timezone_set('Asia/Kolkata');
 $current_datetime = date('Y-m-d H:i:s');
 
 $id = $_SESSION['userid'];

function deleteFolder($folderPath) {
    // Check if folder exists
    if (!is_dir($folderPath)) {
        return false;
    }

    // Get all files and subfolders
    $items = scandir($folderPath);

    foreach ($items as $item) {
        if ($item == '.' || $item == '..') continue;

        $path = $folderPath . DIRECTORY_SEPARATOR . $item;

        // If it's a directory, delete it recursively
        if (is_dir($path)) {
            deleteFolder($path);
        } else {
            // Delete file
            unlink($path);
        }
    }

    // Delete the empty folder itself
    return rmdir($folderPath);
}

$_footage_id = $_POST['id'];

$con = OpenCon();
$check_footage = "SELECT * FROM `footage_details_available_start_zip` WHERE id='".$_footage_id."'";
$check_footage_res = mysqli_query($con, $check_footage);

$_tot_cnt = mysqli_num_rows($check_footage_res);

if($_tot_cnt>0){
	$_footage_data = mysqli_fetch_assoc($check_footage_res);
    $yr = $_footage_data['year'];
	$file = $_footage_data['atmid'];
	$footage_type = $_footage_data['footage_type'];
	
	$_fol_month = $_footage_data['month'];
	$_fol_dat = $_footage_data['dt'];
  // Footage_Upload/2025/24Hrs/July/2025_07_10/B1033300_30-06-2025_14.00.00_to_14.35.00
 /* 
    $file = "TG308000_02-03-2025_09.21.00_to_09.41.00"; 
	$_fol_dat = "2025_03_18";
	$_fol_month = "March";
	$footage_type = "24Hrs";
	$yr = "2025";
  */
	$folder = "D:/Footage_Upload/".$yr."/".$footage_type."/".$_fol_month."/".$_fol_dat."/$file";
	
	$description = "Delete Footage Details : Footage File - ".$file." , Footage Type - ".$footage_type." , Month - ".$_fol_month." , Date - ".$_fol_dat;

	if (deleteFolder($folder)) {
		
		$set_sql = "DELETE FROM `footage_details_available_start_zip` WHERE id = '".$_footage_id."'";
		$set_result = mysqli_query($con,$set_sql);
		
		$log_sql = "INSERT INTO `user_activity_logs`( `user_id`,`activity_description`, `created_at`,`site_url`) VALUES ('".$id."','".$description."','".$current_datetime."','Comfort') ";
        $log_result = mysqli_query($con,$log_sql);
		
		
		$is_delete = 1;
	} else {
		$is_delete = 0;
	}

}

CloseCon($con);

echo $is_delete;

?>

