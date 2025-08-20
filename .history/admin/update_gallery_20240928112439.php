<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    update page<?php
session_start();

$userprofile = $_SESSION['user_name'];

if ($userprofile == true) {
} else {

  header('location:index.php');
}

$conn = mysqli_connect("localhost","root","","profspgp_deepakjyoti");

$c_id = $_GET['id'];

$sql = "SELECT * FROM gallery_category WHERE id = '$c_id'";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update_gallery'])){
  $cat_name = $_POST['category_name'];
  $status = $_POST['status'];

  $update_sql = "UPDATE gallery_category SET category_name = '$cat_name',status = '$status' WHERE id = '$c_id'";

  $data = mysqli_query($conn,$update_sql);

  if($data){
    header('location:gallery_category.php');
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
    <?php include('include/top_header.php') ?>
    <!--end top header-->

    <!--start sidebar -->
    <?php include('include/sidebar_menu.php') ?>
    <!--end sidebar -->

    <!--start content-->
    <main class="page-content">

    <h3>Edit Category</h3>
      <form method="POST">
        <div class="row mb-1 my-5">
          <label for="roomcategory" class="col-sm-2 col-form-label">Category Name</label>
          <div class="col-sm-4">
            <input type="text" class="form-control" name="category_name" id="prodcategory" placeholder="Enter Name" value="<?php echo $row['category_name'];?>" required="">
          </div>
          <div class="col-4"><i class="lni lni-checkmark text-success"></i>
<label class="form-label text-success">Enable </label>
<input type="radio" placeholder="Product title" name="status" value="1">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<i class="lni lni-close text-danger"></i>
<label class="form-label text-danger">Disable</label>&nbsp;<input type="radio" placeholder="Product title" name="status" value="0">
</div>

          <div class="col-sm-2">
            <button type="submit" class="btn btn-primary px-5" name="update_gallery">Update</button>
          </div>
      </form>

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
</body>
</html>