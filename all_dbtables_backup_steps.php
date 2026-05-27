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

			
			<?php //if($_upload==1){ ?>
			
			<div class="row" style="padding-top:1.5em;">
                <div class="col-12 grid-margin">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="card" style="text-align: center;">
									    
                                        <button class="btn btn-primary" type="button" name="insert_newnet" id="insert_newnet" onclick="dbTablesCommon()">Common Tables Backup</button>
									
                                        <div class="ml-3">
                                            <h5>Common Table Backup Status</h5>
                                            <p class="mb-0" id="total_newnet_site">Not Done</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 hidediv" id="first_step_update">
                                    <div class="card" style="text-align: center;">
                                        <button class="btn btn-warning" type="button" name="newnet_first" id="newnet_first" onclick="dbTableExceptionAlerts()">Exception Alerts</button>
                                        <div class="ml-3">
                                            <h5>Exception Alerts Backup Status</h5>
                                            <p class="mb-0" id="total_newnet_first">Not Done</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 hidediv" id="second_step_update">
                                    <div class="card" style="text-align: center;">
                                        <button class="btn btn-danger" type="button" name="newnet_second" id="newnet_second" onclick="dbTableStructure()">Few Table Structure</button>
                                        <div class="ml-3">
                                            <h5>Few Table Structure Backup Status</h5>
                                            <p class="mb-0" id="total_newnet_second">Not Done</p>
                                        </div>
                                    </div>
                                </div>
								
								<div class="col-md-4 hidediv" id="third_step_update">
                                    <div class="card" style="text-align: center;">
                                        <button class="btn btn-danger" type="button" name="newnet_third" id="newnet_third" onclick="dbTableAlerts()">Alerts Backup</button>
                                        <div class="ml-3">
                                            <h5>Alerts Backup Status</h5>
                                            <p class="mb-0" id="total_newnet_third">Not Done</p>
                                        </div>
                                    </div>
                                </div>
								
								<div class="col-md-4 hidediv" id="fourth_step_update">
                                    <div class="card" style="text-align: center;">
                                        <button class="btn btn-danger" type="button" name="newnet_fourth" id="newnet_fourth" onclick="dbTableAIAlerts()">AI Alerts Backup</button>
                                        <div class="ml-3">
                                            <h5>AI Alerts Backup Status</h5>
                                            <p class="mb-0" id="total_newnet_fourth">Not Done</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
							
                        </div>
                    </div>
                </div>
            </div> 
			
			<?php //} ?>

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
				  
				    function dbTablesCommon() {
						/*
                        var report_date = $('#specific_date').val();
						const params = new URLSearchParams({
							dt: report_date
						});
                        */
						
						  $("#load").show();
							fetch('https://comfort.ifiber.in:8080/mainDbBackup/dbcommontablesbckup.php', {
								method: 'GET',
								headers: {
									'Content-Type': 'application/x-www-form-urlencoded',
								},
								
							})
							.then(response => response.text())
							.then(data => {
								$("#load").hide();
							
								document.getElementById("total_newnet_site").innerHTML = 'Done';
								var element = document.querySelector("#first_step_update");
								element.classList.replace("hidediv", "showdiv");
								
							})
							.catch(error => {
								$("#load").hide();
								console.error('Error sending request:', error);
							});
							
				    }

				function dbTableExceptionAlerts() { 
				    
					
						  
						   $("#load").show();
							fetch('https://comfort.ifiber.in:8080/mainDbBackup/dbbckupexception_alerts.php', {
								method: 'GET',
								headers: {
									'Content-Type': 'application/x-www-form-urlencoded',
								},
								
							})
							.then(response => response.text())
							.then(data => {
								$("#load").hide();
								console.log('Response from server:', data);
								document.getElementById("total_newnet_first").innerHTML = 'Done';
								var element = document.querySelector("#second_step_update");
								element.classList.replace("hidediv", "showdiv");
								
							})
							.catch(error => {
								$("#load").hide();
								console.error('Error sending request:', error);
							});
							
				}

				function dbTableStructure() {
                       
								
							$("#load").show();
							fetch('https://comfort.ifiber.in:8080/mainDbBackup/dbbckupdbstructure.php', {
								method: 'GET',
								headers: {
									'Content-Type': 'application/x-www-form-urlencoded',
								},
								
							})
							.then(response => response.text())
							.then(data => {
								$("#load").hide();
								console.log('Response from server:', data);
								document.getElementById("total_newnet_second").innerHTML = 'Done';
								var element = document.querySelector("#third_step_update");
								element.classList.replace("hidediv", "showdiv");
							
							})
							.catch(error => {
								$("#load").hide();
								console.error('Error sending request:', error);
							});
							
				}
				
				
				function dbTableAlerts() {
                       
					
                        					
							$("#load").show();
							fetch('https://comfort.ifiber.in:8080/mainDbBackup/dbbckupalerts.php', {
								method: 'GET',
								headers: {
									'Content-Type': 'application/x-www-form-urlencoded',
								},
								
							})
							.then(response => response.text())
							.then(data => {
								$("#load").hide();
								console.log('Response from server:', data);
								document.getElementById("total_newnet_third").innerHTML = 'Done';
							    var element = document.querySelector("#fourth_step_update");
								element.classList.replace("hidediv", "showdiv");
							})
							.catch(error => {
								$("#load").hide();
								console.error('Error sending request:', error);
							});
							
				}
				
				function dbTableAIAlerts() {
                       
					
                        					
							$("#load").show();
							fetch('https://comfort.ifiber.in:8080/mainDbBackup/dbbckupaialerts.php', {
								method: 'GET',
								headers: {
									'Content-Type': 'application/x-www-form-urlencoded',
								},
								
							})
							.then(response => response.text())
							.then(data => {
								$("#load").hide();
								console.log('Response from server:', data);
								document.getElementById("total_newnet_fourth").innerHTML = 'Done';
							    
							})
							.catch(error => {
								$("#load").hide();
								console.error('Error sending request:', error);
							});
							
				}
				  </script>
				  
			
</body>

</html>