<?php
	session_start();
	include "include/url-checker.php";
	include "include/connection.php";
	if(isset($_POST['add_floor'])){
		$duration_name		=	escape($_POST['duration_name']);
		if(isset($_POST['location_id'])){
			$location_id	=	escape($_POST['location_id']);
		}
		$type 	=	escape($_POST['type']);
		$order  = escape($_POST['order']);
			$font_image_name = $_FILES['image']['name'];
			//echo $font_image_name; die();
			$allow = 1;
			if($font_image_name!="")
			{
				$ext = pathinfo($font_image_name, PATHINFO_EXTENSION);
				if(check_if_img($ext)){
					$allow = 0;
					$img_tmp = $_FILES['image']['tmp_name'];
					$photo = time().rand().".".$ext;
					$path = "../bannerimg/".$photo;
					if(move_uploaded_file($img_tmp, $path)){
						$allow=1;
					}
					image_resize($path,$img_tmp,750,500);
					$tlocation = "../bannerimg/thumbs/".$photo;
					image_resize($path,$tlocation,331,220);
				}
			}else{
				$allow =0;
			}
			if($allow==0){
				$photo = "";
				if(isset($_POST['old_img'])){
					$photo = $_POST['old_img'];
				}
			}
		if($location_id!=''){
			//Updating Floor//
			$insert_floor	=	mysqli_query($conn,"UPDATE `hotel_locations` SET `loc_name`='$duration_name',`image`='".$photo."',`type`='$type',`loc_order`='".$order."' WHERE `loc_id`='$location_id'");
		}else{
			$check_area = qc("SELECT * FROM `hotel_locations` WHERE `loc_name` = '".$duration_name."'");
			if($check_area == '0'){
			$insert_floor	=	mysqli_query($conn,"INSERT INTO `hotel_locations` (`loc_name`,`image`,`type`,`loc_order`) VALUES ('$duration_name','$photo','$type','$order')");
			}elseif($check_area > '0'){
			$_SESSION['warning'] = 1;
			$_SESSION['message'] = "District Name already added!";
			header("Location: hotel-location-master?token=$_SESSION[token]");
			die();
		}
		}
		if($insert_floor){
			$_SESSION['success'] = 1;
			$_SESSION['message'] = "District has been added!";
			header("Location: hotel-location-master?token=$_SESSION[token]");
			die();
		}
	}
	if(isset($_GET['location_id'])){
		$location_id	=	escape($_GET['location_id']);
	}else{
		$location_id	=	"";
	}
	if(isset($_GET['deletefloor'])){
		$duration_id	=	escape($_GET['duration_id']);
		//Delete Floor//
		$delete_floor	=	mysqli_query($conn,"DELETE FROM `hotel_locations` WHERE `loc_id`='$duration_id'");
		if($delete_floor){
			$_SESSION['success'] = 1;
			$_SESSION['message'] = "District has been deleted!";
			header("Location: hotel-location-master?token=$_SESSION[token]");
			die();
		}
	}
?>
<!DOCTYPE html>
<html>
<head> 
  <title><?php echo $company_name; ?> | District Master</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
 <?php include 'include/link.php'; ?>
 <style type="text/css">
				.report_table td{
					text-align:center;	
					padding:2px !important;
				}
				.report_table td:nth-child(1){
					width:8%;
				}
				.report_table td:nth-child(2){
					width:15%;
				}
				.report_table td:nth-child(3){
					width:5%;
				}
				.report_table td:nth-child(4){
					width:8%;
				}
				.report_table td:nth-child(5){
					width:8%;
				}
				.report_table td:nth-child(6){
					width:5%;
				}
				
				.report_table td:nth-child(7){
					width:8%;
				}
				.report_table td:nth-child(8){
					width:8%;
				}
				.report_table td:nth-child(9){
					width:8%;
				}
				.report_table td:nth-child(10){
					width:8%;
				}
			</style>
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">
  <?php include 'include/header.php'; ?>
  <!-- Left side column. contains the logo and sidebar -->
 <?php include 'include/menu.php'; ?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
	<?php include "alerts.php"; ?>
    <section class="content-header">     
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">District</li>
      </ol>
    </section>
	<div style="clear:both;">&nbsp;</div>
	<div style="clear:both;">&nbsp;</div>
	<div class="row">
		<div class="container">
		<div class="col-md-3"></div>
		<div class="col-md-6"><button type="button" onClick="history.back()" class="btn  btn-danger btn-xs"><i class="fa fa-mail-reply"></i> Back</button> <?php if($location_id!=''){ ?> &nbsp; <a href="hotel-location-master?token=<?php echo $_SESSION['token']; ?>"><button type="button" class="btn btn-primary btn-xs"><i class="fa fa-plus-circle"></i> Add District</button></a> <?php } ?></div>
		<br>
		<h3 style=" clear:both; text-align:center;">District Master</h3>
		<form name="duration_add" action="#" method="post" enctype="multipart/form-data">
			
			<?php 
				if($location_id!=''){
				$sel_floor	=	mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `hotel_locations` WHERE `loc_id`='$location_id'"));
			?>
			<input type="hidden" name="location_id" value="<?php echo $location_id; ?>">
			<input type="hidden" name="old_img" value="<?php echo $sel_floor['image'];  ?>">
			<?php } ?>
			<div class="col-md-2">&nbsp;</div>
			<div class="col-md-3">
              <div class="form-group">
			  <strong><?php if($location_id!=''){ echo "Edit"; }else{ echo "Add"; } ?> District Name <sup>*</sup></strong>
                <input required autocomplete="off" type="text" placeholder="New District Name" autofocus name="duration_name" value="<?php if($location_id!=''){ echo $sel_floor['loc_name']; } ?>" class="form-control">               
              </div>
			</div>

			<div class="col-md-3" style="display: none;">
              <div class="form-group">
			  <strong> Type <sup>*</sup></strong>
               <select name="type" id="" class="form-control">
               	<option  value="">Select</option>
               	<option <?php if($location_id!=''){ if($sel_floor['type']=='Tour'){ echo "selected"; }} ?> value="Tour">Tour Package</option>               	
               	<option <?php if($location_id!=''){ if($sel_floor['type']=='Hotel'){ echo "selected"; }} ?> value="Hotel">Hotel</option>
               	
               </select>          
              </div>
			</div>

			<div class="col-md-3">
              <div class="form-group">
			  <strong> Order <sup>*</sup></strong>
              <input type="text" autocomplete="off" name="order" class="form-control" value="<?php if($location_id!=''){ echo $sel_floor['loc_order']; } ?>">       
              </div>
			</div>

			<div class="col-md-3" style="display: none;">
              <div class="form-group">
			  <strong> Image</strong>
                 <input type="file" name="image" class="form-control">
              </div>
			</div>
			<div class="col-md-3">
              <div class="form-group">
			  	<br>
			  	<button name="add_floor" class="btn btn-primary btn-xs"><i class="fa fa-plus-circle"></i> <?php if($location_id!=''){ echo "Edit"; }else{ echo "Add"; } ?> District</button>              
              </div>
			</div>
		</form>
		<div style="clear:both;"></div>
		<div class="col-md-1"></div>
		<div class="col-md-10">
		<div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">LIST OF District</h3>
            </div>
		<div class="box-body">
			<table class="table table-responsive table-bordered table-hover report_table" style="background:#fff; text-align:center; margin-bottom:0px;">
			<tr style="text-align:center; background-color:#3C8DBC; color:#fff; height:20px;">
				<td>Sl.No.</td>
				<td>District Name</td>
				<td>Order</td>
				<td>Options</td>
			</tr>
            </table>
            <div style="height:300px; overflow:scroll; overflow-x:hidden; background-color:#fff;">
            <table class="table table-responsive table-bordered table-hover report_table" style="background:#fff; text-align:center; margin-bottom:0px;">
			<?php 
				$sel_floor = mysqli_query($conn,"SELECT * FROM `hotel_locations`");
				$i=0;
				while($fetch_floor	=	mysqli_fetch_assoc($sel_floor)){
				$i++;
				?>
				<tr>
					<td><?php echo $i; ?>)</td>
					<td><?php echo ($fetch_floor['loc_name']); ?></td>
					<td><?php echo $fetch_floor['loc_order']; ?></td>
					<td><a href="hotel-location-master?token=<?php echo $_SESSION['token']; ?>&location_id=<?php echo $fetch_floor['loc_id']; ?>"><button type="button" class="btn btn-primary btn-xs"><i class="fa fa-edit"></i> Edit </button></a> | <a onClick="delete_floor(<?php echo $fetch_floor['loc_id']; ?>)"><button type="button" class="btn btn-primary btn-xs"><i class="fa fa-trash"></i> Delete</button></a></td>
				</tr>
				<?php
				}
			?>
		</table>
        </div>
		</div>
		</div>
		</div>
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
  <div class="control-sidebar-bg"></div>
 <?php include 'include/footer.php'?>
 <script type="text/javascript">
 	function delete_floor(duration_id){
		if(confirm("Are you sure?")){
			location.replace("hotel-location-master?token=<?php echo $_SESSION['token']; ?>&duration_id="+duration_id+"&deletefloor");
		}
	}
 </script>
</body>
</html>
