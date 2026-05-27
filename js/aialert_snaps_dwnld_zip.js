var table = $('#example').DataTable();
function getTicketDetails()
{
	get_ai_ticket_1();
   // get_ai_ticket();
}


function get_ai_ticket_1()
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
  $("#load").show();
    $.ajax({
        				url: "aialert_snaps_dwnld.php", 
        				type: "GET",
        				data: {client:Client,bank:Bank,atmid:AtmCode,circle:Circle,start:start,end:end,portal:portal},
						success: (function (result) { debugger;
        				    console.log(result);
                            
                          
							
                           $("#load").hide();
                        })
                    });
}   

