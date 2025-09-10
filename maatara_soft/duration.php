<?php
	session_start();
	include "include/url-checker.php";
	include "include/connection.php";
	if(isset($_POST['add_floor'])){
		$duration_name		=	escape($_POST['duration_name']);
		if(isset($_POST['duration_id'])){
			$duration_id	=	escape($_POST['duration_id']);
		}
		if($duration_id!=''){
			//Updating Floor//
			$insert_floor	=	mysqli_query($conn,"UPDATE `duration` SET `duration_name`='$duration_name' WHERE `duration_id`='$duration_id'");
		}else{
			//Adding Floor//
			$insert_floor	=	mysqli_query($conn,"INSERT INTO `duration` (`duration_name`) VALUES ('$duration_name')");
		}
		if($insert_floor){
			$_SESSION['success'] = 1;
			$_SESSION['message'] = "Duration has been added!";
			header("Location: duration?token=$_SESSION[token]");
			die();
		}
	}
	if(isset($_GET['duration_id'])){
		$duration_id	=	escape($_GET['duration_id']);
	}else{
		$duration_id	=	"";
	}
	if(isset($_GET['deletefloor'])){
		$duration_id	=	escape($_GET['duration_id']);
		//Delete Floor//
		$delete_floor	=	mysqli_query($conn,"DELETE FROM `duration` WHERE `duration_id`='$duration_id'");
		if($delete_floor){
			$_SESSION['success'] = 1;
			$_SESSION['message'] = "Duration has been deleted!";
			header("Location: duration?token=$_SESSION[token]");
			die();
		}
	}
?>
<!DOCTYPE html>
<html>
<head> 
  <title><?php echo $company_name; ?> | Duration Master</title>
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
        <li class="active">Duration</li>
      </ol>
    </section>
	<div style="clear:both;">&nbsp;</div>
	<div style="clear:both;">&nbsp;</div>
	<div class="row">
		<div class="container">
		<div class="col-md-3"></div>
		<div class="col-md-6"><button type="button" onClick="history.back()" class="btn  btn-danger btn-xs"><i class="fa fa-mail-reply"></i> Back</button> <?php if($duration_id!=''){ ?> &nbsp; <a href="duration?token=<?php echo $_SESSION['token']; ?>"><button type="button" class="btn btn-primary btn-xs"><i class="fa fa-plus-circle"></i> Add Duration</button></a> <?php } ?></div>
		<br>
		<h3 style=" clear:both; text-align:center;">Duration Master</h3>
		<form name="duration_add" action="#" method="post">
			<div class="col-md-3"></div>
			<?php 
				if($duration_id!=''){
				$sel_floor	=	mysqli_fetch_assoc(mysqli_query($conn,"SELECT `duration_name` FROM `duration` WHERE `duration_id`='$duration_id'"));
			?>
			<input type="hidden" name="duration_id" value="<?php echo $duration_id; ?>">
			<?php } ?>
			<div class="col-md-4">
              <div class="form-group">
			  <strong><?php if($duration_id!=''){ echo "Edit"; }else{ echo "Add"; } ?> Duration Name <sup>*</sup></strong>
                <input autocomplete="off" required type="text" placeholder="New Duration Name" autofocus name="duration_name" value="<?php if($duration_id!=''){ echo $sel_floor['duration_name']; } ?>" class="form-control">               
              </div>
		</div>
			<div class="col-md-4">
              <div class="form-group">
			  	<br>
			  	<button name="add_floor" class="btn btn-primary btn-xs"><i class="fa fa-plus-circle"></i> <?php if($duration_id!=''){ echo "Edit"; }else{ echo "Add"; } ?> Duration</button>              
              </div>
		</div>
		</form>
		<div style="clear:both;"></div>
		<div class="col-md-3"></div>
		<div class="col-md-6">
		<div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">LIST OF DURATION</h3>
            </div>
		<div class="box-body">
			<table class="table table-responsive table-bordered table-hover report_table" style="background:#fff; text-align:center; margin-bottom:0px;">
			<tr style="text-align:center; background-color:#3C8DBC; color:#fff; height:20px;">
				<td>Sl.No.</td>
				<td>Duration Name</td>
				<td>Options</td>
			</tr>
            </table>
            <div style="height:300px; overflow:scroll; overflow-x:hidden; background-color:#fff;">
            <table class="table table-responsive table-bordered table-hover report_table" style="background:#fff; text-align:center; margin-bottom:0px;">
			<?php 
				$sel_floor = mysqli_query($conn,"SELECT * FROM `duration`");
				$i=0;
				while($fetch_floor	=	mysqli_fetch_assoc($sel_floor)){
				$i++;
				?>
				<tr>
					<td><?php echo $i; ?>)</td>
					<td><?php echo ($fetch_floor['duration_name']); ?></td>
					<td><a href="duration?token=<?php echo $_SESSION['token']; ?>&duration_id=<?php echo $fetch_floor['duration_id']; ?>"><button type="button" class="btn btn-primary btn-xs"><i class="fa fa-edit"></i> Edit </button></a> | <a onClick="delete_floor(<?php echo $fetch_floor['duration_id']; ?>)"><button type="button" class="btn btn-primary btn-xs"><i class="fa fa-trash"></i> Delete</button></a></td>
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
			location.replace("duration?token=<?php echo $_SESSION['token']; ?>&duration_id="+duration_id+"&deletefloor");
		}
	}
 </script>
</body>
</html>
