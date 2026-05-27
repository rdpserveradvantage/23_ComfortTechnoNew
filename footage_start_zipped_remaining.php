<!DOCTYPE html>
<html lang="en">
    <?php   $page_title = "Footage Start Zipped Report (".date('d-m-Y').")";
	        include('head.php');
	        $list=array();$list1=array();
			$month = date('m');
			$year = date('Y');

			for($d=1; $d<=31; $d++)
			{
				$time=mktime(12, 0, 0, $month, $d, $year);          
				if (date('m', $time)==$month){       
					$list[]=date('Y-m-d-D', $time);
					$list1[]=date('Y-m-d', $time);
				}
			}
 
	?>
	
	<style>
    .table thead th, .jsgrid .jsgrid-table thead th {
    border-top: 0;
    border-bottom-width: 1px;
    font-weight: bold;
    font-size: .9rem;
    padding: 0.4375rem;
}
		.bt{
				border-top: 1px solid #1e1f33;
		  }
		  .br
		  {
				border-right: 1px solid #282844;
		  }
		  #accordion div.card-body {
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
	<link href="plugins/bootstrap-timepicker/bootstrap-timepicker.min.css" rel="stylesheet">
	<link href="plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css" rel="stylesheet">
	<link href="plugins/bootstrap-datepicker/css/bootstrap-datepicker.min.css" rel="stylesheet">
	<link href="plugins/clockpicker/css/bootstrap-clockpicker.min.css" rel="stylesheet">
	<link href="plugins/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.css">    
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
					
					    <div class="col-12 grid-margin">
                           <h6 class="card-title">Footage Start Zipped Remaining</h6> 
                           
                                <div class="row">
								   
									<div class="col-md-3">
										<div class="form-group row">
											<label class="col-sm-6 col-form-label" >Select Footage Type</label>
												<div class="col-sm-9">
													<select name="footage_type" id="footage_type" class="form-control" >
														<option value="24Hrs">24Hrs</option>
														<option value="Rejected">Rejected</option>
													</select>
												</div>
										</div>
									</div>
									<div class="col-md-4"> 
										   <div class="form-group row">
												<label class="col-sm-6 col-form-label">Date</label>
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
									
										
								</div>
								<div class="row">
									<div class="col-sm-3">
									   <button class="btn btn-primary" id="Button" onclick="getTicketDetails()">Show</button>
									</div>
									
								</div>

						   
						</div> 
                        <!-- Dashboard Wighets -->
						
                        <!-- Dashboard Charts -->
						  							
                       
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
								<img id="img_src" src="" width="100%"/>
							</div>
						</div>
                    </div>
                  </div>
                  <!-- Modal Ends -->
				  
		
		
		
         <script src="vendors/js/vendor.bundle.base.js"></script>
     <script src="vendors/js/vendor.bundle.addons.js"></script>
     <script src="js/off-canvas.js"></script>
     <script src="js/hoverable-collapse.js"></script>
     <script src="js/misc.js"></script>
     <script src="js/settings.js"></script>
     <script src="js/todolist.js"></script>
	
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

      
        <script>
		  $(document).on("click", ".large-modal", function () {
			 var src = $(this).data('id');
			 $(".modal-body #img_src").prop('src',src );
			 
		});
		
		
		    function getTicketDetails(){ debugger;
					var S_date = $("#S_date").val();
					var footage_type = $("#footage_type").val();
					//alert(footage_type);
					if(S_date!='' && footage_type!=''){
						$("#load").show();
						$.ajax({
									url: "startremainingzip_ajax.php", 
									type: "POST",
									data: {S_date:S_date,footage_type:footage_type},
									success: (function (result) { debugger;
										$("#load").hide(); 
										if(result=='1'){
											alert("Zipped but still remaining");
										}else{
											alert('No Files left for start zipped');
										}
									})
						});
					}  
			}
			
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
