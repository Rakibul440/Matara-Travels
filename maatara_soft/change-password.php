<?php
	session_start();
	include "include/url-checker.php";
	include "include/connection.php";
	include "include/login-check.php";
	include "class/token.php";
	$token = new token ();
	if(isset($_POST['update_password'])){
		if($token->validate2()){
			$user_id		=	escape($_SESSION['uname']);
			$old_password	=	md5($_POST['old_password']);
			$sel_mem 		=	mysqli_query($conn,"SELECT `password` FROM `users` WHERE `uname`='$user_id' AND `password`='$old_password'");
			if(mysqli_num_rows($sel_mem)>0){
				if($_POST['new_password']==$_POST['new_password_2']){
					$new_pass	=	md5($_POST['new_password']);
					$tmp_pass	=	escape($_POST['new_password']);
					$update_pass = 	mysqli_query($conn,"UPDATE `users` SET `password`='$new_pass' WHERE `uname`='$user_id'");
					if($update_pass){
						$_SESSION['success'] = 1;
						$_SESSION['message'] = "Password has been updated!";
						header("Location: dashboard?token=$_SESSION[token]");
						die();
					}
				}else{
						$_SESSION['warning'] = 1;
						$_SESSION['message'] = "Password not matched";
						header("Location: change-password?token=$_SESSION[token]");
						die();
				}
			}else{
					$_SESSION['warning'] = 1;
					$_SESSION['message'] = "Old Password not matched";
					header("Location: change-password?token=$_SESSION[token]");
					die();
				}
		}
	}
?>

<!DOCTYPE html>
<html>
<head>
  <title><?php echo $company_name;?> | Change-Password</title>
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
    <section class="content-header">
      
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Change Password</li>
      </ol>
    </section>
<?php include "alerts.php"; ?>
    <!-- Main content -->
    <section class="content">
      <!-- Info boxes -->
      <div class="row">
			<div class="col-md-3 col-sm-3"></div>
			<div class="col-md-5 col-sm-5">
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            Change Password
                        </div>
                        <div class="panel-body">
						<form name="change_password" method="post" action="#">
<?php $token->outputtoken(); ?>
                           <table class="table table-striped">
			  		<tr>
						<td><strong>Old Password : </strong></td>
						<td><input type="password" name="old_password" class="form-control"></td>
					</tr>
					
					<tr>
						<td><strong>New Password</strong></td>
						<td><input type="password" name="new_password" class="form-control"></td>
					</tr>
					
					<tr>
						<td><strong>Confirm Password</strong></td>
						<td><input type="password" name="new_password_2" class="form-control"></td>
					</tr>
					<tr>
						<td></td>
						<td><button class="btn btn-primary" type="submit" name="update_password">Update Password</button></td>
					</tr>
			  </table>
			  			</form>
                        </div>
                      
                    </div>
                </div>
              
            </div>
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <footer class="main-footer">
    <div class="pull-right hidden-xs">
      <b></b> 
    </div>
    <strong>Copyright &copy; 2016-2017.</strong>All rights reserved.
  </footer>
</div>
  <!-- Control Sidebar -->

  <div class="control-sidebar-bg"></div>
 <?php include 'include/footer.php'?>
 <script>
 //Date picker
    $('#datepicker').datepicker({
      autoclose: true
    });
	 $('#datepicker2').datepicker({
      autoclose: true
    });
 </script>
 
 
 <script>
	 	function get_mem_name(mem_id){
			var data = "get_mem_name&mem_id="+mem_id+"&token=<?php echo $_SESSION['token']; ?>";
			$.ajax({
				type:"GET",
				data:data,
				url:"get_mem_name",
				success: function(result){
					$("#mem_name_id").html(result);
				}
			})
		}
	 </script>
</body>
</html>
