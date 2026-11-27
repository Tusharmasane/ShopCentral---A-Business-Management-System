<?php
include('./layout/head.php');
include('./layout/connect.php');


//echo "Today is " .date("Y/m/d") . "<br>";
?>

<style>
.hrktable
{
  border: 1px solid black;
}

</style>


      <!-- Main panel start -->
 <div class="main-panel">
    <div class="content-wrapper">
    
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">New Invoice</h4>
           
                 
            <form class="" action="./php_action/createInvoice.php" onSubmit="return doSubmit();" method="POST">

            <div class="row">
                    <div class="col-md-12 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Invoice Details</h4>
               
                                <form class="forms-sample" autocomplete="off"  id="submitForm" action="./php_action/createInvoice.php" method="POST">
                                 
                                    <div class="form-group">
                                        <label>Invoice Date</label>
                                        <input type="text" class="form-control" id="invoiceDate" name="invoiceDate" placeholder="dd-mm-yyyy" value="" autocomplete="off" />
                                       
                                    </div>
                                                  
                             <!--   </form> -->
                            </div>
                            <div class="card-body">
                                <h4 class="card-title">Customer Details</h4>
               
                              <!--  <form class="forms-sample"> -->
                                    
                                    <div class="form-group">
                                      
                                        <input type="input" class="form-control p-input" id="customerID" name="customerID" placeholder="Customer ID" value="0" style="visibility:hidden"  autocomplete="off" readonly>
                                    </div>

                                    <div class="form-group">
                                        <label>Customer Name</label>
                                        <input type="input" class="form-control p-input" id="customerName" name="customerName" placeholder="Customer Name" autocomplete="off" required="">
                                    </div>
                                    <div class="form-group">
                                        <label>Mobile Number</label>
                                        <input type="input" class="form-control p-input" id="customerMobile" oninput="checkCustomer()" name="customerMobile"  placeholder="Mobile Number"  onkeypress="return onlyNumberKey(event)" autocomplete="off">
                                    </div>
                                    <div class="form-group">
                                        <label>Email ID</label>
                                        <input type="email" class="form-control p-input" id="customerEmail" name="customerEmail" placeholder="Email ID" autocomplete="off">
                                    </div>
                                    <div class="form-group">
                                        <label>Address</label>
                                        <input type="input" class="form-control p-input" id="customerAddress" name="customerAddress" placeholder="Address" autocomplete="off">
                                    </div>
                                    <div class="form-group">
                                        
                                    <button class="btn btn-primary btn-rounded" id="btnClear" name="btnClear" type="button" onclick="clearCustomer()" style="visibility:hidden"> Clear</button>
                                    </div>
                                    
                            <!--    </form> -->
                            </div>
                        </div>
                        
                    </div>
                   
                
            </div>

                <div class="row">
                    <div class="card card-rounded">
                        <div class="card-body">
                            <div class="row">
                            
			                  	<div class="btn-wrapper">
                                      <!--form-control -->
                                  
                               
                                    <button class="btn btn-success btn-md btn-rounded" id="addRows" type="button" onclick="addRow()"><i class="mdi mdi-plus-circle"></i> Add</button>
					                <button class="btn btn-danger btn-md btn-rounded" id="removeRows" type="button"> <i class="mdi mdi-delete-forever"></i> Delete</button>
				                </div>
                                
			                </div>
                            <div class="row">
                            <h4 class="card-title card-title-dash">Products</h4>
                                    <table class="hrktable" id="invoiceItem">	
					                	<thead>
                                            <tr class="hrktable">
					                		<th width="1%" class="hrktable"><input id="checkAll" class="form-check-input" type="checkbox"></th>
				                			<th width="10%" class="hrktable">Code</th>
				                			<th width="40%" class="hrktable">Product Name</th>
				                			<th width="10%" class="hrktable">Qnty</th>
				                  			<th width="9%" class="hrktable">Price/Unit</th>						
                                            <th width="15%" class="hrktable">GST</th>
                                            <th width="15%" class="hrktable">Amount</th>
                                            </tr>
                                           
                                        </thead>
                                        <tbody>							
				                		<tr class="hrktable">
				                			<td><input class="itemRow" type="checkbox"></td>
				                			<td class="hrktable">
                                                <select class="js-example-basic-single w-100" name="productCode[]" id="productCode_1" onchange="getProductDataByCode(1)" >                                         
                                                    <option value="">~~SELECT~~</option>
                                                    <?php
                                                        $productSql = "SELECT * FROM product";
                                                        $row;
                                                        $productData = $connect->query($productSql);
                                                            while($row = $productData->fetch_array()) {                     
                                                            echo "<option value='".$row['product_id']."' id='productCode".$row['product_id']."'>".$row['product_code']."</option>";
                                                            } // /while 
                                                    ?>
                                                </select> 
                                        
                                            </td>
                                            <td class="hrktable">    
                                            <select class="js-example-basic-single w-100" name="productName[]" id="productName_1" onchange="getProductData(1)" >                                         
                                            <option value="">~~SELECT~~</option>
                                                    <?php
                                                             $productSql = "SELECT * FROM product";
                                                             $productData = $connect->query($productSql);
                                                                 while($row = $productData->fetch_array()) {                
                                                            echo "<option value='".$row['product_id']."' id='changeProduct".$row['product_id']."'>".$row['product_name']."</option>";
                                                                 }// /while 
                                                    ?>
                                                </select> 	</td>		
					                		<td class="hrktable"><input type="number" name="quantity[]" id="quantity_1" min="1" onchange="getTotal(1)" class="form-control" autocomplete="off"></td>
					                		<td class="hrktable"><input type="text" name="price[]" id="price_1" class="form-control" autocomplete="off" readonly>
                                                <input type="text" name="unit[]" id="unit_1" class="form-control" autocomplete="off" readonly>
                                            </td>
                                            <td class="hrktable"><input type="text" name="gst[]" id="gst_1" class="form-control" autocomplete="off" readonly> 
                                           <input type="text" name="gstAmt[]" id="gstAmt_1" class="form-control" autocomplete="off" readonly>
                                           <input type="hidden" name="gstAmtValue[]" id="gstAmtValue_1" class="form-control" autocomplete="off">
                                            </td>
                                            
					                		<td class="hrktable"><input type="text" name="total[]" id="total_1" class="form-control" autocomplete="off" required="" readonly>
                                            <input type="hidden" name="totalValue[]" id="totalValue_1" class="form-control" autocomplete="off">
                                            </td>
					                	</tr>
                                        </tbody>						
					                </table>  
                            </div>
                        </div>
                    </div>
                </div>   
               
                <div class="form-group">
                   <!-- <hr style="border-top: 8px solid #bbb; border-radius: 5px;"> -->
                </div>
                <div class="row">
                    <div class="col-md-6 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                            <label><strong>Total Quantity :</strong></label>
                            <input type="text" class="form-control" name="totalQuantity" id="totalQuantity" placeholder="Total Quantity" readonly>
                            <br>
                                <label><strong>Sub total :</strong></label>
                                    <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"> &#8377</span>
                                            </div>
                                                <input type="text" class="form-control" name="subTotal" id="subTotal" placeholder="Sub Total" readonly>
                                    </div> <br>
                                    <h4>GST</h4>
                                    <div class="form-group row">
                                        <label><strong>SGST :</strong></label>
                                           
                                            <div class="col">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">&#8377</span>
                                                    </div>
                                                        <input type="text" class="form-control" name="sgstAmt" id="sgstAmt" placeholder="Amount" readonly>
                                                </div>
                                            </div>
                                    </div>
                                    <div class="form-group row">
                                        <label><strong>CGST : </strong></label>
                                           
                                            <div class="col">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">&#8377</span>
                                                    </div>
                                                        <input type="text" class="form-control"  name="cgstAmt" id="cgstAmt" placeholder="Amount" readonly>
                                                </div>
                                            </div>
                                    </div>
                                   
                            </div> 
                             <!-- // end card body  -->
                        </div>
                    </div>
                    <div class="col-md-6 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <label><strong> Discount</strong></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">%</span>
                                        </div>
                                            <input type="text" class="form-control" name="disPer" id="disPer" onkeypress="return priceValidation(event)" placeholder="Type Discount %" >
                                            <p id="error"> </p>
                                            <div class="input-group-append">
                                                <button class="btn btn-sm btn-primary" type="button" onclick="discount()" >Apply</button>
                                            </div>
                                    </div>
                                        <br>
                                    <label>Discount Amount</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">&#8377</span>
                                        </div>
                                            <input type="text" class="form-control" oninput="discountAmt()" onkeypress="return priceValidation(event)" name="disAmt" id="disAmt" placeholder="Amount">
                                    </div>
                                        <br>
                                    <label><strong> Grand Total</strong></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">&#8377</span>
                                        </div>
                                            <input type="text" class="form-control" name="grandTotal" id="grandTotal" placeholder="Grand Total" readonly>
                                          
                                    </div>
                                        <br>
                                    <div class="form-group">
                                        <h5> <strong> Amount in Words </strong> <h5>
                                            
                                            <input type="text" class="form-control" name="amtWords" id="amtWords" placeholder="Amount In Words" readonly>
                                            <p id="words"></p>
                                    </div>
                                </div>
                            <!-- // end card body  -->
                        </div> 
                    </div> 
                </div>             
                
                    
                 </div>
          
				<div class="col-12">
                <button type="submit" class="btn btn-primary btn-lg" id="submit" name="submit" >Submit</button>
                <!-- <a href="printinvoice.php" class="btn btn-primary btn-lg" target="_blank">Print</a> -->
                </div> 
                                
                 </form>
                
        </div>
    </div>


<?php
include('./layout/footer.php');
?>

  