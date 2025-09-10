<?php
	function user_list($user_sel){
		global $conn;
		$sel_user	=	mysqli_query($conn,"SELECT * FROM `users` WHERE `is_deleted`=0");
		?>
		<?php
		while($fetch_user	=	mysqli_fetch_assoc($sel_user)){
			?>
			<option <?php if($user_sel==$fetch_user['id']){ echo "selected";}?> value="<?php echo $fetch_user['id']; ?>"><?php echo $fetch_user['uname']; ?></option>
			<?php
		}
	}
	function category_list($sel_cat){
		global $conn;
		$sel_category =	  mysqli_query($conn,"SELECT * FROM `category`");
		?>
		<?php
		while($fetch_category = mysqli_fetch_assoc($sel_category)){
		?>
		<option <?php if($sel_cat==$fetch_category['cat_id']){ echo "selected";}?> value="<?php echo $fetch_category['cat_id']; ?>"><?php echo $fetch_category['category_name']; ?></option>
		<?php
		}
	}
	function duration_list($duration){
		global $conn;
		$sel_duration = mysqli_query($conn,"SELECT * FROM `duration` WHERE `is_deleted`='0'");
		while($fetch_duration = mysqli_fetch_assoc($sel_duration)){
		?>
        <option <?php if($duration==$fetch_duration['duration_id']){ echo "selected";} ?> value="<?php echo $fetch_duration['duration_id']; ?>"><?php echo $fetch_duration['duration_name']; ?></option>
        <?php	
		}
	}
	function duration_name($duration){
		global $conn;
		$sel_duration = mysqli_fetch_assoc(mysqli_query($conn,"SELECT `duration_name` FROM `duration` WHERE `duration_id`='$duration'"));
		return $sel_duration['duration_name'];
	}
	function hotel_name($hotel_id){
		global $conn;
		$sel_duration = mysqli_fetch_assoc(mysqli_query($conn,"SELECT `room_name` FROM `hotels` WHERE `room_id`='$hotel_id'"));
		return $sel_duration['room_name'];
	}
	function user_name($id){
		global $conn;
		$sel_user = mysqli_fetch_assoc(mysqli_query($conn,"SELECT `cx_name` FROM `customers` WHERE `customers_id`='$id'"));
		return $sel_user['cx_name'];
	}
	function user_image($id){
		global $conn;
		$sel_user = mysqli_fetch_assoc(mysqli_query($conn,"SELECT `images` FROM `customers` WHERE `customers_id`='$id'"));
		return $sel_user['images'];
	}
	function blog_para($id){
		global $conn;
		$sel_user = mysqli_fetch_assoc(mysqli_query($conn,"SELECT `para` FROM `travel_para` WHERE `des_id`='$id'"));
		return $sel_user['para'];
	}
	function blog_image($id){
		global $conn;
		$sel_user = mysqli_fetch_assoc(mysqli_query($conn,"SELECT `image_link` FROM `travel_para` WHERE `des_id`='$id' LIMIT 1" ));
		return $sel_user['image_link'];
	}
	function feedback_video($id){
		global $conn;
		$sel_user = mysqli_fetch_assoc(mysqli_query($conn,"SELECT `video` FROM `review_video` WHERE `rev_id`='$id'"));
		return $sel_user['video'];
	}
	function destination_list($detsination){
		global $conn;
		$sel_destination = mysqli_query($conn,"SELECT * FROM `destinations` WHERE `parent`='0'");
		while($fetch_destination = mysqli_fetch_assoc($sel_destination)){
		?>
        <option <?php if($detsination==$fetch_destination['desti_name']){ echo "selected";} ?> value="<?php echo $fetch_destination['desti_name']; ?>"><?php echo $fetch_destination['desti_name']; ?></option>
        <?php	
		}
	}
	function destination_name($destination){
			global $conn;
			$fetch_destination = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `destination` WHERE `is_deleted`='0' AND `destination_id`='$destination'"));
			return $fetch_destination['destination_name'];
	}
	function event_name($destination){
			global $conn;
			$fetch_destination = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `events` WHERE `event_id`='$destination'"));
			return $fetch_destination['event_name'];
	}
	function catename($category){
		global $conn;
		$sel_category = mysqli_query ($conn,"SELECT * FROM `category` WHERE `cat_id`='$category' ");
		$fetch_category = mysqli_fetch_assoc($sel_category);
		return $fetch_category['category_name'];
	}
	
	function type_list($sel_id){
		global $conn;
		$sel_type =  mysqli_query($conn,"SELECT * FROM `type`");
		while($fetch_type=mysqli_fetch_assoc($sel_type)){
			?>
         <option <?php if($sel_id==$fetch_type['type_id']){ echo "selected" ;}?> value="<?php echo $fetch_type['type_id'];?>"><?php echo $fetch_type['type_name'];?></option>   	
		<?php 
		}
	}
	function type_list2($sel_id){
		global $conn;
		$sel_type =  mysqli_query($conn,"SELECT * FROM `type`");
		while($fetch_type=mysqli_fetch_assoc($sel_type)){
			?>
         <option <?php if(in_array($fetch_type['type_id'],$sel_id)){ echo "selected" ;}?> value="<?php echo $fetch_type['type_id'];?>"><?php echo $fetch_type['type_name'];?></option>   	
		<?php 
		}
	}
	function category_list2($sel_cat){
		global $conn;
		$sel_category =	  mysqli_query($conn,"SELECT * FROM `category`");
		while($fetch_category = mysqli_fetch_assoc($sel_category)){
		?>
		<option <?php if(in_array($fetch_category['cat_id'],$sel_cat)){ echo "selected";}?> value="<?php echo $fetch_category['cat_id']; ?>"><?php echo $fetch_category['category_name']; ?></option>
		<?php
		}
	}
	function type_name($type_id){
			global $conn;
			$fetch_type = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `type` WHERE `type_id`='$type_id'"));
			return $fetch_type['type_name'];	
	}
	function type_link_category($p_id){
		global $conn;
		$fetch_link_category =  mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `category_link` WHERE `package_id`='$p_id'"));
		return catename($fetch_link_category['category']);
	}
	function service_category_list($sel_service){
		global $conn;
		$sel_service_category =  mysqli_query($conn,"SELECT * FROM `service_category`");
		while($fetch_service_category=mysqli_fetch_assoc($sel_service_category)){
			?>
         <option <?php if($sel_service==$fetch_service_category['service_category_id']){ echo "selected" ;}?> value="<?php echo $fetch_service_category['service_category_id'];?>"><?php echo $fetch_service_category['service_category_name'];?></option>   	
		<?php 
		}
	}
	function servie_category_name($sel_id){
		global $conn;
		$fetch_service_category_name =  mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `service_category` WHERE `service_category_id`='$sel_id'"));	
		return $fetch_service_category_name['service_category_name'];
		
	}
	function package_name($pack_id){
		global $conn;
		$get_package	=	mysqli_fetch_assoc(mysqli_query($conn,"SELECT package_name FROM `package` WHERE `package_id`='$pack_id'"));
		return $get_package['package_name'];
	}
		function package_price($pack_id){
		global $conn;
		$get_package	=	mysqli_fetch_assoc(mysqli_query($conn,"SELECT price FROM `package` WHERE `package_id`='$pack_id'"));
	
		return $get_package['price'];
	}
	function room_price($room_id){
		global $conn;
		$get_package	=	mysqli_fetch_assoc(mysqli_query($conn,"SELECT room_price FROM `hotel_rooms` WHERE `room_id`='$room_id'"));
	
		return $get_package['room_price'];
	}
	function room_low_price($room_id){
		global $conn;
		$get_package	=	mysqli_fetch_assoc(mysqli_query($conn,"SELECT room_price FROM `hotel_rooms` WHERE `room_id`='$room_id'"));
	
		return $get_package['room_price'];
	}
	function get_package_type_name($package_id){
		global $conn;
		$get_type 	 = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `pkg_plan` WHERE `pp_id`='$package_id' "));
		return $get_type['plan_name'];
		
	}
	function get_package_type($package_id){
		global $conn;
		$get_type 	 = mysqli_query($conn,"SELECT * FROM `type_link` WHERE `package_id`='$package_id' AND `is_deleted`='0'");
		while($fetch_details = mysqli_fetch_assoc($get_type)){
			echo type_name($fetch_details['type_id']).", ";
		} 
	}
	function get_package_category($package_id){
		global $conn;
		$get_category 	 = mysqli_query($conn,"SELECT * FROM `category_link` WHERE `package_id`='$package_id' AND `is_deleted`='0' ");
		while($fetch_category = mysqli_fetch_assoc($get_category)){
			echo catename($fetch_category['category']).", ";
		}
	}
	function package_list($sel_p_list){
		global $conn;
		$sel_pack =	  mysqli_query($conn,"SELECT `package_id`,`package_name` FROM `package` WHERE is_deleted=0 ");
		?>
		<option value="">Select Package</option>
		<?php
		while($fetch_pak = mysqli_fetch_assoc($sel_pack)){
		?>
		<option <?php if($sel_p_list==$fetch_pak['package_id']){ echo "selected";}?> value="<?php echo $fetch_pak['package_id']; ?>"><?php echo $fetch_pak['package_name']; ?></option>
		<?php
		}
	}
	function hotel_list($sel_p_list){
		global $conn;
		$sel_pack =	  mysqli_query($conn,"SELECT `room_id`,`room_name` FROM `hotels` WHERE is_deleted=0 ");
		?>
		<option value="">Select Hotel</option>
		<?php
		while($fetch_pak = mysqli_fetch_assoc($sel_pack)){
		?>
		<option <?php if($sel_p_list==$fetch_pak['room_id']){ echo "selected";}?> value="<?php echo $fetch_pak['room_id']; ?>"><?php echo $fetch_pak['room_name']; ?></option>
		<?php
		}
	}
	function type_list_filter($sel_t_list){
		global $conn;
		$sel_type =	  mysqli_query($conn,"SELECT `type_id`,`type_name` FROM `type`");
		?>
		<option value="">Select Type</option>
		<?php
		while($fetch_type = mysqli_fetch_assoc($sel_type)){
		?>
		<option <?php if($sel_t_list==$fetch_type['type_id']){ echo "selected";}?> value="<?php echo $fetch_type['type_id']; ?>"><?php echo $fetch_type['type_name']; ?></option>
		<?php
		}
	}
	function category_list_filter($sel_c_list){
		global $conn;
		$sel_category =	  mysqli_query($conn,"SELECT `cat_id`,`category_name` FROM `category`");
		?>
		<option value="">Select Category</option>
		<?php
		while($fetch_cat = mysqli_fetch_assoc($sel_category)){
		?>
		<option <?php if($sel_c_list==$fetch_cat['cat_id']){ echo "selected";}?> value="<?php echo $fetch_cat['cat_id']; ?>"><?php echo $fetch_cat['category_name']; ?></option>
		<?php
		}
	}
	//image Resize Code Start//
	function fn_resize($image_resource_id,$width,$height,$twidth,$theight) {
		$target_width =$twidth;
		$target_height =$theight;
		$target_layer=imagecreatetruecolor($target_width,$target_height);
		imagecopyresampled($target_layer,$image_resource_id,0,0,0,0,$target_width,$target_height, $width,$height);
		return $target_layer;
	}
	function image_resize($file,$target_location,$twidth,$theight){
		$source_properties = getimagesize($file);
		$image_resource_id = imagecreatefromjpeg($file);
		$image_type = $source_properties[2]; 
		if( $image_type == IMAGETYPE_JPEG ) {
			$image_resource_id = imagecreatefromjpeg($file);  
			$target_layer = fn_resize($image_resource_id,$source_properties[0],$source_properties[1],$twidth,$theight);
			imagejpeg($target_layer,$target_location);
		}
		elseif( $image_type == IMAGETYPE_GIF )  {  
			$image_resource_id = imagecreatefromgif($file);
			$target_layer = fn_resize($image_resource_id,$source_properties[0],$source_properties[1],$twidth,$theight);
			imagegif($target_layer,$target_location);
		}
		elseif( $image_type == IMAGETYPE_PNG ) {
			$image_resource_id = imagecreatefrompng($file); 
			$target_layer = fn_resize($image_resource_id,$source_properties[0],$source_properties[1],$twidth,$theight);
			imagepng($target_layer,$target_location);
		}	
	}
	function location_list($selected,$loc_type){
		global $conn;
		$sel_location = ("SELECT * FROM `location` WHERE `loc_id`>'0'");
			
		$sel_location = mysqli_query($conn,$sel_location);
		while($fetch_location = mysqli_fetch_assoc($sel_location)){
			?>
			<option <?php if($selected==$fetch_location['loc_id']){ echo "selected"; } ?> value="<?php echo $fetch_location['loc_id']; ?>"><?php echo $fetch_location['loc_name']; ?></option>
			<?php
		}
	}
	function location_list_front($selected,$cat_id){
		global $conn;
		$sel_location = ("SELECT * FROM `location` WHERE `loc_id`>'0' AND `loc_cat`=$cat_id");
			
		$sel_location = mysqli_query($conn,$sel_location);
		while($fetch_location = mysqli_fetch_assoc($sel_location)){
			?>
			<option <?php if($selected==$fetch_location['loc_id']){ echo "selected"; } ?> value="<?php echo $fetch_location['loc_id']; ?>"><?php echo $fetch_location['loc_name']; ?></option>
			<?php
		}
	}
	function hotel_location_list($selected,$loc_type){
		global $conn;
		$sel_location = ("SELECT * FROM `hotel_locations` WHERE `loc_id`>'0' ORDER BY `loc_name` ASC");
			
		$sel_location = mysqli_query($conn,$sel_location);
		while($fetch_location = mysqli_fetch_assoc($sel_location)){
			?>
			<option <?php if($selected==$fetch_location['loc_id']){ echo "selected"; } ?> value="<?php echo $fetch_location['loc_id']; ?>"><?php echo $fetch_location['loc_name']; ?></option>
			<?php
		}
	}
	function hotel_front_dictrict_list($selected,$type){
	    global $conn;
	    $excluded_districts_query = "SELECT `location` FROM `hotels` WHERE `is_govt_resort` = '".$type."'"; // Update with your hotel list table name
	    $excluded_districts_result = mysqli_query($conn, $excluded_districts_query);
	    $excluded_district_ids = array();
	    
	    while($row = mysqli_fetch_assoc($excluded_districts_result)){
	        $excluded_district_ids[] = $row['location'];
	    }

	    $excluded_districts = implode(',', $excluded_district_ids);
	    
	    // Retrieve districts from hotel_locations table that are not in the excluded list
	    $sel_location = "SELECT * FROM `hotel_locations` WHERE `loc_id` IN ($excluded_districts) ORDER BY `loc_name` ASC";
	    $sel_location_result = mysqli_query($conn, $sel_location);

	    while($fetch_location = mysqli_fetch_assoc($sel_location_result)){
	        ?>
	        <option <?php if($selected == $fetch_location['loc_id']){ echo "selected"; } ?> value="<?php echo $fetch_location['loc_id']; ?>"><?php echo $fetch_location['loc_name']; ?></option>
	        <?php
	    }
	}
	function hotel_area_list($selected){
		global $conn;
		$sel_location = ("SELECT * FROM `hotel_area` WHERE `area_id`>'0' ORDER BY `area_name` ASC");
			
		$sel_location = mysqli_query($conn,$sel_location);
		while($fetch_location = mysqli_fetch_assoc($sel_location)){
			?>
			<option <?php if($selected==$fetch_location['area_id']){ echo "selected"; } ?> value="<?php echo $fetch_location['area_id']; ?>"><?php echo $fetch_location['area_name']; ?></option>
			<?php
		}
	}
	function hotel_front_loc_list($selected,$type,$area){
	    global $conn;
	    
	    // Get a list of areas that are not in the hotel list
	    $excluded_areas_query = "SELECT `area` FROM `hotels` WHERE `is_govt_resort` = '".$type."'"; 
        $excluded_areas_result = mysqli_query($conn, $excluded_areas_query);
        $excluded_area_ids = array();
        while($row = mysqli_fetch_assoc($excluded_areas_result)){
                $excluded_area_ids[] = $row['area'];
        }
        $excluded_areas = implode(',', $excluded_area_ids);
	    
	    // Retrieve areas from hotel_area table that are not in the excluded list
	    $sel_location = "SELECT * FROM `hotel_area` WHERE `loc_id` = $area AND `area_id` IN ($excluded_areas) ORDER BY `area_name` ASC";
	    $sel_location_result = mysqli_query($conn, $sel_location);

	    while($fetch_location = mysqli_fetch_assoc($sel_location_result)){
	        ?>
	        <option <?php if($selected == $fetch_location['area_id']){ echo "selected"; } ?> value="<?php echo $fetch_location['area_id']; ?>"><?php echo $fetch_location['area_name']; ?></option>
	        <?php
	    }
	}
	function location_name($selected){
		global $conn;
		$sel_location = mysqli_query($conn,"SELECT * FROM `location` WHERE `loc_id`='".$selected."'");
		$fetch_location = mysqli_fetch_assoc($sel_location);
		return $fetch_location['loc_name'];
	}
	function hotek_location_name($selected){
		global $conn;
		$sel_location = mysqli_query($conn,"SELECT * FROM `hotel_locations` WHERE `loc_id`='".$selected."'");
		$fetch_location = mysqli_fetch_assoc($sel_location);
		return $fetch_location['loc_name'];
	}
	function homestay_list($selected){
		global $conn;
		$sel_homestay_list = mysqli_query($conn,"SELECT * FROM property");
		while($fetch_homestay_list = mysqli_fetch_assoc($sel_homestay_list)){
			?>
			<option <?php if($fetch_homestay_list['pid']==$selected){ echo "selected"; } ?> value="<?php echo $fetch_homestay_list['pid']; ?>"><?php echo $fetch_homestay_list['property_name']; ?></option>
			<?php
		}
	}
	function property_name($selected){
		global $conn;
		$sel_property_name = mysqli_query($conn,"SELECT * FROM `property` WHERE `pid`='".$selected."'");
		$fetch_property_name = mysqli_fetch_assoc($sel_property_name);
		return $fetch_property_name['property_name'];
	}
		function customers_name($selected){
		global $conn;
		$sel_property_name = mysqli_query($conn,"SELECT * FROM `customers` WHERE `customers_id`='".$selected."'");
		$fetch_property_name = mysqli_fetch_assoc($sel_property_name);
		return $fetch_property_name['cx_name'];
	}
	
	function check_site_login(){
		$is_logged_in=0;
		//print_r($_SESSION);
		if(isset($_SESSION['uid'])){
			$is_logged_in=1;
		}
		//echo $is_logged_in; 
		return $is_logged_in;
	}
	function check_pkg_type_price($id)
	{
		global $conn;
		$sel_property_name = mysqli_query($conn,"SELECT * FROM `pkg_plan` WHERE `package_id`='".$id."'");
		$fetch_property_name = mysqli_num_rows($sel_property_name);
		return $fetch_property_name;
	}
	function get_pkg_type_price($id)
	{
		global $conn;
		$sel_property_name = mysqli_query($conn,"SELECT * FROM `pkg_plan` WHERE `package_id`='".$id."' ORDER BY `price` ASC LIMIT 1");
		$fetch_property_name = mysqli_fetch_assoc($sel_property_name);
		return $fetch_property_name['price'];
	}
	function get_pkg_type_price_fixed($id,$plan_id)
	{
		global $conn;
		$sel_property_name = mysqli_query($conn,"SELECT * FROM `pkg_plan` WHERE `package_id`='".$id."' AND `pp_id`='".$plan_id."'");
		$fetch_property_name = mysqli_fetch_assoc($sel_property_name);
		return $fetch_property_name['price'];
	}
	function get_pkg_type_prices($plan_id)
	{
		global $conn;
$sel_property_name = mysqli_query($conn,"SELECT * FROM `pkg_plan` WHERE  `pp_id`='".$plan_id."'");
		$fetch_property_name = mysqli_fetch_assoc($sel_property_name);
		return $fetch_property_name['price'];
	}
	function user_detls($id){
		global $conn;
		$sel_user = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `customers` WHERE `customers_id`='$id'"));
		return $sel_user;
	}
	function pkg_detls($id){
		global $conn;
		$sel_user = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `package` WHERE `package_id`='$id'"));
		return $sel_user;
	}
	function pkg_status($id)
	{
		global $conn;
		
		if($id=='0')
		{
			echo '<button class="btn btn-warning btn-xs">Pending</button>';
		}
		if($id=='1')
		{
			echo '<button class="btn btn-success btn-xs">Approved</button>';
		}
		if($id=='2')
		{
			echo '<button class="btn btn-danger btn-xs">Canceled</button>';
		}
	}
		function blog_status($id)
	{
		global $conn;
		
		if($id=='0')
		{
			echo '<button class="btn btn-warning btn-xs">Pending</button>';
		}
		if($id=='1')
		{
			echo '<button class="btn btn-success btn-xs">Approved</button>';
		}
		if($id=='2')
		{
			echo '<button class="btn btn-danger btn-xs">Rejected</button>';
		}
	}
	
	function f_from_name($id)
	{
		global $conn;
		$data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `flight` WHERE `fid`='$id'"));
		return $data['f_from'];
	}
	function f_to_name($id)
	{
		global $conn;
		$data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `flight` WHERE `fid`='$id'"));
		return $data['f_to'];
	}
?>
