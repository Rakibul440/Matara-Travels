<?php
	session_start();
	include "include/url-checker.php";
	include "include/connection.php";
	include "class/token.php";
	$token = new token ();
	if(isset($_POST['update'])){
		if(1){
			$user_name			=	escape($_POST['user_name']);
			$password			=	escape(md5($_POST['password']));
			$emp_name			=	escape($_POST['emp_name']);
			$sex				=	escape($_POST['sex']);
			$email				=	escape($_POST['email']);
			$mobile_no			=	escape($_POST['mobile_no']);
			$address			=	escape($_POST['address']);
			$user_id			=	escape($_POST['user_id']);
			$created_date = date("Y-m-d");
			$created_time = date("h:i:s:a");
			$update = $created_date.$created_time ;
			$update_usermanagement = mysqli_query ($conn,"UPDATE `user_management` SET `emp_name`='$emp_name',`sex`='$sex',`mobile_no`='$mobile_no',`email`='$email',`address`='$address',`updated`='$update' WHERE `user_id`='$user_id'") ;
			 if($update_usermanagement){
				$user_update = mysqli_query($conn,"UPDATE `users` SET `uname`='$user_name',`password`='$password',`type`='0' WHERE `user_id`='$user_id'");
				if($user_update){
					$_SESSION['success'] = 1 ;
					$_SESSION['message'] = "User Details Updated successfully!";
					header("Location: user-list?token=$_SESSION[token]");
					die();
				}
			}
		}
	}
	if(isset($_GET['user_id']))
	{
		$user_id = mysqli_real_escape_string ($conn,$_GET['user_id']);
		$sel_user = mysqli_query ($conn,"SELECT * FROM `user_management` INNER JOIN `users` ON user_management.user_id= users.user_id where user_management.user_id='$user_id'");
		$fetch_user = mysqli_fetch_assoc($sel_user);
	}
?>
<!DOCTYPE html>
<html>
<head> 
  <title><?php echo $company_name; ?> | Edit User</title>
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
        <li class="active">Edit User List</li>
      </ol>
    </section>
	<div style="clear:both;">&nbsp;</div>
	<div style="clear:both;">&nbsp;</div>
	<div class="row">
	
		<div class="container">
		
		<h3 style="text-align:center; clear:both;">Edit Advance Booking</h3>
		<form class="form-horizontal" role="form" method="post" action="edit-user-list?token=<?php echo $_SESSION['token'];?>">
        <input type="hidden" name="user_id" value="<?php echo $user_id ;?>">
		      <?php echo $token->outputtoken(); ?>
			<div class="col-md-2"></div>
			<div class="col-md-4">
              <div class="form-group">
			  <strong> User Name <sup>*</sup></strong>
			  <input type="text" name="user_name" class="form-control" value="<?php echo $fetch_user['uname'];?>" required />
              </div>
			</div>
			<div class="col-md-4">
              <div class="form-group">
			  	<strong>Password.</strong>
			  	<input type="password" name="password" class="form-control" Placeholder="Enter Password" required />
                <font style="color:#FF0000; text-align:center; text-transform:uppercase; ">Enter New Password</font>
              </div>
			</div>
			<div style="clear:both;"></div>
			<div class="col-md-2"></div>
			<div class="col-md-4">
              <div class="form-group">
			  	<strong>Employee Name <sup>*</sup></strong>
			  	 <input type="text" name="emp_name" class="form-control" value="<?php echo $fetch_user['emp_name'];?>">
              </div>
			</div>			
			<div class="col-md-4">
              <div class="form-group">
			  	<strong>Gender<sup>*</sup></strong>
			  	 <select name="sex" class="form-control">
						<option value="">Select Gender</option>
                        <?php echo sex_name($fetch_user['sex']);?>
					</select>
              </div>
			</div>
			
			<div style="clear:both;"></div>
			<div class="col-md-2"></div>
			<div class="col-md-4">
              <div class="form-group">
			  	<strong>Email Address <sup>*</sup></strong>
			  	 <input type="email" name="email" class="form-control" value="<?php echo $fetch_user['email'];?>" required>
              </div>
			</div>			
			<div class="col-md-4">
              <div class="form-group">
			  	<strong>Mobile No<sup>*</sup></strong>
			  	 <input type="text" name="mobile_no" class="form-control input-sm" value="<?php echo $fetch_user['mobile_no'];?>" required >
              </div>
			</div>
			<div style="clear:both;"></div>
			<div class="col-md-2"></div>
			<div class="col-md-4">
              <div class="form-group">
			  	<strong>Full Address <sup>*</sup></strong>
			  	 <textarea class="form-control input-sm " name="address" placeholder="Enter Full Address Details"> <?php echo $fetch_user['address'];?></textarea>
              </div>
			</div>
           <div style="clear:both;"></div>
			<div class="col-md-2"></div>
			<div class="col-md-4">
              <div class="form-group">
			  <br>
			  	<button type="submit" name="update" class="btn btn-primary btn-sm"><i class="fa fa-check-circle"></i>  Update Details</button>     
              </div>
			</div>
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
function delete_room (room_id){
		if(confirm("Are you sure to delete?"))
		{
			location.replace("room-master?token=<?php $_SESSION['token']?>&room_id="+room_id+"&delete_room");
		}
}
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
 $(".select2").select2();
</script>
<script type="text/javascript">
 $('.datepicker').datepicker({
      autoclose: true
    }).on('changeDate', function(e) { cal_days(); });
</script>

</body>
</html>
