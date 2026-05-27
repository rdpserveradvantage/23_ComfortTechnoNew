<html>
    <head>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>        
    </head>
    <body>
        
<?php
session_start();
include('db_connection.php');
$con = OpenCon();
function compressImage($source,$destination,$quality){
    // getimagesize
    $imgInfo = getimagesize($source);
    $mime = $imgInfo['mime'];
    
    //Create new image from file
    switch($mime){
        case 'image/jpeg':
            $image = imagecreatefromjpeg($source);
            break;
        case 'image/png':
            $image = imagecreatefrompng($source);
            break;
        case 'image/gif':
            $image = imagecreatefromgif($source);
            break;
        default :
            $image = imagecreatefromjpeg($source);
           
    }
    // save image
    imagejpeg($image,$destination,$quality);
    
    return $destination;
}
//echo '<pre>';print_r($_FILES);echo '</pre>';die;
$customer = $_POST['client'];
$bank = $_POST['Bank'];
$atmid = $_POST['atmid'];

$incident_date = $_POST['incident_date'];
$incident_date = date("Y-m-d", strtotime($incident_date));
//echo $incident_date;die;
$uptime_percent = $_POST['uptime_percent'];
$datetime = date('Y-m-d h:i:s');

$uptime = $uptime_percent * 0.24;
$downtime = 24 - $uptime;

//echo $uptime.'_'.$downtime.'_'.$incident_date;die;

$err=0;
    $chk_site_qry = mysqli_query($con,"SELECT SN from sites WHERE ATMID='".$atmid."'");
	if(mysqli_num_rows($chk_site_qry)>0){
		$err=1;
		$site_fetch = mysqli_fetch_assoc($chk_site_qry);
		$SN = $site_fetch['SN'];
		
		$chk_net_qry = mysqli_query($con,"SELECT id from newnetwork_report_new WHERE SN='".$SN."' AND month_date='".$incident_date."'");
		if(mysqli_num_rows($chk_net_qry)>0){
			$net_fetch = mysqli_fetch_assoc($chk_net_qry);
			$id = $net_fetch['id'];
			$sql = "update newnetwork_report_new SET uptime='".$uptime."', downtime='".$downtime."' WHERE id='".$id."'";
			//echo $sql;die;
			mysqli_query($con,$sql);
		}else{
			$err=0;
		}

	}

/*
$sql = "insert into theft_ticket_raise(atmid,bank,customer,incident,incident_date,remarks,created_at) values('".$atmid."','".$bank."','".$customer."','".$incident."','".$incident_date."','".$remark."','".$datetime."')";

*/
//echo $sql; die;


CloseCon($con);
if($err==1){
?>
 <script>
       swal("Great!", "Updated Successfully !", "success");

           setTimeout(function(){ 
               window.location.href="update_uptime_daily_availability_report.php";
           }, 3000);

       </script> 
<?php }else{ ?>	   
 <script>
       swal("", "Sorry, there was an error !", "error");
           swal('error','','Login Error');
           setTimeout(function(){ 
		     window.location.href="update_uptime_daily_availability_report.php";
             // window.history.back();
           }, 3000);

       </script>

<?php }?>
 
</body>
</html>