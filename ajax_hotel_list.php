<?php
include 'dir.php';
 include $dir."/include/connection.php";
if(isset($_GET['location'])){
    $location_id = $_GET['location_id'];
    if(isset($_GET['govt'])){
        if($location_id==0){
            $sel_package = q("SELECT * FROM `hotels` WHERE `room_id`>0 AND `is_deleted`=0 AND `is_govt_resort`=1");
        }else{
            $sel_package = q("SELECT * FROM `hotels` WHERE `room_id`>0 AND `is_deleted`=0 AND `is_govt_resort`='1' AND `location`='".$location_id."'"); 
        }
    }else{
       if($location_id==0){
            $sel_package = q("SELECT * FROM `hotels` WHERE `is_destination_holiday`=1 AND `is_deleted`=0 AND `is_govt_resort`=0  ORDER BY `room_id`");
        }else{
            $sel_package = q("SELECT * FROM `hotels` WHERE `room_id`>0 AND `is_govt_resort`='0' AND `location`='".$location_id."'"); 
        } 
    }
    $i=0;
    ?>
        <?php
    while($get_details = f($sel_package)){
        $i++;
        ?>
            <div class="col-lg-6 col-md-6 col-xs-12 mb-4">
                               <div class="trend-item">
                                  <div class="trend-image">
                                    <a href="hotel-detail-view.php?hotel_id=<?php echo $get_details['room_id'] ?>">
                                     <img src="font_img/<?php echo $get_details['font_image'] ?>" alt="image">
                                    </a>
                                  </div>
                                  <div class="trend-content-main">
                                     <div class="trend-content">
                                        <h4><a href="hotel-detail-view.php?hotel_id=<?php echo $get_details['room_id'] ?>"><?php echo $get_details['room_name'] ?></a></h4>
                                        <p class="mb-0 pink"><i class="fa fa-map-marker mr-1"></i> <?php echo $get_details['address'] ?></p>
                                     </div>
                                     <div class="trend-last-main">
                                        <p class="mb-0 trend-para black"><?php echo strip_tags(substr($get_details['summary'],0,210))?>...</p>
                                        <div class="trend-last d-flex align-items-center justify-content-between bg-navy">
                                           <p class="mb-0 white">
                                            From: <span>₹ <?php echo room_low_price($get_details['room_id'])?> / Night</span>
                                           </p>
                                           <div class="trend-price">
                                              <a href="hotel-detail-view.php?hotel_id=<?php echo $get_details['room_id'] ?>">
                                               <button type="button" class="nir-btn pkg_btn">View Details <i class="fas fa-long-arrow-alt-right"></i></button>
                                               </a>
                                           </div>
                                        </div>
                                     </div>
                                  </div>
                               </div>
            </div>
        <?php }?>
    <?php }?>