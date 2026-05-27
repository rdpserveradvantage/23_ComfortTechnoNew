function onload()
{
  //  get_ticketview();
}
/*
$("#portal").change(function(){ debugger;
	get_ticketview();
});
$("#AtmID").change(function(){

    get_ticketview();
}); */
$("#show_detail").click(function(){ 
	get_ticketview();
})
function get_ticketview()
{
	var alert_id= $("#alert_id").val();
    
    if(alert_id=='')
    {
    	swal("Oops!", "Alert ID Must Required !", "error");
    	return false;
    }
	
	$("#load").show();
    $.ajax({
        url: "view_alerts_history_ajax_list.php", 
        type: "GET",
        data: {alert_id:alert_id},
        dataType: "html", 
        success: (function (result) { debugger;
           console.log(result);
         /*  var obj = JSON.parse(result);
           var atmcode = obj.ATMCode;
            var aid = obj.aid;
            var datetime = obj.DateTime;
           aiticketview = "<tr> <td>" +atmcode+ "</td> <td></td> <td></td> <td></td>  <td> " +datetime+ " </td> <td></td> <td></td> <td> </td> <td> </td> <td> "+aid+" </td> <td> </td> </tr>";
            */
           $('#order-listing').dataTable().fnClearTable();

            $('#ticketview_tbody').html('');
            $('#ticketview_tbody').html(result); 
            
            
            //$('#order-listing').DataTable().ajax.reload(); 
                
            //    $('#order-listing').dataTable().fnDestroy();
            $('#order-listing').DataTable(
			    {
					"order": [[ 0, "desc" ]],
					dom: 'Bfrtip',
					  buttons: [
						  'excelHtml5'
					  ]
				}
			);
			$("#load").hide();
        })
    });
}
