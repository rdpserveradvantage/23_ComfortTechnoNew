<!DOCTYPE html>
<html lang="en">
<?php 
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

<link href="plugins/bootstrap-timepicker/bootstrap-timepicker.min.css" rel="stylesheet">
<link href="plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css" rel="stylesheet">
<link href="plugins/bootstrap-datepicker/css/bootstrap-datepicker.min.css" rel="stylesheet">
<link href="plugins/clockpicker/css/bootstrap-clockpicker.min.css" rel="stylesheet">
<link href="plugins/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">
<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.css"> 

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
									$_selected_date = $_POST['S_date'];
									$_selected_date_format = explode("/",$_selected_date);
									$_downdate = $_selected_date_format[2].'-'.$_selected_date_format[0].'-'.$_selected_date_format[1];
									//echo $_downdate;die;
									$con = OpenCon();
									$yesterday_tot_already_insert = 0;
									
									$downsite_tot = 0;
                                    $userid = $_SESSION['userid'];
                                    date_default_timezone_set('Asia/Kolkata');
                                    $date = date('Y-m-d h:i:s a', time());
                                    $only_date = $_downdate;
									//$yesterday = date('Y-m-d',strtotime("-1 days"));
									$yesterday = $_downdate;
									//echo $yesterday;die;
									
									$checkdownsite_yesterday = "select * from daily_downsite_table_test where today_date='".$yesterday."'";
									$checkdownsite_yesterday_sql = mysqli_query($con, $checkdownsite_yesterday);
									$yesterday_num_rows = mysqli_num_rows($checkdownsite_yesterday_sql);
									//echo $yesterday_num_rows;die;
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
                                       // echo $atmid;die;
                                        if($atmid){
											$last_comm = $rowData[$i][0][5];
											
											if($last_comm!=''){
											    $last_communication = date('Y-m-d', PHPExcel_Shared_Date::ExcelToPHP($last_comm)); 
											}else{
												$last_communication = $only_date;
											}
											// echo $last_communication;die;                                      
                                        // echo "select * from mis_newsite where atmid = '" . $atmid . "'" ; 
                                            $sql = mysqli_query($con, "select * from sites where ATMID = '" . $atmid . "'");
                                            $sql_result = mysqli_fetch_assoc($sql);
                                            $num_rows = mysqli_num_rows($sql);
                                            // $_atmid = $sql_result['atmid'];mis_newsite
                                            
                                            // echo $num_rows; 
                                           if($num_rows>0) {
                                            if(isset($atmid) && $atmid!='' ){
                                            // if(isset($atmid) && $atmid!='' && isset($docket_number) && $docket_number!='' ){
											//	$customer = strtoupper($sql_result['customer']);
												
											//	$bank = $sql_result['bank'];
												$SN = $sql_result['SN'];
												
												$checkdownsite_exist = "select * from daily_downsite_table_test where today_date='".$yesterday."' AND SN='".$SN."'";
												$checkdownsite_exist_sql = mysqli_query($con, $checkdownsite_exist);
												if(mysqli_num_rows($checkdownsite_exist_sql)>0){
													$yesterday_tot_already_insert = $yesterday_tot_already_insert + 1; 
												}else{
												
													$statement = "insert into daily_downsite_table_test (ATMID,last_communication,SN,today_date) values('" . $atmid . "','" . $last_communication . "','" . $SN . "','" . $yesterday . "')";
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
									
                                }
                                ?>
                                <form action="atm_downsite_excel_upload_selected_date.php" method="post" enctype="multipart/form-data">
										<div class="form-group row" style="margin-top : 1.5rem">
											<div class="col-md-4"> 
											   <div class="form-group row">
													<!-- <label class="col-sm-6 col-form-label">Date</label> -->
													<div class="col-sm-9">
														<div class="input-group">
															<input type="text" class="form-control" placeholder="mm/dd/yyyy" id="S_date" name="S_date" value="" required>
															<div class="input-group-append">
																<span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
															</div>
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



        <!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
        <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>-->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<link rel="stylesheet" type="text/css" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/base/jquery-ui.css" />

        <!-- jQuery  -->
     <!--   <script src="../../assets/js/jquery.min.js"></script>
        <script src="../../assets/js/bootstrap.bundle.min.js"></script>
        <script src="../../assets/js/waves.js"></script>
        <script src="../../assets/js/jquery.slimscroll.js"></script>-->

        <!-- plugin js -->
        <!--<script src="../../plugins/moment/moment.js"></script>-->
        <script src="plugins/bootstrap-timepicker/bootstrap-timepicker.js"></script>
       <script src="plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js"></script>
       <script src="plugins/clockpicker/js/bootstrap-clockpicker.min.js"></script>
        <!--   <script src="../../plugins/bootstrap-daterangepicker/daterangepicker.js"></script>-->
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
			   jQuery('#S_date').datepicker({
					autoclose: true,
					todayHighlight: true
				});
            });

    </script>	
			
</body>

</html>