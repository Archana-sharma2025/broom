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
        $id = $_POST['edit'];
        $cate_name = $_POST['category_name'];
        $status = $_POST['status'];
       
        $uQuery = "UPDATE category SET category_name = '$cate_name',status = '$status' WHERE id = '$id'";
        $u_sql = mysqli_query($conn,$uQuery);
        echo $u_sql;
        // if($u_sql){
        //     echo "data updated";
            // header('location:prod_category.php');
        // }
    }




?>