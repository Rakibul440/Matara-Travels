<section class="trending destination pb-6 pt-6">
   <div class="container">
      <div class="section-title text-center mb-5 pb-2 w-50 mx-auto">
         <h2 class="m-0">Our <span>Partnered Hotels</span></h2>
         <h4 class="mb-0 font-weight-normal">Book your stay with us, and you’ll be happy to come back</h4>
      </div>
      <div class="trend-box">
         <div class="tab-content">
            <div id="historical" class="tab-pane fade in active">
               <div class="row">
                  <?php 
                 $hotesl_query = q("SELECT * FROM `hotels` WHERE `is_destination_holiday`=1 AND `is_deleted`=0 ORDER BY `room_id` DESC LIMIT 3");
                 while ($get_details = f($hotesl_query)) {
               ?>
                  <div class="col-lg-4 col-md-6 mb-4">
                     <div class="trend-item">
                        <div class="trend-image">
                           <img src="font_img/<?php echo $get_details['font_image'] ?>" alt="image">
                           <div class="deal-item py-1 px-2" style="background-color: #F3362D;">
                              <p class="mb-0 white"><i class="fa fa-map-marker mr-2"></i> <?php echo hotek_location_name($get_details['location']) ?></p>
                           </div>
                        </div>
                        <div class="trend-content-main">
                           <div class="trend-content">
                              <h4 class="bordernone pt-0"><a href="#"><?php echo $get_details['room_name'] ?></a></h4>
                              <p class="mb-2 black">
                                 Starts From: <span class="font-weight-bold pink"><i class="fa fa-inr mr-1 ml-2" aria-hidden="true"></i><?php echo room_low_price($get_details['room_id'])?></span>/ Night
                              </p>
                              <p class="mb-0 trend-para black"><?php echo strip_tags(substr($get_details['summary'],0,150)) ?></p>
                              <div class="hotels_dtls trend-last d-flex align-items-center justify-content-between mt-2">
                                 <a href="hotel-detail-view.php?hotel_id=<?php echo $get_details['room_id'] ?>" class="nir-btn w-100">
                                    Detail View &nbsp;<i class="fa fa-arrow-right" aria-hidden="true"></i>
                                 </a>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               <?php }?>
                  <div class="col-lg-12 text-center">
                     <a href="our-hotels.php">
                        <button type="button" class="nir-btn pkg_btn" style="background-color: #1F4E92;">
                           View All Hotels <i class="fas fa-long-arrow-alt-right"></i>
                        </button>
                     </a>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>