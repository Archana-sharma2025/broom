<div class="tp-header-2-top d-none d-lg-block">
            <div class="container">
               <div class="row align-items-center justify-content-center">
                  <div class="col-lg-10 col-xl-10">
                     <div class="tp-header-2-top-info">
                        <ul>
                           <li class="tp-header-2-top-ml-60">
                              <a href="tel:9990390810">
                                 <span><i class="flaticon-telephone-call"></i></span>+91-9811178901, 9810598114
                              </a>
                           </li>
                           <li class="tp-header-2-top-ml-80">
                              <a href="mailto:R.k.broomsco@gmail.com">
                                 <span><i class="flaticon-mail"></i></span><span class="__cf_email__">R.k.broomsco@gmail.com</span>
                              </a>
                           </li>
                           <li class="tp-header-2-top-ml-80">
                              <a href="https://www.google.com/maps/place/R+K+BROOMS+CO./@28.646561,77.036849,16z/data=!4m6!3m5!1s0x390d0509071a8e07:0xcc8169d9dea90369!8m2!3d28.6465612!4d77.0368489!16s%2Fg%2F11dx8nqjr9?hl=en&entry=ttu" target="_blank">
                              <span>
                                 <i class="flaticon-location"></i>
                              </span>Unit No 70, Vikas Nagar, New Delhi-110059</a>
                           </li>
                        </ul>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div id="header-sticky" class="tp-header-2-bottom header__sticky">
            <div class="container">
               <div class="header-wrapper p-relative z-index-1">
                  <div class="header-bg-shape"></div>
                  <div class="row align-items-center">
                     <div class="col-6 col-lg-6 col-xl-2">
                        <div class="tp-header-logo tp-header-logo-border">
                           <a href="index.html">
                              <img src="assets/img/logo/logo.png" alt="">
                           </a>
                        </div>
                     </div>
                     <div class="col-6 col-lg-6 col-xl-10">
                        <div class="tp-main-menu-2-area d-flex align-items-center justify-content-end justify-content-xl-center justify-content-xxl-end">
                           <div class="tp-main-menu home-2">
                              <nav id="tp-mobile-menu">
                                 <ul>
                                    <li><a href="index.php">Home</a></li>
                                    <li> <a href="about.php">About Us</a></li>
                                    <li class="has-dropdown"> <a href="#0">Our Products</a>
                                       <ul class="submenu">
                                          <li><a href="products.php"> 
                                                                     <?php
                                          $select_sql = "SELECT * FROM products";
                                          $s_query = mysqli_query($conn,$select_sql);
                                          while($row=mysqli_fetch_assoc($s_query)){
                                             $cate_id = $row['id'];
                                             $cate_name = $row['category'];
                                             echo "<i><a href='#0' value='$cate_name'>$cate_name</a></i>";
                                          }
                                          
                                          
                                          ?>
                                          </a></li>
                                          <!-- <li><a href="#0">Coconut Broom</a></li>
                                          <li><a href="#0">Bamboo Broom</a></li>
                                          <li><a href="#0">Khajur Fiber Broom</a></li>
                                          <li><a href="#0">Other's Products</a></li> -->
                                       </ul>
                                    </li>
                                    <li class="has-dropdown"><a href="#0">Our Gallery</a>
                                       <ul class="submenu">
                                          <li><a href="gallery.php">Photo Gallery</a></li>
                                          <li><a href="video.php">Video Gallery</a></li>
                                       </ul>
                                    </li>
                                    <li><a href="clients.php">Our Client</a></li>
                                    <li> <a href="contact.php">Contact</a></li>
                                 </ul>
                              </nav>
                           </div>
                           <div class="tp-header-2-right d-flex align-items-center">
                              <div class="tp-header-btn d-none d-xl-block">
                                 <a class="tp-btn" href="https://api.whatsapp.com/send?phone=919811178901" target="_blank">
                                 <i class="fa-brands fa-whatsapp"></i> WhatsApp Chat</a>
                              </div>
                              <div class="mobile-menu d-block d-xl-none text-end">
                                 <button class="tp-side-action tp-toogle hamburger-btn">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                 </button>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>