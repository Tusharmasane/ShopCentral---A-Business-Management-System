<?php 	

require_once 'core.php';

$customer_mobile = $_POST['mobilenumber'];

$sql = "SELECT * FROM customer WHERE customer_mobile = $customer_mobile";
$result = $connect->query($sql);


if($result->num_rows > 0) { 
 $row = $result->fetch_array();
} // if num_rows


$connect->close();

echo json_encode($row);