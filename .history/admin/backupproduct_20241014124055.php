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
if(isset($_POST['submit'])){
  $category = $_POST['category'];
  $name = $_POST['name'];
  $des = $_POST['description'];
  $status = $_POST['status'];

  // $image = $_FILES['image'];
  // $file_name = $_FILES['image']['name'];
  // $location = 'picture/';
  // $array =implode(",",$file_name);

  // if(!empty($file_name)){

  //   foreach($file_name as $key => $val)
  //   {
  //     $targetPath = $location .$val;
  //     move_uploaded_file($_FILES["image"]["tmp_name"][$key],$targetPath);

  //   }

  //   $insert = "INSERT INTO backup_product (category,name,description,status,image) VALUE ('$category','$name','$des','$status','$array')";
  //   $run = mysqli_query($conn,$insert);
  //   if($run){
  //     header('location:backupproduct.php');
  //   }

  // }

  $image = $_FILES['image']['name'];

  foreach($image as $key =>$value){
    $image = $_FILES['image']['name'][$key];
    $imagepath = 'picture/'.$image;
    $tmp_name = $_FILES['image']['tmp_name'][$key];
    move_uploaded_file($tmp_name,$imagepath);
    
    $sql = "INSERT INTO backup_product(category,name,description,status) VALUE ('$category','$name','$des','$status')";

  $sql = "INSERT INTO backup_product(category,name,description,status) VALUE ('$category','$name','$des','$status')";
  $img_sql = "INSERT INTO try_image (image) VALUE ('$value')";
  $img_run = mysqli_query($conn,$img_sql);
  if($img_run){
    header('location:backupproduct.php');
  }

  $result = mysqli_query($conn,$sql);
  if($result){
    header('location:backupproduct.php');
  }
  }



}



?>


<!doctype html>
<html lang="en" class="minimal-theme">

<head>
  <?php include('include/files.php') ?>
  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
  <script>
$(document).ready(function(){
var max_field = 5;
var wrap = $(".demo");
var add_button = $(".btn-warning");
var x = 1;
//dynamically add button
$(add_button).click(function(e){
e.preventDefault();
if(x < max_field){
  x++;
  $(wrap).append('<div class="demo"><input class="form-control" type="file" name="image" accept="image/jpeg, image/png, image/gif" id="imgInp" multiple=""><a href="#" class="btn btn-danger">Remove</a></div>');
}
});
//remove button
$(wrap).on("click",".btn-danger",function(e){
  e.preventDefault();
  $(this).parent('div').remove();
  x--;
});

});


  </script>

 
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
              <div class="col-10"> Add Product </div>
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
                  <option value="0">Select Category</option>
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
                <input type="text" name="name" value="" class="form-control" placeholder="Product Name">
              </div>

              <div class="col-12">
                <label class="form-label">Product's Discriptions</label>
                <textarea class="form-control" name="description" rows="2" cols="2"></textarea>
              </div>
              
              <div class="col-6">
                <label class="form-label"> Product Image 
                </label>
                <div class="demo">
                <input class="form-control" type="file" name="image[]" accept="image/jpeg, image/png, image/gif" id="imgInp" multiple="">
                
                <span class="text-danger">(Size = Width: 375px Height : 440px) Maximum 5 Images </span>
                </div>
              </div>
              
              <div class="col-6">
              <button type="button" class="btn btn-warning px-5 mt-4" id="add" name="add">Add More</button>
              </div> 
            
            <div class="col-6">
              <label class="form-label"> Status</label>
              <br>
              <i class="lni lni-checkmark text-success"></i>
              <label class="form-label text-success">Enable </label>
              <input type="radio" placeholder="Photo title" name="status" value="1" required="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <i class="lni lni-close text-danger"></i>
              <label class="form-label text-danger">Disable</label>&nbsp; <input type="radio" placeholder="Photo title" name="status" value="0">
            </div>

            <div class="col-12">
              <button class="btn btn-primary px-4" name="submit" value="save">Submit</button>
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