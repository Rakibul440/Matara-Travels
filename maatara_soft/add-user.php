<?php
	session_start();
	include "include/url-checker.php";
	include "include/connection.php";
	include "class/token.php";
	$token = new token ();
	if(isset($_POST['add'])){
		if(1){
			$user_name			=	escape($_POST['user_name']);
			$password			=	escape(md5($_POST['password']));
			$emp_name			=	escape($_POST['emp_name']);
			$sex				=	escape($_POST['sex']);
			$email				=	escape($_POST['email']);
			$mobile_no			=	escape($_POST['mobile_no']);
			$address			=	escape($_POST['address']);
			
			$created_date = date("Y-m-d");
			$created_time = date("h:i:s:a");
			$insert_user_management =  mysqli_query ($conn,"INSERT INTO `user_management`(`emp_name`, `sex`, `mobile_no`, `email`, `address`, `created_date`, `created_time`) VALUES ('$emp_name','$sex','$mobile_no','$email','$address','$created_date','$created_time')");
			$user_id = mysqli_insert_id($conn);
			if($insert_user_management)
			{
				$insert_user = mysqli_query($conn,"INSERT INTO `users`(`uname`, `password`, `type`, `user_id`) VALUES ('$user_name','$password','0','$user_id')");
				
				if($insert_user)
				{
					$_SESSION['success'] = 1;
					$_SESSION['message'] = "User has been Added Successfully!";
					header("Location:add-user?token=$_SESSION[token]");
					die();
				}	
			}	
		}
	}	
?>
<!DOCTYPE html>
<html>
<head> 
  <title><?php echo $company_name; ?> | ADD USER</title>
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
        <li class="active">Add User</li>
      </ol>
    </section>
	<div style="clear:both;">&nbsp;</div>
	<div style="clear:both;">&nbsp;</div>
	<div class="row">
	
		<div class="container">
		
		<h3 style="text-align:center; clear:both;">Add User</h3>
		<form class="form-horizontal" role="form" method="post" action="add-user?token=<?php echo $_SESSION['token'];?>">
		  
			<div class="col-md-2"></div>
			<div class="col-md-4">
              <div class="form-group">
			  <strong> User Name <sup>*</sup></strong>
			  <input type="text" name="user_name" class="form-control input-sm" placeholder="Enter User Name" required />
              </div>
			</div>
			<div class="col-md-4">
              <div class="form-group">
			  	<strong>Password.</strong>
			  	<input type="password" name="password" class="form-control input-sm" Placeholder="Enter Password" required />
              </div>
			</div>
			<div style="clear:both;"></div>
			<div class="col-md-2"></div>
			<div class="col-md-4">
              <div class="form-group">
			  	<strong>Employee Name <sup>*</sup></strong>
			  	 <input type="text" name="emp_name" class="form-control" placeholder="Employee Name">
              </div>
			</div>			
			<div class="col-md-4">
              <div class="form-group">
			  	<strong>Gender<sup>*</sup></strong>
			  	 <select name="sex" class="form-control input-sm TabOnEnter">
						<option value="">Select Gender</option>
                        <?php echo sex_name('');?>
					</select>
              </div>
			</div>
			
			<div style="clear:both;"></div>
			<div class="col-md-2"></div>
			<div class="col-md-4">
              <div class="form-group">
			  	<strong>Email Address <sup>*</sup></strong>
			  	 <input type="email" name="email" class="form-control input-sm" placeholder="Enter Email Address" required>
              </div>
			</div>			
			<div class="col-md-4">
              <div class="form-group">
			  	<strong>Mobile No<sup>*</sup></strong>
			  	 <input type="text" name="mobile_no" class="form-control input-sm" placeholder="Enter Mobile no." required >
				
              </div>
			</div>
			<div style="clear:both;"></div>
			<div class="col-md-2"></div>
			<div class="col-md-4">
              <div class="form-group">
			  	<strong>Full Address <sup>*</sup></strong>
			  	 <textarea class="form-control input-sm " name="address" placeholder="Enter Full Address Details" ></textarea>
              </div>
			</div>
           <div style="clear:both;"></div>
			<div class="col-md-2"></div>
			<div class="col-md-4">
              <div class="form-group">
			  <br>
			  	<button type="submit" name="add" class="btn btn-primary btn-sm"><i class="fa fa-check-circle"></i>  Add User</button>     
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
    <strong>Copyright &copy; 2016-2017. All rights reserved.</strong>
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

</body>
</html>
