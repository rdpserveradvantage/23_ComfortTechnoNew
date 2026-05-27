<?php include('db_connection.php');
	
	  $month_date = date('Y-m-d');
	  $mon_date = date('Y-m-d',strtotime("-1 days"));
	  $con = OpenCon();
      $check_daily_sql_qry = "select * from daily_downsite_table WHERE today_date='".$mon_date."'";
      $check_sql = mysqli_query($con,$check_daily_sql_qry);
	  
	  $today_total_data = mysqli_num_rows($check_sql);
	  $is_step = 0;
	  if($today_total_data>0){
		$is_step = 1; 
	  }
	   
	  $yesterday = date('Y-m-d',strtotime("-1 days"));
	  $check_newnet_sql_qry = "select * from newnetwork_report_new WHERE month_date='".$yesterday."'";
      $check_newnet_sql = mysqli_query($con,$check_newnet_sql_qry);
	  $newnet_total_data = mysqli_num_rows($check_newnet_sql);
	  
	   
	  CloseCon($con);
	?>
	
	<script>
	    var is_step = <?php echo $is_step;?>;
	    if(is_step==1){
	      updateNetworkReportDelInsert();   
	    }
	   
	    function updateNetworkReportDelInsert() { debugger;
			// $("#load").show();
			fetch('../network_report_cronjob/networkreportlist_del_insert_test.php', {
				method: 'GET',
				headers: {
					'Content-Type': 'application/x-www-form-urlencoded',
				},
				
			})
			.then(response => response.text())
			.then(data => {
				debugger;
				updateNetworkReport();
				
			})
			.catch(error => {
				//$("#load").hide();
				console.error('Error sending request:', error);
			});
	    }

	    function updateNetworkReport() { 
			 debugger;
				fetch('../network_report_cronjob/updatenetworkreportlist_tbl_test.php', {
					method: 'GET',
					headers: {
						'Content-Type': 'application/x-www-form-urlencoded',
					},
					//body: 'total_site=' + newValue,
				})
				.then(response => response.text())
				.then(data => {
					debugger;
					updatePanelReport();
				})
				.catch(error => {
					//$("#load").hide();
					console.error('Error sending request:', error);
				});
	    }
		
		
		function updatePanelReport() {
				//	$("#load").show();
					fetch('../dailyreport/panel_health_update_data_in_table.php', {
						method: 'GET',
						headers: {
							'Content-Type': 'application/x-www-form-urlencoded',
						},
						//body: 'total_site=' + newValue,
					})
					.then(response => response.text())
					.then(data => {
						// $("#load").hide();
						console.log('Response from server:', data);
						updatePanelReportComfort();
						// Handle the response if needed
						//location.reload();
					})
					.catch(error => {
						//$("#load").hide();
						console.error('Error sending request:', error);
					});
		}

		function updatePanelReportComfort() {
				 //   $("#load").show();
				fetch('https://103.141.218.26:8080/Hitachi/api/get_panel_health_pnb_cts_new.php', {
					method: 'GET',
					headers: {
						'Content-Type': 'application/x-www-form-urlencoded',
					},
					//body: 'total_site=' + newValue,
				})
				.then(response => response.text())
				.then(data => {
					// $("#load").hide();
					console.log('Response from server:', data);
					//document.getElementById("total_panel_site").innerHTML = data;
					// Handle the response if needed
					//location.reload();
				})
				.catch(error => {
					$("#load").hide();
					console.error('Error sending request:', error);
				});
		}
	   
	</script>