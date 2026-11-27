$(document).ready(function(){
    
    salesdata();
  });	
  function salesdata(){
    var year =Number(document.getElementById("yearID").value) ;
    function getMonth(num){
        switch (num){
           case 1 :  return "January"; break;
           case 2 : return "February"; break;
           case 3 : return "March"; break;
           case 4 : return "April"; break;
           case 5 : return "May"; break;
           case 6 : return "June"; break;
           case 7 : return "July"; break;
           case 8 : return "August"; break;
           case 9 : return "September"; break;
           case 10 : return "October"; break;
           case 11 : return "November"; break;
           case 12 : return "December"; break;
           default : return ""

        }
    }
  
      $.ajax({
          url: 'php_action/fetchRPTgst.php',
          type: 'post',
          data:{year:year},
          dataType: 'json',
          success:function(response) {
              var htmlRows="";
              if(response.length==0){
                $("#productShow tbody tr").remove(); 
                document.getElementById("nodata").style.visibility = "visible";
                document.getElementById("gstDATA").style.visibility = "hidden";
            }
            else{
                document.getElementById("gstDATA").style.visibility = "visible";
                document.getElementById("nodata").style.visibility = "hidden";
                var total=0;
                for (let index = 0; index < response.length; index++) {
                   total += Number(response[index][0]);
                  // console.log(total);
                    htmlRows += '<tr>';
                    htmlRows += '<td>'+ getMonth(Number(response[index][1])) +` </td>`;
                    htmlRows += '<td>'+ Number(response[index][0]).toFixed(2)+` </td>`;
                    htmlRows += '<td>'+ Number(response[index][0]).toFixed(2)+` </td>`;
                    htmlRows += '<td>'+ (Number(response[index][0])*2).toFixed(2) +` </td> </tr>`;
                  
                }
               
                htmlRows +=`<tr>`;
                htmlRows +=`<td> <strong> TOTAL </strong> </td>`;
                htmlRows +=`<td> <strong>`+total.toFixed(2)+ ` </strong></td>`;
                htmlRows +=`<td> <strong>`+total.toFixed(2)+ `</strong> </td>`;
                htmlRows +=`<td> <strong>`+(total*2).toFixed(2)+ `</strong> </td> </tr>`;

                $("#productShow").append(htmlRows);
            }
             
          
          } // /success
        }); // /ajax function to fetch the product data 
  
  }