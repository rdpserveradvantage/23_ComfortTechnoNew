<?php session_start();include('db_connection.php'); $con = OpenCon();
function utf8ize($d) {
    if (is_array($d)) {
        foreach ($d as $k => $v) {
            $d[$k] = utf8ize($v);
        }
    } else if (is_string ($d)) {
        return utf8_encode($d);
    }
    return $d;
}

// Function to decode base64 to image
function base64_to_image($base64_string, $output_file) {
    // Decode base64 string
    $data = base64_decode($base64_string);

    // Save to file
    if (file_put_contents($output_file, $data)) {
        return true;
    } else {
        return false;
    }
}


function curl_get_file_contents($URL)
    {
        $c = curl_init();
        curl_setopt($c, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($c, CURLOPT_URL, $URL);
        $contents = curl_exec($c);
        curl_close($c);

        if ($contents) return $contents;
        else return FALSE;
    }
function create_zip($files = array(),$destination = '',$overwrite = false) {
	$count_file = count($files);
	//if the zip file already exists and overwrite is false, return false
	if(file_exists($destination) && !$overwrite) { return false; }
	//vars
	$valid_files = array();
	//if files were passed in...
	if(is_array($files)) {
		//cycle through each file
		foreach($files as $file) {
			//make sure the file exists
			if(file_exists($file)) {
				$valid_files[] = $file;
			}
		}
	}
	//if we have good files...
	if(count($valid_files)) {
		//create the archive
		$zip = new ZipArchive();
		if($zip->open($destination,$overwrite ? ZIPARCHIVE::OVERWRITE : ZIPARCHIVE::CREATE) !== true) {
			return false;
		}
		//add the files
		foreach($valid_files as $file) {
			$zip->addFile($file,$file);
		}
		//debug
		//echo 'The zip archive contains ',$zip->numFiles,' files with a status of ',$zip->status;
		
		//close the zip -- done!
		$zip->close();
		
		//check to make sure the file exists
		if($zip->numFiles==$count_file)
		   return file_exists($destination);
	}
	else
	{
		return false;
	}
}	
$code = 201;

//$client = 'Hitachi';
$client = $_GET['client'];
$banks = explode(",",$_SESSION['bankname']);
       $_bank_name = [];
       for($i=0;$i<count($banks);$i++){
		   $_bank = explode("_",$banks[$i]);
		   if($_bank[0]==$client){
			   array_push($_bank_name,$_bank[1]);
		   }
	   } 
	    $_bank_name=json_encode($_bank_name);
		$_bank_name=str_replace( array('[',']','"') , ''  , $_bank_name);
		$bankarr=explode(',',$_bank_name);
		$_bank_name = "'" . implode ( "', '", $bankarr )."'";
		
		$_circle_name = "";
		$_circle_name_array = array();
		if($_SESSION['circlename']!=''){
		    $assign_circle = explode(",",$_SESSION['circlename']);
		    $_circle_name = [];
			for($i=0;$i<count($assign_circle);$i++){
			   $_circle = explode("_",$assign_circle[$i]);
			   array_push($_circle_name,$_circle[1]);
			} 
			//$_circle_name = $_circle_name_array;
			$_circle_name=json_encode($_circle_name);
			$_circle_name=str_replace( array('[',']','"') , ''  , $_circle_name);
			$circlearr=explode(',',$_circle_name);
			$_circle_name = "'" . implode ( "', '", $circlearr )."'";

			$site_circlesql = mysqli_query($con,"select ATMID from site_circle where Circle IN (".$_circle_name.")");	
			while($site_circlesql_result = mysqli_fetch_assoc($site_circlesql)){
					$_circle_name_array[] = $site_circlesql_result['ATMID'];
					
				}		
		}


   $bank = "";$circle = "";
   $atmid = "";
if(isset($_GET['bank'])){
$bank = $_GET['bank'];
}
if(isset($_GET['circle'])){
$circle = $_GET['circle'];
}
if(isset($_GET['atmid'])){
$atmid = $_GET['atmid'];
}

$start = $_GET['start'];
$end = $_GET['end'];
$portal = $_GET['portal']; 

//$start = '2025-01-22';
//$end = '2025-01-22';
//$portal = 'all';


    if($atmid!=''){
		//$sitesql = mysqli_query($con,"select ATMID from sites where ATMID='".$atmid."' and live='Y'");
	}else{
		if($bank!=''){
			if($circle!=''){
					$circlesql = mysqli_query($con,"select ATMID from site_circle where Circle='".$circle."'");
					$circleatmidarray = [];
					while($circlesql_result = mysqli_fetch_assoc($circlesql)){
						$circleatmidarray[] = $circlesql_result['ATMID'];
						
					}
					$circleatmidarray=json_encode($circleatmidarray);
					$circleatmidarray=str_replace( array('[',']','"') , ''  , $circleatmidarray);
					$circlearr=explode(',',$circleatmidarray);
					$circleatmidarray = "'" . implode ( "', '", $circlearr )."'";
					$sitesql = mysqli_query($con,"select ATMID from sites where Customer='".$client."' and Bank='".$bank."' and ATMID IN (".$circleatmidarray.") and live='Y'");	
				}else{ 
					 $sitesql = mysqli_query($con,"select ATMID from sites where Customer='".$client."' and Bank='".$bank."' and live='Y'");
				} 
		 
		}else{
			$sitesql = mysqli_query($con,"select ATMID from sites where Customer='".$client."' and Bank IN (".$_bank_name.") and live='Y'");
		}
		
		
		$atmidarray = [];
		while($sitesql_result = mysqli_fetch_assoc($sitesql)){
			//$atmidarray[] = $sitesql_result['ATMID'];
			$_is_atmid = $sitesql_result['ATMID'];
			if(count($_circle_name_array)==0){
				$atmidarray[] = $_is_atmid;
			}else{
				if(in_array($_is_atmid,$_circle_name_array)){
				   $atmidarray[] = $_is_atmid;
				}
			}
		}
		if(count($atmidarray)>0){
			$atmidarray=json_encode($atmidarray);
			$atmidarray=str_replace( array('[',']','"') , ''  , $atmidarray);
			$arr=explode(',',$atmidarray);
			$atmidarray = "'" . implode ( "', '", $arr )."'";
		}
	}
	

if($portal=="all"){
	if($atmid!=''){
		$sql = mysqli_query($con,"select * from ai_alerts where ATMCode='".$atmid."' AND alerttype NOT LIKE '%alive%' AND CAST(createtime AS DATE)>='".$start."' 
                          AND CAST(createtime AS DATE)<='".$end."' ORDER BY id DESC"); 
	}else{
        $sql = mysqli_query($con,"select * from ai_alerts where ATMCode IN (".$atmidarray.") AND alerttype NOT LIKE '%alive%' AND CAST(createtime AS DATE)>='".$start."' 
                          AND CAST(createtime AS DATE)<='".$end."' ORDER BY id DESC"); 
	}
}else{
	if($portal=="active"){
		if($atmid!=''){
			$sql = mysqli_query($con,"select * from ai_alerts where ATMCode='".$atmid."' AND alerttype NOT LIKE '%alive%' AND CAST(createtime AS DATE)>='".$start."' 
                          AND CAST(createtime AS DATE)<='".$end."' AND status='O' ORDER BY id DESC"); 
		}else{
		    $sql = mysqli_query($con,"select * from ai_alerts where ATMCode IN (".$atmidarray.") AND alerttype NOT LIKE '%alive%' AND CAST(createtime AS DATE)>='".$start."' 
                          AND CAST(createtime AS DATE)<='".$end."' AND status='O' ORDER BY id DESC"); 
		}
	}else{
		if($atmid!=''){
			$sql = mysqli_query($con,"select * from ai_alerts where ATMCode='".$atmid."' AND alerttype NOT LIKE '%alive%' AND CAST(createtime AS DATE)>='".$start."' 
                          AND CAST(createtime AS DATE)<='".$end."' AND status='C' ORDER BY id DESC");
		}else{
		$sql = mysqli_query($con,"select * from ai_alerts where ATMCode IN (".$atmidarray.") AND alerttype NOT LIKE '%alive%' AND CAST(createtime AS DATE)>='".$start."' 
                          AND CAST(createtime AS DATE)<='".$end."' AND status='C' ORDER BY id DESC"); 
		}
	}
}


$code=201;
$_data = [];
$imagesdata_array = array();
$fileName = 'aialertsnapsdwnld.zip';
	$count = 1 ; 
	$total_img = mysqli_num_rows($sql);
	  if(mysqli_num_rows($sql)>0){
		    
		    while($sql_result = mysqli_fetch_assoc($sql)){ 
				$_atmid = trim($sql_result['ATMCode']);
				$_alert_name = trim($sql_result['alerttype']);
				$base64_image = $sql_result['File_loc'];
				$id  =  $sql_result['id'];
				$img = $base64_image;
				$img = str_replace('data:image/png;base64,', '', $img);
				$img = str_replace(' ', '+', $img);
				$data = base64_decode($img);
				$file = "newaialertszip_images/" . $_atmid . '_'. $_alert_name . '_' . $id . '.png';
				$success = file_put_contents($file, $data);
				array_push($imagesdata_array,$file);
            }  
		  
	  }
	  
	  
	  if(count($imagesdata_array)>0){
			if(file_exists('aialertsnapsdwnld.zip')){
				unlink('aialertsnapsdwnld.zip');

			}
            $files_to_zip = $imagesdata_array;
           			
			// Get real path for our folder
				$rootPath = realpath('newaialertszip_images');

				// Initialize archive object
				$zip = new ZipArchive();
				$zip->open($fileName, ZipArchive::CREATE | ZipArchive::OVERWRITE);

				// Initialize empty "delete list"
				$filesToDelete = array();

				// Create recursive directory iterator
				/** @var SplFileInfo[] $files */
				$files = new RecursiveIteratorIterator(
					new RecursiveDirectoryIterator($rootPath),
					RecursiveIteratorIterator::LEAVES_ONLY
				);

				foreach ($files as $name => $file)
				{
					// Skip directories (they would be added automatically)
					if (!$file->isDir())
					{
						// Get real and relative path for current file
						$filePath = $file->getRealPath();
						$relativePath = substr($filePath, strlen($rootPath) + 1);

						// Add current file to archive
						$zip->addFile($filePath, $relativePath);

						// Add current file to "delete list"
						// delete it later cause ZipArchive create archive only after calling close function and ZipArchive lock files until archive created)
						if ($file->getFilename() != 'important.txt')
						{
							$filesToDelete[] = $filePath;
						}
					}
				}

				// Zip archive will be created only after closing object
				$zip->close();

				// Delete all files from "delete list"
				foreach ($filesToDelete as $file)
				{
					unlink($file);
				}
				$code = 200;		  
        }
	  
	  CloseCon($con);
//echo json_encode($array);
echo $code;	
	  
?>
