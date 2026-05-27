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

<?php include('top-navbar.php');
      
	      
		  if(isset($_GET['atmid'])){
	         $AtmID = $_GET['atmid'];
		  }
		  
            // echo $_status; die; 
    ?>


<input type="hidden" id="AtmID" value="<?php echo $AtmID;?>">

<div class="container-fluid page-body-wrapper">
    <!-- partial:partials/_settings-panel.html -->
    <!-- partial -->
    <!-- partial:partials/_sidebar.html -->
    <?php include('navbar.php');?>
    <!-- partial -->
    <div class="main-panel">
        <div class="content-wrapper">
            <div class="col-12 grid-margin">
                <h6 class="card-title">AI Alerts Status - <?php echo $AtmID;?></h6>

            </div>

            <!-- Dashboard Charts -->
            <div class="row form-group">


                <div class="col-lg-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Site <?php echo $AtmID; ?></h4>

                            <div class="row form-group">

                               <!-- <div class="table-responsive" id="siteonline_percent_table"
                                    style="min-height:300px;overflow-y:scroll;">

                                </div> -->
								
								<div class="col-12" id="ticketview_tbody">
									  <div class="table-responsive">
										<table id="example" class="table">
										  <thead>
											<tr>
												<th>S.N</th>
												<th>ATM-ID</th>
												<!--<th>IP</th> -->
												<th>State</th>
												<th>Camera1</th>
												<th>Address</th>
												<th>Last Communication</th>
												<th>Last File Uploaded</th> 
																		  
											</tr>
										  </thead>
										  <tbody >
											
										  </tbody>
										</table>
									  </div>
									</div>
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

			
<!-- Modal starts -->
                  
                  <div class="modal fade" id="largeModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                      <div class="modal-content">
							<!-- Modal heading -->
							<div class="modal-header">
								<h5 class="modal-title" 
									id="exampleModalLabel">
								  AI Alert Image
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
								<!--<img id="img_src" src="" width="100%"/>-->
							</div>
						</div>
                    </div>
                  </div>
                  <!-- Modal Ends -->
				  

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
<script src="js/ai_alerts_panelwise.js">
</script>
<!-- End custom js for this page-->
<!-- video.js -->
<script src="js/dvrhealthdashboard.js"></script>
<script src="js/data-table.js"></script>

<!-- video.js -->
<script src="js/select2.js"></script>

<script>
var table = $('#example').DataTable();
onload();

function getLiveView(atmid){
	alert(atmid);
}

function onload() {
    debugger;
    
    var AtmID = $("#AtmID").val();
    
   // $("#siteonline_percent_table").html('');
    if (AtmID == '') {
        swal("Oops!", "ATMID Must Required !", "error");
        return false;
    }


    $("#load").show();
    $.ajax({
        url: "ai_alerts_panelwise_tbl_ajax.php",
        type: "GET",
        data: {
            atmid: AtmID
        },
        dataType: "html",
        success: (function(result) {
            $("#load").hide();
				   debugger;
				
				   console.log(result);
				   var obj = JSON.parse(result);
				   if(obj[0].code==200){
					   
					   var data = obj[0].res_data; console.log(data);
					   var count = 1;
					   if(data.length>0){
						   var tbody = "<tbody>";
						   for(i=0;i<data.length;i++){
							  var src = "";
							   if(data[i].src==''){
								   
							   }else{
								   var path = data[i].path;
								   src = '<button type="button" class="btn btn-primary btn-sm large-modal" data-check="'+path+'" data-id="'+data[i].src+'" data-toggle="modal" data-target="#largeModal">View<i class="fa fa-eye ml-1"></i></button>';
							   }
						//  tbody += '<tr><td>'+count+'</td><td>'+data[i].atm_id+'</td><td>'+data[i].ip+'</td><td>'+data[i].state+'</td><td>'+data[i].camera_status+'</td><td>'+data[i].site_address+'</td><td>'+data[i].createdatetime+'</td><td>'+src+'</td></tr>';
							 tbody += '<tr><td>'+count+'</td><td>'+data[i].atm_id+'</td><td>'+data[i].state+'</td><td>'+data[i].camera_status+'</td><td>'+data[i].site_address+'</td><td>'+data[i].createdatetime+'</td><td>'+src+'</td></tr>';
						     count++;
						   }
						   tbody += '</tbody>';
						 //  var thead = '<thead><tr><th>S.N</th><th>ATM-ID</th><th>IP</th><th>State</th><th>Camera1</th><th>Address</th><th>Last Communication</th><th>Last File Uploaded</th> </tr></thead>';
						   var thead = '<thead><tr><th>S.N</th><th>ATM-ID</th><th>State</th><th>Camera1</th><th>Address</th><th>Last Communication</th><th>Last File Uploaded</th> </tr></thead>';
							
							var total_html = thead + tbody;
							table.destroy();
							$('#example').html(total_html);
				            table = $('#example').DataTable(
								{
									dom: 'Bfrtip',
									  buttons: [
										  'excelHtml5'
									  ]
								}
							);
							
					   }
				   }

        })
    });
}

$(document).on("click", ".large-modal", function () { debugger;
			$("#aiimage").html('');
				 var getImageDate = $(this).data('id');
				// alert(getImageDate);
				// $(".modal-body #getImageDate2").val( getImageDate );

			 $.ajax({

							type: "POST",
							url: 'getimage_in_modal.php',
							data: 'date='+getImageDate,
							success:function(msg) {

									$("#aiimage").html(msg);


							}
						});


			});
</script>



</body>

</html>