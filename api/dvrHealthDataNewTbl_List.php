<?php include('db_connection.php');
    $conn = OpenNew38serverCon();
	//echo json_encode($conn);die;
	//echo '<pre>';print_r($conn);echo '</pre>';die;
	
	$dataarray = $_POST['atm_id_list'];
	$_atm_ids=json_encode($dataarray);
	$_atm_ids=str_replace( array('[',']','"') , ''  , $_atm_ids);
	$_atm_id_arr=explode(',',$_atm_ids);
	$_atm_ids = "'" . implode ( "', '", $_atm_id_arr )."'";
		
	$type = $_POST['type'];
	//$type = 'dvr_online';
	
	$data = $_REQUEST;
    $searchFilters = '';


    if (isset($data['type']) && ($data['type'] == 'dvr_online')) {
        $searchFilters .= ' 
AND (
    a.login_status = 0 
    OR (
        a.login_status = 1 
        AND a.status = 1 
        AND EXISTS (
            SELECT 1 
            FROM latest_dvr_history_records l 
            WHERE l.ip = a.IPAddress 
            AND l.login_status = 0
        )
    )
)';
    }


    if (isset($data['type']) && ($data['type'] == 'hdd_not_working')) {
        $searchFilters .= " AND a.login_status = 0 AND (
            (LOWER(a.hdd) NOT IN ('ok', 'yes') OR a.hdd IS NULL)
            AND NOT EXISTS (
                SELECT 1 
                FROM latest_dvr_history_records l 
                WHERE l.ip = a.IPAddress 
                AND LOWER(l.hdd) IN ('ok', 'yes') 
                LIMIT 1
            )
        )";
    }


    if (isset($data['type']) && ($data['type'] == 'hdd_working')) {
        $searchFilters .= " AND a.login_status = 0 AND (
            LOWER(a.hdd) IN ('ok', 'yes') OR EXISTS (
                SELECT 1 
                FROM latest_dvr_history_records l 
                WHERE l.ip = a.IPAddress 
                AND LOWER(l.hdd) IN ('ok', 'yes') 
                LIMIT 1
            )
        )";
    }


    if (isset($data['type']) && ($data['type'] == 'router_online')) {
        $searchFilters .= ' AND ( a.status=1 ) ';
    }

    if (isset($data['type']) && ($data['type'] == 'router_offline')) {
        $searchFilters .= ' AND ( a.status=0)';
    }

    if (isset($data['type']) && ($data['type'] == 'dvr_unsuccessful_login')) {
        $searchFilters .= ' AND (TRIM(a.status) = 1 AND TRIM(a.login_status) !=0)';
    }

    // if (isset($data['type']) && ($data['type'] == 'hdd_working')) {
    //     $searchFilters .= ' AND login_status=0 and (LOWER(hdd) = "yes" OR LOWER(hdd) = "ok")';
    // }


    if (isset($data['type']) && ($data['type'] == 'offline_0')) {
        // $searchFilters .= ' AND a.login_status=1 and a.status=0';


        $searchFilters .=  " AND a.login_status = 1
  AND a.status = 0
  AND NOT EXISTS ( 
    SELECT 1
    FROM latest_dvr_history_records h
    WHERE
      h.ip = a.ipaddress
      AND h.login_status = 0
      AND h.status = 1
  ) ";


    }

    if (isset($data['type']) && ($data['type'] == 'offline_1')) {
        $searchFilters .= ' AND a.login_status=1 AND a.status=1 
AND NOT EXISTS (
    SELECT 1 FROM latest_dvr_history_records h 
    WHERE h.ip = a.ipaddress AND h.login_status = 0
)

        ';
    }
	
	if (isset($data['type']) && $data['type'] == 'dvr_offline') {

        // DVRs that are NOT online or fluctuating
        $searchFilters .= " AND f_ips.ip IS NULL 
    AND (
        (a.login_status = 1 AND a.status = 0)
        OR
        (a.login_status = 1 AND a.status = 1 AND NOT EXISTS (
            SELECT 1
            FROM latest_dvr_history_records h
            WHERE h.ip = a.ipaddress AND h.login_status = 0
        )))
        ";

        // Apply aging if provided
        if (isset($data['aging'])) {
            $aging = $data['aging'];
            switch ($aging) {
                case '0-3':
                    $searchFilters .= " AND TIMESTAMPDIFF(DAY, a.cdate1, NOW()) BETWEEN 0 AND 3";
                    break;
                case '4-6':
                    $searchFilters .= " AND TIMESTAMPDIFF(DAY, a.cdate1, NOW()) BETWEEN 4 AND 6";
                    break;
                case '7-10':
                    $searchFilters .= " AND TIMESTAMPDIFF(DAY, a.cdate1, NOW()) BETWEEN 7 AND 10";
                    break;
                case '11-15':
                    $searchFilters .= " AND TIMESTAMPDIFF(DAY, a.cdate1, NOW()) BETWEEN 11 AND 15";
                    break;
                case '16-30':
                    $searchFilters .= " AND TIMESTAMPDIFF(DAY, a.cdate1, NOW()) BETWEEN 16 AND 30";
                    break;
                case 'Above 30':
                    $searchFilters .= " AND TIMESTAMPDIFF(DAY, a.cdate1, NOW()) > 30";
                    break;
            }
        }
    }



    if (isset($data['type']) && ($data['type'] == 'working_camera')) {
        $camera_number = $data['camera_number'];
        $searchFilters .= " AND ( 
        LOWER(a.cam3) = 'working'
        OR EXISTS (
            SELECT 1 FROM latest_dvr_history_records l
            WHERE l.ip = a.IPAddress
              AND LOWER(l.cam3) = 'working'
            LIMIT 1
            )
        )
        AND (a.login_status = 0 AND a.status = 1) ";
    }

    if (isset($data['type']) && ($data['type'] == 'rassberrypi_working')) {
        $searchFilters .= " AND LOWER(s.raspberry_status) = 'working'";
    }

    if (isset($data['type']) && ($data['type'] == 'rassberrypi_notworking')) {
        $searchFilters .= " AND LOWER(s.raspberry_status) <> 'working'";
    }



    // if (isset($data['type']) && ($data['type'] == 'not_working_camera')) {
    //     $camera_number = $data['camera_number'];
    //     $searchFilters .= " AND LOWER(a.cam$camera_number) not in ('working') AND (a.login_status=0 and a.status=1)";
    // }



    if (isset($data['type']) && ($data['type'] == 'not_working_camera')) {
        $camera_number = $data['camera_number'];
        $searchFilters .= " AND a.login_status = 0 AND a.status=1 AND (
            (LOWER(a.cam$camera_number) NOT IN ('working') OR a.cam$camera_number IS NULL)
            AND NOT EXISTS (
                SELECT 1 
                FROM latest_dvr_history_records l 
                WHERE l.ip = a.IPAddress 
                AND LOWER(l.cam$camera_number) = 'working'
                LIMIT 1
            )
        )";
    }

    if (isset($data['type']) && ($data['type'] == 'time_difference_count')) {
        $searchFilters .= ' 

  AND a.cdate1 IS NOT NULL 
  AND a.login_status = 0 
  AND a.dvr_time IS NOT NULL
  AND (
  ABS(TIME_TO_SEC(TIMEDIFF(a.dvr_time, a.cdate1))) > 60
  OR 
  ABS(TIME_TO_SEC(TIMEDIFF(a.dvr_time, a.cdate1))) < -60
  )

';
    }


    if (isset($data['atmid']) && $data['atmid'] != '') {
        $requestATMID = $data['atmid'];
        $searchFilters .= " AND (
        a.atmid like '%$requestATMID%' 
        OR
        a.unique_id like  '%$requestATMID%'
         ) ";
    }

if (isset($data['ip']) && trim($data['ip']) != '') {
    $ipList = preg_split('/\s+/', trim($data['ip']));
    $ipList = array_map(function ($ip) {
        return "'" . addslashes(trim($ip)) . "'";
    }, $ipList);

    $ipFilter = implode(',', $ipList);
    $searchFilters .= " AND a.IPAddress IN ($ipFilter) ";
}


    if (isset($data['dvrname_filter']) && $data['dvrname_filter'] != '') {
        $requestdvrname_filter = $data['dvrname_filter'];
        $searchFilters .= " AND (a.dvrname='$requestdvrname_filter') ";
    }

    // echo     $searchFilters;
    // echo '<br />';
    $limit = 30;
    $page = isset($data['page']) ? (int) $data['page'] : 1;
    $offset = ($page - 1) * $limit;


    // echo "SELECT COUNT(*) AS total FROM
    //  all_dvr_live a
    //         WHERE a.live='y'
    //         $searchFilters";

    $total_result = mysqli_query($conn,"SELECT COUNT(*) AS total FROM
     all_dvr_live a
     LEFT JOIN (
    -- The subquery to find fluctuating IPs is placed here directly
    SELECT ip
    FROM latest_dvr_history_records
    GROUP BY ip
    HAVING COUNT(DISTINCT login_status) > 1
) AS f_ips ON a.ipaddress = f_ips.ip
            WHERE a.live='y' AND a.atmid IN (".$_atm_ids.")
            $searchFilters
            ");
    $total_rows_res =  mysqli_fetch_assoc($total_result);
	$total_rows = $total_rows_res['total'];
    $total_pages = ceil($total_rows / $limit);


    $sql = "SELECT a.id,a.unique_id, a.atmid, a.dvrname, a.username, a.password, TRIM(a.ipaddress) as ipaddress, a.port, a.customer,

    CASE 
        WHEN TRIM(a.login_status) = 0 AND DATE(a.cdate1)=CURDATE()  THEN 'up' 
        WHEN TRIM(a.status) = 1 THEN 'up' 
        ELSE 'down' 
    END AS router_status,
    a.cdate,
    a.cdate1,

CASE 
        WHEN TRIM(a.login_status) = '0' AND DATE(a.cdate1) = CURDATE() THEN 'online'
        WHEN 
            (
                a.login_status = 0 
                OR (
                    a.login_status = 1 
                  
                    AND EXISTS (
                        SELECT 1 
                        FROM latest_dvr_history_records l 
                        WHERE l.ip = a.ipaddress 
                        AND l.login_status = 0
                    )
                )
            )
            AND NOT (TRIM(a.login_status) = '0' AND DATE(a.cdate1) = CURDATE())
        THEN 'fluctuating'
        ELSE 'offline'
        END AS dvr_status,



    a.last_communication,
    a.dvr_time,
    CASE 
        WHEN LOWER(a.cam1) = 'working' AND (a.login_status=0 AND a.status=1) THEN 'working' 
        ELSE 'not_working' 
    END AS camera1,
    CASE 
        WHEN LOWER(a.cam2) = 'working' AND (a.login_status=0 AND a.status=1) THEN 'working' 
        ELSE 'not_working' 
    END AS camera2,
    CASE 
        WHEN LOWER(a.cam3) = 'working' AND (a.login_status=0 AND a.status=1) THEN 'working' 
        ELSE 'not_working' 
    END AS camera3,
    CASE 
        WHEN LOWER(a.cam4) = 'working' AND (a.login_status=0 AND a.status=1) THEN 'working' 
        ELSE 'not_working' 
    END AS camera4,
    CASE 
        WHEN a.login_status=0 and (LOWER(a.hdd) = 'yes' OR LOWER(a.hdd) = 'ok') THEN 'working' 
        ELSE 'not_working' 
    END AS hdd_status,
COALESCE(
    DATE_FORMAT(STR_TO_DATE(TRIM(a.recording_from), '%e- %c-%Y'), '%Y-%m-%d 00:00:00'),
    DATE_FORMAT(STR_TO_DATE(TRIM(a.recording_from), '%Y-%m-%dT%H:%i:%sZ'), '%Y-%m-%d %H:%i:%s'),
    DATE_FORMAT(STR_TO_DATE(TRIM(a.recording_from), '%Y-%m-%d'), '%Y-%m-%d 00:00:00'),
    DATE_FORMAT(STR_TO_DATE(TRIM(a.recording_from), '%Y- %c-%e'), '%Y-%m-%d 00:00:00')
) AS recording_from,

COALESCE(
    DATE_FORMAT(STR_TO_DATE(TRIM(a.recording_to), '%e- %c-%Y'), '%Y-%m-%d 00:00:00'),
    DATE_FORMAT(STR_TO_DATE(TRIM(a.recording_to), '%Y-%m-%dT%H:%i:%sZ'), '%Y-%m-%d %H:%i:%s'),
    DATE_FORMAT(STR_TO_DATE(TRIM(a.recording_to), '%Y-%m-%d'), '%Y-%m-%d 00:00:00'),
    DATE_FORMAT(STR_TO_DATE(TRIM(a.recording_to), '%Y- %c-%e'), '%Y-%m-%d 00:00:00')

) AS recording_to,

  SEC_TO_TIME(TIMESTAMPDIFF(SECOND, a.dvr_time, a.cdate1)) AS time_diff_hms,
  TIMESTAMPDIFF(DAY, a.cdate1, NOW()) AS time_diff_days,

  CASE
    WHEN a.project='sites' THEN 'RMS'
    WHEN a.project='dvrsite' THEN 'DVRSite'
    WHEN a.project='dvrsites' THEN 'DVRSite'
    WHEN a.project='dvronline' THEN 'Cloud'
    
    ELSE ''
    END AS project,
  
  a.bank,
  a.address,
  a.remarks,
  a.snapshot,
  a.city,
  a.state

    FROM all_dvr_live a

    LEFT JOIN (
    SELECT ip
    FROM latest_dvr_history_records
    GROUP BY ip
    HAVING COUNT(DISTINCT login_status) > 1
) AS f_ips ON a.ipaddress = f_ips.ip

    WHERE a.live='y' AND a.atmid IN (".$_atm_ids.")
    $searchFilters 
    
    ";

    $sql .= "LIMIT $limit OFFSET $offset";
	
	 $result = mysqli_query($conn,$sql);
     $serial = $offset + 1;
	 
	 $data_array = [];
	    if ($result && mysqli_num_rows($result) > 0) {
			while ($row = mysqli_fetch_assoc($result)) {

				$lastComm = new DateTime($row['last_communication']);
				$dvrTime = new DateTime($row['dvr_time']);

				$interval = $lastComm->diff($dvrTime);
				$timeDiff = $interval->format('%H:%I:%S');

				if ($interval->invert === 1) {
					$timeDiff =  "-$timeDiff";
				}


				$atmid = $row['atmid'];

				$remarks_sql = mysqli_query($conn, "select * from all_dvr_live_remarks where atmid='" . $atmid . "' order by id desc limit 1");
				if ($remarks_sql_result = mysqli_fetch_assoc($remarks_sql)) {

					$last_remark = $remarks_sql_result['remarks'];
					$last_remark_created_at = $remarks_sql_result['created_at'];
				} else {
					$last_remark = $last_remark_created_at = '';
				}


				$sites_master_sql = mysqli_query($conn, "Select * from sites_master where site_name='" . $atmid . "'");
				$sites_master_sql_result = mysqli_fetch_assoc($sites_master_sql);

				$ping_status = $sites_master_sql_result['ping_status'];
				$rtsp_status = $sites_master_sql_result['rtsp_status'];
				$dvr_status = $sites_master_sql_result['dvr_status'];
				$router_status = $sites_master_sql_result['router_status'];
				$raspberry_status = $sites_master_sql_result['raspberry_status'];

				$ipaddress = $row['ipaddress'];
				$city = $row['city'];
				$state = $row['state'];
				$address = $row['address'];
				$hdd_status = $row['hdd_status'];
				$camera1 = $row['camera1'];
				$camera2 = $row['camera2'];
				$camera3 = $row['camera3'];
				$camera4 = $row['camera4'];
				$dvrname = $row['dvrname'];
				
				$_newdata = [];
				$_newdata['atmid'] = $atmid;
				$_newdata['city'] = $city;
				$_newdata['state'] = $state;
				$_newdata['address'] = $address;
				$_newdata['hdd_status'] = $hdd_status;
				$_newdata['camera1'] = $camera1;
				$_newdata['camera2'] = $camera2;
				$_newdata['camera3'] = $camera3;
				$_newdata['camera4'] = $camera4;
				$_newdata['ipaddress'] = $ipaddress;
				$_newdata['dvrname'] = $dvrname;
				array_push($data_array, $_newdata);
			}
		}
		
	if($page<$total_pages){
		$_next = true;
	}else{
		$_next = false;
	}	
	
	$total_item_per_page = 30;
	
	$array = array(['Code'=> 200,'res_data'=>$data_array,'total_pages'=>$total_pages,'page'=>$page,'is_next'=>$_next,'item_per_page'=>$total_item_per_page]);
	CloseCon($conn);
	echo json_encode($array);
	
?>