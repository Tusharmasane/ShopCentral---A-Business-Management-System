<?php 	

require_once 'core.php';

$valid['success'] = array('success' => false, 'messages' => array());

if($_POST) {	
	
	$categoriesName = $_POST['categoryName'];
 	//$categoriesStatus = $_POST['categoriesStatus']; 

	$sql = "INSERT INTO categories (categories_name) 
	VALUES ('$categoriesName')";

	if($connect->query($sql) === TRUE) {
	 	$valid['success'] = true;
		$valid['messages'] = "Successfully Added";
		$last_id = $connect->insert_id;
		echo "New record created successfully. Last inserted ID is: " . $last_id;
	//	header('location:fetchCategories.php');	
		header('location:../categories.php');
	
	} else {
	 	$valid['success'] = false;
	 	$valid['messages'] = "Error while adding the members";
	}

	$connect->close();

	echo json_encode($valid);
 
} // /if $_POST