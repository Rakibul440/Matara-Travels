<section class="banner overflow-hidden">
         <div class="slider slider1">
            <div class="swiper-container">
               <div class="swiper-wrapper">
                  <?php 
                     $sel_itinerary  =   mysqli_query($conn,"SELECT * FROM `slider` WHERE id>0 ORDER by `order_by` ASC");
                     $r =0;
                     while($fetch_slider = mysqli_fetch_assoc($sel_itinerary)){
                     $r++;
                  ?>
                     <div class="swiper-slide">
                        <div class="slide-inner">
                           <div class="slide-image" style="background-image:url(images/slider/<?php echo $fetch_slider['slider_img'] ?>)"></div>
                           <div class="swiper-content container text-center">
                              <!-- <h1 class="white mb-2">Explore the world with a backpack</h1> -->
                              <!-- <p class="white mb-4">Primis aptent vel turpis a a class suspendisse et augue orci a diam tristique consequat hendrerit ullamcorper top50torquent </p> -->
                              <!-- <a href="#" class="per-btn">
                              <span class="white">Read More</span>
                              <i class="fa fa-arrow-right white"></i>
                              </a> -->
                           </div>
                           <!-- <div class="overlay"></div> -->
                        </div>
                     </div>
                  <?php }?>
               </div>
               <div class="swiper-pagination"></div>
            </div>
         </div>
      </section>