<?php
include('./layout/head.php');
//include('./layout/connect.php');

?>
  
      <!-- Main panel start -->
 <div class="main-panel">
    <div class="content-wrapper">
          
       <div class="row">
        <div class="card card-rounded">
            <div class="card-body">
                                
             <h4 class="card-title card-title-dash">Add Catregory</h4>
             <h5 class="card-subtitle card-subtitle-dash">Product Categories</h5>
           
             <!-- <div  class="position-absolute end-0"> -->
              

             <br> <br>
              <form class="forms-sample" method="POST" id="submitForm" action="php_action/createCategories.php" enctype="multipart/form-data">
                
                <div class="form-group">
                  <label>Category Name</label>
                  <input type="input" class="form-control p-input" id="categoryName" name="categoryName" placeholder="Category Name" required="">
                </div>
                <div class="col-12">
                  <button type="submit" class="btn btn-primary">Submit</button>
                </div>
                </form>
            </div>
          </div>
      </div>
              



     

<?php
include('./layout/footer.php');
?>