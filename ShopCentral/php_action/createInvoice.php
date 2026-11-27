<?php 	

require_once 'core.php';

$valid['success'] = array('success' => false, 'messages' => array());

        if($_POST) {	

          //   print_r($_POST);
                      //  echo  "  ".$_POST['words1'];

              
                $customerID = $_POST['customerID'];
                $customerName = $_POST['customerName'];
                $customerMobile = $_POST['customerMobile'];
                $customerEmail = $_POST['customerEmail'];
                $customerAddress = $_POST['customerAddress'];
              //  echo $customerID;
                if ($customerID=="0") {
                               

                                $sql = "INSERT INTO customer (customer_name,customer_mobile,customer_email,customer_address) 
                                VALUES ('$customerName','$customerMobile','$customerEmail','$customerAddress')";

                                if($connect->query($sql) === TRUE) {
                                        $valid['success'] = true;
                                        $valid['messages'] = "Successfully Added";
                                        $customer_id = $connect->insert_id;
                                        
                                        //	header('location:fetchCategories.php');	
                                        //      header('location:../invoice.php');

                                } else {
                                        $valid['success'] = false;
                                        $valid['messages'] = "Error while adding the members";
                                }
                }
                  else{

                        $customer_id = $customerID ;
                        $sql = "UPDATE customer SET customer_name = '$customerName',customer_mobile = '$customerMobile',customer_email = '$customerEmail' ,customer_address = '$customerAddress' WHERE customer_id = '$customer_id'";

                        if($connect->query($sql) === TRUE) {
                                $valid['success'] = true;
                                $valid['messages'] = "Successfully Added";
                              //  $customer_id = $connect->insert_id;
                                
                                //	header('location:fetchCategories.php');	
                                //      header('location:../invoice.php');

                        } else {
                                $valid['success'] = false;
                                $valid['messages'] = "Error while adding the members";
                        }
                        
                  }

           
             //   echo "New record created successfully. Last inserted ID is: " . $last_id;
           //  $categoriesName = $_POST['categoryName'];
 


         /* ------- Start -------- Inserting Invoice Data to invoice table  */
        // $invoiceDate = strtotime();
    
        
        $timestamp1 = str_replace('/', '-', $_POST['invoiceDate']);
        $timestamp = strtotime($timestamp1);
     
         $invoiceDate1 = date("Y-m-d H:i:s",$timestamp);
        
         $subTotal = $_POST['subTotal'];
         $sgstAmt = $_POST['sgstAmt'];
         $cgstAmt = $_POST['cgstAmt'];
       //  $igstAmt = $_POST['igstAmt'];
         $disPer = $_POST['disPer'];
         $disAmt = $_POST['disAmt'];
         $grandTotal = $_POST['grandTotal'];
         $totalQnty = $_POST['totalQuantity'];
         $AmtWords = $_POST['amtWords'];
       $sql1 = "INSERT INTO invoice (invoice_date,customer_id,totalQnty,subtotal,SGST,CGST,discount_per,discount_amt,grand_total,AmtWords) 
     VALUES ('$invoiceDate1','$customer_id','$totalQnty','$subTotal','$sgstAmt','$cgstAmt','$disPer','$disAmt','$grandTotal','$AmtWords')";
      
      if($connect->query($sql1) === TRUE) {
                $valid['success'] = true;
                $valid['messages'] = "Successfully Added";
                $invoice_id = $connect->insert_id;
                //    echo "succeess". $connect -> connect_error;
                //	header('location:fetchCategories.php');	
                //      header('location:../invoice.php');

        } else {
                $valid['success'] = false;
                $valid['messages'] = "Error while adding the data";
                echo "Errorr";
        }
        // echo "New record created successfully. Last inserted ID is: " . $invoice_id;

        /* --------- End --------- Inserting Invoice Data to invoice table  */


        /* --------- Start  --------- Getting Product Data  */



        /* ---------  End  ---------  Getting Product Data  */

        /* --------- Start --------- Inserting Invoice Items  */
                $arraySize = count( $_POST['productName']);
               
              //  $productName = $_POST['productName'];
        
                $quantity = $_POST['quantity'];
                $productID = $_POST['productName'];
              //  $productCode = $_POST['productName'];
                $productPrice = $_POST['price'];
                $productUnit = $_POST['unit'];
                $productGstPer = $_POST['gst'];
                $productGstAmt = $_POST['gstAmt'];
                $productAmt = $_POST['total'];
  
              //  echo $arraySize;
          for ($x = 0; $x < $arraySize; $x++) {
              //  echo '  '.$productID[$x];
                $sql5 =  "SELECT product_name, product_code FROM product WHERE product_id=$productID[$x]";
            //  echo $sql5;
           //   $result = $connect->query($sql4);
               $result = $connect->query($sql5);
               $data = mysqli_fetch_assoc($result);
               $productName= $data['product_name'];
               $productCode= $data['product_code'];


                     
                $sql3="INSERT INTO invoice_items (invoice_id,product_id,product_code,product_name,product_qnty,product_price,product_unit,product_gstPer,product_gstAmt,product_Amt) 
                   VALUES ('$invoice_id','$productID[$x]','$productCode','$productName','$quantity[$x]','$productPrice[$x]','$productUnit[$x]','$productGstPer[$x]','$productGstAmt[$x]','$productAmt[$x]')";
        

                if($connect->query($sql3) === TRUE) {
                        $valid['success'] = true;
                        $valid['messages'] = "Successfully Added";
                //	header('location:fetchCategories.php');	
                  header('location:../afterinvoice.php?id='.$invoice_id);
                       
                        } else {
                        $valid['success'] = false;
                        $valid['messages'] = "Error while adding the data";
                }                      

        }

         /*  --------- Ends --------- Inserting Invoice Items  */

        } 
    //    header('location:../invoice.php');

?>

