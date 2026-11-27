<?php 
include('./layout/head.php');
include('./layout/connect.php');
    $sql="SELECT * from product where product_id='".$_GET['id']."'";
    $result=$connect->query($sql)->fetch_assoc();  
?>    
 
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
               
                                <form class="forms-sample" method="POST" id="submitForm" action="php_action/editProduct.php?id=<?php echo $_GET['id'];?>" enctype="multipart/form-data">
                                    <div class="form-group">
                                        <label>Product ID</label>
                                        <input type="input" class="form-control p-input" id="productID" name="productID" value="<?php echo $result['product_id']?>" placeholder="Product ID" disabled>
                                    </div>
                                    <div class="form-group">
                                        <label>Product Name</label>
                                        <input type="input" class="form-control p-input" id="productName" name="productName" value="<?php echo $result['product_name']?>" placeholder="Product Name" required="">
                                    </div>
                                    <div class="form-group">
                                        <label>Category</label>
                                        <select class="form-control" id="categoryID" name="categoryID">
                                            
                                            <?php 
                                             $sql = "SELECT categories_id, categories_name FROM categories";
                                            $result1 = mysqli_query($connect, $sql);
                                            while ($row = mysqli_fetch_assoc($result1)){
                                          //  echo "<option value='".$row[0]."'>".$row[1]."</option>";
                                          ?>
                                          <option value="<?php echo $row['categories_id']; ?>"<?php if($result['categories_id']==$row['categories_id']){echo "selected";}?>><?php echo $row['categories_name']; ?></option>";
                                          <?php   }                    
                                          ?>

                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Product HSN</label>
                                        <input type="input" class="form-control p-input" id="productHSN" name="productHSN" value="<?php echo $result['product_HSN']?>" placeholder="Product HSN">
                                    </div>
                                    <div class="form-group">
                                        <label>Product Code</label>
                                        <input type="input" class="form-control p-input" id="productCode" name="productCode" value="<?php echo $result['product_code']?>" placeholder="Product Code">
                                    </div>
                                    <div class="form-group">
                                        <label>Unit</label>
                                        <select class="form-control" id="unitID" name="unitID">
                                        <?php 
                                             $sql = "SELECT unit_id, unit_name,unit_short FROM unit";
                                            $result2 = $connect->query($sql);
                                            while($row = $result2->fetch_array()) { ?>
                                             <option value="<?php echo $row['unit_id']; ?>"<?php if($result['unit_id']==$row['unit_id']){echo "selected";}?>><?php echo $row['unit_name']; ?></option>";
                                          <?php   }                    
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
                                        <input type="input" class="form-control p-input" id="productSalePrice" name="productSalePrice" value="<?php echo $result['product_saleprice']?>" placeholder="Sale Price">
                                    </div>
                                    <div class="form-group">
                                        <label>Purchase Price</label>
                                        <input type="input" class="form-control p-input" id="productPurchasePrice" name="productPurchasePrice" value="<?php echo $result['product_purchaseprice']?>" placeholder="Purchase Price">
                                    </div>
                                    <div class="form-group">
                                        <label>Tax Rate</label>
                                        <select class="form-control" id="gstID" name="gstID">
                                            <?php 
                                             $sql = "SELECT gst_id, gst_name FROM gst";
                                            $result3 = $connect->query($sql);
                                            while($row = $result3->fetch_array()) { ?>
                                             <option value="<?php echo $row['gst_id']; ?>"<?php if($result['gst_id']==$row['gst_id']){echo "selected";}?>><?php echo $row['gst_name']; ?></option>";
                                          <?php   }                    
                                          ?>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary">Update</button>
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