<!DOCTYPE html>
<html lang="en">
<?php 
    include('head.php');
  //  include('config.php');
//   var_dump($_GET); die;
    ?>
<link href="plugins/bootstrap-datepicker/css/bootstrap-datepicker.min.css" rel="stylesheet">
<style>
.table thead th,
.jsgrid .jsgrid-table thead th {
    border-top: 0;
    border-bottom-width: 1px;
    font-weight: bold;
    font-size: .9rem;
    padding: 0.4375rem;
}

.card .card-body {
    padding: 1rem 1rem;
}

.card .card-title {
    color: #000000;
    font-weight: normal;
    margin-bottom: 1.25rem;
    text-transform: capitalize;
    font-size: 1rem;
}
</style>

<style>
.bt {
    border-top: 1px solid #1e1f33;
}

.br {
    border-right: 1px solid #282844;
}

div.card-body {
    /*	margin:4px, 4px;
			padding:4px;
			background-color: green;
			width: 500px;  
			height: 210px; 
			overflow-x: hidden;
			overflow-y: scroll; 
			text-align:justify; */
}
</style>
<style>
.menu-icon {
    width: 33px;
    margin-right: 7%;
}
</style>

<style>
.new {
    display: grid;
    place-items: center;
    width: 10%;
}
.showdiv {
	display: block;
}
.hidediv {
	display: none;
}
</style>

<?php include('top-navbar.php'); 
      date_default_timezone_set('Asia/Kolkata');  
      $yesterdayDate = date('Y-m-d',strtotime("-1 days"));
        $con = OpenCon();   
        $dailycheckdownsite_yesterday = "select * from daily_downsite_table where today_date='".$yesterdayDate."'";
		$dailycheckdownsite_yesterday_sql = mysqli_query($con, $dailycheckdownsite_yesterday);
		$daily_yesterday_num_rows = mysqli_num_rows($dailycheckdownsite_yesterday_sql);
 ?>

<div class="container-fluid page-body-wrapper">
    <!-- partial:partials/_settings-panel.html -->
    <!-- partial -->
    <!-- partial:partials/_sidebar.html -->
    <?php include('navbar.php');?>
    <!-- partial -->
    <div class="main-panel">
        <div class="content-wrapper">
            <div class="col-12 grid-margin">
                <h6 class="card-title">List</h6>

            </div>

            <!-- Dashboard Charts -->
            <div class="row form-group">


                <div class="col-lg-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title"><?php //echo strtoupper($sitestatus); ?></h4>

                            <div class="card-block">
							
							    <div class="one_end" style="margin-bottom:20px;">
                                   <!-- <h5>Total Downsite After Download Excel : <span style="font-size:12px; color:red;"></span></h5> -->
                                    <?php if($daily_yesterday_num_rows>0){?>
									<div class="row">
										<div class="col-md-4">
											<div class="card" style="text-align: center;">
												<button class="btn btn-primary" type="button" name="delete_downsite" id="delete_downsite" onclick="deleteDailyDownsite()">Delete Yesterday Downsite</button>
											
												<div class="ml-3">
													<h5>Total Downsite After Download Excel</h5>
													<p class="mb-0" id="total_daily_downsite_site"><?php echo $daily_yesterday_num_rows;?></p>
												</div>
											</div>
										</div>
									</div>
                                    <?php }?>									
                                </div>

                                <div class="two_end" style="margin-bottom:20px;">
                                    <h5>Downsite Excel <span style="font-size:12px; color:red;">(Bulk Upload)</span></h5>
                                    <a class="btn btn-success" href="PNBDownCallsReport.xlsx" download>EXCEL UPLOAD FORMAT</a>
                                </div>

                                <?php  $_upload = 0;
                                if (isset($_POST['submit'])) {
									$incident_date = $_POST['incident_date'];
									$incident_date = date("Y-m-d", strtotime($incident_date));
									//echo $incident_date;die;
									
									$yesterday_tot_already_insert = 0;
									$con = OpenCon();  
									$downsite_tot = 0;
                                    $userid = $_SESSION['userid'];
                                    date_default_timezone_set('Asia/Kolkata');
                                    $date = date('Y-m-d h:i:s a', time());
                                    $only_date = date('Y-m-d');
								//	$yesterday = date('Y-m-d',strtotime("-1 days"));
								    $yesterday = $incident_date;
									
									$checkdownsite_yesterday = "select * from daily_downsite_table where today_date='".$yesterday."'";
									$checkdownsite_yesterday_sql = mysqli_query($con, $checkdownsite_yesterday);
									$yesterday_num_rows = mysqli_num_rows($checkdownsite_yesterday_sql);
									
                                    $target_dir = 'PHPExcel/';
                                    $file_name = $_FILES["images"]["name"];
                                    $file_tmp = $_FILES["images"]["tmp_name"];
                                    $file =  $target_dir . '/' . $file_name;

                                    $status = 'open';
                                    $created_by = $_SESSION['userid'];
                                    $created_at = date('Y-m-d H:i:s');

                                    move_uploaded_file($file_tmp = $_FILES["images"]["tmp_name"], $target_dir . '/' . $file_name);
                                    include('PHPExcel/PHPExcel-1.8/Classes/PHPExcel/IOFactory.php');
                                    $inputFileName = $file;

                                    try {
                                        $inputFileType = PHPExcel_IOFactory::identify($inputFileName);
                                        $objReader = PHPExcel_IOFactory::createReader($inputFileType);
                                        $objPHPExcel = $objReader->load($inputFileName);
                                    } catch (Exception $e) {
                                        die('Error loading file "' . pathinfo($inputFileName, PATHINFO_BASENAME) . '": ' .
                                            $e->getMessage());
                                    }

                                    $sheet = $objPHPExcel->getSheet(2);
                                    $highestRow = $sheet->getHighestRow();
                                    $highestColumn = $sheet->getHighestColumn();

                                    for ($row = 1; $row <= $highestRow; $row++) {
                                        $rowData[] = $sheet->rangeToArray(
                                            'A' . $row . ':' . $highestColumn . $row,
                                            null,
                                            true,
                                            false
                                        );
                                    }

                                    $row = $row - 2;
                                    $error = '0';
                                    $contents = '';
                                    
								//	echo '<pre>';print_r($rowData);echo '</pre>';
									
                                    for ($i = 1; $i <= $row; $i++) {

                                        $atmid = $rowData[$i][0][1];
                                     //   echo $atmid;
                                        if($atmid){
											$last_comm = $rowData[$i][0][5];
											
											if($last_comm!=''){
											    $last_communication = date('Y-m-d', PHPExcel_Shared_Date::ExcelToPHP($last_comm)); 
											}else{
												$last_communication = $only_date;
											}
									//	 echo $last_communication;                                      
                                        // echo "select * from mis_newsite where atmid = '" . $atmid . "'" ; 
                                            $sql = mysqli_query($con, "select * from sites where ATMID = '" . $atmid . "'");
                                            $sql_result = mysqli_fetch_assoc($sql);
                                            $num_rows = mysqli_num_rows($sql);
                                            // $_atmid = $sql_result['atmid'];mis_newsite
                                            
                                         //   echo $num_rows; die;
                                           if($num_rows>0) {
                                            if(isset($atmid) && $atmid!='' ){
                                            // if(isset($atmid) && $atmid!='' && isset($docket_number) && $docket_number!='' ){
											//	$customer = strtoupper($sql_result['customer']);
												
											//	$bank = $sql_result['bank'];
												$SN = $sql_result['SN'];
												
												$checkdownsite_exist = "select * from daily_downsite_table where today_date='".$yesterday."' AND SN='".$SN."'";
												$checkdownsite_exist_sql = mysqli_query($con, $checkdownsite_exist);
												if(mysqli_num_rows($checkdownsite_exist_sql)>0){
													$yesterday_tot_already_insert = $yesterday_tot_already_insert + 1; 
												}else{
												
													$statement = "insert into daily_downsite_table (ATMID,last_communication,SN,today_date) values('" . $atmid . "','" . $last_communication . "','" . $SN . "','" . $yesterday . "')";
										// echo $statement;die;
										            mysqli_query($con, $statement);
										           $lastInsertedID = mysqli_insert_id($con);
											
													if ($lastInsertedID > 0) {

														$downsite_tot = $downsite_tot + 1;

													}else{
														echo "Error: " . $con->error;

													}
												}
											} else {
												echo "ATMID ".$atmid. " Not Found</br>";
											}
                                           }
                                            
                                        }
    
                                    }
									
									
									if($yesterday_tot_already_insert==$yesterday_num_rows){
										if($yesterday_num_rows>0){
										    echo "Total Number of Downsite Already Inserted : ".$yesterday_tot_already_insert;
										}else{
											echo "Total Number of Downsite : ".$downsite_tot;
										}
									}else{
									    echo "Total Number of Downsite : ".$downsite_tot;
									}
									
									if($downsite_tot>0){
									  $_upload = 1;
									}
                                }
                                ?>
                                <form action="atm_down_bulk_upload_datewise.php" method="post" enctype="multipart/form-data">
                                    <div class="form-group row">
                                       
											  <div class="col-md-4"> 
												   <div class="form-group">
														
															<div class="input-group">
																<input type="text" class="form-control" placeholder="mm/dd/yyyy" id="incident_date" name="incident_date" value="" required>
																<div class="input-group-append">
																	<span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
																</div>
															</div>
														
													</div>
											  </div>
                                        <div class="col-sm-4">
                                            <input type="file" name="images" class="form-control" required>
                                        </div>
                                        <div class="col-sm-4">
                                            <input type="submit" name="submit" value="upload" class="btn btn-danger">
                                        </div>

                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
			
			<?php if($_upload==1){ ?>
			
			<div class="row" style="padding-top:1.5em;">
                <div class="col-12 grid-margin">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="card" style="text-align: center;">
									    <input type="hidden" value="<?php if(isset($incident_date)) { echo $incident_date; } ?>" id="specific_date">
                                        <button class="btn btn-primary" type="button" name="insert_newnet" id="insert_newnet" onclick="insertNewNetworkReport()">Total Insert</button>
									
                                        <div class="ml-3">
                                            <h5>Total Insert For Availability</h5>
                                            <p class="mb-0" id="total_newnet_site">0</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 hidediv" id="first_step_update">
                                    <div class="card" style="text-align: center;">
                                        <button class="btn btn-warning" type="button" name="newnet_first" id="newnet_first" onclick="updateNewNetworkReportFirst()">First Step</button>
                                        <div class="ml-3">
                                            <h5>Total Updated</h5>
                                            <p class="mb-0" id="total_newnet_first">0</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 hidediv" id="second_step_update">
                                    <div class="card" style="text-align: center;">
                                        <button class="btn btn-danger" type="button" name="newnet_second" id="newnet_second" onclick="updateNewNetworkReportSecond()">Second Step</button>
                                        <div class="ml-3">
                                            <h5>Total Updated</h5>
                                            <p class="mb-0" id="total_newnet_second">0</p>
                                        </div>
                                    </div>
                                </div>
								
								<div class="col-md-4 hidediv" id="third_step_update">
                                    <div class="card" style="text-align: center;">
                                        <button class="btn btn-danger" type="button" name="newnet_third" id="newnet_third" onclick="updateNetworkReport()">Network Report</button>
                                        <div class="ml-3">
                                            <h5>Total Updated</h5>
                                            <p class="mb-0" id="total_newnet_third">0</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
							
                        </div>
                    </div>
                </div>
            </div> 
			
			<?php } ?>

        </div>
        <!-- content-wrapper ends -->
        <!-- partial:partials/_footer.html -->
        <?php include('footer.php');?>
        <!-- partial -->
    </div>
    <!-- main-panel ends -->
</div>
<!-- page-body-wrapper ends -->
</div>
<!-- container-scroller -->
<!-- plugins:js -->
<script src="vendors/js/vendor.bundle.base.js">
</script>
<script src="vendors/js/vendor.bundle.addons.js">
</script>
<!-- endinject -->
<!-- Plugin js for this page-->
<!-- End plugin js for this page-->
<!-- inject:js -->
<script src="js/off-canvas.js">
</script>
<script src="js/hoverable-collapse.js">
</script>
<script src="js/misc.js">
</script>
<script src="js/settings.js">
</script>
<script src="js/todolist.js"></script>
<script src="js/chart.js"></script>
<!-- endinject -->
<!-- Custom js for this page-->
<script src="js/dashboard.js">
</script>
<!-- End custom js for this page-->
<!-- video.js -->
<script src="js/dvrhealthdashboard.js"></script>
<script src="js/data-table.js"></script>

<!-- video.js -->
<script src="js/select2.js"></script>
<script src="plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>


<!-- Modal starts -->
                  
                  <div class="modal fade" id="largeModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="exampleModalLabel">Ticket History</h5>
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                          </button>
                        </div>
                        <div class="modal-body" id="result_status">
                           <h6>Ticket Details</h6>
							  <div class="card">
								<div class="card-block" id="result_status" style=" overflow: auto;">
								  
								</div>
							</div>
                        </div>
                        
                      </div>
                    </div>
                  </div>
                  <!-- Modal Ends -->
				  
				   <!-- Modal starts -->
                  
                  <div class="modal fade" id="smallModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel-2" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="exampleModalLabel-2">Update Remarks</h5>
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                          </button>
                        </div>
						<form>
                        <div class="modal-body" >
                            
										<div class="row">
											<input type="hidden" id="Id" name="id">
											<input type="hidden" id="alert_type" name="alert_type">
											<div class="col-sm-12">
											    <select class="form-control" name="ticket_status">
												   <option value="0">Work In Progress</option>
												   <option value="1">Close</option>
												</select>
											</div>
											<div class="col-sm-12">
												<br>
												<label>Remarks</label>
												<input type="text" name="remarks" class="form-control" id="remarks">
											</div>
											
										</div>
									
								
                        </div>
                        <div class="modal-footer">
                          <button type="submit" class="btn btn-success">Submit</button>
                          <button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
                        </div>
						</form>
                      </div>
                    </div>
                  </div>
                  <!-- Modal Ends -->
				  
				  <script>
				       jQuery(document).ready(function () {
		   // Date Picker
		   jQuery('#incident_date').datepicker({
				autoclose: true,
				todayHighlight: true
			});
		 
		});
				  </script>
				  
				  <script>
				  
				    function insertNewNetworkReport() {
						
                        var report_date = $('#specific_date').val();
						const params = new URLSearchParams({
							dt: report_date
						});
                        						 
						  $("#load").show();
							fetch('dailyavailability/newnetwork_report_new_insert_data_firststep_specific_date.php?' + params.toString(), {
								method: 'GET',
								headers: {
									'Content-Type': 'application/x-www-form-urlencoded',
								},
								
							})
							.then(response => response.text())
							.then(data => {
								$("#load").hide();
							
								document.getElementById("total_newnet_site").innerHTML = data;
								var element = document.querySelector("#first_step_update");
								element.classList.replace("hidediv", "showdiv");
								
							})
							.catch(error => {
								$("#load").hide();
								console.error('Error sending request:', error);
							});
							
				    }

				function updateNewNetworkReportFirst() { 
				    
					var report_date = $('#specific_date').val();
					const params = new URLSearchParams({
							dt: report_date
						});
						  
						   $("#load").show();
							fetch('dailyavailability/newnetwork_report_new_update_downtime_data_secondstep_specific_date.php?' + params.toString(), {
								method: 'GET',
								headers: {
									'Content-Type': 'application/x-www-form-urlencoded',
								},
								
							})
							.then(response => response.text())
							.then(data => {
								$("#load").hide();
								console.log('Response from server:', data);
								document.getElementById("total_newnet_first").innerHTML = data;
								var element = document.querySelector("#second_step_update");
								element.classList.replace("hidediv", "showdiv");
								
							})
							.catch(error => {
								$("#load").hide();
								console.error('Error sending request:', error);
							});
							
				}

				function updateNewNetworkReportSecond() {
                       
					var report_date = $('#specific_date').val();
					const params = new URLSearchParams({
							dt: report_date
						});
                        					
							$("#load").show();
							fetch('dailyavailability/newnet_report_new_update_uptime_data_laststep_specific_date.php?' + params.toString(), {
								method: 'GET',
								headers: {
									'Content-Type': 'application/x-www-form-urlencoded',
								},
								
							})
							.then(response => response.text())
							.then(data => {
								$("#load").hide();
								console.log('Response from server:', data);
								document.getElementById("total_newnet_second").innerHTML = data;
								var element = document.querySelector("#third_step_update");
								element.classList.replace("hidediv", "showdiv");
							
							})
							.catch(error => {
								$("#load").hide();
								console.error('Error sending request:', error);
							});
							
				}
				
				
				function updateNetworkReport() {
                       
					var report_date = $('#specific_date').val();
					const params = new URLSearchParams({
							dt: report_date
						});
                        					
							$("#load").show();
							fetch('network_report_cronjob/updatenetworkreportlist_tbl_test.php', {
								method: 'GET',
								headers: {
									'Content-Type': 'application/x-www-form-urlencoded',
								},
								
							})
							.then(response => response.text())
							.then(data => {
								$("#load").hide();
								console.log('Response from server:', data);
								document.getElementById("total_newnet_third").innerHTML = data;
							
							})
							.catch(error => {
								$("#load").hide();
								console.error('Error sending request:', error);
							});
							
				}
				
				function deleteDailyDownsite() {
						
                        var report_date = $('#specific_date').val();
						const params = new URLSearchParams({
							dt: report_date
						});
                        						 
						  $("#load").show();
							fetch('network_report_cronjob/deldailydownsite.php', {
								method: 'GET',
								headers: {
									'Content-Type': 'application/x-www-form-urlencoded',
								},
								
							})
							.then(response => response.text())
							.then(data => {
								$("#load").hide();
							    window.location.reload();
								document.getElementById("total_daily_downsite_site").innerHTML = data;
								
								
							})
							.catch(error => {
								$("#load").hide();
								console.error('Error sending request:', error);
							});
							
				    }
				  </script>
				  
			
</body>

</html>