<?php include('db_connection.php');
	
	  $month_date = date('Y-m-d');
	  $mon_date = date('Y-m-d',strtotime("-1 days"));
	 // $mon_date = $month_date;
	  $con = OpenCon();
      $check_daily_sql_qry = "select * from daily_downsite_table_test WHERE today_date='".$mon_date."'";
      $check_sql = mysqli_query($con,$check_daily_sql_qry);
	  
	  $today_total_data = mysqli_num_rows($check_sql);
	  $is_step = 0;
	  if($today_total_data>0){
		$is_step = 1; 
	  }
	 //  echo $is_step;die;
	  $yesterday = date('Y-m-d',strtotime("-1 days"));
	  $check_newnet_sql_qry = "select * from newnetwork_report_new_test WHERE month_date='".$yesterday."'";
      $check_newnet_sql = mysqli_query($con,$check_newnet_sql_qry);
	  $newnet_total_data = mysqli_num_rows($check_newnet_sql);
	  
	   
	  CloseCon($con);
	?>
	
	<script>
	    var is_step = <?php echo $is_step;?>;
	    if(is_step==1){ debugger;
	      insertNewNetworkReport();   
	    }
	   
	    
		function insertNewNetworkReport() { 
				//  $("#load").show();
					fetch('../dailyreportTest/newnetwork_report_new_insert_data_in_table_yesterday_date_test.php', {
						method: 'GET',
						headers: {
							'Content-Type': 'application/x-www-form-urlencoded',
						},
						//body: 'total_site=' + newValue,
					})
					.then(response => response.text())
					.then(data => { debugger;
					    updateNewNetworkReportFirst();
					})
					.catch(error => {
						//$("#load").hide();
						console.error('Error sending request:', error);
					});
		}

		function updateNewNetworkReportFirst() { 
				 //  $("#load").show();
					fetch('../dailyreportTest/newnetwork_report_new_update_data_in_table_yesterday_step4_test.php', {
						method: 'GET',
						headers: {
							'Content-Type': 'application/x-www-form-urlencoded',
						},
						//body: 'total_site=' + newValue,
					})
					.then(response => response.text())
					.then(data => { debugger;
						//$("#load").hide();
						console.log('Response from server:', data);
						updateNewNetworkReportSecond();
						// Handle the response if needed
						//location.reload();
					})
					.catch(error => {
						//$("#load").hide();
						console.error('Error sending request:', error);
					});
		}

		function updateNewNetworkReportSecond() { 
				//	$("#load").show();
					fetch('../dailyreportTest/newnet_report_new_update_data_yesterday_date_test.php', {
						method: 'GET',
						headers: {
							'Content-Type': 'application/x-www-form-urlencoded',
						},
						//body: 'total_site=' + newValue,
					})
					.then(response => response.text())
					.then(data => {
						debugger;
					//	$("#load").hide();
						console.log('Response from server:', data);
						
					})
					.catch(error => {
						//$("#load").hide();
						console.error('Error sending request:', error);
					});
		}
	   
	</script>