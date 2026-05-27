<!DOCTYPE html>
<html lang="en">
    <?php 
    include('head.php');
	$month_array = ["January","February","March","April","May","June","July","August","September","October","November","December"];
    //include('config.php');
	function ftpRecursiveFileListing($ftpConnection, $path) {
			static $allFiles = array();
			$contents = ftp_nlist($ftpConnection, $path);

			foreach($contents as $currentFile) {
				// assuming its a folder if there's no dot in the name
				if (strpos($currentFile, '.') === false) {
					ftpRecursiveFileListing($ftpConnection, $currentFile);
				}
				$allFiles[$path][] = substr($currentFile, strlen($path) + 1);
			}
			return $allFiles;
		}
		
		function tempdir() {
			$tempfile=tempnam(sys_get_temp_dir(),'');
			// tempnam creates file on disk
			if (file_exists($tempfile)) { unlink($tempfile); }
			mkdir($tempfile);
			if (is_dir($tempfile)) { return $tempfile; }
		}
		
		function ftp_copy($conn_distant , $pathftp , $pathftpimg ,$img){ 
		       // $temp_fol = tempdir();
			   $dir = __DIR__.'/temp/';
				# See if directory exists, create if not
				if(!is_dir($dir))
					mkdir($dir,0755,true);
				$d_drive = "D:\FTP_VIDEO";
				if(!is_dir($d_drive))
				   mkdir($d_drive,0755,true);
			   $parent_dest = $d_drive.$pathftpimg;
			   $destination = $d_drive.$pathftpimg.'/'.$img;
			   if(ftp_get($conn_distant, $dir.'/'.$img, $pathftp.'/'.$img ,FTP_BINARY)){ 
			        $src = $dir.'/'.$img;
					if (!is_dir($parent_dest)) {
					  mkdir(dirname($destination ), 0777, true);
					}
					
					if( !copy($src, $destination) ) { 
						return false; 
					} 
					else { 
						unlink($dir.'/'.$img) ;
					} 
					/*if(ftp_put($conn_distant, $pathftpimg.'/'.$img ,TEMPFOLDER.$img , FTP_BINARY)){ 
							unlink(TEMPFOLDER.$img) ;                                              
					} else{                                
							return false; 
						}  */

				}else{ 
						return false ; 
				} 
				return true ; 
		}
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
         <?php include('top-navbar.php');
		 
		        date_default_timezone_set("Asia/Calcutta"); 
                $current_datetime = date('Y-m-d H:i:s');
                $now   = time();
           	    $today_date = date('Y-m-d');
				$this_year = date('Y');
				$this_month = date('m');
				$month_tbl = (int)$this_month;
			   // $month_tbl = 6;
				$mon = $month_array[$month_tbl - 1];
                $con = OpenCon();	            
				
				$_year = $_GET['year'];
				
				$footage_type = '24Hrs';
				
				
				$footage_type = "24Hrs";
				
				$newfolder_path = "Footage_Upload"; 

                $path = 'D:\Footage_Upload'; 		
		        $fromimage_dir = $path.'/'.$_year.'/'.$footage_type;			
												
				$newfile_list = scandir($fromimage_dir);
				//$newfile_list = ftp_nlist($ftp_conn_local, $newfolder_path);
				//$newfile_list = ftp_nlist($ftp_conn_local, "/Footage_Upload/2024/24Hrs");
			//	echo '<pre>';print_r($newfile_list);echo '</pre>';
				
				$month_array_data = array();
				
				if(count($newfile_list)>0){ 
					$count_file = 0;
					for($j=0;$j<count($newfile_list);$j++){
						$ftp_server_path = $newfile_list[$j];
						//$split_atm_image = explode("/",$newfile_list[$j]);
						if($ftp_server_path!='.' && $ftp_server_path!='..'){
						  array_push($month_array_data, $ftp_server_path); 
						}
					}
				}
				
			//	echo '<pre>';print_r($month_array_data);echo '</pre>';die;
		 ?>
            <div class="container-fluid page-body-wrapper">
                <!-- partial:partials/_settings-panel.html -->
                <!-- partial -->
                <!-- partial:partials/_sidebar.html -->
                <?php include('navbar.php');?>
                <!-- partial -->
                <div class="main-panel">
                    <div class="content-wrapper">
                    

						  <div class="card">
						   <!-- <div class="card-body">
							    <div class="row">
									<div class="col-lg-4 col-xl-4">
										<button class="btn btn-primary" onclick="get_Detail()">Start Zip</button>
									</div>
								</div>
							</div> -->
							<div class="card-body">
							  <h4 class="card-title">Footage 24Hrs Details</h4>
							  
							  
								 <div class="row">
								    <?php if(count($month_array_data)>0){ 
									        for($i=0;$i<count($month_array_data);$i++){
									        	$_month_val = $month_array_data[$i];
											  //  array_push($month_array_data, $_month_val);   
									?>
									<div class="col-lg-3 col-xl-2">
										<a href="footage_list_data_24hrs_step_2_new.php?month=<?php echo $_year.'/'.$_month_val;?>" title="Click ME">  
											<div class="file-man-box">
												<div class="file-img-box">
													<img src="images/shared-folder.png">
												</div>
												<div class="file-man-title" title="Date" >
													<?php echo $_month_val;?>
													
												</div>
											</div>
										</a>
									</div>
												  <?php }}?>
												  
											<?php if($this_year==$_year){
											      if(!in_array($mon,$month_array_data)){ ?>	
													<div class="col-lg-3 col-xl-2">
														<a href="footage_list_data_24hrs_step_2.php?month=<?php echo $_year.'/'.$mon;?>" title="Click ME">  
															<div class="file-man-box">
																<div class="file-img-box">
																	<img src="images/shared-folder.png">
																</div>
																<div class="file-man-title" title="Date" >
																	<?php echo $mon;?>
																	
																</div>
															</div>
														</a>
													</div>
											<?php } } ?>			  
								 </div>
							</div>
						  </div>
						
                    </div>
                    <?php  include('footer.php');?>
                </div>
            </div>
        </div>
        <script src="vendors/js/vendor.bundle.base.js">
        </script>
        <script src="vendors/js/vendor.bundle.addons.js">
        </script>
        
        <script src="js/off-canvas.js">
        </script>
        <script src="js/hoverable-collapse.js">
        </script>
        <script src="js/misc.js">
        </script>
        <script src="js/settings.js">
        </script>
        <script src="js/todolist.js">
        </script>
        <script src="js/dashboard.js">
        </script>
        <script src="js/site_health.js"></script>
        <script src="js/data-table.js"></script>
         <script src="js/data-table2.js"></script>
         <script src="js/select2.js"></script>
       <script>
         onload();
		 function get_Detail(){ 
				
				$("#load").show();
				$.ajax({
							url: "bulkfootageinsert/footage_start_zip_24hrs_first.php", 
							type: "POST",
							success: (function (result) { debugger;
								$("#load").hide(); 
								if(result>0){
								    alert("Zip started and it is in process so wait...");
								    window.location = "footage_list_data_24hrs_tbl.php";
								}else{
									alert("No Files found for start zip");
								}
							})
				});
		}
       </script>
    </body>
</html>
