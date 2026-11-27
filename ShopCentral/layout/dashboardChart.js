$(document).ready(function(){
    dashboardData();
  
  salesdata();
});	
function dashboardData(){
	//showGraph();
	$.ajax({
		url: 'php_action/fetchDashboard.php',
		type: 'post',
		dataType: 'json',
		success:function(response) {
			document.getElementById("totalProducts").innerHTML = response[0];
			document.getElementById("totalCategories").innerHTML = response[1];
			document.getElementById("totalCustomers").innerHTML = response[2];
		//	  console.log(response.customer_name);
		//	  $("#customerID").style.visibility(true);
		
		//	  $("#customerID").val(response.customer_id);
		
		
		} // /success
	  }); // /ajax function to fetch the product data 

}
function salesdata(){
    var year =Number(document.getElementById("yearID").value) ;
   // console.log(year);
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
		url: 'php_action/fetchSales.php',
		type: 'post',
        data:{year:year},
		dataType: 'json',
		success:function(response) {
			var name = [];
            var marks = [];
          //  console.log(response.length);
            if(response.length==0){
                document.getElementById("canvasData").style.visibility = "visible";
                document.getElementById("graphCanvas").style.visibility = "hidden";
            }
            else{
                document.getElementById("canvasData").style.visibility = "hidden";
                document.getElementById("graphCanvas").style.visibility = "visible";

                for (let index = 0; index < response.length; index++) {
               
                    var sum = Number(response[index][0]).toFixed(2);
                    var month = getMonth(Number(response[index][1])) 
                    name.push(month);
                    marks.push(sum);
                }
                
                var chartdata = {
                    labels: name,
                    datasets: [
                        {
                            label: 'Sales',
                            backgroundColor: '#49e2ff',
                            borderColor: '#46d5f1',
                            hoverBackgroundColor: '#CCCCCC',
                            hoverBorderColor: '#666666',
                            data: marks
                        }
                    ]
                };
    
                var graphTarget = $("#graphCanvas");
    
                var barGraph = new Chart(graphTarget, {
                    type: 'bar',
                    data: chartdata
                });
            }
           
	
		
		} // /success
	  }); // /ajax function to fetch the product data 

}
    