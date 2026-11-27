
<?php
include('./layout/head.php');
include('./layout/connect.php');

$sql = "SELECT categories_id, categories_name FROM categories";
$result = $connect->query($sql);
//echo ("data collected");
?>

<!-- Main panel start -->
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="card card-rounded">
                <div class="card-body">
                    <h4 class="card-title card-title-dash">All Catregories</h4>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="btn-wrapper">
                        <a href="add-category.php" class="btn btn-primary text-white me-0"><i class="mdi mdi-plus-circle-outline"></i>&nbsp; Add Category</a>
                        </div>
                    </div>

                    </br>

                    <div class="table-responsive">
                        <table class="table table-striped" id="myTable">
                            <thead>
                                <tr>
                                    <!-- <th>Category ID</th> -->
                                    <th>Category Name</th>
                                    <th>Action</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                                foreach ($result as $row) {
                            ?>
                                <tr>
                                    <!-- <td><?php// echo $row['categories_id'] ?></td> -->
                                    <td><?php echo $row['categories_name'] ?></td>
                                    <td>
                                    <a href="editcategory.php?id=<?php echo $row['categories_id'] ?>"><button type="button" class="btn btn-primary btn-sm"><i class="mdi mdi-lead-pencil"></i></button></a>
                                    <a href="php_action/removeCategories.php?id= <?php echo $row['categories_id'] ?>"><button type="button" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure to delete this record?')"><i class="mdi mdi-delete"></i></button></a>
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