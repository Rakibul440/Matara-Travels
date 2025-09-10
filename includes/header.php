<header class="main_header_area">
         <div class="header-content bg-blue">
            <div class="container d-flex align-items-center justify-content-between">
               <div class="links">
                  <ul>
                     <li><a href="tel:9733300000" class="white"><i class="fa fa-phone fa-flip-horizontal"></i> +91 97333-00000/98591-23450</a></li>
                     <li><a href="mailto:info@maataratravels.com" class="white"><i class="fa fa-envelope"></i> <span> info@maataratravels.com</span></a></li>
                     <li class="d-none d-sm-none d-md-none d-lg-inline-block"><a href="https://www.google.com/maps/place/Maa+Tara+Travels/@26.5862782,89.0126883,15z/data=!4m5!3m4!1s0x0:0x6e054cb508185a06!8m2!3d26.5862803!4d89.012689" target="_blank" class="white"><i class="fa fa-map-marker" aria-hidden="true"></i>  Vivekananda Para, Dhupguri, Jalpaiguri, West Bengal</a></li>
                  </ul>
               </div>
               <div class="links float-right d-none d-sm-block px-3">
                  <ul>
                     <li><a href="https://www.facebook.com/maataratravelsdhupguri/" target="_blank"><i class="fab fa-facebook white" aria-hidden="true"></i></a></li>
                     <li><a href="https://twitter.com/_maataratravels" target="_blank"><i class="fab fa-twitter white" aria-hidden="true"></i></a></li>
                     <li><a href="#"><i class="fab fa-instagram white" aria-hidden="true"></i></a></li>
                     <li><a href="#"><i class="fab fa-youtube white" aria-hidden="true"></i></a></li>
                  </ul>
               </div>
            </div>
         </div>
         <div class="header_menu" id="header_menu">
            <nav class="navbar navbar-default">
               <div class="container" style="width: 100%;">
                  <div class="navbar-flex d-flex align-items-center justify-content-between w-100 pb-2 pt-2">
                     <div class="navbar-header">
                        <a class="navbar-brand" href="index.php">
                        <img src="images/web/logo.png" alt="maa-tara-travels-logo">
                        </a>
                     </div>
                     <div class="navbar-collapse1 d-flex align-items-center" id="bs-example-navbar-collapse-1" >
                         <?php
                              $get_url = str_replace('/[^0-9]/',"",basename($_SERVER['SCRIPT_NAME']));
                             ?>
                        <ul class="nav navbar-nav" id="responsive-menu">
                           <li class="<?php if($get_url == 'index.php'){?> active <?php }?>">
                              <a href="index.php">Home</a>
                           </li>
                           <li class="<?php if($get_url == 'about-us.php'){?> active <?php }?>">
                              <a href="about-us.php">About Us</a>
                           </li>
                           <li class="submenu dropdown <?php if($get_url == 'destination-detail.php' || $get_url == 'offbeat-destination.php'){?> active <?php }?>">
                              <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Destinations <i class="icon-arrow-down" aria-hidden="true"></i></a>
                              <ul class="dropdown-menu">
                                 
                                 <?php 
                                    $sel_submenu = q("SELECT * FROM `destinations` WHERE `parent`='0' AND `is_offbeat`='2'");
                                    while($fetch_submenu = f($sel_submenu)){
                                 ?>
                                 <li class="submenu dropdown">
                                    <a href="destination-detail.php?desti_id=<?php echo $fetch_submenu['did']; ?>" class="dropdown-toggle" data-toggle="dropdown"><?php echo ($fetch_submenu['desti_name']); ?>
                                     <?php if(did_count($fetch_submenu['did'])>0){?>
                                       <i class="fa fa-angle-right" aria-hidden="true"></i>
                                    <?php }?>
                                    </a>
                                    <?php
                                        $query = "SELECT * FROM `destinations` WHERE `parent`='".$fetch_submenu['did']."'";
                                        if(qc($query)>0){
                                        ?>
                                    <ul class="dropdown-menu">
                                       <?php 
                                                $query = q($query);
                                                while($fetch_query = f($query)){
                                             ?>
                                       <li><a href="destination-detail.php?desti_id=<?php echo $fetch_query['did']; ?>"><?php echo ($fetch_query['desti_name']); ?></a></li>
                                       <?php } ?>
                                    </ul>
                                    <?php } ?>
                                 </li>
                                 <?php } ?>
                              </ul>
                           </li>
                           <li class="submenu dropdown <?php if($get_url == 'packages.php' || $get_url == 'package-details.php'){?> active <?php }?>">
                              <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Packages <i class="icon-arrow-down" aria-hidden="true"></i></a>
                              <ul class="dropdown-menu">
                                 <?php 
                                    $sel_tourmenu = q("SELECT * FROM `category` WHERE `cat_id`>'0' ORDER BY cat_id ASC");
                                    while($fetch_submenu = f($sel_tourmenu)){
                                 ?>
                                 <li class="submenu dropdown">
                                    <a href="packages.php?cat_id=<?php echo $fetch_submenu['cat_id']?>" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"><?php echo $fetch_submenu['category_name']; ?></a>
                                    <!-- <ul class="dropdown-menu">
                                       <li><a href="#">Darjeeling</a></li>
                                    </ul> -->
                                 </li>
                                 <?php }?>
                              </ul>
                           </li>
                           
                           <li class="submenu dropdown">
                              <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Stay <i class="icon-arrow-down" aria-hidden="true"></i></a>
                              <ul class="dropdown-menu">
                                  <li class="submenu dropdown <?php if($get_url == 'our-hotels.php' || $get_url == 'hotel-detail-view.php'){?> active <?php }?>">
                                      <a href="our-hotels.php">Hotels </a>
                                   </li>
                                   <li class="submenu dropdown <?php if($get_url == 'govt-resorts.php' || $get_url == 'govt-resort-detail-view.php'){?> active <?php }?>">
                                      <a href="govt-resorts.php">Govt Resorts </a>
                                   </li>
                              </ul>
                           </li>
                           
                           
                           
                           
                           
                           <li class="submenu dropdown <?php if($get_url == 'image-gallery.php' || $get_url == 'video-gallery.php'){?> active <?php }?>">
                              <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Gallery <i class="icon-arrow-down" aria-hidden="true"></i></a>
                              <ul class="dropdown-menu">
                                 <li class="submenu dropdown">
                                    <a href="image-gallery.php" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"> Image Gallery</a>
                                    <a href="video-gallery.php" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"> Video Gallery</a>
                                 </li>
                              </ul>
                           </li>
                           <li class="submenu dropdown <?php if($get_url == 'destination-detail.php' || $get_url == 'offbeat-destination.php'){?> active <?php }?>">
                              <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Offbeat Destinations <i class="icon-arrow-down" aria-hidden="true"></i></a>
                              <ul class="dropdown-menu">
                                       <?php 
                                          $offbeat_destny = q("SELECT * FROM `destinations` WHERE `parent`='0' AND `is_offbeat`='1'");
                                          while($fetch_destny = f($offbeat_destny)){
                                       ?>
                                       <li><a href="offbeat-destination.php?off_id=<?php echo $fetch_destny['did']?>"><?php echo $fetch_destny['desti_name']?></a></li>
                                       <?php }?>
                                    </ul>
                           </li>
                           <li class="<?php if($get_url == 'contact-us.php'){?> active <?php }?>">
                              <a href="contact-us.php">Contact Us</a>
                           </li>
                        </ul>
                     </div>                     
                     <div id="slicknav-mobile"></div>
                  </div>
               </div>
            </nav>
         </div>
      </header>