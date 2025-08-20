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
error_reporting(0);
?>
<?php
include 'gallery_process.php';
if(isset($_GET['edit'])){
  $id = $_GET['edit'];
  $edit_state = true;

  $record = mysqli_query($conn,"SELECT * FROM gallery_category WHERE id = $id");
  $data = mysqli_fetch_array($record);
  $category = $data['category_name'];
  $status = $data['status'];
  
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
                    <input type="hidden" name="id" value="<?php echo $id; ?>">
											<input type="text" class="form-control" name="category_name" id="gallerycategory" placeholder="Enter Name" value="<?php echo $category;?>" required="">
										</div>
										<div class="col-4"><i class="lni lni-checkmark text-success"></i>
<label class="form-label text-success">Enable </label>
<input type="radio" placeholder="Product title" name="status" value="1">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<i class="lni lni-close text-danger"></i>
<label class="form-label text-danger">Disable</label>&nbsp;<input type="radio" placeholder="Product title" name="status" value="0">
</div>
<div class="col-sm-2">
                    <?php if($edit_state == false): ?>
											<button type="submit" class="btn btn-primary px-5" name="submit">Save</button>
                      <?php else: ?>
	                    <button class="btn btn-success px-3" type="submit" name="update" >Update</button>
                      <?php endif ?>
										</div>
										
									</div>
                </form>
									<!-- add -->
								</div>
							</div>
						</div>
						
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
                    <?php
                      $result = mysqli_query($conn, "SELECT * FROM gallery_category");
                    $i = 1;
                    while ($row = mysqli_fetch_assoc($result)) {
                      ?>
                             <tr><td><?php echo $i;?></td>
                        <td><?php echo $row["category_name"]?></td>
                        <td><p class="text-success"><?php if($row['status'] == 1){echo "<P class='text-warning'>Enable</P>";}
                        else if($row['status'] == ""){echo "<p class='text-danger'>Disable</p>";}else{echo "<P class='text-danger'>Disable</P>";}?></p></td>
                        <td>
                          <div class="d-flex align-items-center gap-3 fs-6">
                            <a href="gallery_category.php?edit=<?php echo $row["id"]; ?>" class="text-primary" data-bs-toggle="tooltip" data-bs-placement="bottom" title="" data-bs-original-title="View detail" aria-label="Views"><i class="bi bi-pencil-fill"></i></a>
                            <a href="gallery_process.php?delete=<?php echo $row["id"]; ?>" class="text-danger" data-bs-toggle="tooltip" data-bs-placement="bottom" title="" data-bs-original-title="Delete" aria-label="Delete"><i class="bi bi-trash-fill" onclick="return confirm('Sure to delete this entry')"></i></a>
                          </div>
                        </td>
                      </tr>
                      <?php
                          $i++;
                        }
                          ?>
                       
                              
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