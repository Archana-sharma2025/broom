<?php

$conn = mysqli_connect("localhost","root","","profspgp_deepakjyoti");

if(isset($_POST['submit'])){
    $cat_name = $_POST['category_name'];
    $status =$_POST['status'];

    $sql = "INSERT INTO gallery_category(category_name,status) VALUE ('$cat_name','$status')";


    $select_query = "SELECT * FROM gallery_category WHERE category_name = '$cat_name'";

    $select_result = mysqli_query($conn,$select_query);
    $number = mysqli_num_rows($select_result);
    if($number>0){
        echo "<script>alert('Opps! Gallery name is All Ready exist .')</script>";
    }else{

    $result = mysqli_query($conn,$sql);
    if($result){
        echo "<script>alert('Gallery has been inserted successfully !')</script>";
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
					<div class="col-xl-12 mx-auto">
					
						<div class="card">
							<div class="card-body">
								<div class="border p-4 rounded">
									<div class="card-title d-flex align-items-center">
										<h5 class="mb-0">Add Gallery Category </h5>
									</div>
									<hr>
                  <!-- add -->
                  <form method="post">
                                    <div class="row mb-1">
										<label for="roomcategory" class="col-sm-2 col-form-label">Category Name</label>
										<div class="col-sm-4">
											<input type="text" class="form-control" name="category_name" id="gallerycategory" placeholder="Enter Name" value="" required="">
										</div>
										<div class="col-4"><i class="lni lni-checkmark text-success"></i>
<label class="form-label text-success">Enable </label>
<input type="radio" placeholder="Product title" name="status" value="Enable">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<i class="lni lni-close text-danger"></i>
<label class="form-label text-danger">Disable</label>&nbsp;<input type="radio" placeholder="Product title" name="status" value="Disable">
</div>
										<div class="col-sm-2">
											<button type="submit" class="btn btn-primary px-5" name="submit">Save</button>
										</div>
										
									</div>
                </form>
									<!-- add -->
								</div>
							</div>
						</div>
            <?php
            if(isset($_GET['id'])){
              $g_id = $_GET['id'];
              $del_query = "DELETE FROM gallery_category WHERE id = '$g_id'";
              $result = mysqli_query($conn,$del_query);
              if($result){
                ?>
                <script>
                  window.location.href='gallery_category.php';
                </script>
                <?php

              }
            }
            
            
            ?>





						
						<div class="card radius-10">
              <div class="card-header bg-transparent">
                <div class="row g-3 align-items-center">
                  <div class="col">
                    <h5 class="mb-0">Gallery Catgorory List</h5>
                  </div>
                  
                 </div>
              </div>
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table align-middle mb-0">
                    <thead class="table-light">
                      <tr>
                        <th>Srlno.</th>
                        <th>Category  Name</th>
                        <th>Status</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                        <tr><td>1</td>
                        <td>Event Gallery</td>
                        <td><p class="text-success">Enabled</p></td>
                        <td>
                          <div class="d-flex align-items-center gap-3 fs-6">
                            <a href="?edit=7" class="text-primary" data-bs-toggle="tooltip" data-bs-placement="bottom" title="" data-bs-original-title="View detail" aria-label="Views"><i class="bi bi-pencil-fill"></i></a>
                            <a href="?delete=7" class="text-danger" data-bs-toggle="tooltip" data-bs-placement="bottom" title="" data-bs-original-title="Delete" aria-label="Delete"><i class="bi bi-trash-fill" onclick="return confirm('Sure to delete this entry')"></i></a>
                          </div>
                        </td>
                      </tr>

                        <tr><td>2</td>
                        <td>Infrastructure Gallery</td>
                        <td><p class="text-warning">Disabled</p></td>
                        <td>
                          <div class="d-flex align-items-center gap-3 fs-6">
                            <a href="?edit=6" class="text-primary" data-bs-toggle="tooltip" data-bs-placement="bottom" title="" data-bs-original-title="View detail" aria-label="Views"><i class="bi bi-pencil-fill"></i></a>
                            <a href="?delete=6" class="text-danger" data-bs-toggle="tooltip" data-bs-placement="bottom" title="" data-bs-original-title="Delete" aria-label="Delete"><i class="bi bi-trash-fill" onclick="return confirm('Sure to delete this entry')"></i></a>
                          </div>
                        </td>
                      </tr>
                              
                                          </tbody>
                  </table>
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