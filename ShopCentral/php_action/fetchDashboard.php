<?php 	

require_once 'core.php';

$sql = "SELECT product_id FROM product";
$result = $connect->query($sql);
$sql = "SELECT categories_id FROM categories";
$result2 = $connect->query($sql);
$sql = "SELECT customer_id FROM customer";
$result3 = $connect->query($sql);


//print_r($result4);
//$data = $result->fetch_all();
$data= array (mysqli_num_rows($result),mysqli_num_rows($result2),mysqli_num_rows($result3)) ;
$connect->close();

echo json_encode($data);