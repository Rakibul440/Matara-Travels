<?php
	session_start();
	include "include/url-checker.php";
	include "include/connection.php";
	$dynamic_page = "booking-list.php";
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
		if(isset($_GET['category_name'])){
		$category_name  =   escape($_GET['category_name']);
		}else{
		$category_name  = '' ;	
		}
	}else{
		$package_name 		= '';
		$type_name			= '';
		$category_name		= '';
	}
	if(isset($_GET['status'])){

		$status=get('status');
		$booking_id=get('booking_id');

		q("UPDATE `booking` SET `status`='".$status."'  WHERE `booking_id`='".$booking_id."'");

	}
	if(isset($_GET['del'])){

		$del=get('del');
		$booking_id=get('booking_id');
		q("UPDATE `booking` SET `is_deleted`='".$del."'  WHERE `booking_id`='".$booking_id."'");

	}
$from_date    = "";
  $to_date      = "";
  $query = "";
  if(isset($_GET['from_date'])){
    $from_date = get('from_date');
    $to_date = get('to_date');
    if(!empty($from_date) && !empty($to_date)){
      $query .= " AND booking_date BETWEEN '".dateu($from_date)."' AND '".dateu($to_date)."'";
    }
  }
$from_date = "";
$to_date   = "";
if(isset($_GET['from_date'])){
    $from_date = $_GET['from_date'];
}
if(isset($_GET['to_date'])){
    $to_date   = $_GET['to_date'];
}
$tracking_id = "";
if(isset($_GET['tracking_id'])){
    $tracking_id = $_GET['tracking_id'];
}
?>
<!DOCTYPE html>
<html>
<head> 
  <title><?php echo $company_name; ?> | Package List</title>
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
        <li class="active">Booking List</li>
      </ol>
    </section>
	
	<div class="row">
	
		<div class="container">
		<div class="col-md-6"><button type="button" onClick="history.back()" class="btn  btn-danger btn-xs"><i class="fa fa-mail-reply"></i> Back</button> </div>
		<br><br>
		<div style="clear:both;"></div>
		
		<div class="col-md-12">
             <div class="box-header with-border">
              <h3 class="box-title">BOOKING LIST</h3>
            </div>
           
			<div class="box">
		<div class="box-body">
							<form method="GET" action="#">
	                            <table class="table" >
	                              <tr>
	                                <th>Date</th>
	                                <th>Booking ID</th>
	                                <th>Filter</th>
	                              </tr>
	                              <tr>
	                                <td>From: <input value="<?php echo $from_date; ?>" class="datepicker" type="text" name="from_date"  data-date-format="dd-mm-yyyy" autocomplete="off">
	                                To: <input class="datepicker" type="text" name="to_date" data-date-format="dd-mm-yyyy" autocomplete="off" value="<?php echo $to_date; ?>"> </td>
	                                 <td>
	                                  <input class="form-control" type="text" name="tracking_id" autocomplete="off" placeholder="Enter Booking ID" value="<?php echo $tracking_id; ?>">
	                                 </td>
	                                  <td>
	                                 <input type="hidden" name="token" value="<?php echo($_SESSION['token'])?>"> 
	                                 <button type="submit" class="btn btn-primary btn-sm" name="filter">
	                                  <i class="fa fa-filter" aria-hidden="true"></i>
	                                </button>

	                                <a href="booking-list.php?token=<?php echo $_SESSION['token']; ?>"><button type="button" class="btn btn-danger btn-sm" name="filter">
	                                  <i class="fa fa-remove" aria-hidden="true"></i>
	                                </button></a>
	                              </td>
	                              </tr>
	                            </table>
	                        </form>
			<form name="update_pacakge" method="post" onSubmit="return valid_form()">
				<table class="table table-responsive table-bordered table-hover report_table" style="background:#fff; text-align:center; margin-bottom:0px; width:98.5%;">
				<tr style="text-align:center; background-color:#3C8DBC; color:#fff; height:20px;">
						<td style="text-align:center;">Sl.No.</td>
						<td style="text-align:center;">Booking Date</td>
						<td style="text-align:center;">Package Name</td>
						<td style="text-align:center;">Journey Start Date</td>
						<td style="text-align:center;">Price</td>
						<td style="text-align:center;">Booking Id</td>
						<td style="text-align:center;">Status</td>
						<td style="text-align:center;">Options</td>
					</tr>
					</table>
				<div style="height:300px; overflow:scroll; overflow-x:hidden; background-color:#fff;">
				<table class="table table-responsive table-bordered table-hover report_table" style="background:#fff; text-align:center; margin-bottom:0px;">
					<?php 
						$i=0;
						$sel_category = "SELECT * FROM `booking` WHERE  `is_deleted`= 0 AND `status`<=2";
						$url = "";
                              if(!empty($tracking_id)){
                                  $url .= " AND tracking_id = '".$tracking_id."'";
                              }
                              if(!empty($from_date) && !empty($to_date)){
                                $url .= " AND booking_date BETWEEN '".dateu($from_date)."' AND '".dateu($to_date)."'";
                              }
						$per_page	   = 10;
						$pg_count	   = mysqli_num_rows(mysqli_query($conn,$sel_category.$url));
						$pages		   = ceil($pg_count/$per_page);
						$page		   = (isset($_GET['page'])) ? (int)$_GET['page'] : 1; //simple if _else function 
						$start		   = ($page-1) * $per_page;
						 if(!isset($_GET['exportdata'])){
                              $url .= " ORDER BY booking_id  DESC LIMIT $start, $per_page";
                            }else{
                              $url .= "ORDER BY booking_id  DESC";
                            }
                            $sel_category  = q($sel_category.$url);
						while($fetch_cat	=	mysqli_fetch_assoc($sel_category)){
							$i++;
							?>
							<tr>
								<td><?php echo ($per_page*($page-1))+$i;?>)</td>
								<td><?php echo dateu($fetch_cat['booking_date']);?></td>
								<td><?php echo package_name($fetch_cat['package_id']);?></td>
								<td><?php echo dateu($fetch_cat['arrvl_date']);?></td>
								<td>₹ <?php echo number_format($fetch_cat['grand_total'],2);?></td>
								<td><?php echo $fetch_cat['tracking_id'];?></td>
								<td><?php echo pkg_status($fetch_cat['status']);?></td>
								<td>
									<div class="dropdown" >
								  <button class="btn btn-primary dropdown-toggle btn-xs" type="button" data-toggle="dropdown" style="text-align:center;">Options
								  <span class="caret"></span></button>
								  <ul class="dropdown-menu"> 
								
								<li><a href="view_package.php?token=<?php echo $_SESSION['token']; ?>&booking_id=<?php echo $fetch_cat['booking_id']; ?>">View</a></li>
							<?php if($fetch_cat['status']=='0'){ ?>
								<li><a onclick="return confirm('Are You Sure?')" href="booking-list.php?status=1&booking_id=<?php echo $fetch_cat['booking_id']; ?>">Confirm</a></li>
							<li><a onclick="return confirm('Are You Sure?')" href="booking-list.php?status=2&booking_id=<?php echo $fetch_cat['booking_id']; ?>">Cancel</a></li>
								<?php } ?>	
									<li><a onclick="return confirm('Are You Sure?')" href="booking-list.php?del=1&booking_id=<?php echo $fetch_cat['booking_id']; ?>">Delete</a></li>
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
			location.replace("booking-list.php?token=<?php echo $_SESSION['token']; ?>&package_id="+package_id+"&cancel_package");
		}
	}
	
 </script>

<script type="text/javascript">
 $('.datepicker').datepicker({
      autoclose: true,
      todayHighlight: true
    });
</script>
<script type="text/javascript"> 	
	 $(".select2").select2({
  maximumSelectionLength: 1
});
</script>
</body>
</html>
