<?php
#delete data
$conn = mysqli_connect("localhost", "root", "", "profspgp_deepakjyoti");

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
    if(!empty($_POST['username']) && !empty($_POST['password'])){
        $username = $_POST['username'];
        $password = $_POST['password'];
        $id = $_POST['edit'];
        $uQuery = "UPDATE account SET username = '$username',password = '$password' WHERE id = '$id'";
        $u_sql = mysqli_query($conn,$uQuery);
        if($u_sql){
            // echo "data updated";
            header('location:index.php');
        }
    }
}



?>