<?php 
 include 'dir.php';
 include $dir."/include/connection.php";
 include 'includes/function.php';
 $pkg_id = get('pkg_id');
$get_pkg_dtls = qf("SELECT * FROM `package` WHERE `package_id`='".$pkg_id."' AND is_deleted=0");
   if(isset($_POST['pay_book_pkg'])){
   $rand_no             = rand(1000,9999);
   $package_id          =  post('package_id');
   $arrvl_date          =  post('arrvl_date');
   $cx_name             =  post('cx_name');
   $mail_id             =  post('mail_id');
   $phone               =  post('phone');
   $adults              =  post('adults');
   $childs              =  post('childs');
   $one_four_child      = post('one_four_child');
   $five_to_eight_child = post('five_to_eight_child');
   $city_name           = post('city_name');
   $full_addres         = post('full_addres');
   $message             = post('message');
   $grand_total         = post('grand_total');
   $status              = 0;
   $user_type           = post('user_type');
   $tracking_id         = "MT".$rand_no;
   $booking_date        = date("Y-m-d");
   q("INSERT INTO `booking`(`package_id`, `arrvl_date`, `cx_name`, `mail_id`, `phone`, `adults`, `childs`, `one_four_child`, `five_to_eight_child`, `city_name`, `full_addres`, `message`, `grand_total`, `booking_date`, `status`,`user_type`,`tracking_id`) VALUES ('".$package_id."','".$arrvl_date."','".$cx_name."','".$mail_id."','".$phone."','".$adults."','".$childs."','".$one_four_child."','".$five_to_eight_child."','".$city_name."','".$full_addres."','".$message."','".$grand_total."','".$booking_date."','".$status."','".$user_type."','".$tracking_id."')");
   $email_id = $_POST['mail_id'];
$subject = "Booking Received";
$reason = "
<html>
<head>
<style>
table{
  border: 1px solid #ddd;
  padding: 8px;
}
 td {
  padding-top: 12px;
  padding-bottom: 12px;
  text-align: left;
  color: #000;
}
</style>
<title>Thank You Mail</title>
</head>
<body>

<table>
<tr>
    <td><strong>Dear Sir/Mam</strong></td>
</tr>
<tr>
    <td><strong>Thank Your For Choosing MaaTaraTravels For Your Tour.</strong></td>
</tr>
<tr>
    <td>We would like to inform you that your Booking is under process and will be finalized soon.<br> <strong>Your Booking ID - $tracking_id</strong></td>
</tr>
<tr>
    <td>
       Please note the <strong>Booking ID</strong> and keep it safe with you. 
    </td>
</tr>
<tr>
   <td style='display:inline;'>
        <img src='https://codesksoftwares.com/maataratravels/images/web/logo.png' class='img-responsive' >
    </td>
</tr>
</table>
</body>
</html>
";
send_email($email_id,$subject,$reason,$headers);
   header('Location:thank-you.php?id='.$tracking_id);
   die();
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="zxx">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title><?php echo $get_pkg_dtls['package_name'] ?> - Booking | Maa Tara Travels</title>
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
                    <h2 class="mb-0"><?php echo $get_pkg_dtls['package_name'] ?> -Booking</h2>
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
      <section class="blog trending destination-b pb-6">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 mx-auto col-xs-12 mb-4" style="padding: 24px 20px 24px 20px;box-shadow: rgb(50 50 93 / 25%) 0px 2px 5px -1px, rgb(0 0 0 / 30%) 0px 1px 3px -1px;background-color: #f3f3f3;border: 1px solid #1F4E92;border-radius: 10px;">
                    <div class="payment-book">
                        <div class="booking-box">
                            <div class="customer-information mb-2">
                                <h3 class="border-b1 pb-2 mb-2">Kindly Fill The Details Accordingly To Book Your Package Or Call Us At: +91 62947-00537 For Any Query!</h3>
                                <form class="mb-2 bkng_frm" method="post">
                                    <div class="row">
                                        <input type="hidden" name="package_id" value="<?php echo $get_pkg_dtls['package_id'] ?>">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label><i class="fas fa-suitcase-rolling"></i> Package Name</label>
                                                <div class="input-box">
                                                    <input type="text" name="package_name" value="<?php echo $get_pkg_dtls['package_name']?>" placeholder="Package Name" disabled>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label><i class="fas fa-rupee-sign"></i> Package Price</label>
                                                <input type="Number" placeholder="Package Price" disabled name="pkg_price" value="<?php echo $get_pkg_dtls['price'] ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label><i class="fas fa-calendar-alt"></i> Arrival Date</label>
                                                <input type="date" placeholder="dd-mm-yyyy" name="arrvl_date" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label><i class="fas fa-user"></i> Your Name</label>
                                                <input type="text" name="cx_name" placeholder="Enter Your Full Name" required autocomplete="off">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label><i class="fas fa-envelope-open-text"></i> Your Mail Id</label>
                                                <input type="email" name="mail_id" placeholder="Enter Your Mail Id" required autocomplete="off">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label><i class="fas fa-phone-alt"></i> Contact Number</label>
                                                <input type="Number" name="phone" placeholder="Phone No." required autocomplete="off">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label><i class="fas fa-map-pin"></i> Name Of Your City</label>
                                                <input type="text" name="city_name" placeholder="Name Of Your City" required autocomplete="off">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label><i class="fas fa-users"></i> Number Of Adult</label>
                                                <select id="adults" name="adults" autocomplete="off" required onchange="calc_price()">
                                                    <option value="">Select Adults</option>
                                                    <?php 
                                                   for($adult=1; $adult<=15; $adult++){
                                                   ?>
                                                       <option value= "<?php echo $adult; ?>"><?php echo $adult; ?></option>
                                                    <?php }?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label><i class="fas fa-child"></i> Number Of Childs(Infant)</label>
                                                <select name="childs" autocomplete="off" required>
                                                    <option value="">Select Childs</option>
                                                    <?php 
                                                   for($adult=1; $adult<=10; $adult++){
                                                   ?>
                                                       <option value= "<?php echo $adult; ?>"><?php echo $adult; ?></option>
                                                    <?php }?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label><i class="fas fa-map-marker-alt"></i> Your Full Address</label>
                                                <textarea class="form-control" name="full_addres" placeholder="Full Address" autocomplete="off" rows="5"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label><i class="fas fa-edit"></i> Your Message (If Any)</label>
                                                <textarea class="form-control" name="message" placeholder="Message" autocomplete="off" rows="5"></textarea>
                                            </div>
                                        </div>
                                        <input type="hidden" id="price" name="price" value="<?php echo $get_pkg_dtls['price'] ; ?>">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="black"><i class="fa fa-rupee"></i> Grand Total</label>
                                                <input type="text" id="grand_total" name="total_price" placeholder="Grand Total Package Price" disabled value="">
                                            </div>
                                        </div>
                                        <input type="hidden" id="total_price" name="grand_total">
                                        <div class="col-md-12 text-center mt-2">
                                            <button type="submit" name="pay_book_pkg" class="nir-btn" style="font-size: 20px;border-radius: 5px;">SUBMIT & GET A FREE QUOTE <i class="fas fa-location-arrow"></i></button>
                                        </div>
                                    </div>
                                </form>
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
      <script type="text/javascript">
          function calc_price()
      {
         
         var adults=Number($("#adults").val());
         var childs=Number($("#childs").val());
         var price=Number($("#price").val());
         var adult_price=adults*price;
         var total_price_pkg=Number(adult_price);
         var total_price=total_price_pkg;
         $("#grand_total").val(total_price);
         $("#total_price").val(total_price);
      
      }
      </script>
   </body>
</html>