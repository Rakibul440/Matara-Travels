<?php
	session_start();
	include "include/url-checker.php";
	include "include/connection.php";
	if(isset($_POST['add'])){
		$type_name		=	escape($_POST['type_name']);
		if(isset($_POST['type_id'])){
			$type_id	=	escape($_POST['type_id']);
		}
		if($type_id!=''){
			//Updating Floor//
			$update_type	=	mysqli_query($conn,"UPDATE `type` SET `type_name`='$type_name' WHERE `type_id`='$type_id'");
		}else{
			//Adding Floor//
			$insert_type	=	mysqli_query($conn,"INSERT INTO `type` (`type_name`) VALUES ('$type_name')");
		}
		if($insert_type){
			$_SESSION['success'] = 1;
			$_SESSION['message'] = "Type has been added!";
			header("Location: type?token=$_SESSION[token]");
			die();
		}
		if($update_type){
			$_SESSION['success'] = 1;
			$_SESSION['message'] = "Type has been Updated!";
			header("Location: type?token=$_SESSION[token]");
			die();
		}
	}
	if(isset($_GET['type_id'])){
		$type_id	=	escape($_GET['type_id']);
	}else{
		$type_id	=	"";
	}
	if(isset($_GET['deletefloor'])){
		$type_id	=	escape($_GET['type_id']);
		//Delete Floor//
		$delete_floor	=	mysqli_query($conn,"DELETE FROM `type` WHERE `type_id`='$type_id'");
		if($delete_floor){
			$_SESSION['success'] = 1;
			$_SESSION['message'] = "Type has been deleted!";
			header("Location: type?token=$_SESSION[token]");
			die();
		}
	}
?>
<!DOCTYPE html>
<html>
<head> 
  <title><?php echo $company_name; ?> | Type Master</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
 <?php include 'include/link.php'?>
 <style type="text/css">
				.report_table td{
					text-align:center;	
					padding:2px !important;
				}
				.report_table td:nth-child(1){
					width:10%;
				}
				.report_table td:nth-child(2){
					width:8%;
				}
				.report_table td:nth-child(3){
					width:20%;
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
	<div class="row">
		<div class="container">
        <br/>
		<div class="col-md-3"></div>
		<div class="col-md-6"><button type="button" onClick="history.back()" class="btn  btn-danger btn-xs"><i class="fa fa-mail-reply"></i> Back</button> <?php if($type_id!=''){ ?> &nbsp; <a href="type?token=<?php echo $_SESSION['token']; ?>"><button type="button" class="btn btn-primary btn-xs"><i class="fa fa-plus-circle"></i> Add Type</button></a> <?php } ?></div>
		<h3 style=" clear:both; text-align:center;">Type Master</h3>
		<form name="type_add" action="#" method="post">
			<div class="col-md-3"></div>
			<?php 
				if($type_id!=''){
				$sel_type	=	mysqli_fetch_assoc(mysqli_query($conn,"SELECT `type_name` FROM `type` WHERE `type_id`='$type_id'"));
			?>
			<input type="hidden" name="type_id" value="<?php echo $type_id; ?>">
			<?php } ?>
			<div class="col-md-4">
              <div class="form-group">
			  <strong><?php if($type_id!=''){ echo "Edit"; }else{ echo "Add"; } ?> Type Name <sup>*</sup></strong>
                <input required type="text" placeholder="Enter Type Name" autofocus name="type_name" value="<?php if($type_id!=''){ echo $sel_type['type_name']; } ?>" class="form-control">               
              </div>
		</div>
			<div class="col-md-4">
              <div class="form-group">
			  	<br>
			  	<button name="add" class="btn btn-primary btn-xs"><i class="fa fa-plus-circle"></i> <?php if($type_id!=''){ echo "Edit"; }else{ echo "Add"; } ?> Type</button>              
              </div>
		</div>
		</form>
		<div style="clear:both;"></div>
		<div class="col-md-2"></div>
		<div class="col-md-8">
		<div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">LIST OF TYPE</h3>
            </div>
		<div class="box-body">
			<table class="table table-responsive table-bordered table-hover report_table" style="background:#fff; text-align:center; margin-bottom:0px;">
			<tr style="text-align:center; background-color:#3C8DBC; color:#fff; height:20px;">
				<td style="padding:2px;">Sl.No.</td>
				<td style="padding:2px;">Type Name</td>
				<td style="padding:2px;">Options</td>
			</tr>
            </table>
             <div style="height:300px; overflow:scroll; overflow-x:hidden; background-color:#fff;">
            <table class="table table-responsive table-bordered table-hover report_table" style="background:#fff; text-align:center; margin-bottom:0px;">
			<?php 
				$sel_type_1 = mysqli_query($conn,"SELECT * FROM `type`");
				$i=0;
				while($fetch_type_1	=	mysqli_fetch_assoc($sel_type_1)){
				$i++;
				?>
				<tr>
					<td><?php echo $i; ?>)</td>
					<td><?php echo ($fetch_type_1['type_name']); ?></td>
					<td><a href="type?token=<?php echo $_SESSION['token']; ?>&type_id=<?php echo $fetch_type_1['type_id']; ?>"><button type="button" class="btn btn-primary btn-xs"><i class="fa fa-edit"></i> Edit </button></a> | <a onClick="delete_floor(<?php echo $fetch_type_1['type_id']; ?>)"><button type="button" class="btn btn-primary btn-xs"><i class="fa fa-trash"></i> Delete</button></a></td>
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
 	function delete_floor(type_id){
		if(confirm("Are you sure?")){
			location.replace("type?token=<?php echo $_SESSION['token']; ?>&type_id="+type_id+"&deletefloor");
		}
	}
 </script>
</body>
</html>