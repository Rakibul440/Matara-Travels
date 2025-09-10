<?php
	session_start();
	include "include/url-checker.php";
	include "include/connection.php";
	include "class/token.php";
	$token = new token ();
	if(isset($_GET['package_id']))
	{
		$package_id = mysqli_real_escape_string ($conn,$_GET['package_id']);
		$sel_package = mysqli_query ($conn,"SELECT * FROM `package` WHERE `package_id` ='$package_id'");
		$fetch_package = mysqli_fetch_assoc($sel_package);
	}	
	if(isset($_POST['update_package'])){
		if(1){
			$package_name			=	escape($_POST['package_name']);
			$max_altitude			=	escape($_POST['max_altitude']);
			$grade					=	escape($_POST['grade']);
			$best_season			=	escape($_POST['best_season']);
			$accmodation			=	escape($_POST['accmodation']);
			$food_on_trek			=	escape($_POST['food_on_trek']);
			$package_id				=	escape($_POST['package_id']);
			$photo 					=	escape($_POST['old_photo']);
			$pack_rate				=	escape($_POST['pack_rate']);
			$is_destination_holiday = 	escape($_POST['is_destination_holiday']);
        	$is_theme_package       = 	escape($_POST['is_theme_package']);
			$description			=	escape($_POST['description']);
			$font_image_name 		= 	$_FILES['font_image']['name'];
			$original_rate			=	escape($_POST['original_rate']);
			$location               =   escape($_POST['location']);
			$allow 					= 	1;
			$duration				=	escape($_POST['duration']);
			$distance_covered		=	escape($_POST['distance_covered']);
			$video_1				=	escape($_POST['video_1']);
			$video_2				=	escape($_POST['video_2']);
			$video_3				=	escape($_POST['video_3']);
			if(isset($_POST['special_pack'])){
				$is_special	=	1;	
			}else{
				$is_special	=	0;	
			}
			if($font_image_name!="")
			{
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
					$path_1 = "../file_store/products/big/".$photo_3;
					if(move_uploaded_file($img_tmp_1, $path_1)){
						$allow_1 = 1;
						$tlocation = "../file_store/products/big/thumbs/".$photo_1;
						if($i==1){
							$image1 = $photo_3;
							unlink("../file_store/products/big/".$_POST['old_slide1']);
						}else if($i==2){
							$image2 = $photo_3;
							unlink("../file_store/products/big/".$_POST['old_slide2']);
						}else if($i==3){
							$image3 = $photo_3;
							unlink("../file_store/products/big/".$_POST['old_slide3']);
						}else if($i==4){
							$image4 = $photo_3;
							unlink("../file_store/products/big/".$_POST['old_slide4']);
						}else if($i==5){
							$image5 = $photo_3;
							unlink("../file_store/products/big/".$_POST['old_slide5']);
						}else if($i==6){
							$image6 = $photo_3;
							unlink("../file_store/products/big/".$_POST['old_slide6']);
						}else{
							$image7 = $photo_3;
							unlink("../file_store/products/big/".$_POST['old_slide7']);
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
				if(isset($_POST['popular_pack'])){
					$popular_pack	=	1;	
				}else{
					$popular_pack	=	0;	
				}
				// update the Package
				$insert_package = mysqli_query ($conn,"UPDATE `package` SET `package_name`='$package_name',`font_image`='$photo',`max_altitude`='$max_altitude',`grade`='$grade',`best_season`='$best_season',`accmodation`='$accmodation',`food_on_trek`='$food_on_trek',`is_popular`='$popular_pack',`price`='$pack_rate',`summary`='$description',`image_1`='$image1',`image_2`='$image2',`image_3`='$image3',`image_4`='$image4',`image_5`='$image5',`image_6`='$image6',`image_7`='$image7',`duration`='$duration',`destination_covered`='$distance_covered',`video_1`='$video_1',`video_2`='$video_2',`video_3`='$video_3',`is_special`='$is_special',`original_rate`='$original_rate', `location`='$location',`is_destination_holiday`='$is_destination_holiday', `is_theme_package`='$is_theme_package'  WHERE `package_id`='$package_id'");
				#Delete Old Records#
				$del_old_records = mysqli_query($conn,"DELETE FROM category_link WHERE `package_id`='$package_id'");
				
				foreach ($_POST['category'] as $value_1) 
				{

				 $insert_category_link = mysqli_query($conn,"INSERT INTO `category_link`(`category`, `package_id`) VALUES ('$value_1','$package_id')");
				}
				
				//Adding Itinarary//
					$itenary_row	=	escape($_POST['itenary_row']);
					$all_iti_id		=	"";
					for($i=1; $i<=$itenary_row; $i++){
						//Getting All Values//
						$itinerary_title	=	escape($_POST['itinerary_title'.$i]);
						$item_desc			=	escape($_POST['item_desc'.$i]);
						$itinerary_image 	= 	escape($_FILES['itinerary_image'.$i]);
						if($item_desc || $itinerary_image !=''){
							//Inserting The Values//
							if(isset($_POST['itinirary_id'.$i])){
								
								$itinerary_id		=	escape($_POST['itinirary_id'.$i]);
								$update_itinerary	=	mysqli_query($conn,"UPDATE `itinerary` SET `itinerary_title`='$itinerary_title',`itinerary_desc`='$item_desc' WHERE `itinerary_id`='$itinerary_id'");
							}else{
								
								$insert_itinerary	=	mysqli_query($conn,"INSERT INTO `itinerary` (`itinerary_title`,`itinerary_desc`,`package_id`) VALUES ('$itinerary_title','$item_desc','$package_id')");
								$itinerary_id		=	mysqli_insert_id($conn);
							}
							if($all_iti_id==''){
								$all_iti_id = 	$itinerary_id;
							}else{
								$all_iti_id .= ",".$itinerary_id;
							}
						}
					}
					$delete_itinerary	=	mysqli_query($conn,"DELETE FROM `itinerary` WHERE `itinerary_id` NOT IN ($all_iti_id) AND `package_id`='$package_id'");					
					//Adding Tabs//
					$extra_tabs		=	escape($_POST['extra_tabs']);
					$all_tab_id		=	"";
					for($i=1; $i<=$extra_tabs; $i++){
						//Getting Values//
						$tab_title		=	escape($_POST['tab_title'.$i]);	
						$tab_details	=	escape($_POST['tab_details'.$i]);
						if($tab_title!=''){
							//Inserting the values//
							if(isset($_POST['tabs_id'.$i]))
							{
								$tabs_id		=	escape($_POST['tabs_id'.$i]);
								$update_tabs	=	mysqli_query($conn,"UPDATE `tabs` SET `tabs_title`='$tab_title',`tabs_descp`='$tab_details' WHERE `tabs_id`='$tabs_id'");	
							}else{
								$insert_tabs	=	mysqli_query($conn,"INSERT INTO `tabs` (`tabs_title`,`tabs_descp`,`package_id`) VALUES ('$tab_title','$tab_details','$package_id')");
								$tabs_id		=	mysqli_insert_id($conn);
							}
							if($all_tab_id==''){
								$all_tab_id = 	$tabs_id;
							}else{
								$all_tab_id .= ",".$tabs_id;
							}
						}
					}
				$delete_tabs	=	mysqli_query($conn,"DELETE FROM `tabs` WHERE `tabs_id` NOT IN ($all_tab_id) AND `package_id`='$package_id'");
				if($insert_package){
					$_SESSION['success'] = 1;
					$_SESSION['message'] = "Package has been Edit successfully!";
					header("Location: package-list?token=$_SESSION[token]");
					die();
				}
			}else{
				$_SESSION['success'] = 1;
				$_SESSION['message'] = "Oops! something went wrong!";
				header("Location: package-list?token=$_SESSION[token]");
					die();
			}
			}else{
				$allow = 1;
				$photo = "";
				$allow_1 = 1;
				$photo_1 = "";
				if('allow' && 'allow_1')
				{
				// Insert the Package
				$insert_package = mysqli_query ($conn,"UPDATE `package` SET `package_name`='$package_name',`max_altitude`='$max_altitude',`grade`='$grade',`best_season`='$best_season',`accmodation`='$accmodation',`food_on_trek`='$food_on_trek' WHERE `package_id`='$package_id'");
				if($insert_package){
					$_SESSION['success'] = 1;
					$_SESSION['message'] = "Package has been Edit successfully!";
					header("Location: package-list?token=$_SESSION[token]");
					die();
				}

			}else{
				$_SESSION['success'] = 1;
				$_SESSION['message'] = "Oops! something went wrong!";
				header("Location: package-list?token=$_SESSION[token]");
					die();
				}	
			}
		}
	?>
<!DOCTYPE html>
<html>
<head> 
  <title><?php echo $company_name; ?> | EDIT PACKAGE</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
 <?php include 'include/link.php'?>
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">
  <?php include 'include/header.php'?>
  <!-- Left side column. contains the logo and sidebar -->

 <?php include 'include/menu.php'?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
	<?php include "alerts.php"; ?>
    <section class="content-header">     
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Edit Package</li>
      </ol>
    </section>
	
	<div class="row">
		<div class="container" style="background-color: #F5F8FA;">
        <div class="col-md-3"></div>
		<div class="col-md-6"><button type="button" onClick="history.back()" class="btn  btn-danger btn-xs"><i class="fa fa-mail-reply"></i> Back</button> </div>
        <script>
        	function valid_form(){
				$("#loading_id").show();
				$("#submit_id").hide();
				return true;	
			}
        </script>
		<h3 style="text-align:center; clear:both;">Update Package</h3>
		<form name="edit-package" action="#" method="post" enctype="multipart/form-data" onSubmit="return valid_form()">
			<input type="hidden" name="package_id" value="<?php echo $package_id ;?>">

            
		      <?php $token->outputtoken(); ?>
			<div class="col-md-2"></div>
			<div class="col-md-4">
              <div class="form-group">
			  <strong> Front Image Upload </strong>
			  <br/>
			   <img src="../font_img/<?php echo $fetch_package['font_image']; ?>" width="200">
			   <br/>
			   <br/>
			  <input type="file" name="font_image" >
			   <input type="hidden" name="old_photo" value="<?php echo $fetch_package['font_image']; ?>">
               <strong>(Choose image only if you want to change current image)</strong>
              </div>
			</div>
			
            
            
            <div style="clear:both;"></div>
			<div class="col-md-2"></div>
			<div class="col-md-4">
              <div class="form-group">
                <strong>Slide Image 1 Upload</strong><br>
                <?php if(!empty($fetch_package['image_2'])){?>
                <img src="../file_store/products/big/<?php echo $fetch_package['image_1']; ?>" width="200">
                <?php }?>
			  	<input type="file" name="slide1" >
                <input type="hidden" name="old_slide1" value="<?php echo $fetch_package['image_1']; ?>">
              </div>
			</div>			
			<div class="col-md-4">
              <div class="form-group">
              	 <strong>Slide Image 2 Upload</strong><br>
              	 <?php if(!empty($fetch_package['image_2'])){?>
                 <img src="../file_store/products/big/<?php echo $fetch_package['image_2']; ?>" width="200">
                <?php }?>
			  	<input type="file" name="slide2" >
                 <input type="hidden" name="old_slide2" value="<?php echo $fetch_package['image_2']; ?>">
              </div>
			</div>
             <div style="clear:both;"></div>
            <div class="col-md-2"></div>
            <div class="col-md-4">
             <div class="form-group">
            <strong>Slide Image 3 Upload</strong><br>
            <?php if(!empty($fetch_package['image_3'])){?>
                <img src="../file_store/products/big/<?php echo $fetch_package['image_3']; ?>" width="200">
               <?php }?>
			  	<input type="file" name="slide3" >
                 <input type="hidden" name="old_slide3" value="<?php echo $fetch_package['image_3']; ?>">
             </div>
            </div>
            <div class="col-md-4">
            <div class="form-group">
            <strong>Slide Image 4 Upload</strong><br>
            <?php if(!empty($fetch_package['image_4'])){?>
             <img src="../file_store/products/big/<?php echo $fetch_package['image_4']; ?>" width="200">
         	<?php }?>
            <input type="file" name="slide4" >
            <input type="hidden" name="old_slide4" value="<?php echo $fetch_package['image_4']; ?>">
            </div>
            </div>
             <div style="clear:both;"></div>
            <div class="col-md-2"></div>
            <div class="col-md-4">
             <div class="form-group">
             <strong>Slide Image 5 Upload</strong><br>
             <?php if(!empty($fetch_package['image_5'])){?>
              <img src="../file_store/products/big/<?php echo $fetch_package['image_5']; ?>" width="200">
          	<?php }?>
			  	<input type="file" name="slide5" >
                <input type="hidden" name="old_slide5" value="<?php echo $fetch_package['image_5']; ?>">
             </div>
            </div>
            <div class="col-md-4">
            <div class="form-group">
            <strong>Slide Image 6 Upload</strong><br>
            <?php if(!empty($fetch_package['image_6'])){?>
             <img src="../file_store/products/big/<?php echo $fetch_package['image_6']; ?>" width="200">
         	<?php }?>
            <input type="file" name="slide6" >
            <input type="hidden" name="old_slide6" value="<?php echo $fetch_package['image_6']; ?>">
            <br/>
            <strong>Slide Image 7 Upload</strong><br>
            <?php if(!empty($fetch_package['image_7'])){?>
             <img src="../file_store/products/big/<?php echo $fetch_package['image_7']; ?>" width="200">
            <?php }?>
            <input type="file" name="slide7" >
            <input type="hidden" name="old_slide7" value="<?php echo $fetch_package['image_7']; ?>">
            </div>
            </div>
            <div style="clear:both;"></div>
            <div class="col-md-2"></div>
            <?php if($fetch_package['is_destination_holiday'] == 1){?>
		    <div class="col-md-4">
				<div class="form-group">
					<input type="checkbox" name="is_destination_holiday" value="1" checked="">
					<label for="is_destination_holiday">Is Best package?</label>
			    </div>
		    </div>
			<?php }else{ ?>
				<div class="col-md-4">
					<div class="form-group">
					   <input type="checkbox" name="is_destination_holiday" value="1" >
					   <label for="is_destination_holiday">Is Best package?</label>
					</div>
				</div>
			<?php }?>
			<?php if($fetch_package['is_theme_package'] == 1){?>
		    <div class="col-md-4" style="display: none;">
			    <div class="form-group">
					<input type="checkbox" name="is_theme_package" value="1" checked="">
					<label for="is_theme_package"> Theme Package</label>
			    </div>
			</div>
			<?php }else{ ?>
				<div class="col-md-4" style="display: none;">
					<div class="form-group">
					   <input type="checkbox" name="is_theme_package" value="1" >
					   <label for="is_theme_package"> Theme Package</label>
					</div>
			    </div>
			<?php }?>
			<div style="clear:both;"></div>
			<div class="col-md-2"></div>
			<div class="col-md-4">
              <div class="form-group">
			  	 <strong>Package Name</strong>
			  	  <input type="text" name="package_name" class="form-control" value="<?php echo $fetch_package['package_name'];?>">
              </div>
			</div>			
			<div class="col-md-4">
              <div class="form-group">
              <strong>Location</strong>
			  	  <select name="location" class="form-control select2">
			  	  	<option value="">Select Location</option>
                    <?php location_list($fetch_package['location'],'Tour'); ?>
                  </select>              	
              </div>
			</div>
			<div class="col-md-4" style="display:none;">
              <div class="form-group">
              	<strong>Maximum Altitude </strong>
			  	 <input type="text" name="max_altitude" class="form-control" value="<?php echo $fetch_package['max_altitude'];?>">
              </div>
			</div>			
            <div style="clear:both;"></div>
			<div class="col-md-2"></div>
			<div class="col-md-4" style="display:none;">
              <div class="form-group">
			  	 <strong>Type</strong>
			  	  <select id="type_id" onChange="check_fixed()" name="type_id[]" class="form-control select2" multiple>
                   <?php 
				   	$sel_type_link = mysqli_query($conn,"SELECT * FROM `type_link` WHERE `package_id`='$package_id'");
					$type_arr = array();
					$is_fixed_pack	=	0;
					while($fetch_type_link = mysqli_fetch_assoc($sel_type_link)){
						$type_arr[] = $fetch_type_link['type_id'];
						if($fetch_type_link['type_id']=='3'){
							$is_fixed_pack =1;	
						}
					}
				   		type_list2($type_arr);
				   ?>
                  </select>
              </div>
			</div>			

            <!--<div id="seat_avl_id" <?php if($is_fixed_pack==0){ ?> style="display:none;" <?php } ?>>
            <div style="clear:both;"></div>
            	<div class="col-md-2"></div>
                <div class="col-md-8" style="background:#fff;">
                <strong>Date &amp; Seat Availability</strong>
                <table class="table table-striped" id="date_table_id">
                	<tr>
                    	<td><strong>Date</strong></td>
                        <td><strong>Seat Availability</strong></td>
                        <td><strong>Option</strong></td>
                    </tr>
                    <?php 
						$sl=0;
						$sel_seat_avl = mysqli_query($conn,"SELECT * FROM `package_seat_avl` WHERE `package_id`='$package_id'");
						while($fetch_seat_avl = mysqli_fetch_assoc($sel_seat_avl)){
							$sl++;
						?>
                        <tr id="date_tr<?php echo $sl; ?>">
                    	<td>
                        <input type="hidden" name="seat_avl_id<?php echo $sl; ?>" value="<?php echo $fetch_seat_avl['pack_avl_id']; ?>">
                        <input value="<?php echo date_for_db($fetch_seat_avl['date_avl']); ?>" type="text" data-date-format="dd-mm-yyyy" name="fixed_date_name<?php echo $sl; ?>" class="datepicker form-control"></td>
                        <td><input value="<?php echo $fetch_seat_avl['no_of_seat']; ?>" type="text" name="seat_avilability_name<?php echo $sl; ?>" class="form-control"></td>
                        <td><button onClick="remove_date_row(<?php echo $sl; ?>)" class="btn btn-xs btn-danger" type="button">Remove</button></td>
                    </tr>
                        <?php	
						}
					?>
                </table>
                <input type="hidden" name="date_row" id="date_row_id" value="<?php echo $sl; ?>">
                <button onClick="add_date_row()" type="button" class="btn btn-xs btn-primary">Add More Date</button> 
                </div>
            </div>-->
            <script>
            	function check_fixed(){
					var selectedValues = $('#type_id').val();
					if(jQuery.inArray("3", selectedValues) !== -1){
						$("#seat_avl_id").show();
					}else{
						$("#seat_avl_id").hide();
					}

				}
            </script>	
            <script>
            	function add_date_row(){
					var date_row = Number($("#date_row_id").val())+1;
					$("#date_table_id").append("<tr id='date_tr"+date_row+"'><td><input type='text' data-date-format='dd-mm-yyyy' name='fixed_date_name"+date_row+"' class='datepicker form-control'></td><td><input type='text' name='seat_avilability_name"+date_row+"' class='form-control'></td><td><button onClick='remove_date_row("+date_row+")' type='button' class='btn btn-xs btn-danger'>Remove</button></td></tr>");
					 $('.datepicker').datepicker({
					  autoclose: true
					});
					$("#date_row_id").val(date_row);
				}
				function remove_date_row(date_row_id){
					if(confirm("Are you sure?")){
						$("#date_tr"+date_row_id).remove();
					}
				}
            </script>
            <div style="clear:both;"></div>
            <div class="col-md-2"></div>
			<div class="col-md-4">
              <div class="form-group">
			  	 <strong>Duration</strong>
			  	 <select name="duration" class="form-control">
                 	<option value="">Select Duration</option>
                 	<?php duration_list($fetch_package['duration']); ?>
                 </select>
              </div>
			</div>	
			<div class="col-md-4" >
              <div class="form-group">
			  	<strong>Distance Cover</strong>
                 <input type="text" name="distance_covered" class="form-control" value="<?php echo $fetch_package['destination_covered'];?>">
              </div>
			</div>
			<div style="clear:both;"></div>
            <div class="col-md-2"></div>
            <div class="col-md-4">
                <div class="form-group">
                    <strong>Package Price</strong><br>
                    <input type="number" name="pack_rate" class="form-control" value="<?php echo $fetch_package['price'];?>">
                </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
              	<strong>Category</strong>
			  	  <select name="category[]" class="form-control select2" multiple>
                   <?php $sel_category_link = mysqli_query($conn,"SELECT * FROM `category_link` WHERE `package_id`='$package_id'");
				 		$category_arr = array();
						while($fetch_category_link =  mysqli_fetch_assoc($sel_category_link)){
                    		$category_arr[] = $fetch_category_link['category'] ;
					}
					echo category_list2($category_arr);
					?>
                  </select>
              </div>
			</div>
            <div class="col-md-4" style="display:none;">
              <div class="form-group">
              	<strong>Grade</strong>
			  	 <input type="text" name="grade" class="form-control" value="<?php echo $fetch_package['grade'];?>">
              </div>
			</div>
			<div style="clear:both;"></div>
			<div class="col-md-2"></div>
			<div class="col-md-4" style="display:none;">
              <div class="form-group">
              <strong>Best Season </strong>
			  	 <input type="text" class="form-control" name="best_season" value=<?php echo $fetch_package['best_season'];?>>	
                 
              </div>
			</div>
			<div class="col-md-4" style="display:none;">
              <div class="form-group">
              	<strong>Accmodation</strong>
			  	 <textarea class="form-control" name="accmodation"><?php echo $fetch_package['accmodation'];?></textarea> 
              </div>
			</div>
			<div style="clear:both;"></div>
			<div class="col-md-2"></div>
			<div class="col-md-4" style="display:none;">
              <div class="form-group">
              <strong>Meal Plans </strong>
			  	<input type="text" name="food_on_trek" class="form-control" value=<?php echo $fetch_package['food_on_trek'];?> remarks>	
			  
              </div>
			</div>
            
            <div class="col-md-4" style="display:none;">
              <div class="form-group">
              <strong>Is Popular Package? </strong><br>
                <input type="checkbox" <?php if($fetch_package['is_popular']=='1'){ echo "checked";}?> name="popular_pack" value="1" style="height:20px; width:20px;">
                <div style="display:none;">
                	<strong>Is Special Package? </strong><br>
                <input <?php if($fetch_package['is_special']=='1'){ echo "checked";}?> type="checkbox" name="special_pack" value="1" style="height:20px; width:20px;">                	
                </div>               
			 
              </div>
			</div>
            <div style="clear:both;"></div>
            <div class="col-md-2"></div>
            <div class="col-md-4" style="display:none;">
              <div class="form-group">
              <strong>Rate </strong><br>
                <input type="text" value="<?php echo $fetch_package['price']; ?>" name="" class="form-control" placeholder="Rate">
			  	 
              </div>
			</div>
			<div class="col-md-4">
              <div class="form-group" style="display:none;">
			  	<strong>Original Rate </strong><br>
                <input type="text" value="<?php echo $fetch_package['original_rate']; ?>" name="original_rate" class="form-control" placeholder="Original Rate">
              </div>
			</div>
            
            <div style="clear:both;"></div>
            <div class="col-md-2"></div>
            <div class="col-md-4"  style="display:none;">
              <div class="form-group">
			  	<strong>Video Link 1 </strong><br>
                <input type="text" name="video_1" class="form-control" value="<?php echo $fetch_package['video_1'];?>">
              </div>
			</div>
            <div class="col-md-4"  style="display:none;">
              <div class="form-group">
			  	<strong>Video Link 2 </strong><br>
                <input type="text" name="video_2" class="form-control" value="<?php echo $fetch_package['video_2'];?>">
              </div>
			</div>
            <div style="clear:both;"></div>
                <div class="col-md-2"></div>
                <div class="col-md-4"  style="display:none;">
                  <div class="form-group">
                    <strong>Video Link 3 </strong><br>
                    <input type="text" name="video_3" class="form-control" value="<?php echo $fetch_package['video_3'];?>">
                  </div>
                </div>
            <div style="clear:both;"></div>
            
             <div class="col-md-2"></div>
            <div class="col-md-8">
              <div class="form-group">
			  	<strong>Package Summary </strong><br>
                <textarea name="description" class="form-control ckeditor" rows="10"><?php echo $fetch_package['summary']; ?></textarea>
              </div>
			</div>
            <div style="clear:both;"></div>
          <div class="col-md-2"></div>
            <div class="col-md-8">
            <h4 style="text-align:center;">ITINERARY</h4>
              <div class="form-group">               
                <table class="table table-bordered" id="itenarty_id_tab">
                	<?php 
						$sel_itinerary	=	mysqli_query($conn,"SELECT * FROM `itinerary` WHERE `package_id`='$package_id'");
						$r =0;
						while($fetch_itinerary = mysqli_fetch_assoc($sel_itinerary)){
						$r++;
							?>
                            <tr id="rowid<?php echo $r; ?>" >
                            	<td width='15%'><strong>Day <?php echo $r; ?></strong></td>
                                <td><strong>Itinerary Title</strong><br/> <input value="<?php echo $fetch_itinerary['itinerary_title']; ?>" type="text" name="itinerary_title<?php echo $r; ?>" class="form-control"><br>
                                 <strong>Itinerary Details</strong><br><textarea style="width:100%;" class="ckeditor" name="item_desc<?php echo $r; ?>"><?php echo $fetch_itinerary['itinerary_desc']; ?></textarea></td>
                                <input type="hidden" name="itinirary_id<?php echo $r; ?>" value="<?php echo $fetch_itinerary['itinerary_id']; ?>">
                                <input type="hidden" name="old_itinerary_image<?php echo $r; ?>" value="<?php echo $fetch_itinerary['itinerary_image']; ?>">
                            </tr>
                            
                            <?php }?>
                </table>
                <button style="margin-left:5px;" type="button" onClick="remove_row()
                " class="btn btn-danger btn-sm pull-right"><i class="fa fa-remove"></i> Remove Itinerary</button>                
                <button style="margin-left:5px;" type="button" onClick="add_itenary()" class="btn btn-danger btn-sm pull-right"><i class="fa fa-plus"></i> Add Itinerary</button>
                <br><br>
                <input type="hidden" name="itenary_row" id="itenary_id" value="<?php echo $r; ?>">
                
                <br><br>
                <h4 style="text-align:center;">EXTRA TABS</h4>
                <table class="table table-bordered" id="extra_tabs_id_tabs">
                	<?php 
						$sel_tabs	=	mysqli_query($conn,"SELECT * FROM `tabs` WHERE `package_id`='$package_id'");
						$i=0;
						while($fetch_tabs	=	mysqli_fetch_assoc($sel_tabs)){
							$i++;
						?>
                        <tr id="extra_tab_row<?php echo $i; ?>">
                            	<td width='15%'><strong>Tab <?php echo $i; ?></strong></td>
                                <td><strong>Tab Title</strong><br><input class='form-control' type='text' name="tab_title<?php echo $i; ?>" value="<?php echo $fetch_tabs['tabs_title']; ?>"><br>Tab Details<br><textarea style="width:100%;" name="tab_details<?php echo $i; ?>" class="ckeditor"><?php echo $fetch_tabs['tabs_descp']; ?></textarea></td>
                                 <input type="hidden" name="tabs_id<?php echo $i; ?>" value="<?php echo $fetch_tabs['tabs_id']; ?>">
                            </tr>
                        <?php	
						}
					?>
                </table>
              
               <button  onClick="remove_row_tab()" style="margin-left:5px;" type="button" class="btn btn-danger btn-sm pull-right"><i class="fa fa-remove"></i> Remove Tab</button>               
               <button onClick="add_extra_tab()" style="margin-left:5px;" type="button" class="btn btn-danger btn-sm pull-right"><i class="fa fa-plus"></i> Add New Tab</button>
               <br><br>
               <input type="hidden" name="extra_tabs" id="extra_tab_row" value="<?php echo $i; ?>">
              </div>
			</div>
			<div style="clear:both;"></div>
			<div class="col-md-2"></div>
			<div class="col-md-4">
              <div class="form-group">
			  
              </div>
			</div>
            
			<div class="col-md-4">
              <div class="form-group">
			  <br>
			  	<button type="submit" class="btn btn-primary btn-sm" name="update_package"><i class="fa fa-check-circle"></i>  Update Package</button>     
              </div>
			</div>
		</form>
		
		</div>
    </div>
  </div>
  <script type="text/javascript">
function add_extra_tab(){
	var extra_tab_row = Number($("#extra_tab_row").val());
	extra_tab_row     = extra_tab_row+1;
	$("#extra_tabs_id_tabs").append("<tr id='extra_tab_row"+extra_tab_row+"'><td width='15%'><strong>Tab "+extra_tab_row+"</strong></td><td><strong>Tab Title</strong><br><input class='form-control' type='text' name='tab_title"+extra_tab_row+"'><br>Tab Details<br><textarea style='width:100%;' name='tab_details"+extra_tab_row+"' id='editor2"+extra_tab_row+"'></textarea></td></tr>");
	// area3 = new nicEditor({fullPanel : true}).panelInstance('editor2'+extra_tab_row);
	CKEDITOR.replace( 'editor2'+extra_tab_row, {
         uiColor: '#CCEAEE'
         } );
	$("#extra_tab_row").val(extra_tab_row);
}
function remove_row_tab(){
	if(confirm("Are you sure?")){
		var extra_tab_row = Number($("#extra_tab_row").val());
		$("#extra_tab_row"+extra_tab_row+"").remove();
		extra_tabs_id_tabs		= extra_tabs_id_tabs-1;
		$("#extra_tab_row").val(extra_tab_row);
	}
}
function add_itenary(){
	var itenary_row = Number($("#itenary_id").val());
	itenary_row		= itenary_row+1;
	$("#itenarty_id_tab").append("<tr id='rowid"+itenary_row+"'><td width='15%'><strong>Day "+itenary_row+" : </strong></td><td>Itinerary Title <input type='text' name='itinerary_title"+itenary_row+"' class='form-control'> <br><strong>Itinerary Details</strong><br><textarea style='width:100%;' name='item_desc"+itenary_row+"' id='editor"+itenary_row+"'></textarea></td></tr>");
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
function delete_room (room_id){
		if(confirm("Are you sure to delete?"))
		{
			location.replace("room-master?token=<?php $_SESSION['token']?>&room_id="+room_id+"&delete_room");
		}
}
 $(".select2").select2();
 function cal_days(){
				var from_date = $("#from_date_id").val();
				var to_date	  = $("#to_date_id").val();
				//alert("Okk");
				if(from_date!='' && to_date!=''){
					//alert("Okk");
					var data	  = "calculate_date&from_date="+from_date+"&to_date="+to_date+"&token=<?php echo $_SESSION['token']; ?>";
					$.ajax({
						type:"GET",
						url:"calculate_date",
						data:data,
						success: function(result){
							$("#no_of_days_id").val(Number(result));
							if(Number(result)==0){
								$("#no_of_days_id").val(1);
							}else{
								$("#no_of_days_id").val(Number(result)+1);
							}
						}
					})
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
 
<script type="text/javascript">
function delete_room (room_id){
		if(confirm("Are you sure to delete?"))
		{
			location.replace("room-master?token=<?php $_SESSION['token']?>&room_id="+room_id+"&delete_room");
		}
}
 $(".select2").select2();
 function cal_days(){
				var from_date = $("#from_date_id").val();
				var to_date	  = $("#to_date_id").val();
				//alert("Okk");
				if(from_date!='' && to_date!=''){
					//alert("Okk");
					var data	  = "calculate_date&from_date="+from_date+"&to_date="+to_date+"&token=<?php echo $_SESSION['token']; ?>";
					$.ajax({
						type:"GET",
						url:"calculate_date",
						data:data,
						success: function(result){
							$("#no_of_days_id").val(Number(result));
							if(Number(result)==0){
								$("#no_of_days_id").val(1);
							}else{
								$("#no_of_days_id").val(Number(result)+1);
							}
						}
					})
				}
			}
</script>
<script type="text/javascript">
 $('.datepicker').datepicker({
      autoclose: true
    }).on('changeDate', function(e) { cal_days(); });
</script>
</body>
</html>
