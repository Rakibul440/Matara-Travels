<section class="top-deals bg-grey pt-6 pb-6">
         <div class="container">
            <div class="section-title text-center mb-5 pb-2 w-50 mx-auto">
               <h2 class="m-0">Find Your <span>Favourite Destination</span></h2>
               <p class="mb-0 black">Travel has helped us to understand the meaning of life and it has helped us become better people. Each time we travel, we see the world with new eyes.</p>
            </div>
            <div class="row team-slider">
               <?php 
                 $destiny_query = q("SELECT * FROM `destinations` WHERE `parent`=0 AND `is_popular`=1 ORDER BY `did` DESC LIMIT 6");
                 while ($get_details = f($destiny_query)) {
               ?>
               <div class="col-lg-4 slider-item">
                  <div class="slider-image">
                     <img src="file_store/products/deatination_home_img/<?php echo $get_details['home_img'] ?>" alt="<?php echo $get_details['desti_name'] ?>">
                  </div>
                  <div class="slider-content">
                     <h6 class="font-weight-normal"><i class="fa fa-map-marker-alt"></i> <?php echo $get_details['desti_name'] ?></h6>
                     <p class="black"><?php echo strip_tags(substr(destiny_para($get_details['did']), 0, 160))?>...</p>
                     <div class="deal-price">
                        <a href="destination-detail.php?desti_id=<?php echo $get_details['did']?>" class="nir-btn w-100">
                           View Details <i class="fa fa-chevron-right" aria-hidden="true" style="font-size: 16px;"></i>
                        </a>
                     </div>
                  </div>
               </div>
            <?php }?>
            </div>
         </div>
      </section>