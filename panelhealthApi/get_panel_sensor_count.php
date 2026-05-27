<?php include('db_connection.php'); 
 date_default_timezone_set('Asia/Kolkata');
 $created_at = date('Y-m-d H:i:s');
 $today_date = date('Y-m-d');
 
 function getPanelTable($panelName) {
    

    // Mapping of panel names to their respective tables
    $tableMapping = [
        'comfort' => 'comfort',
        'comfort_diebold' => 'comfort_diebold',
        'comfort_hdfc' => 'comfort_hdfc',
        'comfort_sbitom2' => 'comfort_sbitom2',
        'comfort_jupiter' => 'comfort_jupiter',
        'comfort_axis' => 'comfort_axis',
        'rass' => 'rass',
        'rass_boi' => 'rass_boi',
        'rass_cloud' => 'rass_cloud',
        'rass_pnb' => 'rass_pnb',
        'rass_sbi' => 'rass_sbi',
        'sec' => 'securico',
        'securico_gx4816' => 'securico_gx4816',
        'sec_sbi' => 'sec_sbi',
        'smart -i' => 'smarti',
        'smart-in' => 'smartinew',
        'smarti_boi' => 'smarti_boi',
        'smarti_hdfc32' => 'smarti_hdfc32',
        'smarti_hdfc' => 'smarti_hdfc32',
        'smarti_jupiter' => 'smarti_jupiter',
        'smarti_pnb' => 'smarti_pnb'
    ];
    
    return $tableMapping[strtolower($panelName)] ?? null;
}

// Function to get zone number for a sensor type from panel's table
function getSensorZone($con, $panelName, $sensorType) {
     $tableName = getPanelTable($panelName);
    // echo 'echo $tableName ' . $tableName ; 
    if (!$tableName) return null;
    
    $sensorType = mysqli_real_escape_string($con, $sensorType);
    $query = "SELECT ZONE FROM `$tableName` WHERE alert LIKE '%$sensorType%'";
    // echo "THIS : " . $query . "<br>"; // Debug output
    
    $result = mysqli_query($con, $query);
    if ($result && $row = mysqli_fetch_assoc($result)) {
        return $row['ZONE'];
    }
    return null;
}
 
    function datetimediff($datetime){
	    $datetime1 = new DateTime();
		$datetime2 = new DateTime($datetime);
		$interval = $datetime1->diff($datetime2);
		//$elapsed = $interval->format('%y years %m months %a days %h hours %i minutes %s seconds');
		$elapsed = $interval->format('%i');
		return $elapsed;
    }
    
?>
<?php 
$panels = [
    'comfort' => [
        'Panic' => 1,
        'HoodDoor' => 4,
        'ChestDoor' => 5,
        'MotionSensor' => 10,
    ],
    'comfort_axis' => [
        'Panic' => 3,
        'HoodDoor' => 27,
        'ChestDoor' => 10,
        'MotionSensor' => 0,
    ],
    'comfort_diebold' => [
        'Panic' => 17,
        'HoodDoor' => 4,
        'ChestDoor' => 5,
        'MotionSensor' => 1,
    ],
    'comfort_hdfc' => [
        'Panic' => 1,
        'HoodDoor' => 4,
        'ChestDoor' => 5,
        'MotionSensor' => 10,
    ],
	'comfort_jupiter' => [
        'Panic' => 17,
        'HoodDoor' => 4,
        'ChestDoor' => 5,
        'MotionSensor' => 1,
    ],
    'comfort_sbitom2' => [
        'Panic' => 3,
        'HoodDoor' => 14,
        'ChestDoor' => 15,
        'MotionSensor' => 1,
    ],
	'rass' => [
        'Panic' => 3,
        'HoodDoor' => 25,
        'ChestDoor' => 15,
        'MotionSensor' => 1,
    ],
    'rass_pnb' => [
        'Panic' => 7,
        'HoodDoor' => 12,
        'ChestDoor' => 5,
        'MotionSensor' => 1,
    ],
    'securico' => [
        'Panic' => 3,
        'HoodDoor' => 13,
        'ChestDoor' => 12,
        'MotionSensor' => 1,
    ],
    'smarti' => [
        'Panic' => 7,
        'HoodDoor' => 17,
        'ChestDoor' => 14,
        'MotionSensor' => 0,
    ],
	'smarti_hdfc32' => [
        'Panic' => 3,
        'HoodDoor' => 0,
        'ChestDoor' => 10,
        'MotionSensor' => 5,
    ],
	'smarti_jupiter' => [
        'Panic' => 3,
        'HoodDoor' => 19,
        'ChestDoor' => 10,
        'MotionSensor' => 5,
    ],
];


$_site_update = 0;
$con = OpenCon();
//$mac_id = $_POST['mac_id'];
$totalPanicByPassed = 0;$totalPanicDisconnect = 0;$totalHoodDoorByPassed = 0;$totalHoodDoorDisconnect = 0;
$totalChestDoorByPassed = 0;$totalChestDoorDisconnect = 0;$totalMotionSensorByPassed = 0;$totalMotionSensorDisconnect = 0;
$panel_health_api_response_sql = mysqli_query($con,"select * from panel_health_new_data");
if(mysqli_num_rows($panel_health_api_response_sql)>0){
    while($panel_health_api_access = mysqli_fetch_assoc($panel_health_api_response_sql)){
			$panelName = $panel_health_api_access['panelName'];
			
			if($panelName!=''){
				$tableName = getPanelTable($panelName);
				$zoneNoPanic = $panels["$tableName"]['Panic'];
				if($zoneNoPanic>0){
					$zoneValuePanic = $panel_health_api_access["zon$zoneNoPanic"];
					if($zoneValuePanic==9){
						$totalPanicByPassed = $totalPanicByPassed + 1;
					}
					if($zoneValuePanic==2){
						$totalPanicDisconnect = $totalPanicDisconnect + 1;
					}
				}
				
				$zoneNoMotionSensor = $panels["$tableName"]['MotionSensor'];
				if($zoneNoMotionSensor>0){
					$zoneValueMotionSensor = $panel_health_api_access["zon$zoneNoMotionSensor"];
					if($zoneValueMotionSensor==9){
						$totalMotionSensorByPassed = $totalMotionSensorByPassed + 1;
					}
					if($zoneValueMotionSensor==2){
						$totalMotionSensorDisconnect = $totalMotionSensorDisconnect + 1;
					}
				}
				
				$zoneNoChestDoor = $panels["$tableName"]['ChestDoor'];
				if($zoneNoChestDoor>0){
					$zoneValueChestDoor = $panel_health_api_access["zon$zoneNoChestDoor"];
					if($zoneValueChestDoor==9){
						$totalChestDoorByPassed = $totalChestDoorByPassed + 1;
					}
					if($zoneValueChestDoor==2){
						$totalChestDoorDisconnect = $totalChestDoorDisconnect + 1;
					}
				}
				
				$zoneNoHoodDoor = $panels["$tableName"]['HoodDoor'];
				if($zoneNoHoodDoor>0){
					$zoneValueHoodDoor = $panel_health_api_access["zon$zoneNoHoodDoor"];
					if($zoneValueHoodDoor==9){
						$totalHoodDoorByPassed = $totalHoodDoorByPassed + 1;
					}
					if($zoneValueHoodDoor==2){
						$totalHoodDoorDisconnect = $totalHoodDoorDisconnect + 1;
					}
				}
			}
		
		}
}
CloseCon($con);
    echo 'totalPanicByPassed : '.$totalPanicByPassed.' , totalPanicDisconnect : '.$totalPanicDisconnect.' , totalHoodDoorByPassed : '.$totalHoodDoorByPassed.' , totalHoodDoorDisconnect : '.$totalHoodDoorDisconnect;
echo ' , totalChestDoorByPassed : '.$totalChestDoorByPassed.' , totalChestDoorDisconnect : '.$totalChestDoorDisconnect.' ,totalMotionSensorByPassed : '.$totalMotionSensorByPassed.' , totalMotionSensorDisconnect : '.$totalMotionSensorDisconnect;
?>





