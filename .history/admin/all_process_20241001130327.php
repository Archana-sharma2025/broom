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



?>