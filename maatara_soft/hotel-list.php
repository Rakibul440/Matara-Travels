<?php
	session_start();
	include "include/url-checker.php";
	include "include/connection.php";
	$dynamic_page = "hotel-list.php";
	if(isset($_GET['filter']))
	{
		if(isset($_GET['package_name'])){
		$package_name	=	escape($_GET['package_name']);
		}else{
		$package_name   = '' ;
		}
		if(isset($_GET['type_name'])){
		$type_name		=	escape($_GET['type_name']);
		}else{
		$type_name      = '' ;	
		}
		if(isset($_GET['hotel_type'])){
		$hotel_type  =   escape($_GET['hotel_type']);
		}else{
		$hotel_type  = '' ;	
		}
	}else{
		$package_name 		= '';
		$type_name			= '';
		$hotel_type		= '';
	}
	if(isset($_GET['cancel_package'])){
		$room_id = escape($_GET['package_id']);
		$sel_package = mysqli_query ($conn,"UPDATE `hotels` SET `is_deleted`='1' WHERE `room_id`='$room_id'");
		$_SESSION['success']=1 ;
		$_SESSION['message']="Hotel has been Deleted successfully!";
		header("Location:hotel-list?token=$_SESSION[token]");
		die();
	}
?>
<!DOCTYPE html>
<html>
<head> 
  <title><?php echo $company_name; ?> | Hotel List</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
 <?php include 'include/link.php'; ?>
 <style type="text/css">
 	.paging{ text-decoration:none; color:#fff; background-color:#0078BE; margin-left:5px; padding:5px;}
.pageactive{ background-color:#EA1A42;}
.paging:hover{ background-color:#EA1A42;}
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
					width:10%;
				}
				.report_table td:nth-child(4){
					width:8%;
				}
				.report_table td:nth-child(5){
					width:8%;
				}
				.report_table td:nth-child(6){
					width:6%;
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
        <li class="active">Hotel List</li>
      </ol>
    </section>
	
	<div class="row">
	
		<div class="container">
		<div class="col-md-6"><button type="button" onClick="history.back()" class="btn  btn-danger btn-xs"><i class="fa fa-mail-reply"></i> Back</button> </div>
		<br><br>
		<div style="clear:both;"></div>
		
		<div class="col-md-12">
             <div class="box-header with-border">
              <h3 class="box-title">FILTER HOTEl LIST</h3>
            </div>
            <form method="get" name="filter_name">
           <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">
            <table class="table table-responsive table-bordered">
           			<tr>
				
										<td>
												<div class="form-group">
													<select name="package_name"  class="form-control select2">
	                    			<?php echo hotel_list($package_name);?>
	                        </select>	
												</div>
                    </td>
                    <td>
												<div class="form-group">
													<select name="hotel_type" class="form-control select2">
	                    			<option value="">Select Hotel Type</option>
	                    			<option value="0" <?php if($hotel_type == '0'){?> selected <?php }?> >Hotels</option>
	                    			<option value="1" <?php if($hotel_type == '1'){?> selected <?php }?>>Govt Resorts</option>
	                        </select>	
												</div>
                    </td>
                    <td>
                    	<div class="form-group">
                    		<select name="type_name" class="form-control select2">
                    				<option value="">Select District</option>
	                    				<?php hotel_location_list($type_name,'Tour');?>
	                        </select>	
                    	</div>
                    </td>
										<td>
											<button name="filter" class="btn btn-primary btn-xs"><i class="fa fa-search"></i> Filter Now</button>
					             <button name="reset" class="btn btn-danger btn-xs" type="button" onClick="location.replace('hotel-list?token=<?php echo $_SESSION['token'];?>')">Reset</button>
					          </td>
               </tr>
            </table>
            </form>
			<div class="box">
		<div class="box-body">
			<form name="update_pacakge" method="post" onSubmit="return valid_form()">
				<table class="table table-responsive table-bordered table-hover report_table" style="background:#fff; text-align:center; margin-bottom:0px; width:98.5%;">
				<tr style="text-align:center; background-color:#3C8DBC; color:#fff; height:20px;">
						<td style="text-align:center;">Sl.No.</td>
						<td style="text-align:center;">Hotel Name</td>
						<td style="text-align:center;">Hotel District</td>
						<td style="text-align:center;">Room Price(₹)</td>
						<td style="text-align:center;">Options</td>
					</tr>
					</table>
				<div style="height:300px; overflow:scroll; overflow-x:hidden; background-color:#fff;">
				<table class="table table-responsive table-bordered table-hover report_table" style="background:#fff; text-align:center; margin-bottom:0px;">
					<?php 
						$i=0;
						$sel_category = "SELECT * FROM `hotels` WHERE `room_id`>0 AND `is_deleted`= '0'";
						if($package_name!=''){
							$sel_category .=" AND `room_id` = '$package_name' ";
						}
						if($type_name!=''){
							$sel_category .=" AND `location` = '$type_name' ";
						}
						if($hotel_type!=''){
							$sel_category .=" AND `is_govt_resort` = '$hotel_type' ";
						}
						$per_page	   = 100;
						$seltransac	   = mysqli_query($conn,$sel_category);
						$pg_count	   = mysqli_num_rows($seltransac);
						$pages		   = ceil($pg_count/$per_page);
						$page		   = (isset($_GET['page'])) ? (int)$_GET['page'] : 1; //simple if _else function 
						$start		   = ($page-1) * $per_page;
						$sel_category .= " ORDER BY room_id DESC LIMIT $start,$per_page";
						$sel_category  = mysqli_query($conn,$sel_category);
						while($fetch_cat	=	mysqli_fetch_assoc($sel_category)){
							$i++;
							?>
							<tr>
								<td><?php echo ($per_page*($page-1))+$i;?>)</td>
								<td><?php echo $fetch_cat['room_name']; ?></td>								
								<td><?php echo hotek_location_name($fetch_cat['location']); ?></td>
								<td><?php echo room_price($fetch_cat['room_id']); ?>/ Night</td>
								<td>
									<div class="dropdown" >
								  <button class="btn btn-primary dropdown-toggle btn-xs" type="button" data-toggle="dropdown" style="text-align:center;">Options
								  <span class="caret"></span></button>
								  <ul class="dropdown-menu"> 
								<li><a href="edit-hotel-list?token=<?php echo $_SESSION['token']; ?>&hotel_id=<?php echo $fetch_cat['room_id']; ?>">Edit</a></li>
								<li><a style="cursor: pointer;" onClick="cancel_package(<?php echo $fetch_cat['room_id']; ?>)">Delete</a></li>
								</ul>
								</div>                     
								</td>
							</tr>
							<?php
						}
					?>
				</table>
				</div>
			</form>
			<script>
				function valid_form(){
					if(confirm("Are you sure?")){
						return true;
					}
					return false;
				}
			</script>
		<?php include 'pagination.php'?>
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
 	function cancel_package(package_id){
		if(confirm("Are you sure?")){
			location.replace("hotel-list?token=<?php echo $_SESSION['token']; ?>&package_id="+package_id+"&cancel_package");
		}
	}
	
 </script>

<script type="text/javascript">
 $('.datepicker').datepicker({
      autoclose: true
    });
</script>
<script type="text/javascript"> 	
	 $(".select2").select2({
});
</script>
</body>
</html>
