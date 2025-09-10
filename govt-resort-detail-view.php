<?php 
 include 'dir.php';
 include $dir."/include/connection.php";
 $hotel_id = get('hotel_id');
$get_hotel = qf("SELECT * FROM `hotels` WHERE `room_id`='".$hotel_id."' AND is_deleted=0");
 if(pisset('hotel_booking')){
   $hotel_id   = post('hotel_id');
   $cx_name     = post("cx_name");
   $cx_phone    = post("cx_phone");
   $arrival_date = post("arrival_date");
   $message     = post("message");
   $enquiry_date = date("Y-m-d");
   $sql = q("INSERT INTO `hotel_booking`(`hotel_id`,`cx_name`, `cx_phone`, `arrival_date`, `message`, `enquiry_date`) VALUES ('$hotel_id','$cx_name', '$cx_phone', '$arrival_date', '$message', '$enquiry_date')"); 
   header("Location: thank-you.php");
die();
 }
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="zxx">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title><?php echo $get_hotel['room_name'] ?> | Maa Tara Travels</title>
      <?php include 'includes/stylesheet.php'?>
   </head>
   <body>
      <!-- <div id="preloader">
         <div id="status"></div>
      </div> -->
      <?php include 'includes/header.php'?>
      <section class="breadcrumb-main" style="background-image: url(images/web/hotel.jpg);">
         <div class="breadcrumb-outer pt-5">
            <div class="container">
                <div class="breadcrumb-content d-md-flex align-items-center pt-5 justify-content-center">
                    <h2 class="mb-0"><?php echo $get_hotel['room_name'] ?></h2>
                </div>
            </div>
         </div>
         <div class="dot-overlay"></div>
      </section>
      <section class="blog trending destination-b">
        <div class="container">
            <div class="row">
                <div class="col-md-9 col-xs-9">
                    <div class="single-content">
                        <div class="single-full-title border-b1 mb-2 pb-2">
                            <div class="single-title pkg_hdng">
                                <h3 class="mb-1 text-center"><?php echo $get_hotel['room_name'] ?></h3>
                                <div class="rating-main d-sm-flex align-items-center" style="justify-content: space-between;">
                                    <p class="mb-0 mr-2 black">
                                        <i class="fa fa-map-marker"></i> Hotel Location: <?php echo $get_hotel['address'] ?>
                                    </p>
                                   <!--  <p class="mb-0 mr-2 black">
                                        <i class="fas fa-inr"></i> Starts From: <?php echo room_low_price($get_hotel['room_id']) ?>/Night
                                    </p> -->
                                </div>
                            </div>
                        </div>
                        <div class="single-slider">
                           <div class="slider-store">
                                    <?php 
                                      for($i=1; $i<=7; $i++){
                                         if(!empty($get_hotel['image_'.$i])){?>
                                     <div>
                                        <img src="file_store/products/hotels/<?php echo $get_hotel['image_'.$i]?>" alt="1">
                                     </div>
                                 <?php } 
                                  }?>
                                </div>
                                <div class="slider-thumbs">
                                    <?php 
                                      for($i=1; $i<=7; $i++){
                                         if(!empty($get_hotel['image_'.$i])){?>
                                     <div>
                                        <img src="file_store/products/hotels/<?php echo $get_hotel['image_'.$i]?>" alt="1">
                                     </div>
                                 <?php } 
                                  }?>
                                </div>
                        </div>
                        <div class="description mb-2 pkg_ovrvw">
                            <h4 style="font-size: 22px;margin-bottom: 7px;">Overview</h4>
                            <p class="black"><?php echo $get_hotel['summary'] ?></p>
                        </div>
                        <div class="accrodion-grp faq-accrodion mb-4 pkg_accrdn" data-grp-name="faq-accrodion">
                            <h4 style="font-size: 22px;margin-bottom: 7px;">Rooms</h4>
                            <?php 
                                $sel_package_itenary = q("SELECT * FROM `hotel_rooms` WHERE `room_id`='".$hotel_id."'");
                                $i=0;
                                  while($fetch_package_it = f($sel_package_itenary)){
                                $i++;
                              ?>
                            <div class="accrodion <?php if($i==1){?>active<?php }?>">
                                <div class="accrodion-title">
                                    <h5 class="mb-0"><span><?php echo $fetch_package_it['room_name']; ?></span></h5>
                                </div>
                                <div class="accrodion-content" style="display: block;">
                                    <div class="inner">
                                       <div class="product-item__outer w-100 border p-2 mb-2">
                                             <div class="row d-flex align-items-center hotl_room justify-content-between">
                                                <div class="col-md-12 col-lg-12">
                                                   <div class="rooms-content py-1">
                                                      <h4 class="mb-1">
                                                         <a href="#" class="font-weight-bold"><?php echo $fetch_package_it['room_name']; ?></a>
                                                      </h4>
                                                      <div class="row">
                                                         <div class="col-lg-12">
                                                            <a href="#" class="text-underline font-size-14">
                                                            <?php echo $fetch_package_it['room_desc']; ?>
                                                            </a>
                                                         </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                <!-- <div class="col-md-4 col-lg-4">
                                                   <div class="rooms-pricing text-center">
                                                      <p class="mb-1" style="color: #fff !important;">Starts From <span class="font-weight-bold ml-1"> <i class="fas fa-inr"></i><?php echo $fetch_package_it['room_price']; ?></span>
                                                         <span>/ Night</span>
                                                      </p>
                                                   </div>
                                                </div> -->
                                             </div>
                                       </div>
                                    </div>
                                </div>
                            </div>
                        <?php }?>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-xs-3">
                    <div class="sidebar-sticky">
                        <div class="list-sidebar">
                            <div class="sidebar-item">
                                <form class="form-content" method="Post">
                                    <h4 class="title white text-center">Book Your Stay!</h4>
                                    <p class="white">Fill the details accordingly & will reach you shortly.</p>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <input type="hidden" name="hotel_id" value="<?php echo $hotel_id?>">
                                            <div class="form-group">
                                                <label class="white">Hotel Name</label>
                                                <div class="input-box">
                                                    <i class="fa fa-home"></i>
                                                    <input type="text" value="<?php echo $get_hotel['room_name']?>" readonly autocomplete="off" required placeholder="Name">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="white">Your Name</label>
                                                <div class="input-box">
                                                    <i class="fa fa-user"></i>
                                                    <input type="text" name="cx_name" autocomplete="off" required placeholder="Name">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="white">Arrival Date</label>
                                                <div class="input-box">
                                                    <i class="fa fa-calendar"></i>
                                                    <input type="date" name="arrival_date" autocomplete="off" placeholder="Arrival date" required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="white">Contact Number</label>
                                                <div class="input-box">
                                                    <i class="fa fa-phone-alt"></i>
                                                    <input type="Number" name="cx_phone" autocomplete="off" placeholder="Phone No." required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="white">Message(If Any)</label>
                                                <div class="input-box">
                                                    <i class="fas fa-edit"></i>
                                                    <textarea name="message" placeholder="Message If Any" autocomplete="off" required></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group mb-0">
                                             <button type="Submit" name="hotel_booking" class="nir-btn w-100" style="font-size: 18px;">Send <i class="fas fa-location-arrow"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="sidebar-item">
                                <div class="sidebar-contact text-center bg-navy">
                                    <a href="tel:9733300000">
                                    <i class=" fa fa-phone-alt white"></i>
                                    <h3 class="white"><span>Call Us</span> For Any Query!</h3>
                                    <a href="tel:9733300000" class="phone white">+91 97333-00000</a>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
      <?php include 'includes/footer.php'?>
      <div id="back-to-top">
         <a href="#"></a>
      </div>
      <?php include 'includes/js.php'?>
      <script src="js/custom-accordian.js"></script>
   </body>
</html>