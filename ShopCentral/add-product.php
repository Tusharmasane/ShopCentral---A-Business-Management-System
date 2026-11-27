<?php
include('./layout/head.php');
include('./layout/connect.php');
?>
  
      <!-- Main panel start -->
 <div class="main-panel">
    <div class="content-wrapper">
    
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Add Product</h4>
           
                <div class="row">
                    <div class="col-md-6 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Product Details</h4>
               
                                <form class="forms-sample" method="POST" id="submitForm" action="php_action/createProduct.php" enctype="multipart/form-data">
                                   
                                    <div class="form-group">
                                        <label>Product Name</label>
                                        <input type="input" class="form-control p-input" id="productName" name="productName" placeholder="Product Name" required="">
                                    </div>
                                    <div class="form-group">
                                        <label>Category</label>
                                        <select class="form-control" id="categoryID" name="categoryID" required="">
                                            
                                            <?php 
                                             $sql = "SELECT categories_id, categories_name FROM categories";
                                            $result = $connect->query($sql);
                                            while($row = $result->fetch_array()) {
                                            echo "<option value='".$row[0]."'>".$row[1]."</option>";
                                            }  
                                                ?>

                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Product HSN</label>
                                        <input type="input" class="form-control p-input" id="productHSN" name="productHSN" placeholder="Product HSN">
                                    </div>
                                    <div class="form-group">
                                        <label>Product Code</label>
                                        <input type="input" class="form-control p-input" id="productCode" name="productCode" placeholder="Product Code" required="">
                                    </div>
                                    <div class="form-group">
                                        <label>Unit</label>
                                        <select class="form-control" id="unitID" name="unitID" required="">
                                        <?php 
                                             $sql = "SELECT unit_id, unit_name,unit_short FROM unit";
                                            $result = $connect->query($sql);
                                            while($row = $result->fetch_array()) {
                                            echo "<option value='".$row[0]."'>".$row[1]."</option>";
                                            }  
                                                ?>
                                        </select>
                                    </div>
                                    
                             <!--   </form> -->
                            </div>
                        </div>
                    </div>


                    <div class="col-md-6 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Pricing</h4>
               
                              <!--  <form class="forms-sample"> -->
                                    <div class="form-group">
                                        <label>Sale Price</label>
                                        <input type="input" class="form-control p-input" id="productSalePrice" name="productSalePrice" placeholder="Sale Price" onkeypress="return priceValidation(event)" required="">
                                    </div>
                                    <div class="form-group">
                                        <label>Purchase Price</label>
                                        <input type="input" class="form-control p-input" id="productPurchasePrice" name="productPurchasePrice" onkeypress="return priceValidation(event)" placeholder="Purchase Price">
                                    </div>
                                    <div class="form-group">
                                        <label>Tax Rate</label>
                                        <select class="form-control" id="gstID" name="gstID">
                                            <?php 
                                             $sql = "SELECT gst_id, gst_name FROM gst";
                                            $result = $connect->query($sql);
                                            while($row = $result->fetch_array()) {
                                            echo "<option value='".$row[0]."'>".$row[1]."</option>";
                                             }  
                                                ?>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                
                </div>        
                   
        </div>
    </div>






<?php
include('./layout/footer.php');
?>