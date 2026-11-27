<?php 	

require_once 'core.php';

//$valid['success'] = array('success' => false, 'messages' => array());
$customerId = $_GET['id'];
if($_POST) {	
	$customerName = $_POST['customerName'];
	$customerMobile = $_POST['customerMobile'];
	$customerEmail = $_POST['customerEmail'];
	$customerAddress = $_POST['customerAddress'];
	
  //	$brandStatus = $_POST['categoriesStatus']; 
  //$categoriesId = $_POST['editCategoriesId'];

	$sql = "UPDATE customer SET customer_name = '$customerName',customer_mobile = '$customerMobile',customer_email = '$customerEmail' ,customer_address = '$customerAddress' WHERE customer_id = '$customerId'";

	if($connect->query($sql) === TRUE) {
	 	$valid['success'] = true;
		$valid['messages'] = "Successfully Updated";
		header('location:../customer.php');	
	} else {
	 	$valid['success'] = false;
	 	$valid['messages'] = "Error while updating the categories";
	}
	 
	$connect->close();

	echo json_encode($valid);
 
} // /if $_POST