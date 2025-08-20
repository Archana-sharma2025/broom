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

$p_id = $_GET['id'];

$sql = "SELECT * FROM products WHERE id ='$p_id'";

$result = mysqli_query($conn,$sql);

$u_row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){
    $cate = $_POST['category'];
    $p_name = $_POST['name'];
    $p_des = $_POST['description'];
    $status = $_POST['status'];

    $image_name = $_FILES['image']['name'];
    if($image_name){
        
    $tmp = explode(".",$image_name);
    $newfilename = round(microtime(true)).'.'.end($tmp);
    $uploadpath = "picture/".$newfilename;
    move_uploaded_file($_FILES['image']['tmp_name'],$uploadpath);

    $update_sql = "UPDATE products SET category = '$cate', name = '$p_name', description = '$p_des', status = '$status', image = '$newfilename' WHERE id = '$p_id'";

    $u_result = mysqli_query($conn,$update_sql);
    if($u_result){
        header('location:product_list.php');
    }

    }
    else{
        $update_sql = "UPDATE products SET category = '$cate', name = '$p_name', description = '$p_des', status = '$status' WHERE id = '$p_id'";

        $u_result = mysqli_query($conn,$update_sql);
        if($u_result){
            header('location:product_list.php');
        }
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
          
<div class="row">
  <div class="col-lg-12 mx-auto">
    <div class="card">
      <div class="card-header py-3 bg-transparent">
        <h5 class="mb-0">
          <div class="container">
            <div class="row">
              <div class="col-10"> Update Product </div>
            </div>
          </div>
        </h5>
      </div>
      <div class="card-body">
        <div class="border p-3 rounded">
          <form class="row g-3" method="POST" enctype="multipart/form-data" id="form_field" >

            <div class="col-6">
                <label class="form-label">Select&nbsp; Catgory Name</label>
                <select id="cts" name="category" class="form-select">
                  <option value="<?php echo $u_row['category'];?>"><?php echo $u_row['category'];?></option>
                    <?php
                    $select_sql = "SELECT * FROM category";
                    $s_query = mysqli_query($conn,$select_sql);
                    while($row=mysqli_fetch_assoc($s_query)){
                      $cate_id = $row['id'];
                      $cate_name = $row['category_name'];
                      echo "<option value='$cate_name'>$cate_name</option>";
                    }
                    
                    
                    ?>
                </select>
                <span></span>
              </div>

              <div class="col-6">
                <label class="form-label">Product's Name</label>
                <input type="text" name="name" value="<?php echo $u_row['name'];?>" class="form-control" placeholder="Product Name">
              </div>

              <div class="col-12">
                <label class="form-label">Product's Discriptions</label>
                <textarea class="form-control" name="description" rows="2" cols="2">
                    <?php echo $u_row['description'];?>
                </textarea>
              </div>
              
              <div class="col-6">
                <label class="form-label"> Product Image 
                </label>
                <img id="blah" src="picture/<?php echo $u_row['image'];?>" alt="your image" style="width:40%; height: 40%; display:none;">
                <input class="form-control" type="file" name="image" accept="image/jpeg, image/png, image/gif" id="imgInp" multiple="">
                <span class="text-danger">(Size = Width: 375px Height : 440px) Maximum 5 Images </span>
              </div>
              
              <div class="col-6">
              <button type="button" class="btn btn-warning px-5 mt-4" id="add" name="add">Add More</button>
              </div> 
            
            <div class="col-6">
              <label class="form-label"> Status</label>
              <br>
              <i class="lni lni-checkmark text-success"></i>
              <label class="form-label text-success">Enable </label>
              <input type="radio" placeholder="Photo title" name="status" value="1" required>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <i class="lni lni-close text-danger"></i>
              <label class="form-label text-danger">Disable</label>&nbsp; <input type="radio" placeholder="Photo title" name="status" value="0">
            </div>

            <div class="col-12">
              <button type="submit" class="btn btn-success px-4" name="update" value="Update">Update</button>
            </div>
          </form>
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