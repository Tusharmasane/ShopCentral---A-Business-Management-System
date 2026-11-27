<?php
include('./layout/head.php');
?>
  
      <!-- Main panel start -->
 <div class="main-panel">
    <div class="content-wrapper">
          
       <div class="row">
        <div class="card card-rounded">
            <div class="card-body">
                                
             <h4 class="card-title card-title-dash">Add Customer</h4>
             <h5 class="card-subtitle card-subtitle-dash">Customer Details</h5>
           
             <!-- <div  class="position-absolute end-0"> -->
              

             <br> 
              <form class="forms-sample" method="POST" id="submitForm" action="php_action/createCustomer.php" enctype="multipart/form-data">
               
                <div class="form-group">
                  <label>Customer Name</label>
                  <input type="input" class="form-control p-input" id="customerName" name="customerName" placeholder="Customer Name" required="">
                </div>
                <div class="form-group">
                  <label>Mobile Number</label>
                  <input type="input" class="form-control p-input" id="customerMobile" name="customerMobile" placeholder="Mobile Number">
                </div>
                <div class="form-group">
                  <label>Email ID</label>
                  <input type="input" class="form-control p-input" id="customerEmail" name="customerEmail" placeholder="Email ID">
                </div>
                <div class="form-group">
                  <label>Address</label>
                  <input type="input" class="form-control p-input" id="customerAddress" name="customerAddress" placeholder="Address">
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