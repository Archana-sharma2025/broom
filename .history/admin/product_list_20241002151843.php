<?php
$conn = mysqli_connect("localhost","root","","profspgp_deepakjyoti");
if(isset($_GET['id'])){
  $p_id = $_GET['id'];
  $d_sql = "DELETE FROM products WHERE id=$p_id";
  $d_result = mysqli_query($conn,$d_sql);
  if($d_result){
    header('location:product_list.php');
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
               
          <div class="card">
                 <div class="card-body">
                   <div class="d-flex align-items-center">
                      <h5 class="mb-0">Products List</h5>
                       <form class="ms-auto position-relative">
                         <div class="position-absolute top-50 translate-middle-y search-icon px-3"><i class="bi bi-search"></i></div>
                         <input class="form-control ps-5" type="text" placeholder="search">
                       </form>
                   </div>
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
                         <tr>
                          <td>1</td>
                          <td><img src="assets/images/products/01.png" class="product-img-2" alt="product img"></td>
                           <td>
                             <div class="d-flex align-items-center gap-3 cursor-pointer">
                                <div class="">
                                  <p class="mb-0">Yodha 4DX</p>
                                </div>
                             </div>
                           </td>
                           <td>Grass Broom</td>
                           <td>Description ..... ..... .......  ....... </td>
                           <td><span class="text-success">Enabled</span></td>
                           <td>
                             <div class="table-actions d-flex align-items-center gap-3 fs-6">
                               <a href="javascript:;" class="text-warning" data-bs-toggle="tooltip" data-bs-placement="bottom" aria-label="Edit"><i class="bi bi-pencil-fill"></i></a>
                               <a href="javascript:;" class="text-danger" data-bs-toggle="tooltip" data-bs-placement="bottom" aria-label="Delete"><i class="bi bi-trash-fill"></i></a>
                             </div>
                           </td>
                         </tr>
                         <tr>
                          <td>2</td>
                          <td><img src="assets/images/products/02.png" class="product-img-2" alt="product img"></td>
                           <td>
                             <div class="d-flex align-items-center gap-3 cursor-pointer">
                                <div class="">
                                  <p class="mb-0">Bahurani</p>
                                </div>
                             </div>
                           </td>
                           <td>Grass Broom</td>
                           <td>Description ..... ..... .......  ....... </td>
                           <td><span class="text-danger">Disable</span></td>
                           <td>
                            <div class="table-actions d-flex align-items-center gap-3 fs-6">
                              <a href="product_list.php?id=<?php echo $row['id'];?>" class="text-warning" data-bs-toggle="tooltip" data-bs-placement="bottom" aria-label="Edit"><i class="bi bi-pencil-fill"></i></a>
                              <a href="product_list.php?id=<?php echo $row['id'];?>;" class="text-danger" data-bs-toggle="tooltip" data-bs-placement="bottom" aria-label="Delete"><i class="bi bi-trash-fill"></i></a>
                            </div>
                          </td>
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