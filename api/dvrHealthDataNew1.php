<?php include('db_connection.php');
    $conn = OpenNew38serverCon();
	//$con = OpenCon();
	
	$dataarray = $_POST['atm_id_list'];
	$_atm_ids=json_encode($dataarray);
	$_atm_ids=str_replace( array('[',']','"') , ''  , $_atm_ids);
	$_atm_id_arr=explode(',',$_atm_ids);
	$_atm_ids = "'" . implode ( "', '", $_atm_id_arr )."'";
	
	 $query = "SELECT COUNT(*) AS total_sites,SUM(CASE WHEN d.login_status = 0 THEN 1 ELSE 0 END) AS online_count,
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
    FROM all_dvr_live d WHERE LOWER(d.live) = 'y'";

    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
	$tot = mysqli_num_rows($result);
	
	$array = array(['Code'=> 200,'row'=>$row,'atm_ids'=>$_atm_ids]);
	CloseCon($conn);
	echo json_encode($array);
	
?>