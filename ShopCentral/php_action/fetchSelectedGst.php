<?php 	

require_once 'core.php';

$gstId = $_POST['gst_Id'];

$sql = "SELECT * FROM gst WHERE gst_id = $gstId";
$result = $connect->query($sql);


if($result->num_rows > 0) { 
 $row = $result->fetch_array();
} // if num_rows


$connect->close();

echo json_encode($row);