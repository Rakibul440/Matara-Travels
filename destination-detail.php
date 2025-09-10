<?php 
 include 'dir.php';
 include $dir."/include/connection.php";
 if(isset($_GET['desti_id'])){
    $desti_id = $_GET['desti_id'];
    $row = qf("SELECT * FROM `destinations` WHERE `did`=".$desti_id);
    $des_row = q("SELECT * FROM `destination_para` WHERE `des_id`=".$desti_id);
  }
 if(pisset('destination_query')){
   $cx_name     = post("cx_name");
   $cx_phone    = post("cx_phone");
   $cx_mail     = post("cx_mail");
   $message     = post("message");
   $enquiry_date = date("Y-m-d");
   $sql = q("INSERT INTO `enquiries`(`cx_name`, `cx_phone`, `cx_mail`, `cx_query`, `enquiry_date`) VALUES ('$cx_name', '$cx_phone', '$cx_mail', '$message', '$enquiry_date')"); 
   header("Location: thank-you.php");
die();
 }
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="zxx">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title><?php echo $row['desti_name']; ?> | Maa Tara Travels</title>
      <?php include 'includes/stylesheet.php'?>
   </head>
   <body>
      <!-- <div id="preloader">
         <div id="status"></div>
      </div> -->
      <?php include 'includes/header.php'?>
      <section class="breadcrumb-main" style="background-image: url(images/web/breadcrumb.jpg);">
         <div class="breadcrumb-outer pt-5">
            <div class="container">
                <div class="breadcrumb-content d-md-flex align-items-center pt-5 justify-content-center">
                    <h2 class="mb-0"><?php echo $row['desti_name']; ?></h2>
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
      <section class="blog blog-left">
        <div class="container">
            <div class="row">
                <div class="col-lg-9 col-md-9 col-sm-12">
                    <div class="blog-single">
                        <div class="blog-imagelist mb-2">
                           <div class="row">
                              <div class="col-lg-12 col-md-12 text-center dest_hdng">
                                 <h3 class="blog-title">
                                    <a class="yellow"><?php echo $row['heading']; ?>
                                    </a>
                                 </h3>
                              </div>
                           </div>
                        </div>
                        <?php while($des_row_f = f($des_row)){ ?>
                        <div class="row">
                              <div class="col-md-6 col-sm-6 col-xs-12 dstn_img">
                                 <img src="destination-img\<?php echo $des_row_f['image_link']; ?>" alt="image" class="rounded img-thumbnail">
                              </div>
                              <div class="col-md-6 col-sm-6 col-xs-12 dstn_img"> 
                                 <img src="destination-img\<?php echo $des_row_f['img2']; ?>" alt="image" class="rounded img-thumbnail">
                              </div>
                            <div class="col-lg-12 col-md-12">
                                <div class="blog-content mb-2 pt-1">
                                    <p class="black" style="text-align: justify;"><?php echo $des_row_f['para']; ?></p>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-12">
                    <div class="sidebar-sticky">
                        <div class="list-sidebar">
                            <div class="sidebar-item">
                                <form class="form-content" method="Post">
                                    <h4 class="title white text-center">Get A Quote!</h4>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label class="white">Your Name</label>
                                                <div class="input-box">
                                                    <i class="fa fa-user"></i>
                                                    <input type="text" name="cx_name" autocomplete="off" required placeholder="Name">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="white">Email Id</label>
                                                <div class="input-box">
                                                    <i class="fa fa-envelope"></i>
                                                    <input type="email" name="cx_mail" autocomplete="off" placeholder="Mail Id" required>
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
                                             <button type="Submit" name="destination_query" class="nir-btn w-100" style="font-size: 18px;">Send <i class="fas fa-location-arrow"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="sidebar-item">
                                <div class="sidebar-contact text-center" style="background-color: #000;">
                                 <a href="tel:9733300000">
                                    <i class=" fa fa-phone-alt white"></i>
                                    <h3 class="white" style="font-size: 26px;"><span>Call</span> Us Now</h3>
                                    <a href="tel:9733300000" class="phone white" style="font-size: 18px;">+91 97333-00000</a>
                                    <small class="white d-block mt-2" style="font-size: 14px;">Office Hours: 9.00am - 7.30pm</small>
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
   </body>
</html>