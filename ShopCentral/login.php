<?php
session_start();
//include('./layout/head.php');
  include('./layout/connect.php');
if(isset($_SESSION['userId'])) {
 //header('location:'.$store_url.'login.php');   
}
$errors = array();

if($_POST) {
  $username = $_POST['username'];
  $password = $_POST['password'];

    if(empty($username) || empty($password)) {
          if($username == "") {
            $errors[] = "Username is required";
            echo "username not";
          } 

          if($password == "") {
            $errors[] = "Password is required";
            echo "password not";
          }
    } else {
          $sql = "SELECT * FROM users WHERE username = '$username'";
          $result = $connect->query($sql);

          if($result->num_rows == 1) {
                  $password = md5($password);
              // exists
                  $mainSql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
                  $mainResult = $connect->query($mainSql);

                  if($mainResult->num_rows == 1) {
                  $value = $mainResult->fetch_assoc();
                  $user_id = $value['user_id'];

                  // set session
                  $_SESSION['userId'] = $user_id;
                  header('location:dashboard.php');	
                  }else{

                  }
          }else{


          }
        }
      }
    



//$_SESSION['userId'] = 1;

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>SHOP CENTRAL</title>
  <!-- plugins:css -->
  <link rel="stylesheet" href="vendors/feather/feather.css">
  <link rel="stylesheet" href="vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" href="vendors/typicons/typicons.css">
  <link rel="stylesheet" href="vendors/simple-line-icons/css/simple-line-icons.css">
  <link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">
  <!-- endinject -->
  <!-- Plugin css for this page -->
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="css/vertical-layout-light/style.css">
  <!-- endinject -->
  
</head>

<body>
  <div class="container-scroller">
    <div class="container-fluid page-body-wrapper full-page-wrapper">
      <div class="content-wrapper d-flex align-items-center auth px-0">
        <div class="row w-100 mx-0">
          <div class="col-lg-4 mx-auto">
            <div class="auth-form-light text-left py-5 px-4 px-sm-5">
              <div class="brand-logo">
                <img src="images/SHOPCENTRAL.png" alt="logo">
              </div>
              <h4>Hello! let's get started</h4>
              <h6 class="fw-light">Sign in to continue.</h6>
             
             <!-- -------------Form Starts here--------  -->
              <form id="login" name="login"  action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post" class="pt-3">
                <div class="form-group">
                  <input type="text" class="form-control form-control-lg" id="username" name="username" placeholder="Username">
                </div>
                <div class="form-group">
                  <input type="password" class="form-control form-control-lg" id="password" name="password" placeholder="Password">
                </div>
                <div class="mt-3">
                  <button type="submit" class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn">SIGN IN</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
      <!-- content-wrapper ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
  <!-- plugins:js -->
  <script src="vendors/js/vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <script src="vendors/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="js/off-canvas.js"></script>
  <script src="js/hoverable-collapse.js"></script>
  <script src="js/template.js"></script>
  <script src="js/settings.js"></script>
  <script src="js/todolist.js"></script>
  <!-- endinject -->
</body>

</html>
