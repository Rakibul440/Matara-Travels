<?php
	session_start();
	include "include/url-checker.php";
	include "include/connection.php";
	if(isset($_POST['add_floor'])){
		$service_category_name		=	escape($_POST['service_category_name']);
		if(isset($_POST['service_category_id'])){
			$service_category_id	=	escape($_POST['service_category_id']);
		}
		if($service_category_id!=''){
			//Updating Floor//
			$update_service_category	=	mysqli_query($conn,"UPDATE `service_category` SET `service_category_name`='$service_category_name' WHERE `service_category_id`='$service_category_id'");
		}else{
			//Adding Floor//
			$insert_service_category	=	mysqli_query($conn,"INSERT INTO `service_category` (`service_category_name`) VALUES ('$service_category_name')");
		}
		if($insert_service_category){
			$_SESSION['success'] = 1;
			$_SESSION['message'] = "Service Category has been added!";
			header("Location: add-service-category?token=$_SESSION[token]");
			die();
		}
		if($update_service_category){
			$_SESSION['success']= 1;
			$_SESSION['message']="Service Category has been Updated!";
			header("Location: add-service-category?token=$_SESSION[token]");
			die();	
			
		}
	}
	if(isset($_GET['service_category_id'])){
		$service_category_id	=	escape($_GET['service_category_id']);
	}else{
		$service_category_id	=	"";
	}
	if(isset($_GET['deletefloor'])){
		$service_category_id	=	escape($_GET['service_category_id']);
		//Delete Floor//
		$delete_floor	=	mysqli_query($conn,"DELETE FROM `service_category` WHERE `service_category_id`='$service_category_id'");
		if($delete_floor){
			$_SESSION['success'] = 1;
			$_SESSION['message'] = "Category has been deleted!";
			header("Location: add-service-category?token=$_SESSION[token]");
			die();
		}
	}
?>
<!DOCTYPE html>
<html>
<head> 
  <title><?php echo $company_name; ?> | Service Category Master</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
 <?php include 'include/link.php'?>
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
        <li class="active">Service Category</li>
      </ol>
    </section>
	<div style="clear:both;">&nbsp;</div>
	<div style="clear:both;">&nbsp;</div>
	<div class="row">
		<div class="container">
		<div class="col-md-3"></div>
		<div class="col-md-6"><button type="button" onClick="history.back()" class="btn  btn-danger btn-xs"><i class="fa fa-mail-reply"></i> Back</button> <?php if($service_category_id!=''){ ?> &nbsp; <a href="add-service-category?token=<?php echo $_SESSION['token']; ?>"><button type="button" class="btn btn-primary btn-xs"><i class="fa fa-plus-circle"></i> Add Duration</button></a> <?php } ?></div>
		<br>
		<h3 style=" clear:both; text-align:center;">Service Category Master</h3>
		<form name="duration_add" action="#" method="post">
			<div class="col-md-3"></div>
			<?php 
				if($service_category_id!=''){
				$sel_service_category	=	mysqli_fetch_assoc(mysqli_query($conn,"SELECT `service_category_name` FROM `service_category` WHERE `service_category_id`='$service_category_id'"));
			?>
			<input type="hidden" name="service_category_id" value="<?php echo $service_category_id; ?>">
			<?php } ?>
			<div class="col-md-4">
              <div class="form-group">
			  <strong><?php if($service_category_id!=''){ echo "Edit"; }else{ echo "Add"; } ?> Service Category Name <sup>*</sup></strong>
                <input required type="text" placeholder="New Service Category Name" autofocus name="service_category_name" value="<?php if($service_category_id!=''){ echo $sel_service_category['service_category_name']; } ?>" class="form-control">               
              </div>
		</div>
			<div class="col-md-4">
              <div class="form-group">
			  	<br>
			  	<button name="add_floor" class="btn btn-primary btn-xs"><i class="fa fa-plus-circle"></i> <?php if($service_category_id!=''){ echo "Edit"; }else{ echo "Add"; } ?> Service Category</button>              
              </div>
		</div>
		</form>
		<div style="clear:both;"></div>
		<div class="col-md-3"></div>
		<div class="col-md-6">
		<div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">LIST OF	SERVICE CATEGORY</h3>
            </div>
		<div class="box-body">
			<table class="table table-responsive table-bordered table-hover report_table" style="background:#fff; text-align:center; margin-bottom:0px;">
			<tr style="text-align:center; background-color:#3C8DBC; color:#fff; height:20px;">
				<td>Sl.No.</td>
				<td>Category Name</td>
				<td>Options</td>
			</tr>
            </table>
            <div style="height:300px; overflow:scroll; overflow-x:hidden; background-color:#fff;">
            <table class="table table-responsive table-bordered table-hover report_table" style="background:#fff; text-align:center; margin-bottom:0px;">
			<?php 
				$sel_service_cat = mysqli_query($conn,"SELECT * FROM `service_category`");
				$i=0;
				while($fetch_service	=	mysqli_fetch_assoc($sel_service_cat)){
				$i++;
				?>
				<tr>
					<td><?php echo $i; ?>)</td>
					<td><?php echo ($fetch_service['service_category_name']); ?></td>
					<td><a href="add-service-category?token=<?php echo $_SESSION['token']; ?>&service_category_id=<?php echo $fetch_service['service_category_id']; ?>"><button type="button" class="btn btn-primary btn-xs"><i class="fa fa-edit"></i> Edit </button></a> | <a onClick="delete_floor(<?php echo $fetch_service['service_category_id']; ?>)"><button type="button" class="btn btn-primary btn-xs"><i class="fa fa-trash"></i> Delete</button></a></td>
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
 	function delete_floor(service_category_id){
		if(confirm("Are you sure?")){
			location.replace("add-service-category?token=<?php echo $_SESSION['token']; ?>&service_category_id="+service_category_id+"&deletefloor");
		}
	}
 </script>
</body>
</html>