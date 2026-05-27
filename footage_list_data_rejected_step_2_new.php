<!DOCTYPE html>
<html lang="en">
    <?php 
    include('head.php');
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
	            $dt = str_replace("-","_",$today_date);
				
				$con = OpenCon();	 
								 
				$_month_arr = $_GET['month'];	
				$split_month = explode("/",$_month_arr);
				$month = $split_month[1];
				$year = $split_month[0];
				$_year = $year;
				
				
				$current_month = date('m');
                $current_month = (int)$current_month;				
				
				$month_array = ["January","February","March","April","May","June","July","August","September","October","November","December"];
				$list=array();$list1=array();
				$month_value = array_search($month, $month_array);
				$month_value = $month_value + 1;
			//	$year = date('Y');

				$date_split = explode("-",$today_date);
				$key = array_search($month, $month_array);
				$key = $key+1;
				if($current_month==$key){
					$today_d = $date_split[2];
					$d_limit = (int)$today_d;
				}else{$d_limit = 31;}

				//echo $d_limit;die;

				for($d=1; $d<=$d_limit; $d++)
				{
					$time=mktime(12, 0, 0, $key, $d, $year);          
					if (date('m', $time)==$key){       
						$list[]=date('Y-m-d-D', $time);
						$list1[]=date('Y-m-d', $time);
					}
				}
                
				$footage_type = "Rejected";
				
				$newfolder_path = "Footage_Upload"; 

                $path = 'D:\Footage_Upload'; 		
		        $fromimage_dir = $path.'/'.$_year.'/'.$footage_type.'/'.$month;			
												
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
							<div class="card-body">
							  <h4 class="card-title">Footage Rejected Details > <?php echo $month;?> </h4>
							  
							  
								 <div class="row">
								    <?php if(count($month_array_data)>0){ 
									        for($i=0;$i<count($month_array_data);$i++){
									        	$month_dt = $month_array_data[$i];
											    $atm_path = $month.'/'.$month_dt;  
									?>
								    
									<div class="col-lg-3 col-xl-2">
									    <a href="footage_list_atm_details_rejected_tbl_1_new.php?atmpath=<?php echo $atm_path;?>" title="Click ME"> 
										<!-- <a href="footage_list_data_24hrs_step_3.php?atmpath=" title="Click ME">  -->
											<div class="file-man-box">
												<div class="file-img-box">
													<img src="images/shared-folder.png">
												</div>
												<div class="file-man-title" title="Date" >
													<?php echo $month_dt;?>
													
												</div>
											</div>
										</a>
									</div>
												  <?php }
												  }
												  ?>
												  
										<?php /*if($is_dt==0){ $atm_path = $month.'/'.$dt; ?>
									        <div class="col-lg-3 col-xl-2">
												<a href="footage_list_atm_details_24hrs_tbl_1.php?atmpath=<?php echo $atm_path;?>" title="Click ME">  
													<div class="file-man-box">
														<div class="file-img-box">
															<img src="images/shared-folder.png">
														</div>
														<div class="file-man-title" title="Date" >
															<?php echo $dt;?>
															
														</div>
													</div>
												</a>
											</div>
									    <?php } */ ?>		  
								 </div>
							</div>
						  </div>
						
                    </div>
                    <?php include('footer.php');?>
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
       </script>
    </body>
</html>
