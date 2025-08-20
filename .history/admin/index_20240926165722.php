<?php
session_start();
error_reporting(0);
?>

<?php

$conn = mysqli_connect("localhost","root","","profspgp_deepakjyoti");

if(isset($_POST['login'])){
    $u_email = $_POST['email'];
    $pass = $_POST['pass'];
    $msg = $_POST['login failed'];

    $sql = "SELECT * FROM admin_login where email ='$u_email' && pass = '$pass'";
    $result = mysqli_query($conn,$sql);
    $total = mysqli_num_rows($result);
    // $msg = "login failed";
    // echo $total;
    if($total == 1){
      // echo " log in ok";
      $_SESSION['user_name'] = $u_email;
      
      header('location:dashboard.php');

    }
    else{
      $_SESSION['message'] = "User Id & Password is Wrong ";
    }
  }






?>





<!doctype html>
<html lang="en" class="minimal-theme">

<head>
  <?php include('include/files.php') ?>
</head>

<body>


  <!--start wrapper-->
  <div class="wrapper">
    <!--start top header-->
     
       <!--end top header-->

      

       <!--start content-->
       <main class="authentication-content">
        <div class="container-fluid">
          <div class="authentication-card">
            <div class="card shadow rounded-0 overflow-hidden">
              <div class="row g-0">
                <div class="col-lg-6 d-flex align-items-center justify-content-center border-end">
                  <img src="assets/images/error/forgot-password-frent-img.jpg" class="img-fluid" alt="">
                </div>
                <div class="col-lg-6">
                  <div class="card-body p-4 p-sm-5">
                    <h5 class="card-title">Deepak Jyoti </h5>
                    <p class="card-text mb-5">Welcome to admin panel please enter below details...</p>
                    <form class="form-body" action="" method="POST">
                      <div class="d-grid">
                        <a class="btn btn-white radius-30" href="javascript:;"><span class="d-flex justify-content-center align-items-center">
                            <span>Admin Panel</span>
                          </span>
                        </a>
                      </div>
                      <div class="login-separater text-center mb-4"> <span>LOGIN IN WITH USER ID & Password</span>
                        <hr>
                      </div>
                        <div class="row g-3">
                          <div class="col-12">
                            <label for="inputEmailAddress" class="form-label">User Id</label>
                            <div class="ms-auto position-relative">
                              <div class="position-absolute top-50 translate-middle-y search-icon px-3"><i class="bi bi-envelope-fill"></i></div>
                              <input type="text" class="form-control radius-30 ps-5" id="inputEmailAddress" name="email" placeholder="User Id">
                            </div>
                          </div>
                          <div class="col-12">
                            <label for="inputChoosePassword" class="form-label">Enter Password</label>
                            <div class="ms-auto position-relative">
                              <div class="position-absolute top-50 translate-middle-y search-icon px-3"><i class="bi bi-lock-fill"></i></div>
                              <input type="password" class="form-control radius-30 ps-5" id="inputChoosePassword" name="pass" placeholder="Enter Password">
                            </div>
                          </div>
                         
                         
                          <div class="col-12">
                            <div class="d-grid">
                              <button type="submit" name="login" class="btn btn-primary radius-30">Sign In</button>
                              <p class="text-danger">
                                <?Php
                                if(isset($_SESSION['message'])){
                                  echo $_SESSION['message'];
                                }
                                ?>
                              </p>
                            
                            </div>
                        
                          </div>
                          <div class="col-12">
                            <p class="mb-0">Go to website <a href="https://deepakjyoti.com/"> R.K. Broom Company</a></p>
                          </div>
                        </div>
                    </form>
                 </div>
                </div>
              </div>
            </div>
          </div>
        </div>
       </main>

      

  </div>
  <!--end wrapper-->


  <!-- Bootstrap bundle JS -->
  <?php include('include/footer_js.php') ?>

</body>

</html>