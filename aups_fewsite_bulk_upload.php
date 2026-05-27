<!DOCTYPE html>
<html lang="en">
<?php 
     ini_set('memory_limit', '2048M');
    include('head.php');
  //  include('config.php');
//   var_dump($_GET); die;
    ?>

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

<?php include('top-navbar.php');  ?>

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

                                <div class="two_end">
                                    <h5>Downsite Excel <span style="font-size:12px; color:red;">(Bulk Upload)</span></h5>
                                    <a class="btn btn-success" href="PNBDownCallsReport.xlsx" download>EXCEL UPLOAD FORMAT</a>
                                </div>

                                <?php
                                if (isset($_POST['submit'])) {
									$con = OpenCon();
									$yesterday_tot_already_insert = 0;
									
									date_default_timezone_set('UTC');
									//echo date('H:i:s', time()).'----';
									//date_default_timezone_set('Asia/Kolkata');
									$downsite_tot = 0;
                                    $userid = $_SESSION['userid'];
                                  //  date_default_timezone_set('Asia/Kolkata');
                                    $date = date('Y-m-d h:i:s a', time());
                                    $only_date = date('Y-m-d');
									$yesterday = date('Y-m-d',strtotime("-1 days"));
								//    $yesterday = '2025-08-06';
									
								/*	$checkdownsite_yesterday = "select * from daily_downsite_table where today_date='".$yesterday."'";
									$checkdownsite_yesterday_sql = mysqli_query($con, $checkdownsite_yesterday);
									$yesterday_num_rows = mysqli_num_rows($checkdownsite_yesterday_sql); */
									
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

                                    $sheet = $objPHPExcel->getSheet(0);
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
                                    
									//echo '<pre>';print_r($rowData);echo '</pre>';die;
									$seq = 0;
                                    for ($i = 1; $i <= $row; $i++) {

                                        $atmid = $rowData[$i][0][0];
										
										$report_date = $rowData[$i][0][4];
										$reported_date = date('Y-m-d', PHPExcel_Shared_Date::ExcelToPHP($report_date)); 
										
										$ac_fails = $rowData[$i][0][5]; 
										if (is_numeric($ac_fails)) {
											$timestamp = PHPExcel_Shared_Date::ExcelToPHP($ac_fails);
											$ac_fails_time = date('H:i:s', $timestamp);
											//echo $ac_fails_time.'-----';
										} else {
											// Handle as string (text in Excel)
											$timestamp = strtotime($ac_fails);
											$ac_fails_time = date('H:i:s', $timestamp);
										}
										
										$ac_fail_create_time = $reported_date." ".$ac_fails_time;
										
										$ups_fails = $rowData[$i][0][6]; 
										if (is_numeric($ups_fails)) {
											$timestamp = PHPExcel_Shared_Date::ExcelToPHP($ups_fails);
											$ups_fails_time = date('H:i:s', $timestamp);
											//echo $ac_fails_time.'-----';
										} else {
											// Handle as string (text in Excel)
											$timestamp = strtotime($ups_fails);
											$ups_fails_time = date('H:i:s', $timestamp);
										}
									    $ups_fail_create_time = $reported_date." ".$ups_fails_time;
										
										//echo $atmid.'__';
                                      //  echo $ac_fails_time;die;
                                        if($atmid){
											
											$sql = mysqli_query($con, "select * from sites where ATMID = '" . $atmid . "'");
                                            $sql_result = mysqli_fetch_assoc($sql);
                                            $num_rows = mysqli_num_rows($sql);
                                            
                                           if($num_rows>0) {
                                            if(isset($atmid) && $atmid!='' ){
                                            
												$_panelMake = $sql_result['Panel_Make'];
												$_panelID = $sql_result['NewPanelID'];
																								
												if($_panelMake=='RASS' ||  $_panelMake=='rass_boi' || $_panelMake=='rass_pnb' || $_panelMake=='rass_sbi'){
													$aczone = '029';
													$acalarm = 'AT';
													$upszone = '030';
													$upsalarm = 'AT';
												}
												if($_panelMake=='comfort_diebold'){
													$aczone = '027';
													$acalarm = 'BA';
													$upszone = '026';
													$upsalarm = 'BA';
												}
												if($_panelMake=='comfort_hdfc'){
													$aczone = '027';
													$acalarm = 'ZA';
													$upszone = '026';
													$upsalarm = 'QA';
												}
												if($_panelMake=='comfort_sbitom2'){
													$aczone = '021';
													$acalarm = 'BA';
													$upszone = '022';
													$upsalarm = 'BA';
												}
												if($_panelMake=='comfort'){
													$aczone = '-';
													$acalarm = '-';
													$upszone = '038';
													$upsalarm = 'UF';
												}
												if($_panelMake=='SEC'){
													$aczone = '027';
													$acalarm = 'BA';
													$upszone = '028';
													$upsalarm = 'BA';
												}
												if($_panelMake=='securico_gx4816'){
													$aczone = '552';
													$acalarm = 'BA';
													$upszone = '554';
													$upsalarm = 'BA';
												}
												if($_panelMake=='sec_sbi'){
													$aczone = '552';
													$acalarm = 'BA';
													$upszone = '551';
													$upsalarm = 'BA';
												}
												if($_panelMake=='SMART -I' ||  $_panelMake=='SMART-IN' || $_panelMake=='smarti_boi' || $_panelMake=='smarti_hdfc' || $_panelMake=='smarti_pnb'){
													if($_panelMake=='SMART-IN'){
														$aczone = '-';
													    $acalarm = '-';
													}else{
														$aczone = '001';
														$acalarm = 'BA';
													}
													$upszone = '002';
													$upsalarm = 'BA';
												}
												
												$tbl_status = 'O';
												$seq = $seq + 1;
												$sequence = str_pad($seq, 4, '0', STR_PAD_LEFT);
												
												//	$statement = "insert into daily_downsite_table (ATMID,last_communication,SN,today_date) values('" . $atmid . "','" . $last_communication . "','" . $SN . "','" . $yesterday . "')";
										            $ac_sql_qry = "insert into alerts_acup_new_site (panelid,seqno,zone,alarm,createtime,receivedtime) values('" . $_panelID . "','" . $sequence . "','" . $aczone . "','" . $acalarm . "','" . $ac_fail_create_time . "','" . $ac_fail_create_time . "')";
	                                                $ac_sql = mysqli_query($con,$ac_sql_qry); 
										        //    mysqli_query($con, $statement);
												$seq = $seq + 1;
												$sequence = str_pad($seq, 4, '0', STR_PAD_LEFT);
										            $ups_sql_qry = "insert into alerts_acup_new_site (panelid,seqno,zone,alarm,createtime,receivedtime) values('" . $_panelID . "','" . $sequence . "','" . $upszone . "','" . $upsalarm . "','" . $ups_fail_create_time . "','" . $ups_fail_create_time . "')";
	                                                $ups_sql = mysqli_query($con,$ups_sql_qry); 
												
											} else {
												echo "ATMID ".$atmid. " Not Found</br>";
											}
                                           }
                                            
                                        }
    
                                    }
									
									echo 'Total rows inserted : '.$seq;
									
                                }
                                ?>
                                <form action="aups_fewsite_bulk_upload.php" method="post" enctype="multipart/form-data">
                                    <div class="form-group row">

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
				  
			
</body>

</html>