<?php 
 include 'dir.php';
 include $dir."/include/connection.php";
 if(isset($_GET['off_id'])){
    $off_id = $_GET['off_id'];
    $row = qf("SELECT * FROM `destinations` WHERE `parent`='".$off_id."' AND `is_offbeat`='1' ");
  }
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="zxx">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title><?php echo destiny_parent($row['parent'])?> Offbeat Destinations -  Maa Tara Travels</title>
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
                    <h2 class="mb-0"><?php echo destiny_parent($row['parent'])?> Offbeat Destinations</h2>
                </div>
            </div>
         </div>
         <div class="dot-overlay"></div>
      </section>
      <section class="blog trending destination-b pb-6">
         <div class="container">
            <div class="row">
               <div class="col-lg-12 col-xs-12 mb-4">
                  <div class="trend-box">
                     <div class="row">
                         <?php 
                            $fetch_data = ("SELECT * FROM `destinations` WHERE `parent`='".$off_id."' AND `is_offbeat`='1' ORDER BY did ASC");
                            $fetch_data = q($fetch_data);
                            $i=0;
                            while($fetch_details = f($fetch_data)){
                            $i++;
                        ?>
                        <div class="col-lg-3 col-md-4 col-xs-12 mb-4 offbeat">
                           <div class="trend-item">
                              <a href="destination-detail.php?desti_id=<?php echo $fetch_details['did']; ?>">
                                  <div class="trend-image">
                                     <img src="destination-img\<?php echo destiny_image($fetch_details['did']); ?>" alt="image">
                                  </div>
                              </a>
                              <div class="trend-content-main">
                                 <div class="trend-content">
                                    <h4><a href="destination-detail.php?desti_id=<?php echo $fetch_details['did']; ?>"><?php echo $fetch_details['desti_name']; ?></a></h4>
                                 </div>
                                 <div class="trend-last-main">
                                    <p class="mb-0 trend-para black">
                                       <?php echo strip_tags(substr(destiny_para($fetch_details['did']),0,100)); ?>
                                    </p>
                                    <a href="destination-detail.php?desti_id=<?php echo $fetch_details['did']; ?>" class="nir-btn w-100">
                                        Detail View <i class="fas fa-long-arrow-alt-right"></i>
                                    </a>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <?php }?>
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