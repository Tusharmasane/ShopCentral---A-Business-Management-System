function addRow() {
	var count = $(".itemRow").length;
		count++;
		var htmlRows = '';

  
	$.ajax({
	  url: 'php_action/fetchProductData.php',
	  type: 'post',
	  dataType: 'json',
	  success:function(response) {
	  
  		//console.log(count);
		 htmlRows += '<tr class="hrktable">'+                
		  		'<td class="hrktable">' +'<input class="itemRow" type="checkbox"></td>'+
				'<td class="hrktable">'+
				'<select class="js-example-basic-single w-100" name="productCode[]" id="productCode_'+count+'" onchange="getProductDataByCode('+count+')" >';
				htmlRows += '<option value="">~~SELECT~~</option>';  
			  	$.each(response, function(index, value) {
				htmlRows += '<option value="'+value[0]+'" id="productC'+value[0]+'">'+value[2]+'</option>';             
			 });
			  htmlRows += '</select>'+'</td> ';

			  htmlRows += '<td class="hrktable">'+ 
			  ' <select class="js-example-basic-single w-100" name="productName[]" id="productName_'+count+'" onchange="getProductData('+count+')">'+
			  '<option value="">~~SELECT~~</option>';
			  $.each(response, function(index1, value1) {
				  //console.log(value);
			//	  console.log(value1[1]);
				//  console.log(value1[0]);
				 // console.log(response.productId);
				  htmlRows += '<option value="'+value1[0]+'" id="changeProduct'+value1[0]+'">'+value1[1]+'</option>';             
			  });
			  htmlRows += '</select>'+'</td>';
			  htmlRows += '<td class="hrktable"><input type="number" name="quantity[]" id="quantity_'+count+'" min="1" onchange="getTotal('+count+')" class="form-control" autocomplete="off"></td>';
			  htmlRows += '<td class="hrktable"><input type="text" name="price[]" id="price_'+count+'" class="form-control" autocomplete="off" readonly>'+
			  '<input type="text" name="unit[]" id="unit_'+count+'" class="form-control" autocomplete="off" readonly>'+
			  '</td> ';  
			  htmlRows += '<td class="hrktable"><input type="text" name="gst[]" id="gst_'+count+'" class="form-control" autocomplete="off" readonly>'+
			  '<input type="text" name="gstAmt[]" id="gstAmt_'+count+'" class="form-control" autocomplete="off" readonly>'+
			  '<input type="hidden" name="gstAmtValue[]" id="gstAmtValue_'+count+'" class="form-control" autocomplete="off"></input>'+
			  '</td>'; 
			  htmlRows += '<td class="hrktable"><input type="text" name="total[]" id="total_'+count+'" class="form-control" autocomplete="off" readonly></td> </tr>'+
			  '<input type="hidden" name="totalValue[]" id="totalValue_'+count+'" class="form-control" autocomplete="off">';
	

		  $("#invoiceItem").append(htmlRows);
		  $('.js-example-basic-single').select2();
		  if ($(".js-example-basic-single").length) {
			$(".js-example-basic-single").select2();
		  }
		  subAmount();
	  } // /success
	}); // get the product data
  
  } // /add row
  
 // $("#invoiceDate").val(new Date().toISOString().substring(0, 10));
 $(document).ready(function(){
// dataTables 
$('#myTable').DataTable();
// dataTable ends here
	// select 2
	$('.js-example-basic-single').select2();
	if ($(".js-example-basic-single").length) {
		$(".js-example-basic-single").select2();
	  }
	  $('.form-select form-select-sm').select2();
	// select 2 ends here

//datepicker Starts Here
$('#invoiceDate').datepicker('setDate', 'today');
$("#invoiceDate").datepicker(
	{
		dateFormat: "dd-mm-yy"
	}
);

// Date picker Ends here

// Current date in Header Start
var today = new Date();
var day =today.toLocaleString('en-us', {weekday:'long'})
var date = today.getDate()+'/'+(today.getMonth()+1)+'/'+today.getFullYear()+' | '+day;
document.getElementById("today").innerHTML = date;


// Current date in Header End

$('#disPer').val("");
$('#disAmt').val("");
	
	$(document).on('click', '#checkAll', function() {          	
		$(".itemRow").prop("checked", this.checked);
	});	
	$(document).on('click', '.itemRow', function() {  	
		if ($('.itemRow:checked').length == $('.itemRow').length) {
			$('#checkAll').prop('checked', true);
		} else {
			$('#checkAll').prop('checked', false);
		}
	});  

	

	
	
  
	$(document).on('click', '#removeRows', function(){
		$(".itemRow:checked").each(function() {
			$(this).closest('tr').remove();
		});
		$('#checkAll').prop('checked', false);
		//calculateTotal();
	});	

	

	


	
});	


var h1;
function getProductData(row = null) {

	if(row) {

	  var productId = $("#productName_"+row).val();    
	  
	  if(productId == "") {
		$("#price_"+row).val("");	
		$("#quantity__"+row).val("");
		$("#gst_"+row).val("");            
		$("#total_"+row).val("");
		$("#gstAmt_"+row).val("");
		subAmount();
		// remove check if product name is selected
		// var tableProductLength = $("#productTable tbody tr").length;     
		// for(x = 0; x < tableProductLength; x++) {
		//  var tr = $("#productTable tbody tr")[x];
		//  var count = $(tr).attr('id');
		//  count = count.substring(3);
  
		//  var productValue = $("#productName"+row).val()
  
		//  if($("#productName"+count).val() == "") {         
		//    $("#productName"+count).find("#changeProduct"+productId).removeClass('div-hide'); 
		//    console.log("#changeProduct"+count);
		//  }                     
		// } // /for
  
	  } else {
		$.ajax({
		  url: 'php_action/fetchSelectedProduct.php',
		  type: 'post',
		  data: {productId : productId},
		  dataType: 'json',
		  success:function(response) {
			// setting the rate value into the rate input field   	product_id, product_name,categories_id, product_HSN, product_code,unit_id,product_saleprice,
			$("#productCode_"+row).val(productId).prop({selected: true});
			//$("#productCode_"+row).change();
			$("#price_"+row).val(response.product_actualPrice);
			$("#quantity_"+row).val(1);

				
			//$("#gst_"+row).val(response.gst_id);    
  
			var total = Number(response.product_saleprice) * 1;
			total = total.toFixed(2);
			$("#total_"+row).val(total);
			$("#totalValue_"+row).val(total);
			
			getGstData(response.gst_id,row);
			$("#gstAmt_"+row).val(response.product_gstAmt);

			$("#gstAmtValue_"+row).val(response.product_gstAmt);

			//inWordshrk(total);
			//.val(total.toFixed(2));
			//inWordshrk( Number(response.product_saleprice));
			subAmount();
		  } // /success
		}); // /ajax function to fetch the product data 
	  }
		  
	} else {
	  alert('no row! please refresh the page');
	}
  } // /select on product data

  function getProductDataByCode(row = null) {

	if(row) {
	  var productId = $("#productCode_"+row).val();    
	  
	  if(productId == "") {
		$("#price_"+row).val("");	
		$("#quantity__"+row).val("");
		$("#gst_"+row).val("");            
		$("#total_"+row).val("");
  
		// remove check if product name is selected
		// var tableProductLength = $("#productTable tbody tr").length;     
		// for(x = 0; x < tableProductLength; x++) {
		//  var tr = $("#productTable tbody tr")[x];
		//  var count = $(tr).attr('id');
		//  count = count.substring(3);
  
		//  var productValue = $("#productName"+row).val()
  
		//  if($("#productName"+count).val() == "") {         
		//    $("#productName"+count).find("#changeProduct"+productId).removeClass('div-hide'); 
		//    console.log("#changeProduct"+count);
		//  }                     
		// } // /for
  
	  } else {
		$.ajax({
		  url: 'php_action/fetchSelectedProduct.php',
		  type: 'post',
		  data: {productId : productId},
		  dataType: 'json',
		  success:function(response) {
			// setting the rate value into the rate input field   	product_id, product_name,categories_id, product_HSN, product_code,unit_id,product_saleprice,
			$("#productName_"+row).val(productId);
			$("#productName_"+row).change();
			//$("#productCode_"+row).val(productId);
			//$("#productName_"+row).change();
			$("#price_"+row).val(response.product_saleprice);
			$("#quantity_"+row).val(1);

				getGstData(response.gst_id,row);
			//$("#gst_"+row).val(response.gst_id);    
			$("#gstAmt_"+row).val(response.product_gstAmt);
			$("#gstAmtValue_"+row).val(response.product_gstAmt);
		//	$("#gstAmt_"+row).val(response.product_gstAmt);
			
			var total = Number(response.product_saleprice) * 1;
			total = total.toFixed(2);
			$("#total_"+row).val(total);
			$("#totalValue_"+row).val(total);
		
			
			subAmount();
		
			//subAmount();
		  } // /success
		}); // /ajax function to fetch the product data 
	  }
		  
	} else {
	  alert('no row! please refresh the page');
	}
  } 

function getGstData(gst_Id,row){
	
		$.ajax({
		  url: 'php_action/fetchSelectedGst.php',
		  type: 'post',
		  data: {gst_Id : gst_Id},
		  dataType: 'json',
		  success:function(response) {
			// setting the rate value into the rate input field   	product_id, product_name,categories_id, product_HSN, product_code,unit_id,product_saleprice,
		
			
			$("#gst_"+row).val(response.gst_name);    
			//var gstPer= response.gst_per
		//	$("#gstAmt_"+row).val(response.gst_per);
			
		
			subAmount();
		  } // /success
		}); // /ajax function to fetch the product data 
	 
}

function getTotal(row = null) {
	if(row) {
	  var total = Number($("#totalValue_"+row).val()) * Number($("#quantity_"+row).val());
	  total = total.toFixed(2);
	  $("#total_"+row).val(total);

	  var gstAmt=  Number($("#gstAmtValue_"+row).val()) * Number($("#quantity_"+row).val());
	  gstAmt = gstAmt.toFixed(2);
	  $("#gstAmt_"+row).val(gstAmt);
	  subAmount();
  
	} else {
	  alert('no row !! please refresh the page');
	}
  }

function inWordshrk(amt){

var num1=amt.split(".");

var string1=inWords(num1[0]);
var string2;
//console.log(num1[0]+"is it?"+num1[1]);
if(num1[1]==00){
	//console.log("Conditon true");
	string2="Zero ";
}
else{
	string2=inWords(num1[1]);
}


var str=string1+"Rupees and "+ string2 + "paisa only";
//console.log(str);
//document.getElementById('words').innerHTML=str;
//document.getElementById('amtWords').innerHTML=str;
$("#amtWords").val(" ".str);
document.getElementById("amtWords").value = str;
}

  function inWords(num){

	var a = ['','one ','two ','three ','four ', 'five ','six ','seven ','eight ','nine ','ten ','eleven ','twelve ','thirteen ','fourteen ','fifteen ','sixteen ','seventeen ','eighteen ','nineteen '];
	var b = ['', '', 'twenty','thirty','forty','fifty', 'sixty','seventy','eighty','ninety'];
	//console.log("in worrds called");

	if ((num = num.toString()).length > 9) 
	return 'overflow';
    n = ('000000000' + num).substr(-9).match(/^(\d{2})(\d{2})(\d{2})(\d{1})(\d{2})$/);
    if (!n) 
	return; 
	var str = '';
    str += (n[1] != 0) ? (a[Number(n[1])] || b[n[1][0]] + ' ' + a[n[1][1]]) + 'crore ' : '';
    str += (n[2] != 0) ? (a[Number(n[2])] || b[n[2][0]] + ' ' + a[n[2][1]]) + 'lakh ' : '';
    str += (n[3] != 0) ? (a[Number(n[3])] || b[n[3][0]] + ' ' + a[n[3][1]]) + 'thousand ' : '';
    str += (n[4] != 0) ? (a[Number(n[4])] || b[n[4][0]] + ' ' + a[n[4][1]]) + 'hundred ' : '';
  	str += (n[5] != 0) ? ((str != '') ? '' : '') + (a[Number(n[5])] || b[n[5][0]] + ' ' + a[n[5][1]]) + '' : '';
	  //str += (n[5] != 0) ? ((str != '') ? 'and ' : '') + (a[Number(n[5])] || b[n[5][0]] + ' ' + a[n[5][1]]) + 'only ' : '';
  //  console.log(str);

	//document.getElementById('words').innerHTML=str;
	return str;
  }
var distotal=0;
function subAmount() {
	var tableProductLength = $(".itemRow").length;
	var totalSubAmount = 0;
	var total =0;
	var sgst=0;
	var qntyy=0;

//	console.log(tableProductLength);

	for(x = 1; x <= tableProductLength; x++) {
		sgst += (Number($("#gstAmt_"+x).val())/2);
	  total += Number($("#total_"+x).val());
	  qntyy += Number($("#quantity_"+x).val());
	  totalSubAmount += (Number($("#price_"+x).val()) * Number($("#quantity_"+x).val()) );
	//  console.log(qntyy);
	 // total = total.toFixed(2);

	 // totalSubAmount = Number(totalSubAmount) + Number($("#total"+count).val());
	} 
		total=total.toFixed(2);
	$("#subTotal").val(totalSubAmount.toFixed(2));
	$("#sgstAmt").val(sgst.toFixed(2));
	$("#cgstAmt").val(sgst.toFixed(2));
	$("#grandTotal").val(total);
	$("#totalQuantity").val(qntyy);
	distotal= total;
	/*
	if(discount()){
		$disPer = Number($("#disPer").val());
		$("#disAmt").val( (total * $disPer / 100).toFixed(2));
		discountAmt();
	}
*/
	//discountAmt();
	//discount();
	$disAmt = Number($("#disAmt").val());
	if($disAmt < total){
		$("#grandTotal").val( (total - $disAmt).toFixed(2) );

	}

	grandTotal();
	inWordshrk($("#grandTotal").val());
}

function grandTotal() {

}

function discount(){
	$disPer = Number($("#disPer").val());
	//console.log(isNaN($disPer));

	if(!isNaN($disPer) && $disPer<=100){
		console.log("Valid Discount");

		$("#disAmt").val( (distotal * $disPer / 100).toFixed(2));
	//	discountAmt();
		subAmount();

	}
	
}
function discountAmt(){

//	$disAmt = Number($("#disAmt").val());
$("#disPer").val("");
	
	subAmount();
}

function onlyNumberKey(evt) {
          
	// Only ASCII character in that range allowed
	var ASCIICode = (evt.which) ? evt.which : evt.keyCode
	if (ASCIICode > 31 && (ASCIICode < 48 || ASCIICode > 57))
		return false;
	return true;
}

function priceValidation(evt) {
          
	// Only ASCII character in that range allowed
	var charCode = (evt.which) ? evt.which : evt.keyCode
	if (charCode > 31 && (charCode != 46 &&(charCode < 48 || charCode > 57)))
		return false;
	return true;
}

function clearCustomer(){
	document.getElementById("customerID").style.visibility='hidden';
	document.getElementById("btnClear").style.visibility='hidden';
	$("#customerID").val("0");
	$("#customerName").val("");
	$("#customerMobile").val("");
	$("#customerEmail").val("");
	$("#customerAddress").val("");
}
function checkCustomer(){
	var mobilenumber=$("#customerMobile").val();
	//console.log(mobilenumber.length);
	if(mobilenumber.length>=10){
		//console.log("Inside if");
		$.ajax({
			url: 'php_action/fetchCustomer.php',
			type: 'post',
			data: {mobilenumber : mobilenumber},
			dataType: 'json',
			success:function(response) {
			
				//  console.log(response.customer_name);
			//	  $("#customerID").style.visibility(true);
				  document.getElementById("customerID").style.visibility='visible';
				  document.getElementById("btnClear").style.visibility='visible';
				  $("#customerID").val(response.customer_id);
				  $("#customerName").val(response.customer_name);
				  $("#customerEmail").val(response.customer_email);
				  $("#customerAddress").val(response.customer_address);
			
			
			} // /success
		  }); // /ajax function to fetch the product data 
		

	}
}

function doSubmit(){
	var tableProductLength = $(".itemRow").length;
	var amt =  $("#subTotal").val();
	var error= "";
//	console.log(tableProductLength);
	
	//console.log(tableProductLength);
	if(tableProductLength <= 0){
		alert("You need to add atleast one product");
		return false;
	}else if(amt == 0){
		alert("Add Product First");
		return false;
	}
	
	else
	{
		for(x = 1; x <= tableProductLength; x++) {
			if($("#total_"+x).val()==""){
				alert("Add Product First");
				return false;
			}
			
		}
		//alert("total  true");
		return true;
	}
	
}

function allProductCheck(){
	var tableProductLength = $(".itemRow").length;
	for(x = 1; x <= tableProductLength; x++) {
		if($("#total_"+x)==""){
			return false;
		}
	}

}




function calculateTotal(){
	var totalAmount = 0; 
	$("[id^='price_']").each(function() {
		var id = $(this).attr('id');
		id = id.replace("price_",'');
		var price = $('#price_'+id).val();
		var quantity  = $('#quantity_'+id).val();
		if(!quantity) {
			quantity = 1;
		}
		var total = price*quantity;
		$('#total_'+id).val(parseFloat(total));
		totalAmount += total;			
	});
	$('#subTotal').val(parseFloat(totalAmount));	
	var taxRate = $("#taxRate").val();
	var subTotal = $('#subTotal').val();	
	if(subTotal) {
		var taxAmount = subTotal*taxRate/100;
		$('#taxAmount').val(taxAmount);
		subTotal = parseFloat(subTotal)+parseFloat(taxAmount);
		$('#totalAftertax').val(subTotal);		
		var amountPaid = $('#amountPaid').val();
		var totalAftertax = $('#totalAftertax').val();	
		if(amountPaid && totalAftertax) {
			totalAftertax = totalAftertax-amountPaid;			
			$('#amountDue').val(totalAftertax);
		} else {		
			$('#amountDue').val(subTotal);
		}
	}
}



	
