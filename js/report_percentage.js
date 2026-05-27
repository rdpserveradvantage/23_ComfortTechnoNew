
function getTicketDetails() {
	get_view();
}



		function get_view()
		{
		   
			
			$('#ticketview_tbody').html('');
			$("#load").show();
			$.ajax({
				url: "report_percentage_ajax.php", 
				type: "GET",
				data: {client:'all'},
				dataType: "html", 
				success: (function (result) { debugger;
				   console.log(result);
				   var title = 'Report';
				   $('#order-listing').dataTable().fnClearTable();

					
					$('#ticketview_tbody').html(result); 
					
					
					//$('#order-listing').DataTable().ajax.reload(); 
						
					//    $('#order-listing').dataTable().fnDestroy();
					$('#order-listing').DataTable(
						{
						//	"order": [[ 0, "desc" ]]
                            dom: 'Bfrtip',
							buttons: [
								 // 'excelHtml5'
								 {
									extend: 'excelHtml5',
									messageTop: title
								},
							]
						}
					);
					 $("#load").hide();
				})
			});
		}



