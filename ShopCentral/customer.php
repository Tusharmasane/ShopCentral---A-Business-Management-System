
<?php
include('./layout/head.php');
include('./layout/connect.php');

$sql = "SELECT customer_id, customer_name, customer_mobile, customer_email, customer_address FROM customer";
$result = $connect->query($sql);
?>

<!-- Main panel start -->
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="card card-rounded">
                <div class="card-body">
                    <h4 class="card-title card-title-dash">All Customers</h4>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="btn-wrapper">
                        <a href="add-customer.php" class="btn btn-primary text-white me-0"><i class="mdi mdi-plus-circle-outline"></i>&nbsp; Add Customer</a>
                        </div>
                    </div>
                    </br>


                    <div class="table-responsive">
                        <table id="myTable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Customer Name</th>
                                    <th>Mobile Number</th>
                                    <th>Email ID</th>    
                                    <th>Address</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                                foreach ($result as $row) {
                            ?>
                                <tr>
                                    <td><?php echo $row['customer_id'] ?></td>
                                    <td><?php echo $row['customer_name'] ?></td>
                                    <td><?php echo $row['customer_mobile'] ?></td>
                                    <td><?php echo $row['customer_email'] ?></td>
                                    <td><?php echo $row['customer_address'] ?></td>
                                    <td>
                                    <a href="editcustomer.php?id=<?php echo $row['customer_id'] ?>"><button type="button" class="btn btn-primary btn-sm"><i class="mdi mdi-lead-pencil"></i></button></a>
                                    <a href="php_action/removeCustomer.php?id= <?php echo $row['customer_id'] ?>"><button type="button" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure to delete this record?')"><i class="mdi mdi-delete"></i></button></a>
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