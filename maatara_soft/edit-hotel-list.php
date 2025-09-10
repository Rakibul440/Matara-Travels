<?php
	session_start();
	include "include/url-checker.php";
	include "include/connection.php";
	include "class/token.php";
	$token = new token ();
	if(isset($_GET['hotel_id']))
	{
		$hotel_id = mysqli_real_escape_string ($conn,$_GET['hotel_id']);
		$sel_package = mysqli_query ($conn,"SELECT * FROM `hotels` WHERE `room_id` ='$hotel_id'");
		$fetch_package = mysqli_fetch_assoc($sel_package);
	}	
	if(isset($_POST['update_package'])){
		if(1){
			$room_name              = escape($_POST['room_name']);
      $location               = escape($_POST['location']);
      $is_destination_holiday = escape($_POST['is_destination_holiday']);
      $is_govt_resort 				= escape($_POST['is_govt_resort']);
      $summary                = escape($_POST['summary']);
      $photo 									=	escape($_POST['old_photo']);
      $address                = escape($_POST['address']);
      $area                   = escape($_POST['area']);
      $font_image_name        = $_FILES['font_image']['name'];
			$allow 									= 	1;
			if($font_image_name!=""){
				$allow = 0;
				$ext = pathinfo($font_image_name, PATHINFO_EXTENSION);
				if(check_if_img($ext)){
					$img_tmp = $_FILES['font_image']['tmp_name'];
					$photo = time().".".$ext ;
					$path = "../font_img/".$photo;
					if(move_uploaded_file($img_tmp, $path)){
						$allow = 1;
						$tlocation = "../font_img/thumbs/".$photo;
					}
					if(!empty($_POST['old_photo']))
					{
						unlink("../font_img/".$_POST['old_photo']);	
					} 
				}
			}
			$allow_1 = 1;
		$image1 = "";
		$image2 = "";
		$image3 = "";
		$image4 = "";
		$image5 = "";
		$image6 = "";
		$image7 = "";
			for($i=1; $i<=7; $i++){
				$image	= $_FILES['slide'.$i]['name'];
				if($image!=''){
					$ext_1 = pathinfo($image, PATHINFO_EXTENSION);
					$img_tmp_1 = $_FILES['slide'.$i]['tmp_name'];
					$photo_3 = rand().time().$image;
					$path_1 = "../file_store/products/hotels/".$photo_3;
					if(move_uploaded_file($img_tmp_1, $path_1)){
						$allow_1 = 1;
						$tlocation = "../file_store/products/hotels/thumbs/".$photo_1;
						if($i==1){
							$image1 = $photo_3;
							unlink("../file_store/products/hotels/".$_POST['old_slide1']);
						}else if($i==2){
							$image2 = $photo_3;
							unlink("../file_store/products/hotels/".$_POST['old_slide2']);
						}else if($i==3){
							$image3 = $photo_3;
							unlink("../file_store/products/hotels/".$_POST['old_slide3']);
						}else if($i==4){
							$image4 = $photo_3;
							unlink("../file_store/products/hotels/".$_POST['old_slide4']);
						}else if($i==5){
							$image5 = $photo_3;
							unlink("../file_store/products/hotels/".$_POST['old_slide5']);
						}else if($i==6){
							$image6 = $photo_3;
							unlink("../file_store/products/hotels/".$_POST['old_slide6']);
						}else{
							$image7 = $photo_3;
							unlink("../file_store/products/hotels/".$_POST['old_slide7']);
						}
					} 
				}else{
						if($i==1){
							$image1 = $_POST['old_slide1'];
						}else if($i==2){
							$image2 = $_POST['old_slide2'];
						}else if($i==3){
							$image3 = $_POST['old_slide3'];	
						}else if($i==4){
							$image4 = $_POST['old_slide4'];	
						}else if($i==5){
							$image5 = $_POST['old_slide5'];	
						}else if($i==6){
							$image6 = $_POST['old_slide6'];	
						}else {
							$image7 = $_POST['old_slide7'];	
						}
				}
			}
			
			if($allow && $allow_1){
				$insert_package = mysqli_query ($conn,"UPDATE `hotels` SET `room_name`='$room_name',`font_image`='$photo',`summary`='$summary',`image_1`='$image1',`image_2`='$image2',`image_3`='$image3',`image_4`='$image4',`image_5`='$image5',`image_6`='$image6',`image_7`='$image7', `location`='$location',`is_destination_holiday`='$is_destination_holiday',`is_govt_resort`='$is_govt_resort', `address`='$address', `area`='$area'  WHERE `room_id`='$hotel_id'");
					$itenary_row	=	escape($_POST['itenary_row']);
					$all_iti_id		=	"";
					for($i=1; $i<=$itenary_row; $i++){
						$hotel_room_name				=	escape($_POST['hotel_room_name'.$i]);
						$hotel_room_desc				=	escape($_POST['hotel_room_desc'.$i]);
						$hotel_room_price				=	escape($_POST['hotel_room_price'.$i]);
						if($hotel_room_desc || $hotel_room_name !=''){
							if(isset($_POST['itinirary_id'.$i])){
								$itinerary_id		=	escape($_POST['itinirary_id'.$i]);
								$update_itinerary	=	mysqli_query($conn,"UPDATE `hotel_rooms` SET `room_name`='$hotel_room_name',`room_desc`='$hotel_room_desc',`room_price`='$hotel_room_price' WHERE `itinerary_id`='$itinerary_id'");
							}else{
								$insert_itinerary	=	mysqli_query($conn,"INSERT INTO `hotel_rooms` (`room_name`,`room_desc`,`room_id`,`room_price`) VALUES ('$hotel_room_name','$hotel_room_desc','$hotel_id','$hotel_room_price')");
								$itinerary_id		=	mysqli_insert_id($conn);
							}
							if($all_iti_id==''){
								$all_iti_id = 	$itinerary_id;
							}else{
								$all_iti_id .= ",".$itinerary_id;
							}
						}
					}
					$delete_itinerary	=	mysqli_query($conn,"DELETE FROM `hotel_rooms` WHERE `itinerary_id` NOT IN ($all_iti_id) AND `room_id`='$hotel_id'");	
				if($insert_package){
					$_SESSION['success'] = 1;
					$_SESSION['message'] = "Hotel has been Edit successfully!";
					header("Location: hotel-list?token=$_SESSION[token]");
					die();
				}
			}else{
				$_SESSION['success'] = 1;
				$_SESSION['message'] = "Oops! something went wrong!";
				header("Location: hotel-list?token=$_SESSION[token]");
					die();
			}
			}
		}
	?>
<!DOCTYPE html>
<html>
<head> 
  <title><?php echo $company_name; ?> | EDIT HOTEL</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
 <?php include 'include/link.php'?>
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">
  <?php include 'include/header.php'?>
 <?php include 'include/menu.php'?>
  <div class="content-wrapper">
		<?php include "alerts.php"; ?>
    <section class="content-header">     
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Edit Hotel</li>
      </ol>
    </section>
		<section class="content">
			<div class="row">
				<div class="col-md-12"><button type="button" onClick="history.back()" class="btn  btn-danger btn-xs"><i class="fa fa-mail-reply"></i> Back</button> </div>
				<div>&nbsp;</div>
				<div class="col-md-12 col-sm-12">
				   <div class="panel panel-primary">
                <div class="panel-heading">
                    <i class="fa fa-plus-circle">
                     Edit Hotel Details
                    </i> 
                </div>
              <div class="panel-body">
                <?php echo alert_msg();?>
						   <form action="#" method="post" enctype="multipart/form-data" onSubmit="return valid_form()">
						      <input type="hidden" name="package_id" value="<?php echo $package_id ;?>">
						      <?php $token->outputtoken(); ?>
						      <div class="col-md-3">
						         <div class="form-group">
						            <strong>Hotel Name</strong>
						            <input type="text" name="room_name" class="form-control" value="<?php echo $fetch_package['room_name'];?>">
						         </div>
						      </div>
						       <div class="col-md-3">
						         <div class="form-group">
						            <strong>District</strong>
						            <select name="location" onchange="get_brand(this.value)" class="form-control select2">
						               <option value="">Select District</option>
						               <?php hotel_location_list($fetch_package['location'],'Tour'); ?>
						            </select>
						         </div>
						      </div>
						      <div class="col-md-3">
                      <div class="form-group">
                          <strong>Locality</strong>
                          <select name="area" id="area_id" class="form-control select2" required>
                              <option value="">Select Locality</option>
                              <?php echo hotel_area_list($fetch_package['area'])?>
                          </select>
                      </div>
                  </div>
						      <div class="col-md-3">
						         <div class="form-group">
						            <strong>Hotel Address</strong>
						            <input type="text" name="address" autocomplete="off" class="form-control" value="<?php echo $fetch_package['address'];?>">
						         </div>
						      </div>
						      <?php if($fetch_package['is_destination_holiday'] == 1){?>
						      <div class="col-md-2">
						      	 <div>&nbsp;</div>
						         <div class="form-group">
						            <input type="checkbox" name="is_destination_holiday" value="1" checked="">
						            <label for="is_destination_holiday">Is Best package?</label>
						         </div>
						      </div>
						      <?php }else{ ?>
						      <div class="col-md-2">
						         <div class="form-group">
						            <input type="checkbox" name="is_destination_holiday" value="1" >
						            <label for="is_destination_holiday">Is Best package?</label>
						         </div>
						      </div>
						      <?php }?>
						      <?php if($fetch_package['is_govt_resort'] == 1){?>
						      <div class="col-md-2">
						      	 <div>&nbsp;</div>
						         <div class="form-group">
						            <input type="checkbox" name="is_govt_resort" value="1" checked="">
						            <label for="is_govt_resort">Is Govt Resort?</label>
						         </div>
						      </div>
						      <?php }else{ ?>
						      <div class="col-md-2">
						         <div class="form-group">
						            <input type="checkbox" name="is_govt_resort" value="1" >
						            <label for="is_govt_resort">Is Govt Resort?</label>
						         </div>
						      </div>
						      <?php }?>
						      <div class="col-md-4">
						         <div class="form-group">
						            <strong> Front Image Upload </strong>
						            <br/>
						            <?php if(!empty($fetch_package['font_image'])){?>
						            <img src="../font_img/<?php echo $fetch_package['font_image']; ?>" width="200">
						            <?php }?>
						            <input type="file" name="font_image" class="form-control">
						            <input type="hidden" name="old_photo" value="<?php echo $fetch_package['font_image']; ?>">
						            <strong>(Choose image only if you want to change current image)</strong>
						         </div>
						      </div>
						      <div class="col-md-4">
						         <div class="form-group">
						            <strong>Slide Image 1 Upload</strong><br>
						            <?php if(!empty($fetch_package['image_2'])){?>
						            <img src="../file_store/products/hotels/<?php echo $fetch_package['image_1']; ?>" width="200">
						            <?php }?>
						            <input type="file" name="slide1" class="form-control">
						            <input type="hidden" name="old_slide1" value="<?php echo $fetch_package['image_1']; ?>">
						            <strong>(Choose image only if you want to change current image)</strong>
						         </div>
						      </div>
						      <div class="col-md-4">
						         <div class="form-group">
						            <strong>Slide Image 2 Upload</strong><br>
						            <?php if(!empty($fetch_package['image_2'])){?>
						            <img src="../file_store/products/hotels/<?php echo $fetch_package['image_2']; ?>" width="200">
						            <?php }?>
						            <input type="file" name="slide2" class="form-control">
						            <input type="hidden" name="old_slide2" value="<?php echo $fetch_package['image_2']; ?>">
						            <strong>(Choose image only if you want to change current image)</strong>
						         </div>
						      </div>
						      <div class="col-md-4">
						         <div class="form-group">
						            <strong>Slide Image 3 Upload</strong><br>
						            <?php if(!empty($fetch_package['image_3'])){?>
						            <img src="../file_store/products/hotels/<?php echo $fetch_package['image_3']; ?>" width="200">
						            <?php }?>
						            <input type="file" name="slide3" class="form-control">
						            <input type="hidden" name="old_slide3" value="<?php echo $fetch_package['image_3']; ?>">
						            <strong>(Choose image only if you want to change current image)</strong>
						         </div>
						      </div>
						      <div class="col-md-4">
						         <div class="form-group">
						            <strong>Slide Image 4 Upload</strong><br>
						            <?php if(!empty($fetch_package['image_4'])){?>
						            <img src="../file_store/products/hotels/<?php echo $fetch_package['image_4']; ?>" width="200">
						            <?php }?>
						            <input type="file" name="slide4" class="form-control">
						            <input type="hidden" name="old_slide4" value="<?php echo $fetch_package['image_4']; ?>">
						            <strong>(Choose image only if you want to change current image)</strong>
						         </div>
						      </div>
						      <div class="col-md-4">
						         <div class="form-group">
						            <strong>Slide Image 5 Upload</strong><br>
						            <?php if(!empty($fetch_package['image_5'])){?>
						            <img src="../file_store/products/hotels/<?php echo $fetch_package['image_5']; ?>" width="200">
						            <?php }?>
						            <input type="file" name="slide5" class="form-control">
						            <input type="hidden" name="old_slide5" value="<?php echo $fetch_package['image_5']; ?>">
						            <strong>(Choose image only if you want to change current image)</strong>
						         </div>
						      </div>
						      <div class="col-md-4">
						         <div class="form-group">
						            <strong>Slide Image 6 Upload</strong><br>
						            <?php if(!empty($fetch_package['image_6'])){?>
						            <img src="../file_store/products/hotels/<?php echo $fetch_package['image_6']; ?>" width="200">
						            <?php }?>
						            <input type="file" name="slide6" class="form-control">
						            <input type="hidden" name="old_slide6" value="<?php echo $fetch_package['image_6']; ?>">
						            <strong>(Choose image only if you want to change current image)</strong>
						         </div>
						      </div>
						      <div class="col-md-4">
						         <div class="form-group">
						            <strong>Slide Image 7 Upload</strong><br>
						            <?php if(!empty($fetch_package['image_7'])){?>
						            <img src="../file_store/products/hotels/<?php echo $fetch_package['image_7']; ?>" width="200">
						            <?php }?>
						            <input type="file" name="slide7" class="form-control">
						            <input type="hidden" name="old_slide7" value="<?php echo $fetch_package['image_7']; ?>">
						            <strong>(Choose image only if you want to change current image)</strong>
						         </div>
						      </div>
						      <div class="col-md-12">
						         <div class="form-group">
						            <strong>Hotel Summary </strong><br>
						            <textarea name="summary" class="form-control ckeditor" rows="10"><?php echo $fetch_package['summary']; ?></textarea>
						         </div>
						      </div>
						      <div class="col-md-12">
						         <h4 style="text-align:center;">ROOMS</h4>
						         <div class="form-group">
						            <table class="table table-bordered" id="itenarty_id_tab">
						               <?php 
						                  $sel_itinerary	=	mysqli_query($conn,"SELECT * FROM `hotel_rooms` WHERE `room_id`='$hotel_id'");
						                  $r =0;
						                  while($fetch_itinerary = mysqli_fetch_assoc($sel_itinerary)){
						                  $r++;
						                  	?>
						               <tr id="rowid<?php echo $r; ?>" >
						                  <td width='15%'><strong>Room- <?php echo $r; ?></strong></td>
						                  <td><strong>Room Name</strong><br/> <input value="<?php echo $fetch_itinerary['room_name']; ?>" type="text" name="hotel_room_name<?php echo $r; ?>" class="form-control"><br>
						                     <strong>Room Price</strong><br/> <input value="<?php echo $fetch_itinerary['room_price']; ?>" type="text" name="hotel_room_price<?php echo $r; ?>" class="form-control">
						                     <br>
						                     <strong>Room Details</strong><br><textarea style="width:100%;" class="ckeditor" name="hotel_room_desc<?php echo $r; ?>"><?php echo $fetch_itinerary['room_desc']; ?></textarea>
						                  </td>
						                  <input type="hidden" name="itinirary_id<?php echo $r; ?>" value="<?php echo $fetch_itinerary['itinerary_id']; ?>">
						               </tr>
						               <?php }?>
						            </table>
						            <div class="text-center">
						            	<button style="margin-left:5px;" type="button" onClick="add_itenary()" class="btn btn-success btn-sm"><i class="fa fa-plus"></i> Add Room</button>
						            	<button style="margin-left:5px;" type="button" onClick="remove_row()
						               " class="btn btn-danger btn-sm"><i class="fa fa-remove"></i> Remove Room</button>   
						            </div>
						            <input type="hidden" name="itenary_row" id="itenary_id" value="<?php echo $r; ?>">
						         </div>
						      </div>
						      <div class="col-md-12 text-center">
						         <div class="form-group">
						            <br>
						            <button type="submit" class="btn btn-primary btn-md" name="update_package"><i class="fa fa-check-circle"></i>  Update Hotel</button>     
						         </div>
						      </div>
						   </form>
						  </div>
				</div>
		  </div>
	  </section>
  </div>
  <script type="text/javascript">
        function get_brand(DEPT_ID){
            $("#area_id").html("<option value=''>Please wait...</option>");
            var url = "get_brand&cat_id="+DEPT_ID;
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
  <script type="text/javascript">
function add_itenary(){
	var itenary_row = Number($("#itenary_id").val());
	itenary_row		= itenary_row+1;
	$("#itenarty_id_tab").append("<tr id='rowid"+itenary_row+"'><td width='15%'><strong>Day "+itenary_row+" : </strong></td><td>Room Name <input type='text' name='hotel_room_name"+itenary_row+"' class='form-control'><br>Room Price <input type='text' name='hotel_room_price"+itenary_row+"' class='form-control'><br><strong>Room Details</strong><br><textarea style='width:100%;' name='hotel_room_desc"+itenary_row+"' id='editor"+itenary_row+"'></textarea></td></tr>");
	// area2 = new nicEditor({fullPanel : true}).panelInstance('editor'+itenary_row);
	CKEDITOR.replace( 'editor'+itenary_row, {
         uiColor: '#CCEAEE'
         } );
	$("#itenary_id").val(itenary_row);
}
function remove_row(){
	if(confirm("Are you sure?")){
		var itenary_row = Number($("#itenary_id").val());
		$("#rowid"+itenary_row+"").remove();
		itenary_row		= itenary_row-1;
		$("#itenary_id").val(itenary_row);
	}
}
</script>
  <footer class="main-footer">
    <div class="pull-right hidden-xs">
    </div>
    <strong>Copyright &copy; 2016-2017. All rights reserved.
  </footer>


</div>

  <!-- Control Sidebar -->

  <div class="control-sidebar-bg"></div>
 <?php include 'include/footer.php'?>
</body>
</html>
