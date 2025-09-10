<?php
	session_start();
	include "include/url-checker.php";
	include "include/connection.php";
	if(isset($_GET['filter']))
	{
		$emp_name	=	escape($_GET['emp_name']);
	}else{
		$emp_name 		= '';
	}
	if(isset($_GET['cancel_booking'])){
		$user_id = escape($_GET['user_id']);
		$sel_usermanagement = mysqli_query ($conn,"UPDATE `user_management` SET `is_deleted`='1' WHERE `user_id`='$user_id'");
		if($sel_usermanagement){
			$user_id = escape($_GET['user_id']);		
			$sel_user = mysqli_query ($conn,"UPDATE `users` SET `is_deleted`='1' WHERE `user_id` = '$user_id'");		
				if($sel_user){
				$_SESSION['success']=1 ;
				$_SESSION['message']="User has been Deleted successfully!";
				header("Location:user-list?token=$_SESSION[token]");
				die();
				}
		}
	}
?>
<!DOCTYPE html>
<html>
<head> 
  <title><?php echo $company_name; ?> | User List</title>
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
        <li class="active">User List</li>
      </ol>
    </section>
	<div style="clear:both;">&nbsp;</div>
	<div style="clear:both;">&nbsp;</div>
	<div class="row">
	
		<div class="container">
		<div class="col-md-6"><button type="button" onClick="history.back()" class="btn  btn-danger btn-sm"><i class="fa fa-mail-reply"></i> Back</button> </div>
		<br><br>
		<div style="clear:both;"></div>
		
		<div class="col-md-11">
             <div class="box-header with-border">
              <h3 class="box-title">FILTER USER LIST</h3>
            </div>
            <form method="get" name="filter_name">
           <input type="hidden" name="token" value="<?php  echo  $_SESSION['token']; ?>">
            <table class="table table-responsive table-bordered">
           <tr>
					<td><strong>User Name.</strong></td>
					<td><input type="text" name="emp_name" class="form-control input-sm" value="<?php echo $emp_name;?>" ></td>
					<td><button name="filter" class="btn btn-primary">Filter Now</button>
                 <button name="reset" class="btn btn-danger" type="button" onClick="location.replace('user-list?token=<?php echo $_SESSION['token'];?>')">Reset</button></td>
                  
            </table>
            </form>
			<div class="box">
            <div class="box-header with-border">
            <h3 class="box-title">User List</h3>
            </div>
            <br/>
            			<?php 
								if(!isset($_GET['filter']))
								{
							?>
                            <!--<a href="booking-list-print?token=<?php echo $_SESSION['token'];?>" style="color:#fff;" target="_blank"><i class="fa fa-print"><button class="btn btn-primary" style="margin-left:10px;"> </i>&nbsp;Print Booking List</button></a>-->
                            <?php 
								}else{
								?>
                                <!--<a href="booking-list-print?room_id=<?php echo $_GET['room_id']; ?>&guest_name=<?php echo $_GET['guest_name']; ?>&from_date=<?php echo $_GET['from_date']; ?>&to_date=<?php echo $_GET['to_date']; ?>&booking_status=<?php echo $_GET['booking_status'];?>&token=<?php echo $_SESSION['token'];?>&filter=" style="color:#fff;" target="_blank"><button class="btn btn-primary" style="margin-left:10px;"><i class="fa fa-print"> </i>&nbsp;Print Booking List</button></a>-->
                                <?php	
								}
							?>
		<div class="box-body">
			<table id="example2" class="table table-striped table-hover" style="text-align:center;">
				<tr style="text-align:center;">
					<th style="text-align:center;">Sl.No.</th>
                    <th style="text-align:center;">User Name</th>
					<th style="text-align:center;">Gender</th>
					<th style="text-align:center;">Contact No.</th>
					<th style="text-align:center;">Email</th>
					<th style="text-align:center;">Address</th>
					<th style="text-align:center;">Created On</th>
					<th style="text-align:center;">Options</th>
				</tr>
				<?php 
					$i=0;
					$sel_category = "SELECT * FROM `user_management` WHERE `user_id`>0 AND `is_deleted`= '0'";
					if($emp_name!=''){
										$sel_category .=" AND emp_name LIKE '%$emp_name%' ";
						}
					$per_page	   = 25;
					$seltransac	   = mysqli_query($conn,$sel_category);
					$pg_count	   = mysqli_num_rows($seltransac);
					$pages		   = ceil($pg_count/$per_page);
					$page		   = (isset($_GET['page'])) ? (int)$_GET['page'] : 1; //simple if _else function 
					$start		   = ($page-1) * $per_page;
					$sel_category .= " GROUP BY user_id ORDER BY user_id DESC LIMIT $start,$per_page";
					$sel_category  = mysqli_query($conn,$sel_category);
					while($fetch_cat	=	mysqli_fetch_assoc($sel_category)){
						$i++;
						?>
						<tr>
							<td><?php echo $i;?>)</td>
                            <td><?php echo $fetch_cat['emp_name']; ?></td>
							<td><?php echo $fetch_cat['sex']; ?></td>
							<td><?php echo $fetch_cat['mobile_no']; ?></td>
							<td><?php echo $fetch_cat['email']; ?></td>
							<td><?php echo $fetch_cat['address']; ?></td>
							<td><?php echo date_for_user($fetch_cat['created_date']); ?></td>
							<td>
                                <div class="dropdown" >
                              <button class="btn btn-primary  dropdown-toggle" type="button" data-toggle="dropdown" style="text-align:center;">Options
                              <span class="caret"></span></button>
                              <ul class="dropdown-menu"> 
                            <li><a onClick="cancel_booking(<?php echo $fetch_cat['user_id']; ?>)">Delete</a></li>
							<li><a href="edit-user-list?token=<?php echo $_SESSION['token']; ?>&user_id=<?php echo $fetch_cat['user_id']; ?>">Edit</a></li>
                              </ul>
                            </div>                     
                            </td>
						</tr>
						<?php
					}
				?>
			</table>
        <style>
.paging{ text-decoration:none; color:#fff; background-color:#0078BE; margin-left:5px; padding:5px;}
.pageactive{ background-color:#EA1A42;}
.paging:hover{ background-color:#EA1A42;}
</style>
		<div style="float:right; margin-top:15px; height:30px; font-size:13px;">
Page:<?php echo $page."/".$pages; ?>
<?php 
if($pages>=1 && $page<=$pages)
{
		if($page>=4)
		{
			echo '<a class="paging" href="?page=1&emp_name='.$emp_name.'&token='.$_SESSION['token'].'&filter">First Page '.'</a>';
		}
		if($page<=3)
		{
		for($x=1; $x<=$page+2; $x++)
		{
			if($x<=$pages)
			{
				echo ($x==$page) ? '<strong> <a class="paging pageactive" href="?page='.$x.'&emp_name='.$emp_name.'&token='.$_SESSION['token'].'&filter">'.$x.' '.'</a></strong>' : '<a class="paging" href="?page='.$x.'&emp_name='.$emp_name.'&token='.$_SESSION['token'].'&filter">'.$x.' '.'</a>';
			}
		}
		}else{
			for($x=$page-2; $x<=$page+2; $x++)
			{
				if($x<=$pages)
				{
					echo ($x==$page) ? '<strong> <a class="paging pageactive" href="?page='.$x.'&emp_name='.$emp_name.'&token='.$_SESSION['token'].'&filter">'.$x.' '.'</a></strong>' : '<a class="paging" href="?page='.$x.'&emp_name='.$emp_name.'&token='.$_SESSION['token'].'&filter">'.$x.' '.'</a>';
				}
			}	
		}
	$lastcount=$pages-$page;
	if($lastcount>2)
	{
		echo '<a class="paging" href="?page='.$pages.'&emp_name='.$emp_name.'&token='.$_SESSION['token'].'&filter">Last Page '.'</a>';
	}
}

?>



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

  <!-- Control Sidebar -->

  <div class="control-sidebar-bg"></div>
 <?php include 'include/footer.php'?>
 
 <script type="text/javascript">
 	function cancel_booking(user_id){
		if(confirm("Are you sure?")){
			location.replace("user-list?token=<?php echo $_SESSION['token']; ?>&user_id="+user_id+"&cancel_booking");
		}
	}
	
 </script>

<script type="text/javascript">
 $('.datepicker').datepicker({
      autoclose: true
    });
</script>
</body>
</html>
