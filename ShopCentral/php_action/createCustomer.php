<?php 	

require_once 'core.php';

$valid['success'] = array('success' => false, 'messages' => array());

if($_POST) {	
	
	$customerName = $_POST['customerName'];
	$customerMobile = $_POST['customerMobile'];
	$customerEmail = $_POST['customerEmail'];
	$customerAddress = $_POST['customerAddress'];
 	//$categoriesStatus = $_POST['categoriesStatus']; 

	$sql = "INSERT INTO customer (customer_name,customer_mobile,customer_email,customer_address) 
	VALUES ('$customerName','$customerMobile','$customerEmail','$customerAddress')";

	if($connect->query($sql) === TRUE) {
	 	$valid['success'] = true;
		$valid['messages'] = "Successfully Added";
	//	echo mysqli_insert_id($sql);
	//	header('location:fetchCategories.php');	
		header('location:../customer.php');
	
	} else {
	 	$valid['success'] = false;
	 	$valid['messages'] = "Error while adding the members";
	}

	$connect->close();

	echo json_encode($valid);
 
} // /if $_POST