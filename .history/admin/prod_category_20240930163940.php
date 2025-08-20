<?php
error_reporting(0);

$conn = mysqli_connect("localhost", "root", "", "profspgp_deepakjyoti");

if (isset($_POST['submit'])) {
  $cat_name = $_POST['category_name'];
  $status = $_POST['status'];


  $sql = "INSERT INTO category(category_name,status) VALUE ('$cat_name','$status')";


  $select_query = "SELECT * FROM category WHERE category_name = '$cat_name'";

  $select_result = mysqli_query($conn, $select_query);
  $number = mysqli_num_rows($select_result);
  if ($number > 0) {
    echo "<script>alert('This Category name is All Ready exist!')</script>";
  } else {

    $result = mysqli_query($conn, $sql);
    if ($result) {
      // echo "<script>alert('Categories has been inserted successfully')</script>";
      header('location:prod_category.php');
    }
      
       }
       
    }
  

?>

<?php


 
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
                  <h5 class="mb-0">Add Product Category </h5>
                </div>
                <hr>
                <!-- add -->

              <!-- for update in one page -->

               <?php   
              //  if(isset($_GET['edit'])){
              //   $edit_category = $_GET['edit'];
              //   $edit_sql = "SELECT * FROM category WHERE id = $edit_category";
              //   $edit_result = mysqli_query($conn,$edit_sql);
              //   $edit_row = mysqli_fetch_assoc($edit_result);
              //   $category_name = $edit_row['category_name'];

                // echo $cate_name;
              //  }
              //  if(isset($_POST['submit'])){
              //   $category_name = $_POST['category_name'];
              //   $edit_status = $_POST['status'];
              //   $update_sql = "UPDATE category SET category_name = '$category_name',status = '$edit_status' WHERE id = $edit_category";
              //   $cate_result = mysqli_query($conn,$update_sql);
              //   if($cate_result){
              //     echo "<script>alert('data updated successfully.')</script>";
              //     header('location:prod_category.php');
              //   }
              
              //  }
               
               
               ?>



                <form method="POST">
                  <div class="row mb-1">
                  
                    <label for="roomcategory" class="col-sm-2 col-form-label">Category Name</label>
                    <div class="col-sm-4">
                      <input type="text" class="form-control" name="category_name" id="prodCategory" placeholder="Enter Name" value="<?php echo $category_name;?>" required="">
                    </div>
                    <div class="col-4"><i class="lni lni-checkmark text-success"></i>
                      <label class="form-label text-success">Enable </label>
                      <input type="radio" placeholder="Product title" name="status" id=enable value="1" required>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                      <i class="lni lni-close text-danger"></i>
                      <label class="form-label text-danger">Disable</label>&nbsp;<input type="radio" placeholder="Product title" name="status" id=disable value="0" required>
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
          if (isset($_GET['id'])) {
            $c_id = $_GET['id'];
            $del_sql = "DELETE FROM category where id = '$c_id'";
            $result = mysqli_query($conn, $del_sql);
            if ($result) {
          ?>
              <script>
                window.location.href = 'prod_category.php';
              </script>
          <?php
            }
          }

          $sql = "SELECT * FROM category";
          $data = mysqli_query($conn, $sql);
          $i = 1;
          $x = 1;
          ?>
          <div class="card radius-10">
            <div class="card-header bg-transparent">
              <div class="row g-3 align-items-center">
                <div class="col">
                  <h5 class="mb-0">Products Catgorory List</h5>
                </div>

              </div>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table align-middle mb-0">
                  <thead class="table-light">
                    <tr>
                      <th>Srlno.</th>
                      <th>Category Name</th>
                      <th>Status</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <form action="crud.php" method="POST">
                    <?php

                    while ($row = mysqli_fetch_assoc($data)) {
                    ?>
                      <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo $row['category_name']; ?></td>
                        <td>
                          <p class="text-success"><?php if ($row['status'] == 1) {
                                                    echo "<P class='text-success'>Enable</P>";
                                                  } elseif ($row['status'] == "") {
                                                    echo "<p class='text-danger'>Disable</p>";
                                                  } else {
                                                    echo "<P class=text-danger>Disable</P>";
                                                  } ?></p>
                        </td>
                        <td>
                          <!-- <div class="d-flex align-items-center gap-3 fs-6">
                            <a name="edit" value="<?php $x; echo $x++;?>" href="" class="text-primary" data-bs-toggle="tooltip" data-bs-placement="bottom" title="" data-bs-original-title="View detail" aria-label="Views"><i class="bi bi-pencil-fill"></i></a>
                            <a href="prod_category.php?id=<?php echo $row['id']; ?>" class="text-danger" data-bs-toggle="tooltip" data-bs-placement="bottom" title="" data-bs-original-title="Delete" aria-label="Delete"><i class="bi bi-trash-fill" onclick="return confirm('Sure to delete this entry')"></i></a>
                          </div> -->
                          <button type="submit" name="delete" value="<?php echo $row['id'] ?>" class="btn btn-danger">Delete</button>
                          <button type="button" name="edit" value="<?php $x; echo $x++;?>" class="btn btn-primary">Edit</button>
                        </td>
                      </tr>
                    <?php
                    }
                    ?>
                    </form>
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
<script type="text/javascript">
$(".text-primary").click(function(){
    $(".align-middle").find('tr').eq(this.value).each(function(){
      $("#prodCategory").val($(this).find('td').eq(1).text());
      $(".btn-primary ").val($(this).find('td').eq(0).text());
      
    });
    $(".btn-primary").attr("name","edit");

});


</script>

</html>