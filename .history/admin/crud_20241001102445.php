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
    if(!empty($_POST['category_name'])){
        $c_name = $_POST['category_name'];
       
        $id = $_POST['edit'];
        $sql = "UPDATE category SET category_name = ? WHERE id = '$id'";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('si',$c_name, $id);
        if($stmt->execute()){
            echo "data updated";
        }
        $stmt->close();
        $conn->close();
        }
    }







?>