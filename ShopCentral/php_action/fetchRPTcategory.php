<?php 	

require_once 'core.php';

$sql = "SELECT c.categories_id, c.categories_name, i.product_name, sum(i.product_qnty) as total from invoice_items i inner join product p on p.product_id = i.product_id inner join categories c on c.categories_id = p.categories_id group by i.product_name order by c.categories_id asc";
$result = $connect->query($sql);

//print_r($result4);
//$data = $result->fetch_all();
$data = $result->fetch_all();
$connect->close();

echo json_encode($data);