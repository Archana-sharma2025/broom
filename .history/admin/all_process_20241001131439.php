<?php
session_start();
$conn = mysqli_connect("localhost","root","","profspgp_deepakjyoti");
$category = "";
$status = "";
$id = 0;
$edit_state = false;
if(isset($_POST['submit'])){
    $category = $_POST['category_name'];
    $status = $_POST['status'];
    $sql = "INSERT INTO category (category_name,status) value('$category','$status')";
    $result = mysqli_query($conn,$sql);
    if($result){
       header('location:prod_category.php');
    }
}

// For updating records
if (isset($_POST['update'])) {
	$id = $_POST['id'];
	$category = $_POST['category_name'];
	$status = $_POST['status'];
	
	$u_sql =  "UPDATE category SET category_name='$category', status='$status' WHERE id=$id";
	$u_result = mysqli_query($conn,$u_sql);
    if($u_result){
        header('location:prod_category.php');
    }
	
}

if (isset($_GET['delete'])) {
	$id = $_GET['delete'];
	$d_sql = "DELETE FROM category WHERE id=$id";
    $d_result = mysqli_query($conn,$d_sql);
    if($d_result){
        header('location:prod_category.php');
    }
	
}
?>



?>