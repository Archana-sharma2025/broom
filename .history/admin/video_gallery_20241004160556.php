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
  $name = $_POST['name'];
  $link = $_POST['link'];
  $status = $_POST['status'];

  $sql = "INSERT INTO video (name,link,status) VALUE ('$name','$link','$status')";

  $result = mysqli_query($conn,$sql);

  if($result){
    header('location:video_gallery.php');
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
              <div class="col-10">Add Video Gallery</div>
            </div>
          </div>
        </h5>
      </div>
      <div class="card-body">
        <div class="border p-3 rounded">
          <form class="row g-3" method="POST" enctype="multipart/form-data">

            <div class="col-6">
              <label class="form-label">Name</label>
              <input type="text" name="name" value="" class="form-control" placeholder="Video title">
              <span></span>
            </div>

            <div class="col-6">
              <label class="form-label">Insert Youtube Link</label>
              <?php
              $url = 'https://www.youtube.com/watch?='.$row['video_link'];
                       ///// preg_match('/[\\?\\&]v=([^\\?\\&]+)/', $url, $matches);
                         $idz= $row['video_link'];
                        $width = '400px';
                        $height = '300px';
                        ?>
              <iframe id="ytplayer" type="text/html" width="<?php echo $width ?>" height="<?php echo $height ?>"
src="https://www.youtube.com/embed/<?php echo $idz ?>?rel=0&showinfo=0&color=white&iv_load_policy=3"
frameborder="0" allowfullscreen="false"></iframe> 
              <span></span>
            </div>
           
         
            <div class="col-6">
              <label class="form-label"> Status</label>
              <br>
              <i class="lni lni-checkmark text-success"></i>
              <label class="form-label text-success">Enable </label>
              <input type="radio" placeholder="Photo title" name="status" value="1">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <i class="lni lni-close text-danger"></i>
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