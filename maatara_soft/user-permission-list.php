<?php
	session_start();
	include "include/url-checker.php";
	include "include/connection.php";
	include "include/login-check.php";
	include "class/token.php";
	$token = new token ();	
	if(isset($_POST['update'])){
		$user		=	escape($conn,$_POST['user']);
		$type		=	escape($conn,$_POST['type']);
		$rows		=	escape($conn,$_POST['rows']);
		//Delete Old Package//
		
		$delete_pack	=	mysqli_query($conn,"DELETE FROM `user_permision` WHERE `user_id`='$user'");
		//Updating User Permission//
		for($i=1; $i<=$rows; $i++){
			$page	=	escape($conn,$_POST['page'.$i]);
			$list 	= 	0;
			$view	=	0;
			$edit	=	0;
			$delete	=	0;
			$add	=	0;
			if(isset($_POST['all'.$i])){
				$list 	= 	1;
				$view	=	1;
				$edit	=	1;
				$delete	=	1;
				$add	=	1;
			}else{
				if(isset($_POST['list'.$i])){
					$list = 1;
				}
				if(isset($_POST['view'.$i])){
					$view = 1;
				}
				if(isset($_POST['edit'.$i])){
					$edit = 1;
				}
				if(isset($_POST['delete'.$i])){
					$delete	= 1;
				}
				if(isset($_POST['add'.$i])){
					$add	= 1;
				}
			}
			$insert_row = mysqli_query($conn,"INSERT INTO `user_permision` (`page_id`,`user_id`,`type`,`list`,`view`,`edit`,`delete_p`,`add_p`) VALUES('$page','$user','$type','$list','$view','$edit','$delete','$add')");
			
		}
		if($insert_row){
				$_SESSION['success'] = 1;
				$_SESSION['message'] = "User Permission Has Been Updated!";
				header("Location: user-permission-list?token=$_SESSION[token]&type=$type&user_type=$user");
				die();
			}
	}
	
?>
<!DOCTYPE html>
<html>
<head>
  <title><?php echo $company_name; ?> | User Permission List</title>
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
        <li class="active">User Permission List</li>
      </ol>
    </section>
	<div style="clear:both;">&nbsp;</div>
	<div style="clear:both;">&nbsp;</div>
     <div class="row" style="margin-left:10px;">
        
        <div class="col-md-3 col-sm-6 col-xs-12">
          
          <!-- /.info-box -->
        </div>
        <div class="col-md-11 col-sm-11 col-xs-11">
          <div class="form-group">
		   <form name="user-permission" method="post" action="user-permission-list?token=<?php echo $_SESSION['token']; ?>">
				<?php echo $token->outputtoken(); ?>
				<h3 style="text-align:center;">USER PAGE ROLE</h3>
				<?php 
						$user_list		=	escape($_GET['user_type']);
						$type			=	0;
						$sel_all_pages = mysqli_query($conn,"SELECT * FROM `pages`");
						$sl=0;
				?>
				<table class="table table-responsive table-bordered">
					<tr>
						<td><strong>Sl. No.</strong></td>
						<td><strong>Page Name</strong></td>
						<td><strong>Options</strong></td>
					</tr>
						<input type="hidden" name="type" value="<?php echo $type; ?>">
						<input type="hidden" name="user" value="<?php echo $user_list; ?>">
						<?php
						$list   = "";
						$view   = "";
						$edit   = "";
						$delete = "";
						$add	= "";
						while($fetch_pages = mysqli_fetch_assoc($sel_all_pages)){
							$sl++;
							$sel_user_permission = (mysqli_query($conn,"SELECT * FROM `user_permision` WHERE `user_id`='$user_list' AND `page_id`='$fetch_pages[page_id]'"));
							if(mysqli_num_rows($sel_user_permission)>0){
							$sel_user_permission = mysqli_fetch_assoc($sel_user_permission);
								$list   = $sel_user_permission['list'];
								$view   = $sel_user_permission['view'];
								$edit   = $sel_user_permission['edit'];
								$delete = $sel_user_permission['delete_p'];
								$add	= $sel_user_permission['add_p'];
							}
						 ?>
						 <input type="hidden" name="page<?php echo $sl; ?>" value="<?php echo $fetch_pages['page_id']; ?>">
						 <tr>
						 	<td><?php echo $sl; ?>)</td>
							<td><?php echo $fetch_pages['page_name']; ?></td>
							<td style="width:40%;"><input style="width:20px; height:20px;" type="checkbox" name="all<?php echo $sl; ?>"> Full 
							<input type="checkbox" <?php if($add==1){ echo "checked";}?> name="add<?php echo $sl; ?>" style="width:20px; height:20px;"> Add
							<input <?php if($list=='1'){ echo "checked"; }?> style="width:20px; height:20px;" type="checkbox" name="list<?php echo $sl; ?>"> List <input <?php if($view=='1'){ echo "checked"; }?> style="width:20px; height:20px;" type="checkbox" name="view<?php echo $sl; ?>"> View <input <?php if($edit=='1'){ echo "checked"; }?> style="width:20px; height:20px;" type="checkbox" name="edit<?php echo $sl; ?>"> Edit <input <?php if($delete=='1'){ echo "checked"; }?> style="width:20px; height:20px;" type="checkbox" name="delete<?php echo $sl; ?>"> Delete</td>
						 </tr>
						 <?php
						}
					?>
					<input type="hidden" name="rows" value="<?php echo $sl; ?>">
					<tr>
						<td></td>
						<td></td>
						<td><button type="submit" name="update" class="btn btn-primary btn-sm">Update User Permission</button></td>
					</tr>
				</table>
			</form>
          </div>
          <!-- /.info-box -->
        </div>
      </div>
   
	
    <!-- Main content -->
    
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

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
 $('.date-picker').datepicker({
      autoclose: true
    });
	
	$(document).ready(function(){
    $('[data-toggle="popover"]').popover(); 
});
</script>
</body>
</html>
