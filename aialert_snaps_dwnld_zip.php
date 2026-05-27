<!DOCTYPE html>
<html lang="en">
    <?php 
    include('head.php');
   // include('config.php');
    ?>
	
	<style>
		.bt{
				border-top: 1px solid #1e1f33;
		  }
		  .br
		  {
				border-right: 1px solid #282844;
		  }
		   div.card-body {
		/*	margin:4px, 4px;
			padding:4px;
			background-color: green;
			width: 500px;  
			height: 210px; 
			overflow-x: hidden;
			overflow-y: scroll; */
			text-align:justify;
		}
	</style>
	<style>
		.menu-icon
		{
			width: 33px;
			margin-right: 7%;
		}
		th, td {
			white-space: nowrap;
		}
	</style>
    <?php include('top-navbar.php');?>
            <!-- partial -->
            <div class="container-fluid page-body-wrapper">
                <!-- partial:partials/_settings-panel.html -->
                <!-- partial -->
                <!-- partial:partials/_sidebar.html -->
                <?php include('navbar.php');?>
                <!-- partial -->
                <div class="main-panel">
                    <div class="content-wrapper">
                    <h2 class="card-title" >AI Alerts Snaps</h2>
                    <div class="card">
						<div class="col-12 grid-margin">
								
								<div class="row">
								   <!-- <input type="hidden" id="Client" name="client" value="Hitachi">
									<input type="hidden" id="Bank" name="Bank" value="PNB"> -->
									<div class="col-md-3">
										<div class="form-group row">
											<label class="col-sm-6 col-form-label">Select Client<br></label>
											<div class="col-sm-8">
											<select name="Client" id="Client" class="form-control" onchange="onchangebank()">
												<option value="">Select</option> 
												<?php if($_SESSION['client']=='All'){?>
															
												<?php echo getClients(); }
												   else{ 
												   $clients = explode(",",$_SESSION['client']);
												   for($i=0;$i<count($clients);$i++){ echo $clients[$i];?>
												   <option value="<?php echo $clients[$i];?>"><?php echo $clients[$i];?></option> 
												   <?php }  }?>
											</select>
											</div>
										</div>
									</div>
									<div class="col-md-3">
									  <div class="form-group row">
										<!-- <label for="Bank">Select Bank</label>  -->
										<label class="col-sm-6 col-form-label">Select Bank<br></label>
										<div class="col-sm-8">
											<select name="Bank" id="Bank" class="form-control" onchange="onchangecircle()">
												<option value="">Select</option>   
											</select>
										</div>
									  </div>
									</div>
									<div class="col-md-3">
										<div class="form-group row">
											<label class="col-sm-6 col-form-label">Select Circle<br></label>
												<div class="col-sm-8">
													<select name="Circle" id="Circle" class="form-control" onchange="onchangeatmid()">
														<option value="">Select</option>   
													</select>
												</div>
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group row">
											<label class="col-sm-6 col-form-label">Select Atm<br></label>
												<div class="col-sm-8">
													<select name="atmid" id="AtmID" class="form-control js-example-basic-single w-100">
														<option value="">All Site</option>
																					
													</select>
												</div>
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group row">
											<label class="col-sm-6 col-form-label" >Select Portal</label>
												<div class="col-sm-9">
													<select name="portal" id="portal" class="form-control" >
														<option value="all">All</option>
														<option value="active">Ticket Active</option>
														<option value="closed">Ticket Closed</option>
													</select>
												</div>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group row">
											<label class="col-sm-6 col-form-label" >Select From & To</label>
												<div class="col-sm-9">
													<div id="reportrange" class="form-control"   data-cancel-class="btn-light"  style="float:right;">
														<i class="fa fa-calendar"></i>&nbsp;
														<span id="selectedValue"></span> 
													</div>

													<input type="hidden" id="start" name="start" value="<?php echo date('Y-m-d');?>">
													<input type="hidden" id="end" name="end" value="<?php echo date('Y-m-d');?>">
												</div>
										</div>
									</div>	
									
										
								</div>
								<div class="row">
									<div class="col-sm-3">
									   <button class="btn btn-primary" id="Button" onclick="getTicketDetails()">Show</button>
									</div>
									<div class="col-md-4"> 
									  <a class="btn btn-danger" id="dwnld" style="display:none;" href="aialertsnapsdwnld.zip" download>Download zip</a>
									</div>
								</div>
							
								</div>
					</div><br>
                    </div>
					
					
					
                    <?php include('footer.php');?>
                </div>
            </div>
        </div>
		
<!-- Modal starts -->
                  
                  <div class="modal fade" id="largeModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                      <div class="modal-content">
							<!-- Modal heading -->
							<div class="modal-header">
								<h5 class="modal-title" 
									id="exampleModalLabel">
								  Image
							  </h5>
								<button type="button" 
										class="close"
										data-dismiss="modal" 
										aria-label="Close">
									<span aria-hidden="true">
									  ×
								  </span>
								</button>
							</div>
		  
							<!-- Modal body with image -->
							<div class="modal-body">
								<div id="aiimage"></div>
							</div>
						</div>
                    </div>
                  </div>
                  <!-- Modal Ends -->
				  
		
        <script src="vendors/js/vendor.bundle.base.js">
        </script>
        <script src="vendors/js/vendor.bundle.addons.js">
        </script>
		
		<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
	<!-- <script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script> -->
	<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
		
<script>
		$(function() {

		   // var start = moment().subtract(30, 'days');
			var start = moment(); 
			var end = moment();

            function cb(start, end) {
                $('#reportrange span').html(start.format('MMM DD,YYYY') + ' - ' + end.format('MMM DD,YYYY'));
                $("#start").val(start.format('YYYY-MM-DD'));
                $("#end").val(end.format('YYYY-MM-DD'));
               // get_ai_ticket();
            }

            $('#reportrange').daterangepicker({
                startDate: start,
                endDate: end,
                "showDropdowns": true,
                "autoApply": true,
                 maxDate: new Date(),
                ranges: {
                   'Today': [moment(), moment()],
                //   'Yesterday': [moment().subtract(1, 'days'), moment()],
                   'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                   'Last 7 Days': [moment().subtract(7, 'days'), moment()],
                   'Last 30 Days': [moment().subtract(30, 'days'), moment()],
                 //  'This Month': [moment().startOf('month'), moment().endOf('month')],
                 //  'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                }



            }, cb);

            cb(start, end);
			
			$('#reportrange').change(function(){ debugger;
				
			});


        });
</script>
        
        <script src="js/off-canvas.js"></script>
        <script src="js/hoverable-collapse.js"></script>
        <script src="js/misc.js"></script>
        <script src="js/settings.js"></script>
        <script src="js/todolist.js"></script>
        <script src="js/dashboard.js"></script>
		<script src="js/client_bank_circle_atmid.js"></script>
        <script src="js/aialert_snaps_dwnld_zip.js"></script>
        <script src="js/data-table.js"></script>
		<script src="js/select2.js"></script>

        <script>
		 $(document).on("click", ".large-modal", function () { debugger;
			$("#aiimage").html('');
				 var getImageDate = $(this).data('id');
				// alert(getImageDate);
				// $(".modal-body #getImageDate2").val( getImageDate );

			 $.ajax({

							type: "POST",
							url: 'getaiticketimage_in_modal.php',
							data: 'date='+getImageDate,
							success:function(msg) {

									$("#aiimage").html(msg);


							}
						});


			});
			
			
			function getTicketDetails()
			{
				   var Client= $("#Client").val();
				   var Bank= $("#Bank").val();   
				   var Circle= $("#Circle").val();   
				   var AtmCode= $("#AtmID").val(); 
				   var start= $("#start").val(); 
				   var end= $("#end").val(); 
				   var portal = $("#portal").val();
				  
				  if(Client==''){
					  swal("Client must required");
					  return false;
				  }
				  if(Bank==''){
					  swal("Bank must required");
					  return false;
				  }
				  $("#load").show();
					$.ajax({
										url: "aialert_snaps_dwnld.php", 
										type: "GET",
										data: {client:Client,bank:Bank,atmid:AtmCode,circle:Circle,start:start,end:end,portal:portal},
										success: (function (result) { debugger;
											console.log(result);
											
										   $("#load").hide();
										   
										    if(result==200){
												$('#dwnld').css('display','block');
												//$('#dwnld_excel').css('display','block');
											}else{
												
											}
										})
									});
			}


			
		</script>

    </body>
</html>
