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
include 'db.php';

if(isset($_GET['id'])){
  $m_id = $_GET['id'];
  $d_sql = "DELETE FROM mailer WHERE id=$m_id";
  $d_result = mysqli_query($conn,$d_sql);
  if($d_result){
    header('location:dashboard.php');
  }

}


$sql = "SELECT * FROM mailer ORDER BY id desc";
$result = mysqli_query($conn,$sql);
$i = 1;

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
              
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-2 row-cols-xl-4">
              <div class="col">
                <div class="card radius-10">
                  <div class="card-body">
                      <div class="d-flex align-items-center">
                          <div>
                          <?php 
                              $c_sql = "SELECT * FROM category";
                              $c_result = mysqli_query($conn,$c_sql);
                              $data=mysqli_num_rows($c_result)
                              ?>
                              <p class="mb-0 text-secondary">Products Category</p>
                              <h4 class="my-1"><?php echo $data;?></h4>
                          </div>
                          <div class="widget-icon-large bg-gradient-purple text-white ms-auto"><i class="fadeIn animated bx bx-sitemap"></i>
                          </div>
                      </div>
                  </div>
                </div>
               </div>
               <div class="col">
                  <div class="card radius-10">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                              <?php 
                              $p_sql = "SELECT * FROM products";
                              $p_result = mysqli_query($conn,$p_sql);
                              $p_data=mysqli_num_rows($p_result)
                              ?>
                                <p class="mb-0 text-secondary">Total Products</p>
                                <h4 class="my-1"><?php echo $p_data;?></h4>
                            </div>
                           
                            <div class="widget-icon-large bg-gradient-success text-white ms-auto"><i class="fadeIn animated bx bx-customize"></i>
                            </div>
                        </div>
                    </div>
                </div>
               </div>
               <div class="col">
                <div class="card radius-10">
                  <div class="card-body">
                      <div class="d-flex align-items-center">
                          <div>
                          <?php 
                              $m_sql = "SELECT * FROM mailer";
                              $m_result = mysqli_query($conn,$m_sql);
                              $m_data=mysqli_num_rows($m_result);
                              ?>
                              <p class="mb-0 text-secondary">Total Enquires</p>
                              <h4 class="my-1"><?php echo $m_data;?></h4>
                          </div>
                          <div class="widget-icon-large bg-gradient-danger text-white ms-auto"><i class="fadeIn animated bx bx-message-alt-dots"></i>
                          </div>
                      </div>
                  </div>
               </div>
               </div>
               <div class="col">
                <div class="card radius-10">
                  <div class="card-body">
                      <div class="d-flex align-items-center">
                          <div>
                            <?php
                            
                            $current_date = date("Y-m-d");
                            $e_sql = "SELECT * FROM mailer WHERE created_at='$current_date'";
                            $e_result = mysqli_query($conn,$e_sql);
                            $e_data = mysqli_num_rows($e_result);
                            
                            ?>
                   
                              <p class="mb-0 text-secondary">Today's Quires</p>
                              <h4 class="my-1"><?php echo $e_data;?></h4>
                          </div>
                          <div class="widget-icon-large bg-gradient-info text-white ms-auto"><i class="fadeIn animated bx bx-conversation"></i>
                          </div>
                      </div>
                  </div>
                </div>
               </div>
            </div><!--end row-->

            <div class="card radius-10">
              <div class="card-header bg-transparent">
                <div class="row g-3 align-items-center">
                  <div class="col">
                    <h5 class="mb-0">Enquires List</h5>
                  </div>
                  
                 </div>
              </div>
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table align-middle mb-0">
                    <thead class="table-light">
                      <tr>
                        <th>#ID</th>
                        <th>Customer Name</th>
                        <th>Mobile No.</th>
                        <th>E-mail Id</th>
                        <th>Category</th>
                        <th>Message</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      while($row=mysqli_fetch_assoc($result)){
                        
                      ?>
                      <tr>
                        <td><?php echo $i++?></td>
                        <td>
                          <div class="d-flex align-items-center gap-3">
                            <div class="product-info">
                              <h6 class="product-name mb-1"><?php echo $row['name']?></h6>
                            </div>
                          </div>
                        </td>
                        <td><?php echo $row['mobile'];?></td>
                        <td><?php echo $row['email'];?></td>
                        <td><?php echo $row['service'];?></td>
                        <td><?php echo $row['message'];?></td>
                        <td>
                          <div class="d-flex align-items-center gap-3 fs-6">
                            <a href="dashboard.php?id=<?php echo $row['id'];?>;" class="text-danger" data-bs-toggle="tooltip" data-bs-placement="bottom" title="" data-bs-original-title="Delete" aria-label="Delete"><i class="bi bi-trash-fill"></i></a>
                          </div>
                        </td>
                      </tr>
                      <?php
                      }
                      ?>
                      
                    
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