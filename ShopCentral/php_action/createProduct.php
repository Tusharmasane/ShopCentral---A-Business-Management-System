<?php 	

require_once 'core.php';

//$valid['success'] = array('success' => false, 'messages' => array());

if($_POST) {	

  $productName 		= $_POST['productName'];
  $categoryID 		= $_POST['categoryID'];
  $productHSN 		= $_POST['productHSN'];
  $productCode 		= $_POST['productCode'];
  $unitID 			= $_POST['unitID'];
  $productSalePrice 	= $_POST['productSalePrice'];
  $productPurchasePrice 	= $_POST['productPurchasePrice'];
  $gstID 		= $_POST['gstID'];
  

  $sqlGst = "SELECT * FROM gst WHERE gst_id='$gstID'";
  $result = $connect->query($sqlGst);
  if($result->num_rows > 0) { 
	$row = $result->fetch_array();
   } 
   
  $gstPer= $row['gst_per'];
  $actualPrice;
$gstAmt;
   if($gstPer== '5'){
	$actualPrice=((int)$productSalePrice)/1.05;
	$gstAmt=(int)$productSalePrice-$actualPrice;
   }
   elseif($gstPer=='12'){
	$actualPrice=((int)$productSalePrice)/1.12;
	$gstAmt=(int)$productSalePrice-$actualPrice;
   }
   elseif($gstPer=='0'){
	$actualPrice=((int)$productSalePrice)/1.00;
	$gstAmt=(int)$productSalePrice-$actualPrice;
   }
   elseif($gstPer=='0.25'){
	$actualPrice=((int)$productSalePrice)/1.0025;
	$gstAmt=(int)$productSalePrice-$actualPrice;
   }
   elseif($gstPer=='3'){
	$actualPrice=((int)$productSalePrice)/1.03;
	$gstAmt=(int)$productSalePrice-$actualPrice;
   }
   elseif($gstPer=='18'){
	$actualPrice=((int)$productSalePrice)/1.18;
	$gstAmt=(int)$productSalePrice-$actualPrice;
   }
   elseif($gstPer=='28'){
	$actualPrice=((int)$productSalePrice)/1.28;
	$gstAmt=(int)$productSalePrice-$actualPrice;
   }
	
 	$actualPrice=round($actualPrice,2);
	$gstAmt=round($gstAmt,2);
	$sgst = $gstAmt/2;
	$sgst =round($sgst,2);


	
				$sql = "INSERT INTO product (product_name, categories_id, product_HSN, product_code, unit_id, product_saleprice, product_purchaseprice, gst_id, product_actualPrice, product_gstPer, product_gstAmt, product_sgst, product_cgst) 
				VALUES ('$productName', '$categoryID', '$productHSN', '$productCode', '$unitID', '$productSalePrice', '$productPurchasePrice','$gstID','$actualPrice','$gstPer','$gstAmt','$sgst','$sgst')";

				if($connect->query($sql) === TRUE) {
					$valid['success'] = true;
					$valid['messages'] = "Successfully Added";
					header('location:../product.php');	
				} 
				else {
					echo("erroor");
					$valid['success'] = false;
					$valid['messages'] = "Error while adding the members";
					header('location:../add-Product.php');
				}

	$connect->close();

	echo json_encode($valid);
 
} // /if $_POST