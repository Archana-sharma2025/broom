<?php
session_start();

$userprofile = $_SESSION['user_name'];

if($userprofile == true){

}
else{
 
  header('location:index.php');
}

?>

<?php
$conn = mysqli_connect("localhost","root","","profspgp_deepakjyoti");
if(!empty($_POST['update'])){
  $old_password = $_POST['old_pwd'];
  $new_password = $_POST['new_pwd'];
  $co_password = $_POST['con_pwd'];

  if($new_password = $co_password){
      $query = "SELECT * FROM admin_login WHERE pass = '$old_password'";

      $result = mysqli_query($conn,$query);

      $count = mysqli_num_rows($result);
      
      if($count>0){
          $query1 = "UPDATE admin_login SET pass = '$new_password'";
          $data = mysqli_query($conn,$query1);
          echo "<script>alert('Password Updated Successfully!');</script>";
      }
      else{
          echo "<script>alert('Old Password Does not Matched!');</script>";
      }
  }
  else{
      echo "<script>alert('New Password And OLd Password Does Not Matched!');</script>";
  }

}


?>

<!doctype html>
<html lang="en" class="minimal-theme">

<head>
  <?php include('include/files.php') ?>
  <script src="valid.js" type="text/javascript"></script>
  <style>
    .error{
      color: red;
    }
  </style>
</head>

<body>


  <!--start wrapper-->
  <div class="wrapper">
    <!--start top header-->
      <?php include('include/top_header.php') ?>
       <!--end top header-->

        <!--start sidebar -->
         <?php include('include/sidebar_menu.php') ?>
       <!--end sidebar -->

       <!--start content-->
        <main class="page-content">
              
        <div class="container-fluid">
          <div class="authentication-card">
            <div class="card shadow rounded-0 overflow-hidden">
              <div class="row g-0">
                
                <div class="col-lg-12">
                  <div class="card-body p-4 p-sm-5">
                    <h5 class="card-title">Genrate New Password</h5>
                    <p class="card-text mb-5">Please enter your new password!</p>
                    <form class="form-body" method="post" onsubmit="return validation()">
                        <div class="row g-3">
                        <div class="col-12">
                            <label for="inputNewPassword" class="form-label">Old Password</label>
                            <div class="ms-auto position-relative">
                              <div class="position-absolute top-50 translate-middle-y search-icon px-3"><i class="bi bi-lock-fill"></i></div>
                              <input type="password" class="form-control radius-30 ps-5" id="newpass" name="old_pwd" placeholder="Enter New Password" autocomplete="off">
                              
                            </div>
                        <div class="col-12">
                            <label for="inputNewPassword" class="form-label">New Password</label>
                            <div class="ms-auto position-relative">
                              <div class="position-absolute top-50 translate-middle-y search-icon px-3"><i class="bi bi-lock-fill"></i></div>
                              <input type="password" class="form-control radius-30 ps-5" id="pass" name="new_pwd" placeholder="Enter New Password" autocomplete="off">
                              <span id="passwords" class="error"></span>
                            </div>
                          </div>
                          <div class="col-12">
                            <label for="inputConfirmPassword" class="form-label">Confirm Password</label>
                            <div class="ms-auto position-relative">
                              <div class="position-absolute top-50 translate-middle-y search-icon px-3"><i class="bi bi-lock-fill"></i></div>
                              <input type="password" class="form-control radius-30 ps-5" id="conpass" name="con_pwd" placeholder="Confirm Password" autocomplete="off" onkeyup="checkPass()">
                              <span id="confrpassword" class="error"></span>
                            </div>
                          </div>
                         
                          <div class="col-12">
                            <div class="d-grid gap-3">
                              <button type="submit" class="btn btn-primary radius-30" name="update" value="update">Change Password</button>
							 		<a href="logout.php" class="btn btn-light radius-30"> Back to Login</a>
                            </div>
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
       <!--end page main-->

       <!--start overlay-->
        <div class="overlay nav-toggle-icon"></div>
       <!--end overlay-->

       <!--Start Back To Top Button-->
		     <a href="javaScript:;" class="back-to-top"><i class='bx bxs-up-arrow-alt'></i></a>
       <!--End Back To Top Button-->

  </div>
  <!--end wrapper-->


  <!-- Bootstrap bundle JS -->
  <?php include('include/footer_js.php') ?>

</body>

</html>