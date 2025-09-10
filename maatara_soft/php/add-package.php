<?php
	session_start();
	include "include/url-checker.php";
	include "include/connection.php";
	include "class/token.php";
	$token = new token ();
	if(isset($_POST['add_package'])){
		if(1){
			$package_name			=	escape($_POST['package_name']);
			$max_altitude			=	escape($_POST['max_altitude']);
			$grade					=	escape($_POST['grade']);
			$best_season			=	escape($_POST['best_season']);
			$accmodation			=	escape($_POST['accmodation']);
			$food_on_trek			=	escape($_POST['food_on_trek']);
			//$category				=	escape($_POST['category']);
			$duration				=	escape($_POST['duration']);
			//$destination			=	escape($_POST['destination']);
			$creation_date 			= 	date("Y-m-d");
			$creation_time 			= 	date("h:i:s:a");
			$create_date_time 		= 	$creation_date;
			$pack_rate				=	escape($_POST['pack_rate']);
			$description			=	escape($_POST['description']);
			$distance_covered		=	escape($_POST['distance_covered']);
			//$fd_date 				=	escape(date_for_db($_POST['fd_date']));
			
			/*if(isset($_POST['tour_package'])){
				$tp_menu	=	1;	
			}else{
				$tp_menu	=	0;	
			}
			if(isset($_POST['adventure_package'])){
				$ap_menu	=	1;	
			}else{
				$ap_menu	=	0;	
			}
			if(isset($_POST['fixed_departure'])){
				$fd_menu	=	1;	
			}else{
				$fd_menu	=	0;	
			}*/
			if(isset($_POST['special_pack'])){
				$is_special	=	1;	
			}else{
				$is_special	=	0;	
			}
			//*Uploading Photo*//
			
			$font_image_name = $_FILES['font_image']['name'];
			$allow = 1;
			if($font_image_name!="")
			{
				$ext = pathinfo($font_image_name, PATHINFO_EXTENSION);
				if(check_if_img($ext)){
					$allow = 0;
					$img_tmp = $_FILES['font_image']['tmp_name'];
					$photo = time().".".$ext ;
					$path = "font_img/".$photo;
					if(move_uploaded_file($img_tmp, $path)){
						$allow=1;
					} 
				}
			}else{
				$allow =0;
				$photo = "";
			}
			$content_image_name = $_FILES['content_image']['name'];
			$allow_1 = 1;
			if($content_image_name!="" )
			{
				$ext_1 = pathinfo($content_image_name, PATHINFO_EXTENSION);
				if(check_if_img($ext_1)){
					$allow_1 = 0;
					$img_tmp_1 = $_FILES['content_image']['tmp_name'];
					$photo_1 = time().".".$ext_1 ;
					$path_1 = "content_img/".$photo_1;
					if(move_uploaded_file($img_tmp_1, $path_1)){
						$allow_1 = 1;
					} 
				}
			}else{
				$allow_1 = 0;
				$photo_1 = "";
			}
			for($i=1; $i<=3; $i++){
				$image	= $_FILES['slide'.$i]['name'];
				if($image!=''){
					$ext_1 = pathinfo($image, PATHINFO_EXTENSION);
					$img_tmp_1 = $_FILES['slide'.$i]['tmp_name'];
					$photo_1 = rand().".".$image;
					$path_1 = "content_img/".$photo_1;
					if(move_uploaded_file($img_tmp_1, $path_1)){
						$allow_1 = 1;
						if($i==1){
							$image1 = $photo_1;
						}else if($i==2){
							$image2 = $photo_1;	
						}else{
							$image3 = $photo_1;	
						}
					} 
				}
			}
			if($allow && $allow_1){
				// Insert the Package
				if(isset($_POST['popular_pack'])){
					$popular_pack	=	1;	
				}else{
					$popular_pack	=	0;	
				}
				$insert_package = mysqli_query ($conn,"INSERT INTO `package`(`package_name`, `font_image`, `content_image`, `max_altitude`, `grade`, `best_season`, `accmodation`, `food_on_trek`, `create_date_time`,`duration`,`is_popular`,`price`,`summary`,`image_1`,`image_2`,`image_3`,`destination_covered`,`is_special`)
				 VALUES ('$package_name','$photo','$photo_1','$max_altitude','$grade','$best_season','$accmodation','$food_on_trek','$create_date_time','$duration','$popular_pack','$pack_rate','$description','$image1','$image2','$image3','$distance_covered','$is_special')");
				 $pack_id	=	mysqli_insert_id($conn);
				
				 foreach ($_POST['type_id'] as $value) 
				{ 
				 	$insert_type_link = mysqli_query($conn,"INSERT INTO `type_link`(`type_id`, `package_id`) VALUES ('$value','$pack_id')");
				}
				
				foreach ($_POST['category'] as $value_1) 
				{
				 $insert_category_link = mysqli_query($conn,"INSERT INTO `category_link`(`category`, `package_id`) VALUES ('$value_1','$pack_id')");
				}
				if($insert_package){
					//Adding Itinarary//
					$itenary_row	=	escape($_POST['itenary_row']);
					
					for($i=1; $i<=$itenary_row; $i++){
						//Getting All Values//
						$itinerary_title	=	escape($_POST['itinerary_title'.$i]);
						$item_desc			=	escape($_POST['item_desc'.$i]);
						if($item_desc!=''){
							//Inserting The Values//
							$insert_itinerary	=	mysqli_query($conn,"INSERT INTO `itinerary` (`itinerary_title`,`itinerary_desc`,`package_id`) VALUES ('$itinerary_title','$item_desc','$pack_id')");
							echo "INSERT INTO `itinerary` (`itinerary_title`,`itinerary_desc`,`package_id`) VALUES ('$itinerary_title','$item_desc','$pack_id')";
						}
					}
					//Adding Tabs//
					$extra_tabs		=	escape($_POST['extra_tabs']);
					for($i=1; $i<=$extra_tabs; $i++){
						//Getting Values//
						$tab_title		=	escape($_POST['tab_title'.$i]);	
						$tab_details	=	escape($_POST['tab_details'.$i]);
						if($tab_title!=''){
							//Inserting the values//
							$insert_tabs	=	mysqli_query($conn,"INSERT INTO `tabs` (`tabs_title`,`tabs_descp`,`package_id`) VALUES ('$tab_title','$tab_details','$pack_id')");
						}
					}
					$_SESSION['success'] = 1;
					$_SESSION['message'] = "Package has been added successfully!";
					header("Location: add-package?token=$_SESSION[token]");
					die();
				}

			}else{
				$_SESSION['success'] = 1;
				$_SESSION['message'] = "Oops! something went wrong!";
				header("Location: add-package?token=$_SESSION[token]");
					die();
			}
			
		}
	}
	
	
?>
<!DOCTYPE html>
<html>
<head> 
  <title><?php echo $company_name; ?> | ADD PACKAGE</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
 <?php include 'include/link.php'?>

    
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">
  <?php include 'include/header.php'?>
  <!-- Left side column. contains the logo and sidebar -->
  <!--<script src="ckeditor/ckeditor.js"></script>-->
 <?php include 'include/menu.php'?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
	<?php include "alerts.php"; ?>
    <section class="content-header">     
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Add Package</li>
      </ol>
    </section>
	<div style="clear:both;">&nbsp;</div>
	<div style="clear:both;">&nbsp;</div>
	<div class="row">
	
		<div class="container">
		
        <div class="alert alert-success" id="loading_id" style="display:none;">
          <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
          <i class="fa fa-spinner fa-spin fa-2x fa-fw"></i> Please wait while your package is being uploaded!....
        </div>
        
		<h3 style="text-align:center; clear:both;">Add Package</h3>
        
        <script>
        	function valid_form(){
				$("#loading_id").show();
				$("#submit_id").hide();
				return true;	
			}
        </script>
        
		<form name="advance-booking" action="#" method="post" enctype="multipart/form-data" onSubmit="return valid_form()">
		      <?php $token->outputtoken(); ?>
              
              <div style="clear:both;"></div>
			<div class="col-md-2"></div>
			<div class="col-md-4">
              <div class="form-group">
			  <strong> Front Image Upload <sup>*</sup></strong>
			  <input type="file" name="font_image" required> (325X171)
              </div>
			</div>
			<div class="col-md-4">
              <div class="form-group">
			  	<strong>Slide Image 1 Upload<sup>*</sup></strong><br>
			  	<input type="file" name="content_image" required>(650X342)
              </div>
			</div>
            
            <div style="clear:both;"></div>
			<div class="col-md-2"></div>
			<div class="col-md-4">
              <div class="form-group">
                <strong>Slide Image 2 Upload<sup>*</sup></strong><br>
			  	<input type="file" name="slide1" required>(650X342)
              </div>
			</div>			
			<div class="col-md-4">
              <div class="form-group">
              	 <strong>Slide Image 3 Upload<sup>*</sup></strong><br>
			  	<input type="file" name="slide2" required>(650X342)
                <br>
                <strong>Slide Image 4 Upload<sup>*</sup></strong><br>
			  	<input type="file" name="slide3" required>(650X342)
              </div>
			</div>
			<div style="clear:both;"></div>
			<div class="col-md-2"></div>
			<div class="col-md-4">
              <div class="form-group">
			  	 <strong>Package Name</strong>
			  	  <input type="text" name="package_name" class="form-control" placeholder="Enter Package Name">
              </div>
			</div>			
			<div class="col-md-4">
              <div class="form-group">
              	<strong>Maximum Altitude <sup>*</sup></strong>
			  	 <input type="text" name="max_altitude" class="form-control" required placeholder="Max Altitude">
              </div>
			</div>
            <div style="clear:both;"></div>
			<div class="col-md-2"></div>
			<div class="col-md-4">
              <div class="form-group">
			  	 <strong>Type</strong>
			  	  <select name="type_id[]" class="form-control select2" multiple>
                    <option value="">Select Type</option>
					<?php echo type_list(''); ?>
                  </select>
              </div>
			</div>			
			<div class="col-md-4">
              <div class="form-group">
              <strong>Category</strong>
			  	  <select name="category[]" class="form-control select2" multiple>
                    <?php category_list(''); ?>
                  </select>
              	
              </div>
			</div>
			
			<div style="clear:both;"></div>
            <div class="col-md-2"></div>
			<div class="col-md-4">
              <div class="form-group">
			  	 <strong>Duration<sup>*</sup></strong>
			  	 <select name="duration" class="form-control" >
                 	<option value="">Select Duration</option>
                 	<?php duration_list(''); ?>
                 </select>
              </div>
			</div>			
			<div class="col-md-4">
              <div class="form-group">
              	<strong>Grade<sup>*</sup></strong>
			  	 <input type="text" name="grade" class="form-control" placeholder="Enter Grade">
              </div>
			</div>
            <div style="clear:both;"></div>
			<div class="col-md-2"></div>
			<div class="col-md-4">
              <div class="form-group">
              	<strong>Best Season <sup>*</sup></strong>
			  	 <input type="text" class="form-control" name="best_season" placeholder="Enter Best Tour Season">
              </div>
			</div>			
			<div class="col-md-4">
              <div class="form-group">
              	<strong>Accomodation<sup>*</sup></strong>
                <input type="text" class="form-control" name="accmodation" placeholder="Enter Accmodation Details">
              </div>
			</div>
			<div style="clear:both;"></div>
			<div class="col-md-2"></div>
			<div class="col-md-4">
              <div class="form-group">
              	<strong>Meal Plans <sup>*</sup></strong>
			  	<input type="text" name="food_on_trek" class="form-control" placeholder="Enter food Name" >
              </div>
			</div>
			<div class="col-md-4">
              <div class="form-group">
			  	<strong>Is Popular Package? <sup>*</sup></strong><br>
                <input type="checkbox" name="popular_pack" value="1" style="height:20px; width:20px;">
                <strong>Is Special Package? <sup>*</sup></strong><br>
                <input type="checkbox" name="special_pack" value="1" style="height:20px; width:20px;">
              </div>
			</div>
            <div style="clear:both;"></div>
            <div class="col-md-2"></div>
            <div class="col-md-4">
              <div class="form-group">
			  	<strong>Rate <sup>*</sup></strong><br>
                <input type="text" name="pack_rate" class="form-control" placeholder="Rate">
              </div>
			</div>
            <div class="col-md-4">
              <div class="form-group">
			  	<strong>Destination Covered <sup>*</sup></strong><br>
                <input type="text" name="distance_covered" class="form-control" placeholder="Distance Covered">
              </div>
			</div>
			<div style="clear:both;"></div>
            <div class="col-md-2"></div>
            <div class="col-md-8">
              <div class="form-group">
			  	<strong>Package Summary <sup>*</sup></strong><br>
                <textarea name="description" class="form-control" rows="10"></textarea>
              </div>
			</div>
            <div style="clear:both;"></div>
            <div class="col-md-2"></div>
            <div class="col-md-8">
            <div class="form-group">
            <!--<table class="table">
            	<tr>
                	<td><strong>Tour Package</strong>
                <input type="checkbox" name="tour_package" style="width:20px; height:20px;"><br></td>
                    <td><strong>Adventure Package</strong>
                <input type="checkbox" name="adventure_package" style="width:20px; height:20px;"><br></td>
                    <td><strong>Fixed Departure</strong>
                <input type="checkbox" id="fd_id" name="fixed_departure" style="width:20px; height:20px;" onChange="new_date_function()"><br>
              <input style="display:none;" data-date-format="dd-mm-yyyy" type="text" name="fd_date" id="fixed_d_date" placeholder="Enter Date " class="datepicker form-control input-sm" >
                    
            	</td>
                </tr>
                <script>
                function new_date_function(){
                	
                	if($("#fd_id").is(':checked')){
                		$("#fixed_d_date").show();
                		$("#fixed_d_date").attr("required","required");
                	}else{
                		$("#fixed_d_date").hide();
                		$("#fixed_d_date").removeAttr("required");
                	}
				}
                </script>
            </table>-->
			  	
                
              </div>
              </div>
            <div style="clear:both;"></div>
            
			<div class="col-md-2"></div>
            
			<div class="col-md-8">
            <h4 style="text-align:center;"><strong>ITINERARY</strong></h4>
           
              <div class="form-group">               
                <table class="table table-bordered" id="itenarty_id_tab">
                <tr>
                <td width='15%'><strong>Day1 : </strong></td>
                <td>Itinerary Title <input type="text" name="itinerary_title1" class="form-control"><br><strong>ITINERARY DETAILS</strong><br><textarea name="item_desc1" class="form-control" ></textarea></td></tr>
                </table>
				

               <script>
                	/*CKEDITOR.replace( 'editor1', {
					uiColor: '#CCEAEE'
				} );*/
				
                </script>
                <button style="margin-left:5px;" type="button" onClick="remove_row()" class="btn btn-danger btn-sm pull-right"><i class="fa fa-remove"></i> Remove Itinerary</button>                
                <button style="margin-left:5px;" type="button" onClick="add_itenary()" class="btn btn-danger btn-sm pull-right"><i class="fa fa-plus"></i> Add Itinerary</button>
                <br><br>
               
                <h4 style="text-align:center;">EXTRA TABS</h4>
                <table class="table table-bordered" id="extra_tabs_id_tabs">
                	
                </table>
               
               <button  onClick="remove_row_tab()" style="margin-left:5px;" type="button" class="btn btn-danger btn-sm pull-right"><i class="fa fa-remove"></i> Remove Tab</button>               
               <button onClick="add_extra_tab()" style="margin-left:5px;" type="button" class="btn btn-danger btn-sm pull-right"><i class="fa fa-plus"></i> Add New Tab</button>
               <br><br>
               <input type="hidden" name="extra_tabs" id="extra_tab_row" value="0">
              </div>
			</div>
            
            <div style="clear:both;"></div>
            <div class="col-md-2"></div>
			<div class="col-md-8">
              <div class="form-group">
                <input type="hidden" name="itenary_row" id="itenary_id" value="1">
                <button type="submit" id="submit_id" class="btn btn-primary btn-sm pull-right" name="add_package"><i class="fa fa-check-circle"></i>  Add Package</button>
              </div>
			</div>
            <div style="clear:both;"></div>
            <br/>
		</form>
		</div>
    </div>
  </div>
 
  <footer class="main-footer">
    <div class="pull-right hidden-xs">
      <b></b> 
    </div>
    <strong>Copyright &copy; 2016-2017. All rights reserved.
  </footer>
</div>

  <!-- Control Sidebar -->

  <div class="control-sidebar-bg"></div>
 <?php include 'include/footer.php'?>
<script type="text/javascript">
function add_extra_tab(){
	
	var extra_tab_row = Number($("#extra_tab_row").val());
	extra_tab_row     = extra_tab_row+1;
	$("#extra_tabs_id_tabs").append("<tr id='extra_tab_row"+extra_tab_row+"'><td width='15%'><strong>Tab "+extra_tab_row+"</strong></td><td><strong>Tab Title</strong><br><input class='form-control' type='text' name='tab_title"+extra_tab_row+"'><br>Tab Details<br><textarea id='editor2"+extra_tab_row+"' name='tab_details"+extra_tab_row+"' class='form-control'></textarea></td></tr>");
	/*CKEDITOR.replace( 'editor2'+extra_tab_row, {
					uiColor: '#CCEAEE'
				} );*/
	area3 = new nicEditor({fullPanel : true}).panelInstance('editor2'+extra_tab_row);		
	
	$("#extra_tab_row").val(extra_tab_row);
	//alert allTextAreas();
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
	$("#itenarty_id_tab").append("<tr id='rowid"+itenary_row+"'><td width='15%'><strong>Day "+itenary_row+" : </strong></td><td>Itinerary Title <input type='text' name='itinerary_title"+itenary_row+"' class='form-control'> <br><strong>Itinerary Details</strong><br><textarea id='editor"+itenary_row+"' name='item_desc"+itenary_row+"' class='form-control'></textarea></td></tr>");
	
	
				area2 = new nicEditor({fullPanel : true}).panelInstance('editor'+itenary_row);
				
	/*CKEDITOR.replace( 'editor'+itenary_row, {
					uiColor: '#CCEAEE'
				} );*/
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
<script type="text/javascript">
 $('.datepicker').datepicker({
      autoclose: true
    }).on('changeDate', function(e) { cal_days(); });
</script>
<script type="text/javascript"> 	
	 $(".select2").select2({
  maximumSelectionLength: 2
});
</script>
<script type="text/javascript" src="nicEdit/nicEdit.js"></script>
    <script type="text/javascript">
				bkLib.onDomLoaded(function() { nicEditors.allTextAreas() });
				</script>
</body>
</html>
