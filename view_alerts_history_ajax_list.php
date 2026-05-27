<?php include('db_connection.php'); $con = OpenCon();
      session_start();
	  $_user_id = $_SESSION['access'];
?>
<?php 
/*
$client = $_GET['client'];
$banks = explode(",",$_SESSION['bankname']);
       $_bank_name = [];
       for($i=0;$i<count($banks);$i++){
		   $_bank = explode("_",$banks[$i]);
		   if($_bank[0]==$client){
			   array_push($_bank_name,$_bank[1]);
		   }
	   } 
	    $_bank_name=json_encode($_bank_name);
		$_bank_name=str_replace( array('[',']','"') , ''  , $_bank_name);
		$bankarr=explode(',',$_bank_name);
		$_bank_name = "'" . implode ( "', '", $bankarr )."'";
		
		$_circle_name = "";
		$_circle_name_array = array();
		if($_SESSION['circlename']!=''){
		    $assign_circle = explode(",",$_SESSION['circlename']);
		    $_circle_name = [];
			for($i=0;$i<count($assign_circle);$i++){
			   $_circle = explode("_",$assign_circle[$i]);
			   array_push($_circle_name,$_circle[1]);
			} 
			//$_circle_name = $_circle_name_array;
			$_circle_name=json_encode($_circle_name);
			$_circle_name=str_replace( array('[',']','"') , ''  , $_circle_name);
			$circlearr=explode(',',$_circle_name);
			$_circle_name = "'" . implode ( "', '", $circlearr )."'";

			$site_circlesql = mysqli_query($con,"select ATMID from site_circle where Circle IN (".$_circle_name.")");	
			while($site_circlesql_result = mysqli_fetch_assoc($site_circlesql)){
					$_circle_name_array[] = $site_circlesql_result['ATMID'];
					
				}		
		}

   $bank = "";
   $atmid = "";$circle = "";
if(isset($_GET['bank'])){
    $bank = $_GET['bank'];
    $site_banksql = mysqli_query($con,"select ATMID from sites where Bank ='".$bank."'");	
	while($site_banksql_result = mysqli_fetch_assoc($site_banksql)){
			$_bank_name_array[] = $site_banksql_result['ATMID'];
	}
    $_bank_name_array=json_encode($_bank_name_array);
	$_bank_name_array=str_replace( array('[',']','"') , ''  , $_bank_name_array);
	$bank_namearr=explode(',',$_bank_name_array);
	$_bank_name_array = "'" . implode ( "', '", $bank_namearr )."'";	
}else{
	$site_banksql = mysqli_query($con,"select ATMID from sites where Bank IN (".$_bank_name.")");	
	while($site_banksql_result = mysqli_fetch_assoc($site_banksql)){
			$_bank_name_array[] = $site_banksql_result['ATMID'];
	}
    $_bank_name_array=json_encode($_bank_name_array);
	$_bank_name_array=str_replace( array('[',']','"') , ''  , $_bank_name_array);
	$bank_namearr=explode(',',$_bank_name_array);
	$_bank_name_array = "'" . implode ( "', '", $bank_namearr )."'";	
}


if(isset($_GET['atmid'])){
$atmid = $_GET['atmid'];
}
if(isset($_GET['circle'])){
$circle = $_GET['circle'];
}
*/

$alert_id = $_GET['alert_id'];

if($alert_id!=''){
        $sql = mysqli_query($con,"select * from alert_action where alert_id='".$alert_id."'");
}
?>
<div class="table-responsive">
                    <table id="order-listing" class="table">
                      <thead >
                         <tr>
							<th>Alert ID</th><th>Command</th>
							<th>Description</th><th>Remarks</th>
							<th>Created At</th>
						</tr>
                      </thead>
                      <tbody>
					    <?php  
						   if(mysqli_num_rows($sql)>0){
							 while($sql_result = mysqli_fetch_assoc($sql)){
								$alert_id = $sql_result['alert_id'];
								
								
						  ?>
							<tr>
								<td><?php echo $alert_id;?></td><td><?php echo $sql_result['command'];?></td>
								<td><?php echo $sql_result['description'];?></td><td><?php echo $sql_result['remarks'];?></td>
								<td><?php echo $sql_result['created_at'];?></td>
								
							</tr>
							
								<?php  }} ?> 
					    
                      </tbody>
                    </table>
                  </div>

<?php CloseCon($con);?>