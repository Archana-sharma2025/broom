<?php 

$conn = mysqli_connect("localhost","root","","profspgp_deepakjyoti");

$sql = "SELECT * FROM products";
$result = mysqli_query($conn,$sql);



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

        
         <!-- service details area start -->
         <section class="tp-shop-breadcrumb-area pt-120 pb-80">
               <div class="container">
                  <div class="row">
                    
                     <div class="col-lg-12">
                        <div class="tp-shop-right-box">
                           
                           <div class="tp-shop-item-wrapper">
                              <div class="row tp-gx-30">
                                <!-- Loop Start -->
                                 <?php 
                                 while($row=mysqli_fetch_assoc($result)){

                                    ?>

                                 
                          

                                 <div class="col-md-6 col-lg-6 col-xl-3">
                                    <div class="tp-shop-item text-center p-relative mb-50">
                                       <div class="tp-shop-item-thumb p-relative">
                                          <!-- <img src="assets/img/shop/GRASS MAD . STEEL BIG.png" alt=""> -->
                                          <img width="100%" height="150" src="admin/picture/<?php echo $row['image'];?>" alt="">
                                         
                                          <div class="tp-shop-action d-flex justify-content-center">
                                             
                                            <a href="https://api.whatsapp.com/send?phone=919811178901"> <button type="button" class="product-action-2">
                                                <i class="fa-brands fa-whatsapp"></i>
                                             </button></a>
                                             <button type="button" data-bs-toggle="modal" data-bs-target="#productModal" class="product-action-3" name="eye">
                                                <i class="fa-solid fa-eye"></i>
                                             </button>
                                          </div>
                                       </div>
                                       <div class="tp-shop-item-title-wrapper">
                                          <!-- <h4 class="tp-shop-item-title"><a href="#0">GRASS MAD . STEEL BIG</a></h4> -->
                                          <h4 class="tp-shop-item-title"><a href="#0"><?php echo $row['name'];?></a></h4>
                                         
                                          <div class="tp-product-price">
                                            <!-- <span class="tp-product-ammount">Grass Broom</span> -->
                                            <span class="tp-product-ammount"><?php echo $row['category'];?></span>
                                           
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                                          
                                 <?php

                                   }
                                 
                                   ?>
                         
                        
                            
                                 
                                
                                  <!-- Loop end -->


                                 <!-- pagination start -->
                                  <div class="tp-blog-breadcrumb-pagination mb-40 mt-30">
                                    <nav class="blog-pagination" aria-label="...">
                                       <ul class="pagination">
                                          <li><a class="page-link" href="#0">1</a></li>
                                          <li>
                                             <a class="page-link" href="#0">2</a>
                                          </li>
                                          <li><a class="page-link" href="#0">3</a></li>
                                          <li><a class="page-link" href="#0">4</a></li>
                                          <li>
                                             <a class="page-link active" href="#0"><i class="fa-regular fa-arrow-right"></i></a>
                                          </li>
                                       </ul>
                                    </nav>
                                 </div>
                                <!-- pagination end -->


                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </section>
         <!-- service details area end -->

         <!-- product quick view start -->
            <div class="product__modal modal fade" id="productModal" tabindex="-1" aria-labelledby="productModal" aria-hidden="true">
               <div class="modal-dialog modal-dialog-centered">
                  <div class="modal-content">
                     <div class="product__modal-wrapper">
                           <div class="product__modal-close">
                           <button class="product__modal-close-btn" type="button" data-bs-toggle="modal" data-bs-target="#productModal">
                              <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <g opacity="0.4">
                                       <path d="M21 1L1 21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                       <path d="M1 1L21 21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                 </g>
                              </svg>
                           </button>
                           </div>
                        
                           <div class="row">
                              <div class="col-xl-7 col-lg-6">
                                 <div class="product__details-thumb-tab mr-70">
                                    <div class="product__details-thumb-content w-img">
                                       <div class="tab-content" id="nav-tabContent">
                                       <?php
                                    // Display main image here
                                    foreach ($images as $img_id) {
                                          $r = "SELECT * FROM products WHERE id = $img_id";
                                          $m = mysqli_query($conn, $r);
                                          while ($d = mysqli_fetch_assoc($m)) {
                                             ?>
                                             <div class="tab-pane fade" id="nav-<?php echo $img_id; ?>" role="tabpanel" aria-labelledby="nav-<?php echo $img_id; ?>-tab">
                                                <img id="modalImage" src="admin/picture/<?php echo $d['image']; ?>" alt="">
                                             </div>
                                             <?php
                                          }
                                    }
                                    ?>


                                          <div class="tab-pane fade show active" id="nav-one" role="tabpanel" aria-labelledby="nav-one-tab">

                                     
                                        
                                        
                                             <!-- <img src="assets/img/shop/GRASS MAD . STEEL BIG.png" alt=""> -->
                                        
                                          
                                          </div>
                                        
                                        
                                         
                                     

                                          <div class="tab-pane fade" id="nav-two" role="tabpanel" aria-labelledby="nav-two-tab">
                                             <img src="assets/img/shop/GRASS MAD . STEEL BIG.png" alt="">
                                        
                                          </div>
                                       

                                          <div class="tab-pane fade" id="nav-three" role="tabpanel" aria-labelledby="nav-three-tab">
                                             <img src="assets/img/shop/GRASS MAD . STEEL BIG.png" alt="">
                                         
                                           

                                          </div>
                                          

                                          <div class="tab-pane fade" id="nav-four" role="tabpanel" aria-labelledby="nav-four-tab">
                                             <img src="assets/img/shop/GRASS MAD . STEEL BIG.png" alt="">
                                            
                                             
                                          </div>

                                    

                                          <div class="tab-pane fade" id="nav-four" role="tabpanel" aria-labelledby="nav-four-tab">
                                             <img src="assets/img/shop/GRASS MAD . STEEL BIG.png" alt="">
                                            
                                          
                                          </div>
                                       
                                       </div>                            
                                    </div>
                                    <div class="product__details-thumb-nav tp-tab">
                                       <nav>
                                        
                                         
                                          <div class="nav nav-tabs justify-content-sm-between" id="nav-tab" role="tablist">
                                          <?php
                                                // Example for looping through product images
                                                $images = [1, 2, 3, 4]; // Replace with your actual image IDs or array
                                                foreach ($images as $img_id) {
                                                   $r = "SELECT * FROM products WHERE id = $img_id";
                                                   $m = mysqli_query($conn, $r);
                                                   while ($d = mysqli_fetch_assoc($m)) {
                                                      ?>
                                                      <button class="nav-link" data-bs-toggle="tab" data-bs-target="#nav-<?php echo $img_id; ?>" type="button" data-img="admin/picture/<?php echo $d['image']; ?>">
                                                            <img src="admin/picture/<?php echo $d['image']; ?>" alt="">
                                                      </button>
                                                      <?php
                                                   }
                                                }
                                                ?>
                                                <button class="nav-link active" id="nav-one-tab" data-bs-toggle="tab" type="button" onclick="changeImage('admin/picture/<?php echo $d['image'];?>')">
                                                   <img src="admin/picture/<?php echo $d['image'];?>" alt="">
                                                </button>

                                                <button class="nav-link active" id="nav-one-tab" data-bs-toggle="tab" type="button" onclick="changeImage('admin/picture/<?php echo $d['image'];?>')">
                                                   <img src="admin/picture/<?php echo $d['image'];?>" alt="">
                                                </button>
                                                <button class="nav-link active" id="nav-one-tab" data-bs-toggle="tab" type="button" onclick="changeImage('admin/picture/<?php echo $d['image'];?>')">
                                                   <img src="admin/picture/<?php echo $d['image'];?>" alt="">
                                                </button>
                                                <button class="nav-link active" id="nav-one-tab" data-bs-toggle="tab" type="button" onclick="changeImage('admin/picture/<?php echo $d['image'];?>')">
                                                   <img src="admin/picture/<?php echo $d['image'];?>" alt="">
                                                </button>
                                                <button class="nav-link active" id="nav-one-tab" data-bs-toggle="tab" type="button" onclick="changeImage('admin/picture/<?php echo $d['image'];?>')">
                                                   <img src="admin/picture/<?php echo $d['image'];?>" alt="">
                                                </button>


                                          <!-- <button class="nav-link active" id="nav-one-tab" data-bs-toggle="tab" data-bs-target="#nav-one" type="button" role="tab" aria-controls="nav-one" aria-selected="true" name="submit1">
                                        

                                             <img src="assets/img/shop/GRASS MAD . STEEL BIG.png" alt="">
                                           
                                          
                                          </button> -->
                                          <!-- <button class="nav-link" id="nav-two-tab" data-bs-toggle="tab" data-bs-target="#nav-two" type="button" role="tab" aria-controls="nav-two" aria-selected="false">
                                             <img src="assets/img/shop/GRASS MAD . STEEL BIG.png" alt="">
                                          
                                          </button>
                                          <button class="nav-link" id="nav-three-tab" data-bs-toggle="tab" data-bs-target="#nav-three" type="button" role="tab" aria-controls="nav-three" aria-selected="false">
                                             <img src="assets/img/shop/GRASS MAD . STEEL BIG.png" alt="">
                                            
                                          </button>
                                          <button class="nav-link" id="nav-four-tab" data-bs-toggle="tab" data-bs-target="#nav-four" type="button" role="tab" aria-controls="nav-four" aria-selected="false">
                                             <img src="assets/img/shop/GRASS MAD . STEEL BIG.png" alt="">
                                          
                                          </button>
                                          <button class="nav-link" id="nav-five-tab" data-bs-toggle="tab" data-bs-target="#nav-five" type="button" role="tab" aria-controls="nav-five" aria-selected="false">
                                             <img src="assets/img/shop/GRASS MAD . STEEL BIG.png" alt="">
                                          
                                          </button> -->
                                 
                                          
                                          </div>
                                        
                                          
                                       </nav>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-xl-5 col-lg-6">
                                 <div class="product__details-wrapper">
            
                                    <div class="product__details-stock">
                                       <span>Grass Broom</span>
                                      
                                       
                                     
                                    </div>
                                    <h3 class="product__details-title">GRASS MAD . STEEL BIG</h3>
                                   
                                
            
                                    <div class="product__details-rating d-flex align-items-center">
                                       <div class="product__rating product__rating-2 d-flex">
                                             <span>
                                                <i class="fa-solid fa-star-sharp"></i>
                                             </span>
                                             <span>
                                                <i class="fa-solid fa-star-sharp"></i>
                                             </span>
                                             <span>
                                                <i class="fa-solid fa-star-sharp"></i>
                                             </span>
                                             <span>
                                                <i class="fa-solid fa-star-sharp"></i>
                                             </span>
                                             <span>
                                                <i class="fa-regular fa-star-half-stroke"></i>
                                             </span>
                                       </div>
                                       <div class="product__details-rating-count">
                                          <span>(5 customer review)</span>
                                       </div>
                                    </div>
                                                   
                                    <p>The most special thing about it is the grass used in it which is the softest and most durable grass which is carefully brought from the high hills of Assam, Siliguri, Garo and Meghalaya.</p>
                                    
                               
                                   
            
                                   
                                    <div class="product__details-action d-flex flex-wrap align-items-center">
                                    <a href="https://api.whatsapp.com/send?phone=919811178901"><button type="button" class="product-add-cart-btn product-add-cart-btn-3">
                                         Ask Price
                                       </button></a>
                                    </div>
                                  
                                 </div>
                              </div>
                           </div>
                     </div>
                  </div>
               </div>
            </div>
         <!-- product quick view end -->
   

      </main>

      <!-- footer area start -->
      <?php include("include/footer.php") ?>
      <!-- footer area end -->



      <!-- JS here -->
      <?php include("include/footer_js.php") ?>

   </body>


</html>
