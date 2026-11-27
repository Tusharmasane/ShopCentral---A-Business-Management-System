<?php 	

require_once 'core.php';

$year = $_POST['year'];

$sql = "SELECT sum(grand_total) as 'Total_Sales', MONTH(invoice_date) as 'Month'  FROM INVOICE WHERE YEAR(invoice_date) = $year group by MONTH(invoice_date)";

$result = $connect->query($sql);


//print_r($result4);
//$data = $result->fetch_all();
$data = $result->fetch_all();
$connect->close();

echo json_encode($data);