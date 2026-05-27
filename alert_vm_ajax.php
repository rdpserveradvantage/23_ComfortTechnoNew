<?php session_start();include('db_connection.php'); $con = OpenCon();
date_default_timezone_set('Asia/Kolkata');

//$month = $_GET['month'];
//$year = $_GET['year'];

function endsWith($haystack, $needle)
    {
        $length = strlen($needle);

        return $length === 0 ||
        (substr($haystack, -$length) === $needle);
    }

function createDateRangeArray($strDateFrom,$strDateTo)
{
    // takes two dates formatted as YYYY-MM-DD and creates an
    // inclusive array of the dates between the from and to dates.

    // could test validity of dates here but I'm already doing
    // that in the main script

    $aryRange = [];

    $iDateFrom = mktime(1, 0, 0, substr($strDateFrom, 5, 2), substr($strDateFrom, 8, 2), substr($strDateFrom, 0, 4));
    $iDateTo = mktime(1, 0, 0, substr($strDateTo, 5, 2), substr($strDateTo, 8, 2), substr($strDateTo, 0, 4));

    if ($iDateTo >= $iDateFrom) {
        array_push($aryRange, date('Y-m-d', $iDateFrom)); // first entry
        while ($iDateFrom<$iDateTo) {
            $iDateFrom += 86400; // add 24 hours
            array_push($aryRange, date('Y-m-d', $iDateFrom));
        }
    }
    return $aryRange;
}

       // $start_date = $_GET['start_date'];
       // $end_date = $_GET['end_date'];
	   
	   $start_date = '2025-07-25';
        $end_date = '2025-07-25';
	
		$_dt_range = createDateRangeArray($start_date,$end_date);
		
	//	echo '<pre>';print_r($_dt_range);echo '</pre>';die;

		$today = date('Y-m-d');
		$today_split = explode("-",$today);
		$this_year = $today_split[0];
		$this_month = $today_split[1];
		$created_at = date('Y-m-d H:i:s');

		$split_created_at = explode(' ',$created_at);
		$split_time = explode(":", $split_created_at[1]);
		$nowtime_hour = $split_time[0];

		$current_mon = date('m');
		
		$abc = "SELECT  a.Customer,a.Bank,a.ATMID,a.ATMShortName,a.SiteAddress,a.DVRIP,a.Panel_make,a.zone as zon,a.City,a.State,b.id,b.panelid,b.createtime,b.receivedtime,b.comment,b.zone,b.alarm,b.closedBy,b.closedtime,b.sendip FROM tmp_sites a,`tmp_alerts` b WHERE (a.OldPanelID=b.panelid or a.NewPanelID=b.panelid) ";
        $abc .= " and sendtoclient='S'";


		if ($start_date != "" && $end_date != "") {
			$abc .= " and b.receivedtime between '" . $start_date . " 00:00:00' and '" . $end_date . " 23:59:59' order by receivedtime desc ";
			//echo $abc;
		} else if ($start_date != "") {
			$abc .= " and b.receivedtime='" . $start_date . "'";
		} else if ($end_date != "") {
			$abc .= " and receivedtime='" . $end_date . "'";
		} else {
			$start_date = date('Y-m-d 00:00:00');
			$todt = date('Y-m-d 23:59:59');

			$abc .= " and b.receivedtime between '" . $start_date . "' and '" . $end_date . "'";
		}
		// $abc .= " limit 100";
		echo $abc;die;
		// return ; 
		$result = mysqli_query($con, $abc);
?>
        <div class="table-responsive">
                    <table id="order-listing" class="table">
                      <thead >
                        <tr>
						    <th>Client Name</th>
							<th> Incident Number</th>
							<th>Region</th>
							
							<th>ATMID</th>
							<th>Address</th>
							<th>City</th>
							<th>State</th>
							<th>Zone</th>
							<th>Alarm</th>

							<th>Incident Category</th>
							<th>Alarm Message</th>
							<th>Incident Date Time</th>
							<th>Alarm Received Date Time</th>
							<th> Close Date Time</th>
							<th>DVRIP</th>
							<th>Panel_make</th>
							<th>panelid</th>


							<th>Bank</th>
							
							<th>Reactive</th>
							<th>Closed By</th>
							<th>Closed Date</th>
							<th>Aging</th>
							<th>Remark</th>
							<th>Send Ip</th>
							<th>TestingByServiceTeam</th>
							<th>Testing Remark</th>			
                        </tr>
                      </thead>
                      <tbody>
					    <?php 
						    while ($row = mysqli_fetch_array($result)) {
								$incident_query = mysqli_query($con, "select TestingByService,remark from Testing_alertDetails where incident_id='" . $row["id"] . "' ");
								$incident_fetch = mysqli_fetch_array($incident_query);
                        ?>

            <tr style="background-color:#cfe8c7">
                
                <td><?php echo $row["Customer"]; ?></td>
                <td><?php echo $row["id"]; ?></td>
                <td><?php echo $row["zon"]; ?></td>
                
                <td><?php echo $row["ATMID"]; ?></td>
                <td><?php echo $row["SiteAddress"]; ?></td>
                <td><?php echo $row["City"]; ?></td>
                <td><?php echo $row["State"]; ?></td>
                <td><?php echo $row["zone"]; ?></td>
                <td><?php echo $row["alarm"]; ?></td>

                <?php
                $dtconvt = $row["receivedtime"];
                $timestamp = strtotime($dtconvt);
                $newDate = date('d-F-Y', $timestamp);
                
                if ($row["Panel_make"] == "SMART -I") {
                    $sql1 = "select SensorName as Description,Camera from smarti where (Zone='" . $row["zone"] . "' and SCODE='" . $row['alarm'] . "')";
                } else if ($row["Panel_make"] == "SMART-IN") {
                    $sql1 = "select SensorName as Description,Camera from smartinew where (Zone='" . $row["zone"] . "' and SCODE='" . $row['alarm'] . "')";
                } else if ($row["Panel_make"] == "SEC") {
                    $sql1 = "select sensorname as Description,camera from securico where (Zone='" . $row["zone"] . "' and SCODE='" . $row['alarm'] . "')";
                } else if ($row["Panel_make"] == "sec_sbi") {
                    $sql1 = "select SensorName as Description,Camera from sec_sbi where (Zone='" . $row["zone"] . "' and SCODE='" . $row['alarm'] . "')";
                } else if ($row["Panel_make"] == "RASS") {
                    $sql1 = "select SensorName as Description,Camera from rass where (Zone='" . $row["zone"] . "' and SCODE='" . $row['alarm'] . "')";
                } else if ($row["Panel_make"] == "rass_sbi") {
                    $sql1 = "select SensorName as Description,Camera from rass_sbi where (Zone='" . $row["zone"] . "' and SCODE='" . $row['alarm'] . "')";
                } else if ($row["Panel_make"] == "rass_pnb") {
                    $sql1 = "select SensorName as Description,Camera from rass_pnb where (Zone='" . $row["zone"] . "' and SCODE='" . $row['alarm'] . "')";
                } else if ($row["Panel_make"] == "rass_cloud") {
                    $sql1 = "select SensorName as Description,Camera from rass_cloud where (Zone='" . $row["zone"] . "' and SCODE='" . $row['alarm'] . "')";
                } else if ($row["Panel_make"] == "Raxx") {
                    $sql1 = "select SensorsName as Description,Camera from raxx where ZoneNumber='" . $row["zone"] . "' ";
                } else if ($row["Panel_make"] == "securico_gx4816") {
                    $sql1 = "select sensorname as Description,camera from securico_gx4816 where zone='" . $row["zone"] . "' ";
                } else if ($row["Panel_make"] == "smarti_hdfc32") {
                    $sql1 = "select SensorName as Description,camera from smarti_hdfc32 where ZONE='" . $row["zone"] . "' ";
                }
				else if ($row["Panel_make"] == "comfort") {
                    $sql1 = "select SensorName as Description,camera from comfort where ZONE='" . $row["zone"] . "' ";
                }
                else if ($row["Panel_make"] == "comfort_diebold") {
                    $sql1 = "select SensorName as Description,camera from comfort_diebold where ZONE='" . $row["zone"] . "' ";
                }
                else if ($row["Panel_make"] == "comfort_hdfc") {
                    $sql1 = "select SensorName as Description,camera from comfort_hdfc where ZONE='" . $row["zone"] . "' ";
                }
				else if ($row["Panel_make"] == "comfort_sbitom2") {
                    $sql1 = "select SensorName as Description,camera from comfort_sbitom2 where ZONE='" . $row["zone"] . "' ";
                }

                
                $result1 = mysqli_query($con, $sql1);
                $row1 = mysqli_fetch_array($result1);
                ?>



                <td><?php echo $row1["Description"]; ?></td>
                <td><?php if (endsWith($row["alarm"], "R"))
                    echo $row1["Description"] . ' Restoral';
                else
                    echo $row1["Description"]; ?>
                </td>
                <td><?php echo $row["createtime"]; ?></td>
                <td><?php echo $row["receivedtime"]; ?></td>
                <td><?php echo $newDate; ?></td>
                <td><?php echo $row["DVRIP"]; ?></td>
                <td><?php echo $row["Panel_make"]; ?></td>
                <td><?php echo $row["panelid"]; ?></td>
                <td><?php echo $row["Bank"]; ?></td>
                
                <td><?php if (endsWith($row["alarm"], "R"))
                    echo 'Non-Reactive';
                else
                    echo 'Reactive'; ?></td>
                <td><?php echo $row["closedBy"]; ?></td>
                <td><?php echo $row["closedtime"]; ?></td>


                <?php 
if($row["closedtime"]){
	$closed = new DateTime($row["closedtime"]);
	$received = new DateTime($row["receivedtime"]);
	$interval = $received->diff($closed); // difference = closed - received
	
	// Convert the interval to total seconds, then format it
	$seconds = ($interval->days * 24 * 60 * 60) +
			   ($interval->h * 60 * 60) +
			   ($interval->i * 60) +
			   $interval->s;
	
	// Calculate hours, minutes, and seconds
	$hours = floor($seconds / 3600);
	$minutes = floor(($seconds % 3600) / 60);
	$seconds = $seconds % 60;
	
	echo "<td>{$hours}h {$minutes}m {$seconds}s</td>";
	
}else{
	echo "<td>-</td>";

}
	
?>
	


                <td><?php echo $row["comment"]; ?></td>
                <td><?php echo $row["sendip"]; ?></td>
                <td><?php echo $incident_fetch["TestingByService"]; ?></td>
                <td><?php echo $incident_fetch["remark"]; ?></td>
            </tr>

            <?php 
        } 


							
							CloseCon($con);
					    ?>
                      </tbody>
                    </table>
                  </div>

