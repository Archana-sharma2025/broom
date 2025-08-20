<?php 
include 'admin/db.php';
$limit = 4;
if(isset($_GET['page'])){
   $page = $_GET['page'];
}
else{
   $page = 1;
}
$offset = ($page-1) * $limit;

$sql = "SELECT * FROM video LIMIT {$offset},{$limit}";
$result = mysqli_query($conn,$sql) or die("<script>alert('server failed');</script>");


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
                        <h3 class="tp-section__title">Video Gallery</h3>

                        </div>
                     <div class="tab-content p-relative wow fadeInUp" data-wow-duration="1s"
                     data-wow-delay=".3s">
                        
                           <div class="row">
                              <?php
                              while($row=mysqli_fetch_assoc($result)){

                              
                              
                              ?>

                              <div class="col-lg-6 col-md-6">
                                  <iframe width="560" height="315" src="https://www.youtube.com/embed/<?php echo $row['link'];?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                              </div>
                              <?Php
                                  }
                              ?>
                              
                              <!-- <div class="col-lg-6 col-md-6">
                                  <iframe width="560" height="315" src="https://www.youtube.com/embed/dZFP3dhTS4w?si=x61KowKoMutlfypK" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                              </div> -->
                             
                       
                           </div>
                     </div>
                  </div>
               </div>
               <?php

               $pagination = "SELECT * FROM video where 1";
               $p_result =  mysqli_query($conn,$pagination) or die("<script>alert('server failed');</script>");
               if(mysqli_num_rows($p_result)>0)
               {

               $total_record = mysqli_num_rows($p_result);
               $total_page = ceil($total_record/$limit);
               
               ?>
              
            <!-- pagination start -->
                                <div class="tp-blog-breadcrumb-pagination mb-80 mt-40">
                                    <nav class="blog-pagination" aria-label="...">
                                       <ul class="pagination">
                                       <?php if($page>1){?>
                                       <li>
                                             <a class="page-link active" href="video.php?page=<?php echo $page-1;?>"><i class="fa-regular fa-arrow-right"></i></a>
                                          </li>
                                          <?php
                                       }
                                       ?>

                                          <?php 
                                          for($i=1;$i<=$total_page;$i++){                                          
                                          ?>
                                          <li><a class="page-link" href="video.php?page=<?php echo $i;?>"><?php echo $i;?></a></li>

                                          <?php
                                          }
                                          ?>
                                          <!-- <li>
                                             <a class="page-link" href="#0">2</a>
                                          </li>
                                          <li><a class="page-link" href="#0">3</a></li>
                                          <li><a class="page-link" href="#0">4</a></li> -->
                                          <?php
                                          if($page<$total_page){

                                          
                                          ?>
                                          <li>
                                             <a class="page-link active" href="video.php?page=<?php echo $page+1;?>"><i class="fa-regular fa-arrow-right"></i></a>
                                          </li>
                                          <?php
                                          }
                                          ?>
                                         
                                       </ul>
                                    </nav>
                                </div>
                                <?php
                                 }
                                ?>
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
