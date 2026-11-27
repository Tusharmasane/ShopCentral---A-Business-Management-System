<?php
include('./layout/connect.php');
$invoiceID = $_GET['id'];

$sql = "SELECT * FROM invoice WHERE invoice_id=$invoiceID";
$result = $connect->query($sql);
$data = mysqli_fetch_assoc($result);

$invoiceDate = date("d/m/Y", strtotime($data['invoice_date']));
$subTotal = $data['subtotal'];
$sgstAmt = $data['SGST'];
$cgstAmt = $data['CGST'];
//$igstAmt = $data['IGST'];
$disPer = $data['discount_per'];
$disAmt = $data['discount_amt'];
$grandTotal = $data['grand_total'];
$totalQnty = $data['totalQnty'];
$AmtWords = $data['AmtWords'];
$customerID = $data['customer_id'];
$totalPrice=0;
$totalGstAmt=0;

$srno =0;
$sql1 = "SELECT * FROM invoice_items WHERE invoice_id=$invoiceID";
$result1 = $connect->query($sql1);

$sql2 = "SELECT * FROM customer WHERE customer_id=$customerID";
$result2 = $connect->query($sql2);
$data2 = mysqli_fetch_assoc($result2);
$customer_name = $data2['customer_name'];
$customer_mobile = $data2['customer_mobile'];
$customer_email = $data2['customer_email'];
$customer_address = $data2['customer_address'];



$output = '';
$output .='
<html>
    <head>
        <style>
            html, body {
               
}


            </style>
</head>
    <body>
<table width="100%" border="1" cellpadding="5" cellspacing="0">
<tr>
<td colspan="2" align="left" style="font-size:30px"><b> SHOP CENTRAL </b></td>
</tr>

<tr>
<td colspan="2" align="left" style="font-size:18px">

 Builing, <br/>13, New Rd, <br/> Vadodara, Gujarat 390015 
<br />
</td>
</tr>
<tr>
<td colspan="2" align="center" style="font-size:18px"><b>Invoice</b></td>
</tr>
<tr>
	<td colspan="2">
	<table width="100%" cellpadding="5">
	<tr>
	<td width="65%">
	To,<br />
	<b>RECEIVER (BILL TO)</b><br />';
	if($customer_name!=""){
		$output .='Customer Name : '.$customer_name.'<br /> ';
	}
	if($customer_mobile!=""){
		$output .='Mobile Number : '.$customer_mobile.'<br />';
	}
	if($customer_email!=""){
		$output .='Email ID : '.$customer_email.'<br />';
	}
	if($customer_address!=""){
		$output .='Address : '.$customer_address.'<br />';
	}
	
	
	$output .='	
	</td>
	<td width="35%">         
	Invoice No. : '.$invoiceID .'<br />
	Invoice Date : '.$invoiceDate.'<br />
	</td>
	</tr>
	</table>
	<br />
	<table width="100%" border="1" cellpadding="5" cellspacing="0">
	<tr>
	<th align="left">Sr No.</th>
	<th align="left">Code</th>
	<th align="left">Product Name</th>
	<th align="left">Quantity</th>
	<th align="left">Price/Unit</th>
    <th align="left" colspan="2">GST</th>
	<th align="left">Amount</th> 
	</tr>

	';
	foreach ($result1 as $row){
		$srno++;
		$output .='<tr>
		<td align="left">'.$srno.'</td>
		<td align="left">'.$row['product_code'].'</td>
		<td align="left">'.$row['product_name'].'</td>
		<td align="left">'.$row['product_qnty'].'</td>
		<td align="left">'.$row['product_price'].'</td>
		<td align="left"> '.$row['product_gstPer'].'</td> 
		<td align="left">'.$row['product_gstAmt'].'</td>   
		<td align="left">'.$row['product_Amt'] .'</td>  
		</tr>';
		$totalPrice+=(float)$row['product_price'];
		$totalGstAmt+=(float)$row['product_gstAmt'];

	}


	
	$output .='
    <tr>
	<td align="right" colspan="3"><b>Total</b></td>
	<td align="left"><b>'.$totalQnty.'</b></td>
    <td align="left"><b>'.$totalPrice.'</b></td>
    <td align="left"><b>-</b></td>
    <td align="left"><b>'.$totalGstAmt.'</b></td>
    <td align="left"></td>
	</tr>
	<tr>
	<td align="right" colspan="7"><b>Sub Total</b></td>
	<td align="left"><b>'.$totalPrice.'</b></td>
	</tr>
	<tr>
	<td align="right" colspan="7">SGST :</td>
	<td align="left">'.$sgstAmt.'</td>
	</tr>
	<tr>
	<td align="right" colspan="7">CGST : </td>
	<td align="left">'.$cgstAmt.'</td>
	</tr>
	<tr>
	<td align="right" colspan="7">Grand Total: </td>
	<td align="left">'.$grandTotal.'</td>
	</tr>
	<tr>
	<td align="right" colspan="8">'.$AmtWords.' </td>
	
	</tr>
	</table>
	</td>
	</tr>
	</table>
</table>
</body>
</html>';

$invoiceFileName = 'Invoice-'.$invoiceID.'.pdf';
require_once 'dompdf/src/Autoloader.php';
Dompdf\Autoloader::register();
use Dompdf\Dompdf;
$dompdf = new Dompdf();
$dompdf->loadHtml(html_entity_decode($output));
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream($invoiceFileName, array("Attachment" => false));

?>