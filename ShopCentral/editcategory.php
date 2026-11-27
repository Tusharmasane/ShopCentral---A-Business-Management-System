<?php 
include('./layout/head.php');
include('./layout/connect.php');

    $sql="SELECT * from categories where  categories_id='".$_GET['id']."'";
    $result=$connect->query($sql)->fetch_assoc();  
?>    
 
      <!-- Main panel start -->
<div class="main-panel">
  <div class="content-wrapper">        
       <div class="row">
        <div class="card card-rounded">
            <div class="card-body">
                                
             <h4 class="card-title card-title-dash">Update Catregory</h4>
             <h5 class="card-subtitle card-subtitle-dash">Product Categories</h5>
           
             <!-- <div  class="position-absolute end-0"> -->
              

             <br> <br>
              <form class="forms-sample" method="POST" id="submitForm" action="php_action/editCategories.php?id=<?php echo $_GET['id'];?>" enctype="multipart/form-data">
                <div class="form-group">
                  <label>Category ID</label>
                  <input type="input" class="form-control p-input" id="categoryID"  placeholder="Category ID" value="<?php echo $result['categories_id']?>" disabled>
                </div>
                <div class="form-group">
                  <label>Category Name</label>
                  <input type="input" required="" class="form-control p-input" id="categoryName" name="categoryName" value="<?php echo $result['categories_name']?>" placeholder="Category Name">
                </div>
                <div class="col-12">
                  <button type="submit" class="btn btn-primary">Update</button>
                </div>
                </form>
            </div>
          </div>
      </div>
              



     

<?php
include('./layout/footer.php');
?>