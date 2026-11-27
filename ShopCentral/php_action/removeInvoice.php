<?php 	

require_once 'core.php';


$valid['success'] = array('success' => false, 'messages' => array());

//$productId = $_POST['productId'];
$invoice_id = $_GET['id'];
if($invoice_id) { 

 $sql = "DELETE FROM invoice WHERE invoice_id = {$invoice_id}";

 if($connect->query($sql) === TRUE) {
 	$valid['success'] = true;
	$valid['messages'] = "Successfully Removed";
	header('location:../invoice.php');		
 } else {
 	$valid['success'] = false;
 	$valid['messages'] = "Error while remove the brand";
 }
 
 $connect->close();

 echo json_encode($valid);
 
} // /if $_POST