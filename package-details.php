<?php 
 include 'dir.php';
 include $dir."/include/connection.php";
 $package_id = get('package_id');
$get_package = qf("SELECT * FROM `package` WHERE `package_id`='".$package_id."' AND is_deleted=0");
$sel_list    = qf("SELECT * FROM `package` WHERE `package_id`='".$package_id."' AND `is_deleted`=0");
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="zxx">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title><?php echo $get_package['package_name'] ?> | Maa Tara Travels</title>
      <?php include 'includes/stylesheet.php'?>
      <style type="text/css">
          .pkg_ovrvw ul{
            margin-left: 17px;
          }
          .pkg_inner .inner ul li{
            display: list-item;
            list-style-type: disc !important;
          }
          .pkg_inner .inner ul{
            list-style-type: disc !important;
            margin-left: 20px;
          }
      </style>
   </head>
   <body>
      <!-- <div id="preloader">
         <div id="status"></div>
      </div> -->
      <?php include 'includes/header.php'?>
      <section class="breadcrumb-main" style="background-image: url(images/web/breadcrumb_pkg.jpg);">
         <div class="breadcrumb-outer pt-5">
            <div class="container">
                <div class="breadcrumb-content d-md-flex align-items-center pt-5 justify-content-center">
                    <h2 class="mb-0"><?php echo $get_package['package_name'] ?></h2>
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
      <section class="blog trending destination-b">
        <div class="container">
            <div class="row">
                <div class="col-md-9 col-xs-9">
                    <div class="single-content">
                        <div class="single-full-title border-b1 mb-2 pb-2">
                            <div class="single-title pkg_hdng">
                                <h3 class="mb-1 text-center"><?php echo $get_package['package_name'] ?></h3>
                                <div class="rating-main d-sm-flex align-items-center" style="justify-content: space-between;">
                                    <p class="mb-0 mr-2 black">
                                        <i class="fas fa-road"></i> Destination Covered: <?php echo $get_package['destination_covered'] ?>
                                    </p>
                                    <p class="mb-0 mr-2 black">
                                        <i class="fas fa-calendar-alt"></i> Duration: <?php echo duration_name($get_package['duration']) ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="description-images mb-4">
                            <div class="thumbnail-images">
                                <div class="slider-store">
                                    <?php 
                                      for($i=1; $i<=7; $i++){
                                         if(!empty($sel_list['image_'.$i])){?>
                                     <div>
                                        <img src="file_store/products/big/<?php echo $sel_list['image_'.$i]?>" alt="1">
                                     </div>
                                 <?php } 
                                  }?>
                                </div>
                                <div class="slider-thumbs">
                                    <?php 
                                      for($i=1; $i<=7; $i++){
                                         if(!empty($sel_list['image_'.$i])){?>
                                     <div>
                                        <img src="file_store/products/big/<?php echo $sel_list['image_'.$i]?>" alt="1">
                                     </div>
                                 <?php } 
                                  }?>
                                </div>
                            </div>
                        </div>
                        <div class="description mb-2 pkg_ovrvw">
                            <h4 style="font-size: 22px;margin-bottom: 7px;">Overview</h4>
                            <p class="black"><?php echo $get_package['summary'] ?></p>
                        </div>
                        <div class="accrodion-grp faq-accrodion mb-4 pkg_accrdn" data-grp-name="faq-accrodion">
                            <h4 style="font-size: 22px;margin-bottom: 7px;">Package Itenary</h4>
                            <?php 
                                $sel_package_itenary = q("SELECT * FROM `itinerary` WHERE `package_id`='".$package_id."'");
                                $i=0;
                                  while($fetch_package_it = f($sel_package_itenary)){
                                $i++;
                              ?>
                            <div class="accrodion <?php if($i==1){?>active<?php }?>">
                                <div class="accrodion-title">
                                    <h5 class="mb-0"><span>Day <?php echo $i; ?></span> - <?php echo $fetch_package_it['itinerary_title']; ?></h5>
                                </div>
                                <div class="accrodion-content" style="display: block;">
                                    <div class="inner">
                                        <p><?php echo $fetch_package_it['itinerary_desc']; ?></p>
                                    </div>
                                </div>
                            </div>
                            <?php }?>
                        </div>
                        <div class="accrodion-grp faq-accrodion mb-4 pkg_accrdn" data-grp-name="faq-accrodion" style="border-top: 1px dashed #000;padding-top: 20px;">
                            <h4 style="font-size: 22px;margin-bottom: 7px;">Inclusion/Exclusion And Other Details</h4>
                            <?php 
                                $sel_package_extra_tab = q("SELECT * FROM `tabs` WHERE `package_id`='".$package_id."'");
                                $i=0;
                                  while($fetch_package_tab = f($sel_package_extra_tab)){
                                $i++;
                              ?>
                            <div class="accrodion <?php if($i==1){?>active<?php }?>">
                                <div class="accrodion-title">
                                    <h5 class="mb-0"><?php echo $fetch_package_tab['tabs_title']; ?></h5>
                                </div>
                                <div class="accrodion-content pkg_inner" style="display: block;">
                                    <div class="inner">
                                        <p><?php echo $fetch_package_tab['tabs_descp']; ?></p>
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
                                <form class="form-content">
                                    <h4 class="title white text-center"><?php echo $get_package['package_name'] ?></h4>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <h3 class="choosen-date white mb-0">
                                                    <i class="fas fa-rupee-sign"></i> Price: <?php echo number_format($get_package['price']) ?> / Person
                                                </h3>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group mb-0">
                                                <a href="package-booking.php?pkg_id=<?php echo $get_package['package_id']?>" class="nir-btn w-100" style="font-size: 20px;"><i class="fas fa-suitcase-rolling"></i> Book The Package</a>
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