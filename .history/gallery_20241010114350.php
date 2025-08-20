<?php
$conn = mysqli_connect("localhost","root","","profspgp_deepakjyoti");
$limit = 2;

if(isset($_GET['page'])){
   $page = $_GET['page'];
}
else{
   $page = 1;
}
$offset = ($page-1) * $limit;
$sql = "SELECT * FROM gallery ORDER BY id DESC LIMIT {$offset},{$limit}";
$result = mysqli_query($conn,$sql) or die("query failed");


?>


<!doctype html>
<html class="no-js" lang="zxx">
 
<head>
    <?php include ("include/files.php") ?>
</head>
   <body>
      
   <!-- pre loader area start -->
      <div id="loading">
         <div id="loading-center">
            <div id="loading-center-absolute">
               <!-- loading content here -->
            </div>
         </div>
      </div>
   <!-- pre loader area end -->

      
      
   <!-- header area start -->
        <header class="tp-header-2-area tp-header-height">
           <?php include("include/header.php") ?>
         </header>
      <!-- header area end -->

         <!-- mobile menu style start -->
        <?php include("include/mobilemenu.php") ?>
         <!-- mobile menu style end -->

      <main>
            <!-- about breadcrumb area start -->
              <?php include("include/breadcrumb.php") ?>
            <!-- about breadcrumb area end -->

        
            <!-- portfolio area start -->
         <section class="tp-portfolio-3-area pt-60">
            <div class="container">
               <div class="row">
                  <div class="col-lg-12">
                        <div class="tp-project-3-wrapper text-center mb-70">
                        <div class="tp-inner-pre">
                           <span><i class="flaticon-mop"></i></span>
                        </div>
              

                        <h3 class="tp-section__title">Photo Gallery</h3>

                           <div class="tp-portfolio-tab-button d-flex align-items-center justify-content-center">
                              <ul class="nav" id="pills-tab" role="tablist">
                                 <!-- <li class="nav-item" role="presentation">
                                   <button class=" active" id="event-tab" data-bs-toggle="pill" data-bs-target="#event" type="button" role="tab" aria-controls="event" aria-selected="true">Event Gallery</button>
                                 </li>
                                 <li class="nav-item" role="presentation">
                                   <button class="" id="Infrastructure-tab" data-bs-toggle="pill" data-bs-target="#Infrastructure" type="button" role="tab" aria-controls="Infrastructure" aria-selected="false">Infrastructure Gallery</button>
                                 </li>
                                  -->
                              </ul>
                           </div>
                        </div>
                    
                     <div class="tab-content p-relative wow fadeInUp" data-wow-duration="1s"
                     data-wow-delay=".3s" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="event" role="event" aria-labelledby="event-tab" tabindex="0">
                           <div class="row">
                           <?php 
                              while($row=mysqli_fetch_assoc($result)){

                              
                              
                              ?>
                              <div class="col-lg-4 col-md-6">
                              
                   
                                 <div class="w-img p-relative mb-30">
                            
                    
                               
                                    <a href="gallery.php"><img src="assets/img/portfolio/project/img-5.jpg" alt=""></a>
                                    <a href="gallery.php"><img width="200" height="150" src="admin/picture/<?php echo $row['image'];?>" alt=""></a>
                                                              
                                </div>
                              </div>
                              <div class="col-lg-4 col-md-6">
                                 <div class="w-img p-relative mb-30">
                                    <a href="#0"><img src="assets/img/portfolio/project/img-2.jpg" alt=""></a>
                                    
                                 </div>
                              </div>
                             
                              <div class="col-lg-4 col-md-6">
                                 <div class="w-img p-relative mb-30">
                                    <a href="#0"><img src="assets/img/portfolio/project/img-6.jpg" alt=""></a>
                                   
                                 </div>
                              </div>
                           </div>
                        </div>
                        <?php
                        }
                        ?>
                        <div class="tab-pane fade show" id="Infrastructure" role="tabpanel" aria-labelledby="Infrastructure-tab" tabindex="0">
                           <div class="row">
                              <div class="col-lg-4">
                                 <div class="w-img p-relative mb-30">
                                    <a href="#0"><img src="assets/img/portfolio/project/img-4.jpg" alt=""></a>
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="w-img p-relative mb-30">
                                    <a href="#0"><img src="assets/img/portfolio/project/img-5.jpg" alt=""></a>
                                 </div>
                              </div>
                              
                           </div>
                        </div>
                       
                     </div>
                  </div>
               </div>
         <?php
         $sql1 = "SELECT * FROM gallery";
         $result1 = mysqli_query($conn,$sql1) or die("query Failed");
         if(mysqli_num_rows($result1) > 0){
            $total = mysqli_num_rows($result1) ;
         
            $total_page = ($total/$limit);
            echo '    <div class="tp-blog-breadcrumb-pagination mb-80 mt-40">
            <nav class="blog-pagination" aria-label="...">
               <ul class="pagination">';
               if($page > 1){
                  echo '<li><a class="page-link">Prev</a></li>';
               }
              
            for($i = 1; $i <= $total; $i++){
               if($i == $page){
                  $active = "active";
               }else{
                  $active = "";
               }
               echo '<li class=" '.$active.'">
                           <a class="page-link" href="gallery.php?page='.$i.'">'.$i.'</a>
                     </li>';
            }
            if($total > $page){
               echo '<li><a class="page-link">Next</a></li>';
            }

          
            echo '</ul>';
         }
         ?>
              
            <!-- pagination start -->
                                <!-- <div class="tp-blog-breadcrumb-pagination mb-80 mt-40">
                                    <nav class="blog-pagination" aria-label="...">
                                       <ul class="pagination"> -->
                                          <!-- <li>
                                             <a class="page-link" href="#0">1</a></li>
                                          <li>
                                             <a class="page-link" href="#0">2</a>
                                          </li>
                                          <li><a class="page-link" href="#0">3</a></li>
                                          <li><a class="page-link" href="#0">4</a></li>
                                          <li>
                                             <a class="page-link active" href="#0"><i class="fa-regular fa-arrow-right"></i></a>
                                          </li> -->
                                       <!-- </ul> -->
                                    </nav>
                                </div>
            <!-- pagination end -->

            </div>
            </section>
         <!-- portfolio area end -->

    
      </main>

      <!-- footer area start -->
      <?php include("include/footer.php") ?>
      <!-- footer area end -->



      <!-- JS here -->
      <?php include("include/footer_js.php") ?>

   </body>


</html>
