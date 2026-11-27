<?php 
include('./layout/head.php');
include('./layout/connect.php');

    $sql="SELECT * from customer where  customer_id='".$_GET['id']."'";
    $result=$connect->query($sql)->fetch_assoc();  
?>    
 
      <!-- Main panel start -->
      <div class="main-panel">
    <div class="content-wrapper">
          
       <div class="row">
        <div class="card card-rounded">
            <div class="card-body">
                                
             <h4 class="card-title card-title-dash">Update Custopmer</h4>
             <h5 class="card-subtitle card-subtitle-dash">Customer Details</h5>
           
             <!-- <div  class="position-absolute end-0"> -->
              

             <br> <br>
              <form class="forms-sample" method="POST" id="submitForm" action="php_action/editCustomer.php?id=<?php echo $_GET['id'];?>" enctype="multipart/form-data">
              <div class="form-group">
                  <label>Customer ID</label>
                  <input type="input" class="form-control p-input" id="customerID" name="customerID" value="<?php echo $result['customer_id']?>" placeholder="Customer ID" disabled>
                </div>
                <div class="form-group">
                  <label>Customer Name</label>
                  <input type="input" class="form-control p-input" id="customerName" name="customerName" value="<?php echo $result['customer_name']?>" placeholder="Customer Name" required="">
                </div>
                <div class="form-group">
                  <label>Mobile Number</label>
                  <input type="input" class="form-control p-input" id="customerMobile" name="customerMobile" value="<?php echo $result['customer_mobile']?>" placeholder="Mobile Number">
                </div>
                <div class="form-group">
                  <label>Email ID</label>
                  <input type="input" class="form-control p-input" id="customerEmail" name="customerEmail" value="<?php echo $result['customer_email']?>" placeholder="Email ID">
                </div>
                <div class="form-group">
                  <label>Address</label>
                  <input type="input" class="form-control p-input" id="customerAddress" name="customerAddress" value="<?php echo $result['customer_address']?>" placeholder="Address">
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