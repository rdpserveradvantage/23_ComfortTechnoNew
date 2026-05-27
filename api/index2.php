<?php include('db_connection.php');
// header('Content-Type: application/json; charset=utf-8');

$conn = OpenNew38serverCon();
//echo json_encode($conn);die;
//echo '<pre>';print_r($conn);echo '</pre>';die;

// $dataarray = array(
//     'B1494700',
//     '4CRHR01311',
//     '4CRHR01301',
//     'T1BH031152011',
//     'P3ENJR64',
//     'T8360000',
//     'N7359200',
//     'B1005700',
//     'N2117410',
//     '4CRHR30231',
//     '4CRHR58351',
//     '4CRHR26571',
//     'B1414200',
//     'SPCNS764',
//     'P3ENSK04',
//     '4CRHR27461',
//     '4CRHR25701',
//     '4CRHR18651',
//     '4CRHR01281',
//     '4CRHR10291',
//     'N3081110',
//     'N2116610',
//     'A1152510',
//     'N4652100',
//     'B1513210',
//     'N2625300',
//     'N2297200',
//     'N4359200',
//     'N2728900',
//     'N2729000',
//     'N2360400',
//     'N3688600',
//     'N2414700',
//     'B2008210',
//     'B1769200',
//     'N6472000',
//     'SPCPL161',
//     'ZJP9078',
//     'B1118810',
//     'N3412800',
//     'N4360000',
//     'A1214810'
// );

$dataarray = array('T1BH031152011','P3ENJR64','T8360000','N7359200','B1005700','4CRHR26571','B1414200','P3ENSK04','N3081110','N2116610','N2625300','N4359200','N2414700','ZJP9078','B1118810','A1214810');

// $dataarray = $_POST['atm_id_list'];
$_atm_ids = json_encode($dataarray);
$_atm_ids = str_replace(array('[', ']', '"'), '', $_atm_ids);
$_atm_id_arr = explode(',', $_atm_ids);
$_atm_ids = "'" . implode("', '", $_atm_id_arr) . "'";

//echo '<pre>';print_r($_atm_ids);echo '</pre>';die;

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
    FROM all_dvr_live d WHERE LOWER(d.live) = 'y'  AND d.atmid IN (" . $_atm_ids . ")";

$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

$total_sites = (int) $row['total_sites'];

$onlineCount = $total_onlineCount = (int) $row['online_count'];

define('Total_Sites', $total_sites);
define('DVRONLINE', $onlineCount);

$offlineCount = $total_offlineCount = (int) $row['offline_count'];

$harddisk_notworking = $total_harddisk_notworking = (int) $row['online_count'] - (int) $row['harddisk_working'];
// $harddisk_notworking = $total_harddisk_notworking    = (int) $row['harddisk_notworking'];
//  $cam1_working = $total_cam1_working    = (int) $row['cam1_working'];
//  $cam2_not_working = $total_cam2_not_working    = (int) $row['cam2_not_working'];
//  $cam3_not_working = $total_cam2_not_working    = (int) $row['cam3_not_working'];
$not_run_count = (int) $row['not_run_count'];
$run_count = $total_sites - $not_run_count;
$time_difference_count = (int) $row['time_difference_count'];

function getPercentage($count, $total)
{
    $percatage = $total > 0 ? round(($count / $total) * 100, 2) : 0;
    return $percatage . ' %';
}

$offlineCount_perc = getPercentage($offlineCount, $total_sites);
$harddisk_notworking_perc = getPercentage($harddisk_notworking, $total_sites);
$not_run_perc = getPercentage($not_run_count, $total_sites);
$run_perc = getPercentage($run_count, $total_sites);

$query2 = "SELECT COUNT(*) AS total_sites,
                SUM(CASE WHEN login_status = 0 AND status = 1 THEN 1 ELSE 0 END) AS online_count,
                SUM(CASE WHEN NOT (login_status = 0 AND status = 1) THEN 1 ELSE 0 END) AS offline_count,
                SUM(CASE WHEN LOWER(hdd) = 'yes' OR LOWER(hdd) = 'ok' THEN 1 ELSE 0 END) AS harddisk_working,
                SUM(CASE WHEN hdd IS NULL OR TRIM(hdd) = '' THEN 1 ELSE 0 END) AS harddisk_notworking,
                SUM(CASE WHEN cdate < (NOW() - INTERVAL 4 HOUR) THEN 1 ELSE 0 END) AS not_run_count,
                SUM(CASE WHEN cdate >= (NOW() - INTERVAL 4 HOUR) THEN 1 ELSE 0 END) AS run_count
            FROM all_dvr_live
            WHERE LOWER(live) = 'y' and cdate < (NOW() - INTERVAL 4 HOUR) AND atmid IN (" . $_atm_ids . ")
        ";

$result2 = mysqli_query($conn, $query2);
$row2 = mysqli_fetch_assoc($result2);


$_timely_total_sites = (int) $row2['total_sites'];
$_timely_onlineCount = (int) $row2['online_count'];
$_timely_offlineCount = (int) $row2['offline_count'];
$_timely_harddisk_notworking = (int) $row2['harddisk_notworking'];

$_timely_not_run_count = (int) $row2['not_run_count'];
$_timely_run_count = $_timely_total_sites;

$_timely_onlineCount_perc = getPercentage($_timely_onlineCount, $_timely_total_sites);
$_timely_offlineCount_perc = getPercentage($_timely_offlineCount, $_timely_total_sites);
$_timely_harddisk_notworking_perc = getPercentage($_timely_harddisk_notworking, $_timely_total_sites);
$_timely_not_run_perc = getPercentage($_timely_offlineCount, $_timely_run_count);
$_timely_run_perc = getPercentage($_timely_onlineCount, $_timely_run_count);


$camera_sql = "SELECT cam_number, COUNT(*) AS site_count FROM (
            SELECT 1 AS cam_number FROM sites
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
        ) AS combined GROUP BY cam_number ORDER BY cam_number";

$camera_data = [];

$camera_query = mysqli_query($conn, $camera_sql);
$cam_counter = 1;
while ($camera_result = mysqli_fetch_assoc($camera_query)) {
    $working_cam = $not_working_cam = 0;
    $cam_number = $camera_result["cam_number"];
    $cam_count = $camera_result["site_count"];
    $cam_func_sql = mysqli_query($conn, "SELECT 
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

FROM all_dvr_live d WHERE LOWER(d.live) = 'y'   AND d.login_status = 0 AND d.status = 1 AND d.atmid IN (" . $_atm_ids . ")
    ");

    $cam_func_sql_result = mysqli_fetch_assoc($cam_func_sql);

    $working_cam = $cam_func_sql_result['working_cam'];
    $not_working_cam = $cam_func_sql_result['not_working_cam'];

    $camera_data[] = ['cam_number' => $cam_counter, 'working' => $working_cam, 'not_working' => $not_working_cam];
    $cam_counter++;



    if ($cam_counter == 5) {
        break;
    }
}

$cam1_not_working = $total_cam1_not_working = $camera_data[0]['not_working'];

// $offline_sql = "SELECT COUNT(1) AS network_offline FROM all_dvr_live a
// WHERE LOWER(a.live) = 'y' AND a.login_status = 1 AND a.status = 0 AND a.atmid IN (" . $_atm_ids . ")
//   AND NOT EXISTS (
//     SELECT 1 
//     FROM latest_dvr_history_records h 
//     WHERE 
//       h.ip = a.ipaddress 
//       AND h.login_status = 0 
//       AND h.status = 1
//   )";

// $offline_query = mysqli_query($conn, $offline_sql);
// if ($offlie_result = mysqli_fetch_assoc($offline_query)) {
//     $offline_count = $offlie_result['network_offline'];
// }

// echo $offline_sqlx = "SELECT ipaddress FROM `all_dvr_live` where LOWER(live) = 'y' and login_status = 1 and status = 1 AND atmid IN (" . $_atm_ids . ")";


// echo '<br />';
// echo '<br />';
// echo '<br />';
// echo '<br />';
// $offcount = 0;
// $offline_queryx = mysqli_query($conn, $offline_sqlx);
// while ($offlie_resultx = mysqli_fetch_assoc($offline_queryx)) {
//     echo $offline_sqly = "SELECT count(*) as cnt FROM `latest_dvr_history_records` where ip='" . $offlie_resultx['ipaddress'] . "' and login_status=0";
//     $offline_queryy = mysqli_query($conn, $offline_sqly);
//     $offlie_resulty = mysqli_fetch_assoc($offline_queryy);
//     $oncnt = $offlie_resulty['cnt'];
//     if ($oncnt == 0){
//         $offcount++;
//         echo 'count increase'; 
//     }
// }








$offline_sql = "
SELECT COUNT(1) AS network_offline 
FROM all_dvr_live a
WHERE 
  LOWER(a.live) = 'y' 
  AND a.login_status = 1 
  AND a.status = 0 
  AND a.atmid IN (" . $_atm_ids . ")
  AND NOT EXISTS (
    SELECT 1 
    FROM latest_dvr_history_records h 
    WHERE 
      h.ip = a.ipaddress 
      AND h.login_status = 0 
      AND h.status = 1
  )";

$offline_query = mysqli_query($conn, $offline_sql);
if ($offlie_result = mysqli_fetch_assoc($offline_query)) {
    $offline_count = $offlie_result['network_offline'];
}

$offline_sqlx = "SELECT ipaddress FROM `all_dvr_live` where LOWER(live) = 'y' and login_status = 1 and status = 1 AND atmid IN (" . $_atm_ids . ")";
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



echo 'offcount' . $offcount ; 

echo '<br />';
echo 'offline_count' . $offline_count ; 


echo '<br />';
echo '<br />';

$onlineCount_perc = getPercentage($total_sites - $offcount - $offline_count, $total_sites);

$total_online_sites = $total_sites - ($offcount + $offline_count);

$total_offline_sites = $offcount + $offline_count;

$hddnotworking_perc = $harddisk_notworking_perc;

//$hddnotworking_perc = round($harddisk_notworking_perc);

$_dvr_query = "SELECT dvrname, COUNT(1) AS count FROM all_dvr_live WHERE cdate < NOW() - INTERVAL 4 HOUR AND live = 'Y' GROUP BY dvrname ORDER BY count ASC";
$_dvr_result = mysqli_query($conn, $_dvr_query);

$_dvr_data = [];
while ($dvr_row = mysqli_fetch_assoc($_dvr_result)) {
    $_dvr_data[] = $dvr_row;
}


$_net_stat_query = "SELECT SUM(CASE WHEN LOWER(site_status) = 'up' THEN 1 ELSE 0 END) AS total_online, SUM(CASE WHEN LOWER(site_status) = 'down' THEN 1 ELSE 0 END) AS total_offline,
        SUM(CASE WHEN site_status IS NULL OR LOWER(site_status) NOT IN ('up', 'down') THEN 1 ELSE 0 END) AS total_unknown
    FROM network_report WHERE atmid IN (" . $_atm_ids . ")";
$_net_stat_result = mysqli_query($conn, $_net_stat_query);

$total_netstat_online = 0;
$total_netstat_offline = 0;
$total_netstat_unknown = 0;
$total_netstat_records = 0;

/*
$_net_stat_result_data = mysqli_fetch_assoc($_net_stat_result);
$total_netstat_online = $_net_stat_result_data['total_online'];
$total_netstat_offline = $_net_stat_result_data['total_offline'];
$total_netstat_unknown = $_net_stat_result_data['total_unknown'];
*/

if (mysqli_num_rows($_net_stat_result) > 0) {
    $_net_stat_result_data = mysqli_fetch_assoc($_net_stat_result);
    //	$total_netstat_online = $_net_stat_result_data['total_online'];
//	$total_netstat_offline = $_net_stat_result_data['total_offline'];
//	$total_netstat_unknown = $_net_stat_result_data['total_unknown'];
    //$total_netstat_records = $total_netstat_online + $total_netstat_offline + $total_netstat_unknown;
}



$detail_sql = "SELECT 
    SUM(CASE WHEN login_status = 0 THEN 1 ELSE 0 END) AS dvr_online_count,
    SUM(CASE WHEN login_status = 1 THEN 1 ELSE 0 END) AS dvr_offline_count,
    SUM(CASE WHEN login_status = 1 and status=1 THEN 1 ELSE 0 END) AS dvr_not_login,
    SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) AS network_online_count,
    SUM(CASE WHEN status = 0 THEN 1 ELSE 0 END) AS network_offline_count,
    SUM(CASE WHEN login_status=0 and (LOWER(hdd) = 'yes' OR LOWER(hdd) = 'ok') THEN 1 ELSE 0 END) AS harddisk_working,
    SUM(CASE WHEN LOWER(hdd) not in (1, 'ok','') THEN 1 ELSE 0 END) AS harddisk_notworking 
from all_dvr_live where LOWER(live)='y' AND atmid IN (" . $_atm_ids . ")";

$detail_query = mysqli_query($conn, $detail_sql);
$detail_result = mysqli_fetch_assoc($detail_query);

$network_online_count = $detail_result['network_online_count'];
$network_offline_count = $detail_result['network_offline_count'];

$dvr_online_count = $detail_result['dvr_online_count'];
$dvr_offline_count = $detail_result['dvr_not_login'];
// $dvr_offline_count = $detail_result['network_online_count'] - $detail_result['dvr_online_count'];

$harddisk_working = $detail_result['harddisk_working'];
//$harddisk_notworking = $detail_result['harddisk_notworking'];
$harddisk_notworking = $detail_result['dvr_online_count'] - $detail_result['harddisk_working'];

// ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

$_sites_qry = "
select 
	SUM(CASE WHEN s.ping_status = 'Working' THEN 1 ELSE 0 END) AS ping_working,
	SUM(CASE WHEN s.rtsp_status = 'Working' THEN 1 ELSE 0 END) AS rtsp_working,
	SUM(CASE WHEN s.dvr_status = 'Working' THEN 1 ELSE 0 END) AS dvr_working,
	SUM(CASE WHEN s.router_status = 'Working' THEN 1 ELSE 0 END) AS router_status,
	SUM(CASE WHEN s.raspberry_status = 'Working' THEN 1 ELSE 0 END) AS raspberry_status
    

    FROM all_dvr_live a
    LEFT JOIN sites_master s ON 
    a.atmid = s.site_name
    WHERE a.live='y' AND atmid IN (" . $_atm_ids . ")";
$sites_master_sql = mysqli_query($conn, $_sites_qry);

$sites_master_sql_result = mysqli_fetch_assoc($sites_master_sql);

$ping_working = $sites_master_sql_result['ping_working'];
$rtsp_working = $sites_master_sql_result['rtsp_working'];
$dvr_working = $sites_master_sql_result['dvr_working'];
$router_status = $sites_master_sql_result['router_status'];
$raspberry_status = $sites_master_sql_result['raspberry_status'];

$aging_sql = "SELECT 
  aging_bucket,
  COUNT(*) AS atm_count
FROM (
  SELECT 
    CASE 
      WHEN DATEDIFF(NOW(), a.cdate1) BETWEEN 0 AND 3 THEN '0-3'
      WHEN DATEDIFF(NOW(), a.cdate1) BETWEEN 4 AND 6 THEN '4-6'
      WHEN DATEDIFF(NOW(), a.cdate1) BETWEEN 7 AND 10 THEN '7-10'
      WHEN DATEDIFF(NOW(), a.cdate1) BETWEEN 11 AND 15 THEN '11-15'
      WHEN DATEDIFF(NOW(), a.cdate1) BETWEEN 16 AND 30 THEN '16-30'
      ELSE 'Above 30'
    END AS aging_bucket
  FROM all_dvr_live a

  LEFT JOIN (
    SELECT ip
    FROM latest_dvr_history_records
    WHERE login_status = 0
    GROUP BY ip
  ) AS down_ips ON down_ips.ip = a.ipaddress

  LEFT JOIN (
    SELECT ip
    FROM latest_dvr_history_records
    GROUP BY ip
    HAVING COUNT(DISTINCT login_status) > 1
  ) AS fluctuating_ips ON fluctuating_ips.ip = a.ipaddress

  WHERE 
    a.live = 'y'
    AND a.login_status = 1
	AND (
      a.status = 0
      OR (a.status = 1 AND down_ips.ip IS NULL)
    )
    AND fluctuating_ips.ip IS NULL
) AS filtered
GROUP BY aging_bucket
ORDER BY FIELD(aging_bucket, '0-3', '4-6', '7-10', '11-15', '16-30', 'Above 30')";

$aging_query = mysqli_query($conn, $aging_sql);

$aging_grouping = [];
$total_aging_grouping = 0;
while ($aging_result = mysqli_fetch_assoc($aging_query)) {
    $group = htmlspecialchars($aging_result['aging_bucket']);
    $count = (int) $aging_result['atm_count'];
    $total_aging_grouping += $count;
    $aging_array['group'] = $group;
    $aging_array['count'] = $count;
    array_push($aging_grouping, $aging_array);
}
$aging_query_result = mysqli_fetch_assoc($aging_query);


$customer_sql_statement = "
SELECT 
    customer, 
    COUNT(*) AS customer_site_count, 

    SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) AS network_online_count, 
    SUM(CASE WHEN status = 0 THEN 1 ELSE 0 END) AS network_offline_count,

    SUM(CASE WHEN login_status = 0 THEN 1 ELSE 0 END) AS dvr_online_count,
    SUM(CASE WHEN login_status = 1 THEN 1 ELSE 0 END) AS dvr_offline_count,

    SUM(CASE WHEN login_status = 1 AND status = 1 THEN 1 ELSE 0 END) AS total_dvr_notlogin,

    (
        SUM(CASE WHEN login_status = 0 THEN 1 ELSE 0 END) -
        SUM(CASE WHEN login_status = 0 AND (LOWER(hdd) = 'yes' OR LOWER(hdd) = 'ok') THEN 1 ELSE 0 END)
    ) AS dvr_with_hdd_issue

FROM `all_dvr_live` 
WHERE live = 'y' 
GROUP BY customer
";

$customer_sql = mysqli_query($conn, $customer_sql_statement);

$customer_data = [];
$customer_wise_tot_devices = 0;
$customer_wise_tot_net_online = 0;
$customer_wise_tot_net_offline = 0;
$customer_wise_tot_dvr_not_login = 0;
$customer_wise_tot_dvr_online = 0;
$customer_wise_tot_dvr_offline = 0;
$customer_wise_tot_hdd_notworking = 0;
while ($customer_sql_result = mysqli_fetch_assoc($customer_sql)) {
    $customer_data[] = [
        'customer' => $customer_sql_result['customer'],
        'customer_site_count' => (int) $customer_sql_result['customer_site_count'],
        'customer_network_online_count' => (int) $customer_sql_result['network_online_count'],
        'customer_network_offline_count' => (int) $customer_sql_result['network_offline_count'],
        'customer_dvr_online_count' => (int) $customer_sql_result['dvr_online_count'],
        'customer_dvr_offline_count' => (int) $customer_sql_result['dvr_offline_count'],
        'customer_dvr_notlogin_count' => (int) $customer_sql_result['total_dvr_notlogin'],
        'customer_hdd_issue' => (int) $customer_sql_result['dvr_with_hdd_issue']
    ];
    $customer_wise_tot_devices = $customer_wise_tot_devices + (int) $customer_sql_result['customer_site_count'];
    $customer_wise_tot_net_online = $customer_wise_tot_net_online + (int) $customer_sql_result['network_online_count'];
    $customer_wise_tot_net_offline = $customer_wise_tot_net_offline + (int) $customer_sql_result['network_offline_count'];
    $customer_wise_tot_dvr_not_login = $customer_wise_tot_dvr_not_login + (int) $customer_sql_result['total_dvr_notlogin'];
    $customer_wise_tot_dvr_online = $customer_wise_tot_dvr_online + (int) $customer_sql_result['dvr_online_count'];
    $customer_wise_tot_dvr_offline = $customer_wise_tot_dvr_offline + (int) $customer_sql_result['dvr_offline_count'];
    $customer_wise_tot_hdd_notworking = $customer_wise_tot_hdd_notworking + (int) $customer_sql_result['dvr_with_hdd_issue'];
}

$array = array(
    [
        'Code' => 200,
        'res_data' => $row,
        'onlineCount_perc' => $onlineCount_perc,
        'total_sites' => $total_sites,
        'total_online_sites' => $total_online_sites,
        'total_offline_sites' => $total_offline_sites,
        'no_network' => $offline_count,
        'dvr_login_fail' => $offcount,
        'hdd_notworking' => $harddisk_notworking,
        'hddnotworking_perc' => $hddnotworking_perc,
        'time_diff' => $time_difference_count,
        'camera_data' => $camera_data,
        'total_cam1_not_working' => $total_cam1_not_working,
        'run_count' => $run_count,
        'dvr_data' => $_dvr_data,
        'ping_working' => $ping_working,
        'rtsp_working' => $rtsp_working,
        'dvr_working' => $dvr_working,
        'router_status' => $router_status,
        'raspberry_status' => $raspberry_status,
        'net_stat' => $_net_stat_result_data,
        'aging_grouping' => $aging_grouping,
        'total_aging_grouping' => $total_aging_grouping,
        'customer_data' => $customer_data,
        'customer_wise_tot_hdd_notworking' => $customer_wise_tot_hdd_notworking,
        'customer_wise_tot_devices' => $customer_wise_tot_devices,
        'customer_wise_tot_net_online' => $customer_wise_tot_net_online,
        'customer_wise_tot_net_offline' => $customer_wise_tot_net_offline,
        'customer_wise_tot_dvr_online' => $customer_wise_tot_dvr_online,
        'customer_wise_tot_dvr_offline' => $customer_wise_tot_dvr_offline,
        'customer_wise_tot_dvr_not_login' => $customer_wise_tot_dvr_not_login
    ]
);
CloseCon($conn);


echo '<pre>';
// echo json_encode($array);
print_r($array);
echo '</pre>';

?>