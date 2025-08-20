<?php
session_start();

$userprofile = $_SESSION['user_name'];

if($userprofile == true){

}
else{
 
  header('location:index.php');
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
               
          <div class="card">
             
                   <div class="table-responsive mt-3">
                     <table class="table align-middle">
                       <thead class="table-secondary">
                         <tr>
                          <th>#</th>
                          <th>Photo</th>
                          <th>Name</th>
                          <th>Category</th>
                          <th>Product Description</th>
                          <th>Status</th>
                          <th>Actions</th>
                         </tr>
                       </thead>
                       <tbody>
                     <?php
                     $conn = mysqli_connect("localhost","root","","profspgp_deepakjyoti");
                     if(isset($_GET['search'])){
                        $filter = $_GET['search'];
                        $sql = "SELECT * FROM products WHERE CONCAT(category,name,description) LIKE %$filter%";
                        $result = mysqli_query($conn,$sql);
                        if(mysqli_num_rows($result) > 0){
                            foreach($result as $items){
                            ?>
                             <tr>
                          <td><?php echo $i++;?></td>
                          <td><img height="100" width="100" src="picture/<?php echo $row['image']?>" class="product-img-2" alt="product img"></td>
                           <td>
                             <div class="d-flex align-items-center gap-3 cursor-pointer">
                                <div class="">
                                  <p class="mb-0"><?php echo $row['name'];?></p>
                                </div>
                             </div>
                           </td>
                           <td><?php echo $row['category'];?></td>
                           <td><?php echo $row['description']?></td>
                         
                         
                         </tr>
                         <?php
                            }
                        }
                        else{
                            ?>
                            <tr>
                                <td>NO RECORD FOUND</td>
                            </tr>

                            <?php
                        }
                     } 
                     
                     
                     ?>
                  
                         <tr>
                          <td><?php echo $i++;?></td>
                          <td><img height="100" width="100" src="picture/<?php echo $row['image']?>" class="product-img-2" alt="product img"></td>
                           <td>
                             <div class="d-flex align-items-center gap-3 cursor-pointer">
                                <div class="">
                                  <p class="mb-0"><?php echo $row['name'];?></p>
                                </div>
                             </div>
                           </td>
                           <td><?php echo $row['category'];?></td>
                           <td><?php echo $row['description']?></td>
                         
                         
                         </tr>
                        
                        
                       </tbody>
                     </table>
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