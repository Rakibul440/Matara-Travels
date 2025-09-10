<?php
	session_start();
	include "include/url-checker.php";
	include "include/connection.php";
	if(isset($_POST['add_floor'])){
		if(isset($_POST['area_id'])){
			$area_id	=	escape($_POST['area_id']);
		}
		$area_name	 = escape($_POST['area_name']);
		$loc_id 		 = escape($_POST['loc_id']);
		$area_order  = escape($_POST['area_order']);
		if($area_id!=''){
			$insert_floor	=	mysqli_query($conn,"UPDATE `hotel_area` SET `area_name`='$area_name',`loc_id`='".$loc_id."',`area_order`='".$area_order."' WHERE `area_id`='$area_id'");
		}else{
			$check_area = qc("SELECT * FROM `hotel_area` WHERE `area_name` = '".$area_name."'");
			if($check_area == '0'){
			$insert_floor	=	mysqli_query($conn,"INSERT INTO `hotel_area` (`area_name`,`loc_id`,`area_order`) VALUES ('$area_name','$loc_id','$area_order')");
		}elseif($check_area > '0'){
			$_SESSION['warning'] = 1;
			$_SESSION['message'] = "Locality Name already added!";
			header("Location: hotel-area-master?token=$_SESSION[token]");
			die();
		}
		}
		if($insert_floor){
			$_SESSION['success'] = 1;
			$_SESSION['message'] = "Locality has been added!";
			header("Location: hotel-area-master?token=$_SESSION[token]");
			die();
		}
	}
	if(isset($_GET['area_id'])){
		$area_id	=	escape($_GET['area_id']);
	}else{
		$area_id	=	"";
	}
	if(isset($_GET['deletefloor'])){
		$duration_id	=	escape($_GET['duration_id']);
		//Delete Floor//
		$delete_floor	=	mysqli_query($conn,"DELETE FROM `hotel_area` WHERE `area_id`='$duration_id'");
		if($delete_floor){
			$_SESSION['success'] = 1;
			$_SESSION['message'] = "Locality has been deleted!";
			header("Location: hotel-area-master?token=$_SESSION[token]");
			die();
		}
	}
?>
<!DOCTYPE html>
<html>
<head> 
  <title><?php echo $company_name; ?> | Locality Master</title>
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
        <li class="active">Locality</li>
      </ol>
    </section>
	<div style="clear:both;">&nbsp;</div>
	<div style="clear:both;">&nbsp;</div>
	<div class="row">
		<div class="container">
		<div class="col-md-3"></div>
		<div class="col-md-6"><button type="button" onClick="history.back()" class="btn  btn-danger btn-xs"><i class="fa fa-mail-reply"></i> Back</button> <?php if($area_id!=''){ ?> &nbsp; <a href="hotel-area-master?token=<?php echo $_SESSION['token']; ?>"><button type="button" class="btn btn-primary btn-xs"><i class="fa fa-plus-circle"></i> Add Locality</button></a> <?php } ?></div>
		<br>
		<h3 style=" clear:both; text-align:center;">Locality Master</h3>
		<form name="duration_add" action="#" method="post" enctype="multipart/form-data">
			
			<?php 
				if($area_id!=''){
				$sel_floor	=	mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `hotel_area` WHERE `area_id`='$area_id'"));
			?>
			<input type="hidden" name="area_id" value="<?php echo $area_id; ?>">
			<?php } ?>
			<div class="col-md-2">&nbsp;</div>
			<div class="col-md-3">
              <div class="form-group">
			  <strong><?php if($area_id!=''){ echo "Edit"; }else{ echo "Add"; } ?> Locality Name <sup>*</sup></strong>
                <input required autocomplete="off" type="text" placeholder="New Locality Name" autofocus name="area_name" value="<?php if($area_id!=''){ echo $sel_floor['area_name']; } ?>" class="form-control">               
              </div>
			</div>

			<div class="col-md-2">
              <div class="form-group">
			  			<strong> Select District <sup>*</sup></strong>
               <select name="loc_id" class="form-control">
               		<option value="">Select District</option>
               		<?php if($area_id!=''){?>
               		<?php hotel_location_list($sel_floor['loc_id'],'Tour'); ?>
               	<?php }else{?>
               		<?php hotel_location_list('','Tour'); ?>
               	<?php }?>
               </select>
              </div>
			</div>

			<div class="col-md-2">
              <div class="form-group">
			  <strong> Order <sup>*</sup></strong>
              <input type="text" autocomplete="off" name="area_order" class="form-control" value="<?php if($area_id!=''){ echo $sel_floor['area_order']; } ?>">       
              </div>
			</div>

		
			<div class="col-md-3">
              <div class="form-group">
			  	<br>
			  	<button name="add_floor" class="btn btn-primary btn-xs"><i class="fa fa-plus-circle"></i> <?php if($area_id!=''){ echo "Edit"; }else{ echo "Add"; } ?> Locality</button>              
              </div>
			</div>
		</form>
		<div style="clear:both;"></div>
		<div class="col-md-1"></div>
		<div class="col-md-10">
		<div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">LIST OF LOCALITY</h3>
            </div>
		<div class="box-body">
			<table class="table table-responsive table-bordered table-hover report_table" style="background:#fff; text-align:center; margin-bottom:0px;">
			<tr style="text-align:center; background-color:#3C8DBC; color:#fff; height:20px;">
				<td>Sl.No.</td>
				<td>Locality Name</td>
				<td>District Name</td>
				<td>Order</td>
				<td>Options</td>
			</tr>
            </table>
            <div style="height:300px; overflow:scroll; overflow-x:hidden; background-color:#fff;">
            <table class="table table-responsive table-bordered table-hover report_table" style="background:#fff; text-align:center; margin-bottom:0px;">
			<?php 
				$sel_floor = mysqli_query($conn,"SELECT * FROM `hotel_area`");
				$i=0;
				while($fetch_floor	=	mysqli_fetch_assoc($sel_floor)){
				$i++;
				?>
				<tr>
					<td><?php echo $i; ?>)</td>
					<td><?php echo ($fetch_floor['area_name']); ?></td>
					<td><?php echo hotek_location_name($fetch_floor['loc_id']); ?></td>
					<td><?php echo $fetch_floor['area_order']; ?></td>
					<td><a href="hotel-area-master?token=<?php echo $_SESSION['token']; ?>&area_id=<?php echo $fetch_floor['area_id']; ?>"><button type="button" class="btn btn-primary btn-xs"><i class="fa fa-edit"></i> Edit </button></a> | <a onClick="delete_floor(<?php echo $fetch_floor['area_id']; ?>)"><button type="button" class="btn btn-primary btn-xs"><i class="fa fa-trash"></i> Delete</button></a></td>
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
			location.replace("hotel-area-master?token=<?php echo $_SESSION['token']; ?>&duration_id="+duration_id+"&deletefloor");
		}
	}
 </script>
</body>
</html>
