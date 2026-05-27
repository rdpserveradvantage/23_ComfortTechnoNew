<?php include('db_connection.php');
    $conn = OpenNew38serverCon();
	
	$dataarray = $_POST['atm_id_list'];
	$_atm_ids=json_encode($dataarray);
	$_atm_ids=str_replace( array('[',']','"') , ''  , $_atm_ids);
	$_atm_id_arr=explode(',',$_atm_ids);
	$_atm_ids = "'" . implode ( "', '", $_atm_id_arr )."'";
	
	//echo '<pre>';print_r($_atm_ids);echo '</pre>';die;
	
	$query = "
    SELECT 
        COUNT(*) AS total_sites,

        SUM(CASE WHEN d.login_status = 0 THEN 1 ELSE 0 END) AS online_count,

        SUM(CASE WHEN d.login_status = 1 THEN 1 ELSE 0 END) AS offline_count,

        
        SUM(
			CASE 
				WHEN d.login_status = 0 AND (
					LOWER(d.hdd) IN ('ok', 'yes')
					OR EXISTS (
						SELECT 1 
						FROM latest_dvr_history_records l 
						WHERE l.ip = d.IPAddress 
						AND LOWER(l.hdd) IN ('ok', 'yes')
						LIMIT 1
					)
				)
				THEN 1 ELSE 0 
			END
		) AS harddisk_working,



    
        SUM(CASE WHEN d.cdate < (NOW() - INTERVAL 4 HOUR) THEN 1 ELSE 0 END) AS not_run_count,

        SUM(CASE WHEN d.cdate >= (NOW() - INTERVAL 4 HOUR) THEN 1 ELSE 0 END) AS run_count,

 SUM(
    CASE 
      WHEN cdate1 IS NOT NULL 
      AND d.login_status = 0 
           AND d.dvr_time IS NOT NULL
           AND (TIME_TO_SEC(TIMEDIFF(d.dvr_time, d.cdate1)) > 60 
                OR TIME_TO_SEC(TIMEDIFF(d.dvr_time, d.cdate1)) < -60)
      THEN 1 
      ELSE 0 
    END
  ) AS time_difference_count

        FROM all_dvr_live d
    WHERE LOWER(d.live) = 'y' AND d.atmid IN (".$_atm_ids.")
";

$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

// var_dump($row);
// Extract values with fallback to 0
$total_sites = (int) $row['total_sites'];

$onlineCount = $total_onlineCount = (int) $row['online_count'];

define('Total_Sites', $total_sites);
define('DVRONLINE', $onlineCount);

$offlineCount = $total_offlineCount        = (int) $row['offline_count'];

$harddisk_notworking = $total_harddisk_notworking    = (int) $row['online_count'] - (int) $row['harddisk_working'];
// $harddisk_notworking = $total_harddisk_notworking    = (int) $row['harddisk_notworking'];
//$cam1_working = $total_cam1_working    = (int) $row['cam1_working'];






//$cam2_not_working = $total_cam2_not_working    = (int) $row['cam2_not_working'];
//$cam3_not_working = $total_cam2_not_working    = (int) $row['cam3_not_working'];



$not_run_count          = (int) $row['not_run_count'];
$run_count = $total_sites - $not_run_count;
$time_difference_count = (int) $row['time_difference_count'];

// Safe division function
function getPercentage($count, $total)
{
    $percatage =  $total > 0 ? round(($count / $total) * 100, 2) : 0;
    return $percatage . ' %';
}

// Calculate percentages
//$onlineCount_perc = getPercentage($onlineCount, $total_sites);
$offlineCount_perc = getPercentage($offlineCount, $total_sites);
$harddisk_notworking_perc = getPercentage($harddisk_notworking, $total_sites);
$not_run_perc     = getPercentage($not_run_count, $total_sites);
$run_perc     = getPercentage($run_count, $total_sites);


$query2 = "
    SELECT 
        COUNT(*) AS total_sites,
        SUM(CASE WHEN login_status = 0 AND status = 1 THEN 1 ELSE 0 END) AS online_count,
        SUM(CASE WHEN NOT (login_status = 0 AND status = 1) THEN 1 ELSE 0 END) AS offline_count,
        SUM(CASE WHEN LOWER(hdd) = 'yes' OR LOWER(hdd) = 'ok' THEN 1 ELSE 0 END) AS harddisk_working,
        SUM(CASE WHEN hdd IS NULL OR TRIM(hdd) = '' THEN 1 ELSE 0 END) AS harddisk_notworking,
        SUM(CASE WHEN cdate < (NOW() - INTERVAL 4 HOUR) THEN 1 ELSE 0 END) AS not_run_count,
        SUM(CASE WHEN cdate >= (NOW() - INTERVAL 4 HOUR) THEN 1 ELSE 0 END) AS run_count
    FROM all_dvr_live
    WHERE LOWER(live) = 'y' and cdate < (NOW() - INTERVAL 4 HOUR) AND d.atmid IN (".$_atm_ids.")
";

$result2 = mysqli_query($conn, $query2);
$row2 = mysqli_fetch_assoc($result2);



// Extract values with fallback to 0
$_timely_total_sites = (int) $row2['total_sites'];
$_timely_onlineCount = (int) $row2['online_count'];
$_timely_offlineCount = (int) $row2['offline_count'];
$_timely_harddisk_notworking = (int) $row2['harddisk_notworking'];

$_timely_not_run_count = (int) $row2['not_run_count'];
$_timely_run_count = $_timely_total_sites;


// Calculate percentages
$_timely_onlineCount_perc = getPercentage($_timely_onlineCount, $_timely_total_sites);
$_timely_offlineCount_perc = getPercentage($_timely_offlineCount, $_timely_total_sites);
$_timely_harddisk_notworking_perc = getPercentage($_timely_harddisk_notworking, $_timely_total_sites);
$_timely_not_run_perc     = getPercentage($_timely_offlineCount, $_timely_run_count);
$_timely_run_perc     = getPercentage($_timely_onlineCount, $_timely_run_count);



// Camera Queries

$camera_sql = "
        SELECT cam_number, COUNT(*) AS site_count FROM (

            SELECT 1 AS cam_number
            FROM sites
            WHERE LOWER(live) = 'y' AND (
                CASE 
                    WHEN Bank = 'PNB' THEN 4
                    WHEN Bank = 'BOI' THEN 4
                    WHEN dvrname = 'CPPLUS_ORANGE' THEN 4
                    WHEN dvrname = 'CPPLUS_INDIGO' THEN 4
                    WHEN Customer = 'Diebold' THEN 5
                    ELSE 3
                END
            ) >= 1
            UNION ALL
            SELECT 2 FROM sites
            WHERE LOWER(live) = 'y' AND (
                CASE 
                    WHEN Bank = 'PNB' THEN 4
                    WHEN Bank = 'BOI' THEN 4
                    WHEN dvrname = 'CPPLUS_ORANGE' THEN 4
                    WHEN dvrname = 'CPPLUS_INDIGO' THEN 4
                    WHEN Customer = 'Diebold' THEN 5
                    ELSE 3
                END
            ) >= 2
            UNION ALL
            SELECT 3 FROM sites
            WHERE LOWER(live) = 'y' AND (
                CASE 
                    WHEN Bank = 'PNB' THEN 4
                    WHEN Bank = 'BOI' THEN 4
                    WHEN dvrname = 'CPPLUS_ORANGE' THEN 4
                    WHEN dvrname = 'CPPLUS_INDIGO' THEN 4
                    WHEN Customer = 'Diebold' THEN 5
                    ELSE 3
                END
            ) >= 3
            UNION ALL
            SELECT 4 FROM sites
            WHERE LOWER(live) = 'y' AND (
                CASE 
                    WHEN Bank = 'PNB' THEN 4
                    WHEN Bank = 'BOI' THEN 4
                    WHEN dvrname = 'CPPLUS_ORANGE' THEN 4
                    WHEN dvrname = 'CPPLUS_INDIGO' THEN 4
                    WHEN Customer = 'Diebold' THEN 5
                    ELSE 3
                END
            ) >= 4
            UNION ALL
            SELECT 5 FROM sites
            WHERE LOWER(live) = 'y' AND (
                CASE 
                    WHEN Bank = 'PNB' THEN 4
                    WHEN Bank = 'BOI' THEN 4
                    WHEN dvrname = 'CPPLUS_ORANGE' THEN 4
                    WHEN dvrname = 'CPPLUS_INDIGO' THEN 4
                    WHEN Customer = 'Diebold' THEN 5
                    ELSE 3
                END
            ) >= 5

            UNION ALL

            SELECT 1 FROM dvrsite
            WHERE LOWER(live)='y' AND (
                CASE WHEN Bank = 'RBL' THEN 2 ELSE 1 END
            ) >= 1
            UNION ALL
            SELECT 2 FROM dvrsite
            WHERE LOWER(live)='y' AND (
                CASE WHEN Bank = 'RBL' THEN 2 ELSE 1 END
            ) >= 2
            UNION ALL
            SELECT 1 FROM dvronline WHERE LOWER(Status)='y'

        ) AS combined
        GROUP BY cam_number
        ORDER BY cam_number
        ";

$camera_data = [];


$camera_query = mysqli_query($conn, $camera_sql);
$cam_counter = 1;
while ($camera_result = mysqli_fetch_assoc($camera_query)) {

    $working_cam = $not_working_cam = 0;


    $cam_number = $camera_result["cam_number"];
    $cam_count = $camera_result["site_count"];


    $cam_func_sql = mysqli_query($conn, "
     SELECT 
    SUM(
        CASE 
            WHEN LOWER(cam$cam_number) = 'working' THEN 1
            WHEN LOWER(cam$cam_number) != 'working' AND EXISTS (
                SELECT 1 
                FROM latest_dvr_history_records h 
                WHERE h.ip = d.IPAddress 
                AND LOWER(h.cam$cam_number) = 'working'
                LIMIT 1
            )
            THEN 1
            ELSE 0
        END
    ) AS working_cam,

    SUM(
        CASE 
            WHEN LOWER(cam$cam_number) != 'working' AND NOT EXISTS (
                SELECT 1 
                FROM latest_dvr_history_records h 
                WHERE h.ip = d.IPAddress 
                AND LOWER(h.cam$cam_number) = 'working'
                LIMIT 1
            )
            THEN 1
            ELSE 0
        END
    ) AS not_working_cam

FROM all_dvr_live d
WHERE LOWER(d.live) = 'y'
  AND d.login_status = 0
  AND d.status = 1 AND d.atmid IN (".$_atm_ids.")
    ");

    $cam_func_sql_result = mysqli_fetch_assoc($cam_func_sql);

    $working_cam = $cam_func_sql_result['working_cam'];
    $not_working_cam = $cam_func_sql_result['not_working_cam'];
    // $not_working_cam = DVRONLINE - $working_cam;

    $camera_data[] = ['cam_number' => $cam_counter, 'working' => $working_cam, 'not_working' => $not_working_cam];
    $cam_counter++;



    if ($cam_counter == 5) {
        break;
    }
}


// $cam1_not_working = $total_cam1_not_working    = (int) $row['cam1_not_working'];
$cam1_not_working = $total_cam1_not_working = $camera_data[0]['not_working'];


// var_dump($camera_data);
// offline queries 
/*
$offline_sql = "
SELECT status,count(1) as total_offline FROM `all_dvr_live` 
where 
LOWER(live)='y' and 
login_status !=0 
group by status";

$offline_query = mysqli_query($con, $offline_sql);
while ($offlie_result = mysqli_fetch_assoc($offline_query)) {
    $offline_status[] = $offlie_result['status'];
    $offline_count[] = $offlie_result['total_offline'];
}*/

$offline_sql = "
SELECT count(1) as network_offline FROM `all_dvr_live` 
where 
LOWER(live)='y' and 
login_status=1 and status=0 AND d.atmid IN (".$_atm_ids.")";

$offline_query = mysqli_query($conn, $offline_sql);
if ($offlie_result = mysqli_fetch_assoc($offline_query)) {
    $offline_count = $offlie_result['network_offline'];
}

$offline_sqlx = "SELECT ipaddress FROM `all_dvr_live` where LOWER(live)='y' and login_status=1 and status=1 AND d.atmid IN (".$_atm_ids.")";
$offcount = 0;
$offline_queryx = mysqli_query($conn, $offline_sqlx);
while ($offlie_resultx = mysqli_fetch_assoc($offline_queryx)) {
    $offline_sqly = "SELECT count(*) as cnt FROM `latest_dvr_history_records` where ip='" . $offlie_resultx['ipaddress'] . "' and login_status=0";
    $offline_queryy = mysqli_query($conn, $offline_sqly);
    $offlie_resulty = mysqli_fetch_assoc($offline_queryy);
    $oncnt = $offlie_resulty['cnt'];
    if ($oncnt == 0)
        $offcount++;
}

$onlineCount_perc = getPercentage($total_sites - $offcount - $offline_count, $total_sites);


$total_online_sites =  $total_sites - ($offcount + $offline_count);

	
	/*
	$value=$_POST['id'];
	$dataarray = $_POST['atm_id_list'];
	$_data = [];
	if(count($dataarray)>0){
		$dataarray=json_encode($dataarray);
		$dataarray=str_replace( array('[',']','"') , ''  , $dataarray);
		$atmarr=explode(',',$dataarray);
		$dataarray = "'" . implode ( "', '", $atmarr )."'";
		 
		 if($value=="1" || $value=="0"){
		 $qrys=mysqli_query($conn,"select * from dvr_health_comfort where status='".$value."' and live='Y' AND atmid IN (".$dataarray.")");
		 }else if($value=="error"){
		 $qrys=mysqli_query($conn,"select * from dvr_health_comfort where hdd='error' AND atmid IN (".$dataarray.")");
		 }
		 else if($value=="notexist"){
		 $qrys=mysqli_query($conn,"select * from dvr_health_comfort where (hdd='notexist' or hdd='Not Exist') AND atmid IN (".$dataarray.")");
		 }
		 else if($value=="smartFailed"){
		 $qrys=mysqli_query($conn,"select * from dvr_health_comfort where hdd='smartFailed' AND atmid IN (".$dataarray.")");
		 }
		 else if($value=="unformatted"){
		 $qrys=mysqli_query($conn,"select * from dvr_health_comfort where hdd='unformatted'  AND atmid IN (".$dataarray.")");
		 }
		 else if($value=="nodisk"){
		 $qrys=mysqli_query($conn,"select * from dvr_health_comfort where (hdd='No Disk' or hdd='No disk/idle') AND atmid IN (".$dataarray.")");
		 }
		 else if($value=="abnormal"){
		 $qrys=mysqli_query($conn,"select * from dvr_health_comfort where hdd='abnormal' AND atmid IN (".$dataarray.")");
		 }
		 else if($value=="notlogin"){
		 $qrys=mysqli_query($conn,"select * from dvr_health_comfort where status='1' and login_status='1'  and live='y'  AND atmid IN (".$dataarray.") ");
		 }
		 else if($value=="Cam1"){
		 $qrys=mysqli_query($conn,"select * from dvr_health_comfort where cam1='not working'  AND atmid IN (".$dataarray.") ");
		 }
		 else if($value=="Cam2"){
		 $qrys=mysqli_query($conn,"select * from dvr_health_comfort where cam2='not working'  AND atmid IN (".$dataarray.")  ");
		 }
		 else if($value=="Cam3"){
		 $qrys=mysqli_query($conn,"select * from dvr_health_comfort where cam3='not working'  AND atmid IN (".$dataarray.") ");
		 }
		 else if($value=="Cam4"){
		 $qrys=mysqli_query($conn,"select * from dvr_health_comfort where cam4='not working'  AND atmid IN (".$dataarray.") ");
		 }
		 
		 
		 
		 
		 while($row = mysqli_fetch_array($qrys)) { 

			$StateQry= mysqli_query($conn,"select State,PanelIP,City,SiteAddress,Bank,Customer from sites where ATMID='".$row['atmid']."'");
			$fetchState=mysqli_fetch_array($StateQry);

			//$numQry= mysqli_query($conn,"select id from dvr_health_comfort where status='1' and login_status='1' and id='".$row['id']."' ");
			//$num=mysqli_num_rows($numQry);


			if($row[11]!="0000-00-00 00:00:00"){
				$currdat=date("Y-m-d");
				$date1=date_create($currdat);
				$date2=date_create($row[11]);
				$diff=date_diff($date1,$date2);
				$datedif_cnt=$diff->format("%a days");

			}else{$datedif_cnt="NA";}
			
			$data_arr = [];
			$data_arr['site_address'] = $fetchState['SiteAddress'];
			$data_arr['bank'] = $fetchState['Bank'];
			$data_arr['customer'] = $fetchState['Customer'];
			$data_arr['city'] = $fetchState['City'];
			$data_arr['state'] = $fetchState['State'];
			$data_arr['atm_id'] = $row['atmid'];
			array_push($_data,$data_arr);

		    $code = 200;
		}
	}else{
		$code = 201;
	}
	
	*/
	
	$array = array(['res_data'=>$row,'onlineCount_perc'=>$onlineCount_perc,'total_sites'=>$total_sites,'total_online_sites'=>$total_online_sites]);
	CloseCon($conn);
	echo json_encode($array);
	
?>