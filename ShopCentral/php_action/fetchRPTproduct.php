<?php 	

require_once 'core.php';

$sql = "SELECT p.product_id, p.product_name, sum(p.product_qnty) as total from invoice_items p group by p.product_id ORDER BY total DESC";
$result = $connect->query($sql);

//print_r($result4);
//$data = $result->fetch_all();
$data = $result->fetch_all();
$connect->close();

echo json_encode($data);