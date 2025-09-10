<?php 
 include 'dir.php';
 include $dir."/include/connection.php";
  $cat_id  = get('cat_id');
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
        if(isset($_GET['destny'])){
        $destny      =   escape($_GET['destny']);
        }else{
        $destny      = '' ;  
        }
        if(isset($_GET['duration'])){
        $duration  =   escape($_GET['duration']);
        }else{
        $duration  = '' ;  
        }
        if(isset($_GET['range'])){
        $range  =   escape($_GET['range']);
        }else{
        $range  = '' ;  
        }
    }else{
        $destny     = '';
        $duration   = '';
        $range      = '';
    }
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="zxx">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title><?php echo catename($cat_id) ?> | Maa Tara Travels</title>
      <?php include 'includes/stylesheet.php'?>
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
                    <h2 class="mb-0"><?php echo catename($cat_id) ?></h2>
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
                <div class="serch_pkg w-100">
                    <div class="tab-content flght">
                        <div id="tour" class="tab-pane in active">
                             <form method="GET">
                                <h3 class="title text-center" style="font-weight: 500;">FILTERS</h3><hr>
                                <div class="row d-flex align-items-center justify-content-between">
                                    <input type="hidden" name="cat_id" value="<?php echo $cat_id?>">
                                   <div class="col-lg">
                                      <div class="form-group mb-0">
                                        <label><i class="fa fa-map-pin"></i> By Destination</label>
                                        <div class="input-box">
                                            <select name="destny">
                                                <option value="">Select Destination</option>
                                                <?php location_list_front($destny,$cat_id); ?>
                                            </select>
                                        </div>
                                      </div>
                                   </div>
                                   <div class="col-lg">
                                      <div class="form-group mb-0">
                                         <label class=""><i class="fa fa-calendar"></i> By Duration</label>
                                            <div class="input-box">
                                                <select name="duration">
                                                    <option value="">Select Duration</option>
                                                    <?php duration_list($duration); ?>
                                                </select>
                                            </div>
                                      </div>
                                   </div>
                                   <div class="col-lg">
                                      <div class="form-group mb-0">
                                         <label class=""><i class="fa fa-rupee"></i> By Price Range</label>
                                        <div class="input-box">
                                            <select name="range">
                                                <option value="">Select a Range</option>
                                                <option value="0 AND 10000" <?php if(get('range')=="0 AND 10000"){ echo "selected";} ?>>< 10000</option>
                                                <option value="10001 AND 25000" <?php if(get('range')=="10001 AND 25000"){ echo "selected";} ?>>10,001 To 25,000</option>
                                                <option value="25001 AND 50000" <?php if(get('range')=="25001 AND 50000"){ echo "selected";} ?>>25,001 To 50,000</option>
                                                <option value="50000" <?php if(get('range')=="50000"){ echo "selected";} ?>>> 50,000+</option>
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
                                             <a href="packages.php?cat_id=<?php echo $cat_id?>">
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
                        <div class="row">
                            <?php 
                                $sel_package_list = "SELECT * FROM `category_link` INNER JOIN package ON package.package_id=`category_link`.`package_id` WHERE category=$cat_id AND category_link.is_deleted=0";
                                if(!empty($destny)){
                                    $sel_package_list.=" AND package.location=$destny";
                                }
                                if(!empty($duration)){
                                    $sel_package_list.=" AND package.duration=$duration";
                                }
                                if($range == "0 AND 10000"){
                                    $sel_package_list.=" AND package.price<10000";
                                }elseif($range == "10001 AND 25000"){
                                    $sel_package_list.=" AND package.price between 10000 AND 25000";
                                }elseif($range == "25001 AND 50000"){
                                    $sel_package_list.=" AND package.price between 25001 AND 50000";
                                }elseif($range == "50000"){
                                    $sel_package_list.=" AND package.price>50000";
                                }
                                 $i=0;
                                 $pkg_cnt=qc($sel_package_list);
                                 $sel_package_list=q($sel_package_list);
                                 if($pkg_cnt>0){
                                 while($fetch_package_list = f($sel_package_list)){
                                 $i++;
                               ?>
                            <div class="col-lg-6 col-md-6 col-xs-12 mb-4">
                                <div class="ribbon ribbon-top-left"><span>EMI Available</span></div>
                               <div class="trend-item">
                                  <div class="trend-image">
                                    <a href="package-details.php?package_id=<?php echo $fetch_package_list['package_id']?>">
                                     <img src="font_img/<?php echo $fetch_package_list['font_image'] ?>" alt="image">
                                    </a>
                                  </div>
                                  <div class="trend-content-main">
                                     <div class="trend-content">
                                        <h4><a href="package-details.php?package_id=<?php echo $fetch_package_list['package_id']?>"><?php echo $fetch_package_list['package_name'] ?></a></h4>
                                        <p class="mb-0 pink"><i class="fas fa-calendar-alt mr-1"></i> <?php echo duration_name($fetch_package_list['duration']) ?></p>
                                     </div>
                                     <div class="trend-last-main">
                                        <p class="mb-0 trend-para black"><?php echo strip_tags(substr($fetch_package_list['summary'],0,210))?>...</p>
                                        <div class="trend-last d-flex align-items-center justify-content-between bg-navy">
                                           <p class="mb-0 white">
                                            From: <span>₹ <?php echo number_format($fetch_package_list['price']) ?> / Person</span>
                                           </p>
                                           <div class="trend-price">
                                              <a href="package-details.php?package_id=<?php echo $fetch_package_list['package_id']?>">
                                               <button type="button" class="nir-btn pkg_btn">View Details <i class="fas fa-long-arrow-alt-right"></i></button>
                                               </a>
                                           </div>
                                        </div>
                                     </div>
                                  </div>
                               </div>
                            </div>
                            <?php } }elseif($pkg_cnt==0){?>
                                <div class="col-lg-12 text-center">
                                   <h1>No Packages Found</h1> 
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
                                <div class="sidebar-contact text-center" style="background-color: package-details.php?package_id=<?php echo $fetch_package_list['package_id']?>000;">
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