
<?php
include('./layout/head.php');
include('./layout/connect.php');

$sql = "SELECT invoice_id, invoice_date, customer_id, totalQnty, grand_total FROM invoice";
$result = $connect->query($sql);
?>

<!-- Main panel start -->
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="card card-rounded">
                <div class="card-body">
                    <h4 class="card-title card-title-dash">All Invoices</h4>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="btn-wrapper">
                        <a href="add-invoice.php" class="btn btn-primary text-white me-0"><i class="mdi mdi-plus-circle-outline"></i>&nbsp; Add Invoice</a>
                        </div>
                    </div>
                    </br>



                    <div class="table-responsive">
                        <table id="myTable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Invoice No</th>
                                    <th>Invoice Date</th>
                                    <th>Customer Name</th>
                                    <th>Total Quantity</th>
                                    <th>Grand Total</th>    
                                    
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                                foreach ($result as $row) {

                                    $sql="SELECT customer_name from customer where customer_id='".$row['customer_id']."'";
                                    $result1 = $connect->query($sql);
                                    $row1=$result1->fetch_assoc();
                                 //   print_r($row1);
                                
                                  
                            ?>
                                <tr>
                                    <td><?php echo $row['invoice_id'] ?></td>
                                    <td><?php echo date("d/m/Y", strtotime($row['invoice_date']));  ?></td>
                                    <td><?php echo  $row1['customer_name'] ?> </td>
                                    <td><?php echo $row['totalQnty'] ?></td>
                                    <td><?php echo $row['grand_total'] ?></td>
                                   
                                    <td>
                                    <a href="printinvoice.php?id=<?php echo $row['invoice_id'] ?>" target="_blank"><button type="button" class="btn btn-primary btn-sm" ><i class="mdi mdi-printer"></i></button></a>
                                    <a href="php_action/removeInvoice.php?id= <?php echo $row['invoice_id'] ?>"><button type="button" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure to delete this record?')"><i class="mdi mdi-delete"></i></button></a>
                                    </td>
                                </tr>
                                <?php } ?>
                                
                            </tbody>
                        </table>
                    </div>


                </div>
            </div>
        </div>


        


<?php
include('./layout/footer.php');
?>