<section class="trending destination pb-6 bg-grey pt-6">
         <div class="container">
            <div class="section-title text-center mb-5 pb-2 w-50 mx-auto">
               <h2 class="m-0">Our <span>Best Packages</span></h2>
               <p class="mb-0 black">Travel has helped us to understand the meaning of life and it has helped us become better people. Each time we travel, we see the world with new eyes.</p>
            </div>
            <div class="trend-box">
               <div class="price-navtab text-center mb-4">
                  <ul class="nav nav-tabs">
                     <?php 
                     $i=0;
                      $get_cat = q("SELECT * FROM `category` WHERE `cat_id`>0");
                      while($row = f($get_cat)){
                        $i++;
                     ?>
                     <li class="<?php if($i==1){?> active<?php }?>">
                        <a data-toggle="tab" href="#historical<?php echo $i?>"><?php echo $row['category_name']?></a>
                     </li>
                  <?php }?>
                  </ul>
               </div>
               <div class="tab-content">
                  <?php 
                     $i=0;
                      $get_cat = q("SELECT * FROM `category` WHERE `cat_id`>0");
                      while($row = f($get_cat)){
                        $i++;
                     ?>
                     <div id="historical<?php echo $i?>" class="tab-pane fade <?php if($i==1){?> in active <?php }?>">
                        <div class="row">
                           <?php 
                           $j=0;
                           $get_cat_link = q("SELECT * FROM `package` INNER JOIN category_link ON package.package_id=`category_link`.`package_id` WHERE `category`='".$row['cat_id']."' AND package.`is_destination_holiday`=1 LIMIT 3");
                           while($get_pkg = f($get_cat_link)){
                          ?>
                           <div class="col-lg-4 col-md-6 mb-4">
                              <div class="trend-item">
                                 <div class="trend-image">
                                    <img src="font_img/<?php echo $get_pkg['font_image'] ?>" alt="image">
                                 </div>
                                 <div class="tour-tag">
                                    <span class="old-price white">EMI Available</span>
                                 </div>
                                 <div class="trend-content-main home_pkg_tab">
                                    <div class="trend-content">
                                       <h4><a href="#"><?php echo $get_pkg['package_name'] ?></a></h4>
                                       <p class="mb-0 black prc">
                                          <i class="fa fa-clock-o" aria-hidden="true"></i> <?php echo duration_name($get_pkg['duration']) ?>
                                          <i class="fa fa-inr mr-1 ml-3" aria-hidden="true"></i>Starts From:<?php echo number_format($get_pkg['price']) ?>/Person</p>
                                    </div>
                                    <div class="trend-last-main">
                                       <p class="mb-0 trend-para black"><?php echo strip_tags(substr($get_pkg['summary'],0,strpos($get_pkg['summary'], ' ', 200))) ?>...</p>
                                       <div class="trend-last d-flex align-items-center justify-content-between">
                                          <a href="package-details.php?package_id=<?php echo $get_pkg['package_id'] ?>" class="nir-btn w-100">
                                             View Detail Itinerary &nbsp;<i class="fa fa-arrow-right" aria-hidden="true"></i>
                                          </a>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        <?php }?>
                        <div class="col-lg-12 text-center">
                              <a href="packages.php?cat_id=<?php echo $row['cat_id'] ?>">
                                 <button type="button" class="nir-btn pkg_btn">View All Packages <i class="fas fa-long-arrow-alt-right"></i></button>
                              </a>
                           </div>
                        </div>
                     </div>
                  <?php }?>
               </div>
            </div>
         </div>
      </section>