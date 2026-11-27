
<?php
include('./layout/head.php');
include('./layout/connect.php');

$sql = "SELECT product_id, product_name, categories_id, product_code, product_saleprice, gst_id FROM product";
$result = $connect->query($sql);
?>

<!-- Main panel start -->
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="card card-rounded">
                <div class="card-body">
                    <h4 class="card-title card-title-dash">All Products</h4>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="btn-wrapper">
                        <a href="add-product.php" class="btn btn-primary text-white me-0"><i class="mdi mdi-plus-circle-outline"></i>&nbsp; Add Product</a>
                        </div>
                    </div>
</br>


                    <div class="table-responsive">
                        <table id="myTable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Product Name</th>
                                    <th>Product Code</th>
                                    <th>Category Name</th>
                                    <th>Sale Price</th>    
                                    <th>Tax Rate</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                                foreach ($result as $row) {

                                    $sql="SELECT * from categories where categories_id='".$row['categories_id']."'";
                                    $result1 = $connect->query($sql);
                                    $row1=$result1->fetch_assoc();
                                
                                
                                    $sql="SELECT * from gst where gst_id='".$row['gst_id']."'";
                                    $result2 = $connect->query($sql);
                                    $row2=$result2->fetch_assoc();
                            ?>
                                <tr>
                                    <td><?php echo $row['product_id'] ?></td>
                                    <td><?php echo $row['product_name'] ?></td>
                                    <td><?php echo $row['product_code'] ?></td>
                                    <td><?php echo $row1['categories_name'] ?></td>
                                    <td><?php echo $row['product_saleprice'] ?></td>
                                    <td><?php echo $row2['gst_name'] ?></td>
                                    <td>
                                    <a href="editproduct.php?id=<?php echo $row['product_id'] ?>"><button type="button" class="btn btn-primary btn-sm"><i class="mdi mdi-lead-pencil"></i></button></a>
                                    <a href="php_action/removeProduct.php?id= <?php echo $row['product_id'] ?>"><button type="button" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure to delete this record?')"><i class="mdi mdi-delete"></i></button></a>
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