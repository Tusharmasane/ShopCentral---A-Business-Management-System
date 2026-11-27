$(document).ready(function(){
    
  salesdata();
});	
function salesdata(){
   

    $.ajax({
		url: 'php_action/fetchRPTproduct.php',
		type: 'post',
        
		dataType: 'json',
		success:function(response) {
            var htmlRows="";
           
            for (let index = 0; index < response.length; index++) {
              
                htmlRows += '<tr>';
                htmlRows += '<td>'+ response[index][1]+` </td>`;
                htmlRows += '<td>'+ response[index][2]+` </td> </tr>`;
                
              
            }
            $("#productShow").append(htmlRows);
		
		} // /success
	  }); // /ajax function to fetch the product data 

}