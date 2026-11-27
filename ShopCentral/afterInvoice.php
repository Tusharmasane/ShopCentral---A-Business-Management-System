<?php
include('./layout/head.php');
include('./layout/connect.php');
$invoiceID = $_GET['id'];

$sql = "SELECT * FROM invoice WHERE invoice_id=$invoiceID";
$result = $connect->query($sql);
$data = mysqli_fetch_assoc($result);

$invoiceDate = date("d/m/Y", strtotime($data['invoice_date']));
$subTotal = $data['subtotal'];
$sgstAmt = $data['SGST'];
$cgstAmt = $data['CGST'];
//$igstAmt = $data['IGST'];
$disPer = $data['discount_per'];
$disAmt = $data['discount_amt'];
$grandTotal = $data['grand_total'];
$totalQnty = $data['totalQnty'];
$AmtWords = $data['AmtWords'];
$customerID = $data['customer_id'];
$totalPrice=0;
$totalGstAmt=0;

$srno =0;
$sql1 = "SELECT * FROM invoice_items WHERE invoice_id=$invoiceID";
$result1 = $connect->query($sql1);

$sql2 = "SELECT * FROM customer WHERE customer_id=$customerID";
$result2 = $connect->query($sql2);
$data2 = mysqli_fetch_assoc($result2);
$customer_name = $data2['customer_name'];
$customer_mobile = $data2['customer_mobile'];
$customer_email = $data2['customer_email'];
$customer_address = $data2['customer_address'];



?>
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-sm-12">
                <div class="home-tab">
                <div class="d-sm-flex align-items-center justify-content-between border-bottom">
                 
                 <!-- Top Row before line -->
                </div>
                    <div class="tab-content tab-content-basic">
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview"> 
                            <div  class="row">
                                <div class="card card-rounded">
                                    <div class="card-body">
                                        <h3> Invoice Generated Successfully  <i class="mdi mdi-check-circle" style="color:green"></i>  </h3>
                                        <br>
                                        <h4> <?php echo("<strong> Invoice Number : </strong>".$invoiceID)  ?> </h4>
                                        <h6><strong>Customer Name : </strong><?php  echo ($customer_name) ?> </h6>
                                        <h6> <strong>Mobile Number : </strong> <?php  echo ($customer_mobile) ?></h6>
                                        <h6> <strong>Invoice Date : </strong> <?php  echo ($invoiceDate) ?></h6>
                                        <h6> <strong>Total Quantity : </strong><?php  echo ($totalQnty) ?></h6>

                                        <h6> <strong>Sub Total : </strong> <?php  echo ($subTotal) ?> </br>
                                        <h6> <strong>CGST : </strong> <?php  echo ($cgstAmt) ?></br>
                                        <h6> <strong>SGST : </strong><?php  echo ($sgstAmt) ?></br>
                                        <h6> <strong>Grand Total : </strong><?php  echo ($grandTotal) ?></br>
                                        <h6> <strong>Total in words: </strong><?php  echo ($AmtWords) ?></br> </br></br>


                                        <?php  ?>
                                        
                                        <a href="printinvoice.php?id=<?php echo $invoiceID ?>" class="btn btn-info btn-lg" target="_blank"><i class="mdi mdi-printer"> </i>Print</a>
                                        <a href="add-invoice.php" class="btn btn-info btn-lg" ><i class="mdi mdi-library-plus"> </i>New Invoice</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

 <script src="./layout/rptGST.js"></script>
<?php
include('./layout/footer.php');
?>