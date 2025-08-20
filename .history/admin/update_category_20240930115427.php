<?php
session_start();

$userprofile = $_SESSION['user_name'];

if ($userprofile == true) {
} else {

  header('location:index.php');
}

$conn = mysqli_connect("localhost","root","","profspgp_deepakjyoti");

$c_id = $_GET['edit'];

$sql = "SELECT * FROM category WHERE id = '$c_id'";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update_category'])){
  $cat_name = $_POST['category_name'];
  $status = $_POST['status'];

  $update_sql = "UPDATE category SET category_name = '$cat_name',status = '$status' WHERE id = '$c_id'";

  $data = mysqli_query($conn,$update_sql);

  if($data){
    header('location:prod_category.php');
  }
}


