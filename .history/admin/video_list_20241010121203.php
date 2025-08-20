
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
if(isset($_GET['id'])){
$v_id = $_GET['id'];
$v_sql = "DELETE FROM video where id = '$v_id'";
$v_result = mysqli_query($conn,$v_sql);
if($v_result){
  header('location:video_list.php');
}
}


$sql = "SELECT * FROM video order by id desc";
$result =  mysqli_query($conn,$sql);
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
               
          <div class="card">
                 <div class="card-body">
                   <div class="d-flex align-items-center">
                      <h5 class="mb-0">Video Gallery List</h5>
                       <form class="ms-auto position-relative">
                         <div class="position-absolute top-50 translate-middle-y search-icon px-3"><i class="bi bi-search"></i></div>
                         <input class="form-control ps-5" type="text" placeholder="search">
                       </form>
                   </div>
                   <div class="table-responsive mt-3">
                     <table class="table align-middle">
                       <thead class="table-secondary">
                         <tr>
                          <th>sr.</th>
                          <th>Video</th>
                          <th>Name</th>
                          <th>Link</th>
                          <th>Status</th>
                          <th>Actions</th>
                         </tr>
                       </thead>
                       <tbody>
                        <?php
                        while($row=mysqli_fetch_assoc($result)){
                          $data = $row['link'];
                          // echo "video link :" .$data;

                          $final = preg_replace("#.*youtube\.com/watch\?v=#", "", $data);
                          // echo "video id :" .$final;
                          // print_r($final);
                          // die();
                     
                        ?>
                         <tr>
                          <td><?php echo $i++?></td>
                          <?php
                          echo
                            "<td><iframe width='160' height='160' src='https://www.youtube.com/embed/".$final."' title='YouTube video player' frameborder='0' allow='accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share' referrerpolicy='strict-origin-when-cross-origin' allowfullscreen></iframe></td>"
                              ?>
                            
                        
                  
                    
                        
                           <td>
                             <div class="d-flex align-items-center gap-3 cursor-pointer">
                                <div class="">
                                  <p class="mb-0"><?php echo $row['name'];?></p>
                                </div>
                             </div>
                           </td>
                           <td><?php echo $row['link'];?></td>
                           <td><span class="text-danger"><?php if($row['status'] == 1){echo "<P class='text-warning'>Enable</P>";}
                        else if($row['status'] == ""){echo "<p class='text-danger'>Disable</p>";}else{echo "<P class='text-danger'>Disable</P>";}?></span></td>
                           <td>
                             <div class="table-actions d-flex align-items-center gap-3 fs-6">
                               <a href="update_video.php?id=<?php echo $row['id'];?>" class="text-warning" data-bs-toggle="tooltip" data-bs-placement="bottom" aria-label="Edit"><i class="bi bi-pencil-fill"></i></a>
                               <a href="video_list.php?id=<?php echo $row['id'];?>" class="text-danger" data-bs-toggle="tooltip" data-bs-placement="bottom" aria-label="Delete"><i class="bi bi-trash-fill"></i></a>
                             </div>
                           </td>
                         </tr>
                         <?php
                        }
                         ?>
                        
                        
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