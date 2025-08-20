<?php
#delete data
$conn = mysqli_connect("localhost", "root", "", "profspgp_deepakjyoti");
session_start();

if(isset($_POST['delete'])){
    $id = $_POST['delete'];
    $dQuery = "DELETE FROM category WHERE id = '$id'";
    $d_result = mysqli_query($conn,$dQuery);
    if($d_result){
        // echo "deleted successfully";
        header('location:prod_category.php');
    }
}

#update data
if(isset($_POST['edit'])){
    if(!empty($_POST['category_name']) && !empty($_POST['status'])){

        $c_name = $_POST['category_name'];
        $status = $_POST['status'];
        $id = $_POST['edit'];
        $sql = "UPDATE category SET category_name = '$c_name',status = '$status' WHERE id = '$id'";
        $result = mysqli_query($conn,$sql);
        if($result){
            echo "data updated";
        }
    }

}





?>