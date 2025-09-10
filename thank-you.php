<?php 
 include 'dir.php';
 include $dir."/include/connection.php";
 if(!empty($_GET['id'])){
    $get_booking_id=$_GET['id'];
 }
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="zxx">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Thank You | Maa Tara Travels</title>
      <?php include 'includes/stylesheet.php'?>
   </head>
   <body>
      <!-- <div id="preloader">
         <div id="status"></div>
      </div> -->
      <?php include 'includes/header.php'?>
      <section class="error overflow-hidden pb-8">
        <div class="container">
         <?php if(!empty($get_booking_id)){?>
            <div class="error-content text-center" style="box-shadow: rgb(0 0 0 / 24%) 0px 3px 8px;padding: 24px 10px 24px 10px;">
                <h2 class="mb-2" style="font-size: 35px;">Thank You! For Choosing MAA TARA TRAVELS</h2>
                <h3 class="m-0">We Have Received Your Package Booking Details,<br> <strong>Your Booking Id. <?php echo $get_booking_id ?></strong> <br> <span style="font-size: 16px;">(Note it Down to track your Package Booking Status)</span><br>
                   Will Be In Touch Shortly.</h3>
                <div class="error-btn mt-4">
                    <a href="index.php" class="nir-btn mr-2"><i class="fas fa-home white"></i> BACK TO HOMEPAGE</a>
                </div>
            </div>
         <?php }else{?>
            <div class="error-content text-center" style="box-shadow: rgb(0 0 0 / 24%) 0px 3px 8px;padding: 24px 10px 24px 10px;">
                <h2 class="mb-2">THANK YOU!</h2>
                <h3 class="m-0">We Have Received Your Query, Will Be In Touch Shortly.</h3>
                <div class="error-btn mt-4">
                    <a href="index.php" class="nir-btn mr-2"><i class="fas fa-home white"></i> BACK TO HOMEPAGE</a>
                </div>
            </div>
         <?php }?>
        </div>
      </section>
      <?php include 'includes/footer.php'?>
      <div id="back-to-top">
         <a href="#"></a>
      </div>
      <?php include 'includes/js.php'?>
   </body>
</html>