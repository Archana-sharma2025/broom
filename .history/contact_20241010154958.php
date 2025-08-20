<?php
error_reporting(0);
$conn = mysqli_connect("localhost","root","","profspgp_deepakjyoti");
$message = "";

    //Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

if(isset($_POST['send'])){
   $name = mysqli_real_escape_string($conn,$_POST['name']);
   $email = mysqli_real_escape_string($conn,$_POST['email']);
   $mob = mysqli_real_escape_string($conn,$_POST['mobile']);
   $service = mysqli_real_escape_string($conn,$_POST['service']);
   $msg = mysqli_real_escape_string($conn,$_POST['message']);
  
   mysqli_query($conn,("INSERT INTO mailer (name,email,mobile,service,message) VALUE ('$name','$email','$mob','$service','$msg')"));
   $message = "<script>alert('Data Added Successfully in Database');</script>";
   echo $message;
//Load Composer's autoloader
require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
      //Server settings
      $mail->SMTPDebug = 0;                      //Enable verbose debug output
      $mail->isSMTP();                                            //Send using SMTP
      $mail->Host       = 'mail.emanch.org';                     //Set the SMTP server to send through
      $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
      $mail->Username   = 'info@emanch.org';                     //SMTP username
      $mail->Password   = 'mODunOt{,AiO';                               //SMTP password
      $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
      $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
  
      //Recipients
      $mail->setFrom('info@emanch.org', 'arru');
      $mail->addAddress('as3306188@gmail.com', 'profsys');   
   

    //Attachments
   

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'Test mailer2';
    $mail->Body    = "Sender Name - $name <br> Sender Email - $email <br> Mobile No.- $mob <br> Services - $service <br> Message - $msg ";
  

    $mail->send();
    echo "<script>alert('Message Has Been Sent !');</script>";
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
}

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

            <!-- back to top start -->
               <div class="back-to-top-wrapper">
                  <button id="back_to_top" type="button" class="back-to-top-btn">
                      <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M11 6L6 1L1 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                      </svg>               
                  </button>
               </div>
            <!-- back to top end -->
         
             <!-- contact area start -->
             <div class="tp-contact-area pt-120 pb-120">
               <div class="container">
                  <div class="row">
                     <div class="col-lg-4">
                        <div class="tp-contact-phone d-sm-flex justify-content-xl-end">
                           <div class="tp-contact-icon">
                              <a href="tel:008757845682"><i class="flaticon-telephone-call"></i></a>
                           </div>
                           <div class="contact-inner">
                              <p>Phone:</p>
                              <a href="tel:9811178901">+91-9811178901</a>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-4">
                        <div class="tp-contact-mail d-sm-flex justify-content-xl-center">
                           <div class="tp-contact-icon">
                              <a href="mail:R.k.broomsco@gmail.com "><i class="flaticon-mail"></i></a>
                           </div>
                           <div class="contact-inner">
                              <p>E-mail:</p>
                              <a href="mail:R.k.broomsco@gmail.com "><span class="__cf_email__" data-cfemail="a9c0c7cfc6e9c4c8c0c587cac6c4">R.k.broomsco@gmail.com </span></a>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-4">
                        <div class="tp-contact-location d-sm-flex justify-content-xl-start">
                           <div class="tp-contact-icon">
                              <a href="https://www.google.com/maps/@23.8297487,90.3766346,19z"><i class="flaticon-location"></i></a>
                           </div>
                           <div class="contact-inner">
                              <p>Address:</p>
                              <a target="_blank" href="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d112046.03976788622!2d76.9544457935066!3d28.646578970516412!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d0509071a8e07%3A0xcc8169d9dea90369!2sR%20K%20BROOMS%20CO.%20(DEEPAK%20JYOTI%20BROOM%20%C2%AE)!5e0!3m2!1sen!2sin!4v1728034741555!5m2!1sen!2sin">Unit No 70, Street, 10, Vikas Nagar, Deep Enclave, Delhi-110059</a>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         <!-- contact area end -->

              <!-- testimonial area start -->
              <section class="tp-testimonial-3-area p-relative pt-120" data-background="assets/img/testimonial/home-3/img-1.jpg">
            <div class="tp-testimonial-3-overlay"></div>
            <div class="tp-testimonial-3-shape">
               <img class="shape-1" src="assets/img/testimonial/home-3/bubble-1.png" alt="">
               <img class="shape-2" src="assets/img/testimonial/home-3/bubble-2.png" alt="">
            </div>
            <div class="container">
               <div class="row">
                  <div class="col-lg-6">
                     <div class="tp-testimonial-2-section-title-wrapper text-center">
                        <div class="tp-inner-pre">
                           <span><i class="flaticon-mop"></i></span>
                        </div>
                        <h3 class="tp-section__title mb-50">OUR LOVELY CUSTOMER</h3>
                     </div>
                     <div class="testimonial-active-3 splide wow fadeInLeft" data-wow-duration="1s"
                     data-wow-delay=".3s">
                        <div class="splide__arrows splide__arrows--ltr tp-btn-effect">
                           <button class="splide__arrow splide__arrow--prev">
                           <i class="fa-light fa-arrow-left"></i>
                         </button>
                           <button class="splide__arrow splide__arrow--next">
                            <i class="fa-light fa-arrow-right"></i>
                         </button>
                        </div>
                        <div class="splide__track">
                           <div class="splide__list">
                              <div class="splide__slide">
                                 <div class="tp-testimonial-2-wrapper">
                                    <div class="tp-testimonial-2-shape">
                                       <img src="assets/img/testimonial/home-2/shape.png" alt="">
                                    </div>
                                    <p>“Galley of type and scrambled it to make type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting chunks  first true generator on the Internet.</p>
                                    <h3 class="tp-testimonial-title">Remedios Linared</h3>
                                    <span>Web Developer</span>
                                 </div>
                              </div>
                              <div class="splide__slide">
                                 <div class="tp-testimonial-2-wrapper">
                                    <div class="tp-testimonial-2-shape">
                                       <img src="assets/img/testimonial/home-2/shape.png" alt="">
                                    </div>
                                    <p>“Galley of type and scrambled it to make type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting chunks  first true generator on the Internet.</p>
                                    <h3 class="tp-testimonial-title">Nadine Hansen</h3>
                                    <span>Web Designer</span>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-lg-6">
                     <form method="POST">
                     <div class="tp-testimonial-3-from p-relative wow fadeInRight" data-wow-duration="1s"
                     data-wow-delay=".3s" data-background="assets/img/brand/home-2/form-img.jpg" style="background-image: url(_assets/img/brand/home-2/form-img.html);">
                        <div class="tp-brands-from-overlay"></div>
                        <span class="tp-section__title-pre">GET A FREE QUOTE</span>
                        <h3 class="tp-brands-title">GET A FREE QUOTE</h3>
                        <div class="tp-brands-from-input">
                           <input type="text" placeholder="Full Name:" name="name">
                        </div>
                        <div class="tp-brands-from-input">
                           <input type="email" placeholder="Email Address:" name="email">
                        </div>
                        <div class="tp-brands-from-input">
                           <input type="text" placeholder="Phone No:" name="mobile">
                        </div>
                        <div class="tp-brands-from-input">
                           <select class="wide" style="display: none;" name="service">
                              <option>Choose Service:</option>

                                             <?php
                                 $select_sql = "SELECT * FROM category";
                                 $s_query = mysqli_query($conn,$select_sql);
                                 while($row=mysqli_fetch_assoc($s_query)){
                                    $cate_id = $row['id'];
                                    $cate_name = $row['category_name'];
                                    echo "<option value='$cate_name'>$cate_name</option>";
                                 }
                                 
                                 
                                 ?>

                              <!-- <option value="Cleaning Service">Cleaning Service</option> -->
                              <!-- <option value="Iron Service">Iron Service</option>
                              <option value="Carpet Service">Carpet Service</option> -->
                           </select><div class="nice-select wide" tabindex="0"><span class="current">Choose Service:</span><ul class="list"><li data-value="Choose Service:" class="option selected">Choose Service:</li><li data-value="Cleaning Service" class="option">Cleaning Service</li><li data-value="Iron Service" class="option">Iron Service</li><li data-value="Carpet Service" class="option">Carpet Service</li></ul></div>
                        </div>
                       <div class="tp-brands-from-input">
                        <textarea name="message" placeholder="Write Message..."></textarea>
                       </div>
                       <button class="tp-btn" name="send" id="btn">Submit Now <i class="fa-regular fa-arrow-right-long"></i></button>
                     
                     </div>
                  </div>
                  </form>
               </div>
            </div>
         </section>
      <!-- testimonial area end -->
     

    
      </main>

      <!-- footer area start -->
      <?php include("include/footer.php") ?>
      <!-- footer area end -->



      <!-- JS here -->
      <?php include("include/footer_js.php") ?>

   </body>


</html>
