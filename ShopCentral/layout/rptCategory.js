$(document).ready(function(){
    
    salesdata();
  });	
  function salesdata(){
     
  
      $.ajax({
          url: 'php_action/fetchRPTcategory.php',
          type: 'post',
          
          dataType: 'json',
          success:function(response) {
              var htmlRows="";
              var cat;
            //  console.log(response);
              for (let index = 0; index < response.length; index++) {
            //    const uniqueArr = [... new Set(response[index].map(data => data[index][0]))]
              //  console.log(uniqueArr)
              }
              
              
              
              for (let index = 0; index < response.length; index++) {
                  //  console.log(response[index])
                  htmlRows += '<tr>';
                  htmlRows += '<td>'+ response[index][1]+` </td>`;
                  htmlRows += '<td>'+ response[index][2]+` </td> </tr>`;
                  
                
              }
              $("#productShow").append(htmlRows);
          
          } // /success
        }); // /ajax function to fetch the product data 
  
  }