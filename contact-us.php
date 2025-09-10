<?php 
 include 'dir.php';
 include $dir."/include/connection.php";
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="zxx">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Contact Maa Tara Travels</title>
      <?php include 'includes/stylesheet.php'?>
   </head>
   <style>
   
   @media only screen and (max-width: 600px) {
      .mobile-p {
    margin-top: 47px;
    border-radius: 5px;
}
}
   
   </style>
   <body>
      <!-- <div id="preloader">
         <div id="status"></div>
      </div> -->
      <?php include 'includes/header.php'?>
      <section class="breadcrumb-main" style="background-image: url(images/web/contact.jpg);">
         <div class="breadcrumb-outer pt-5">
            <div class="container">
                <div class="breadcrumb-content d-md-flex align-items-center pt-5 justify-content-center">
                    <h2 class="mb-0">Contact Us</h2>
                    <!-- <nav aria-label="breadcrumb">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">About Us</li>
                        </ul>
                    </nav> -->
                </div>
            </div>
         </div>
         <div class="dot-overlay"></div>
      </section>
      
      <section class="contact-main pt-7 contact1 bg-grey pb-0">
        <div class="container">
            <div class="contact-info">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                        <div class="contact-info">
                            <h3 class="text-center">OUR CONTACT DETAILS</h3>
                            <p class="mb-4 black" style="text-align: justify;">With a base in Dooars and an insatiable wanderlust. On the twenty-fifth day of August 2009, as I sat on the roof of my shabby apartment, staring at the dark starless sky, my heart filled with an unknown melancholy and my spirit craved more adventure.</p>
                            <div class="info-item d-flex align-items-center bg-white mb-3">
                                <div class="info-icon">
                                    <i class="fa fa-map-marker"></i>
                                </div>
                                <div class="info-content pl-2">
                                    <p class="m-0 black mb-1">DHUPGURI OFFICE</p>
                                    <p class="m-0 black">MAA TARA TRAVELS, Ward No.6, Vivekananda Para, Dhupguri, Jalpaiguri, West Bengal -  735210</p>
                                    
                                </div>
                            </div>
                            <div class="info-item d-flex align-items-center bg-white mb-3">
                                <div class="info-icon">
                                    <i class="fa fa-map-marker"></i>
                                </div>
                                <div class="info-content pl-2">
                                    <p class="m-0 black mb-1">KOLKATA OFFICE</p>
                                    <p class="m-0 black">1GD-291, GD Block, Sector 3, Bidhannagar, Kolkata, West Bengal - 700106</p>
                                </div>
                            </div>
                            <div class="info-item d-flex align-items-center bg-white mb-3">
                                <div class="info-icon">
                                    <i class="fa fa-phone fa-flip-horizontal"></i>
                                </div>
                                <div class="info-content pl-2">
                                    <p class="m-0"><a href="tel:9733300000"> +91 97333-00000 (Dhupguri Office)</a></p>
                                    <p class="m-0"><a href="tel:9830052780"> +91 98300-52780 (Kokata Office)</a></p>
                                </div>
                            </div>
                            <div class="info-item d-flex align-items-center bg-white mb-3">
                                <div class="info-icon">
                                    <i class="fa fa-envelope"></i>
                                </div>
                                <div class="info-content pl-2">
                                    <p class="m-0"><a href="mailto:info@maataratravels.com">info@maataratravels.com</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12" style="display: flex;align-items: center;">
                        <div class="contact-form" style="box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;padding: 22px 20px 22px 20px;background-color: #fff;">
                            <h3 class="">GET IN TOUCH !</h3>
                            <p class="mb-4 black">Kindly Fill The Form Accordingly and Will Be In Touch Shortly.</p>
                            <form method="post" action="send_mail.php">
                                <div class="form-group">
                                    <input type="text" name="cx_name" class="form-control" placeholder="Enter Your Name" autocomplete="off" required>
                                </div>
                                <div class="form-group">
                                    <input type="email" name="cx_email" class="form-control" placeholder="Your Mail Id" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <input type="Number" name="cx_phone" class="form-control" placeholder="Contact Number" autocomplete="off" required>
                                </div>
                                <div class="textarea">
                                    <textarea class="form-control" rows="5" name="message" placeholder="Your Message" autocomplete="off"></textarea>
                                </div>
                                <div class="comment-btn text-right mt-1">
                                    <button type="submit" name="send_mail" class="nir-btn" style="width: 100%;font-size: 18px;">
                                        Submit <i class="fas fa-location-arrow"></i> 
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <section class="breadcrumb-main" style="background-image: url(images/web/contact.jpg);">
         <div class="breadcrumb-outer pt-5">
            <div class="container">
                <div class="breadcrumb-content d-md-flex align-items-center pt-5 justify-content-center">
                    <h2 class="mb-0">Bank Details</h2>
                    <!-- <nav aria-label="breadcrumb">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">About Us</li>
                        </ul>
                    </nav> -->
                </div>
            </div>
         </div>
         <div class="dot-overlay"></div>
      </section>
      <br><br><br><br>
      <section class="contact-main pt-3 contact1 bg-grey pb-0">
        <div class="container mt-0 pb-3">
            <div class="contact-info">
                <div class="row">
                    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 justify-content-center" style="display: none;align-items: center;">
                        <div class="contact-form" style="box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;padding: 6px;background-color: #fff;">
                            <img src="images/web/1.1.jpg">
                        </div>
                    </div>
                    <!--<div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 justify-content-center" style="display: flex;align-items: center;">-->
                    <!--    <div class="contact-form" style="box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;padding: 20px 20px 20px 20px;background-color: #fff;">-->
                    <!--        <h3 class="">INDUSIND BANK, MAA TARA TRAVELS</h3>-->
                    <!--        <h3 class="">A/C No. 201001737951</h3>-->
                    <!--        <h3 class="">IFSC: INDB0000335</h3>-->
                    <!--        <h3>BRANCH: DHUPGURI</h3>-->
                    <!--    </div>-->
                    <!--</div>-->
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 justify-content-center" style="display: flex;align-items: center;">
                        <div class="contact-form mobile-p" style="box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;padding: 6px;background-color: #fff;">
                            <img src="images/qrcode.png" >
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
        <div class="map mt-10">
            <div style="width: 100%">
                <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d28543.525630420045!2d89.012688!3d26.586278!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39e39a194f781c89%3A0x6e054cb508185a06!2sMaa%20Tara%20Travels!5e0!3m2!1sen!2sin!4v1675926815543!5m2!1sen!2sin" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </section>
      <?php include 'includes/footer.php'?>
      <div id="back-to-top">
         <a href="#"></a>
      </div>
      <?php include 'includes/js.php'?>
   </body>
</html>