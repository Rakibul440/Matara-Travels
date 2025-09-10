<?php 
 include 'dir.php';
 include $dir."/include/connection.php";
  $cat_id  = get('cat_id');
  $type = 0;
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
 if(isset($_GET['filter']))
    {
        if(isset($_GET['area'])){
        $area      =   escape($_GET['area']);
        }else{
        $area      = '' ;  
        }
        if(isset($_GET['location'])){
        $location  =   escape($_GET['location']);
        }else{
        $location  = '' ;  
        }
    }else{
        $area     = '';
        $location   = '';
    }
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="zxx">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Hotels | Maa Tara Travels</title>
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
                    <h2 class="mb-0">OUR HOTELS</h2>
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
      <div class="form-main">
           <div class="container">
                <div class="serch_pkg w-100 mx-auto">
                    <div class="tab-content flght">
                        <div id="tour" class="tab-pane in active">
                             <form method="GET">
                                <h3 class="title text-center" style="font-weight: 500;">FILTERS</h3><hr>
                                <div class="row d-flex align-items-center justify-content-between">
                                    <div class="col-lg">
                                      <div class="form-group mb-0">
                                        <label><i class="fa fa-map-pin"></i> By District</label>
                                        <div class="input-box">
                                            <select name="area" onchange="get_brand(this.value)">
                                                <option value="">Select District</option>
                                                <?php hotel_front_dictrict_list($area,$type); ?>
                                            </select>
                                        </div>
                                      </div>
                                   </div>
                                   <div class="col-lg">
                                      <div class="form-group mb-0">
                                         <label class=""><i class="fa fa-map-marker" aria-hidden="true"></i> By Locality</label>
                                            <div class="input-box">
                                                <select name="location" id="area_id">
                                                    <option value="">Select Locality</option>
                                                    <?php hotel_front_loc_list($location,$type,$area);?>
                                                </select>
                                            </div>
                                      </div>
                                   </div>
                                   <div class="col-lg" style="align-self: end;">
                                        <div class="form-group mb-0">
                                             <button type="Submit" name="filter" class="nir-btn w-100" style="font-size: 18px;">Submit <i class="fas fa-filter"></i></button>
                                        </div>
                                    </div>
                                    <div class="col-lg" style="align-self: end;">
                                        <div class="form-group mb-0">
                                             <a href="our-hotels.php">
                                                 <button type="button" name="filter" class="nir-btn w-100" style="font-size: 18px;background-color: #1F4E92;">Reset <i class="fa fa-undo" aria-hidden="true"></i></button>
                                             </a>
                                        </div>
                                    </div>
                                </div>
                             </form>
                          </div>
                    </div>
                </div>
           </div>
        </div>
      <section class="blog trending destination-b pb-6">
        <div class="container">
            <div class="row">
                <div class="col-lg-9 col-xs-9 mb-4">
                    <div class="trend-box">
                        <div class="row justify-content-center" id="hotel_list">
                            <?php 
                                 $hotesl_query = "SELECT * FROM `hotels` WHERE `is_deleted`=0 AND `is_govt_resort`=0";
                                 if(!empty($area)){
                                    $hotesl_query.=" AND location=$area";
                                 }
                                 if(!empty($location)){
                                    $hotesl_query.=" AND area=$location";
                                 }
                                 $i=0;
                                 $hotl_cnt=qc($hotesl_query);
                                 $hotesl_query=q($hotesl_query);
                                 if($hotl_cnt>0){
                                 while($get_details = f($hotesl_query)){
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
                            <?php } 
                            }elseif($hotl_cnt==0){?>
                                <div class="col-lg-12 text-center">
                                   <h1>No Hotels Found</h1> 
                                </div>
                            <?php }?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-xs-3 mb-4">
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
   <script type="text/javascript">
        function get_brand(DEPT_ID){
            $("#area_id").html("<option value=''>Please wait...</option>");
            var url = "get_brand&cat_id="+DEPT_ID+"&type=0";
            $.ajax({
                type:"GET",
                url:"ajax_get_area.php",
                data:url,
                success:function(result){
                    $("#area_id").html("<option value=''>Select Locality</option>"+result);
                }
            })
        }
    </script>
</html>