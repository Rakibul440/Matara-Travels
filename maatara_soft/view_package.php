<?php
session_start();
include "include/url-checker.php";
include "include/connection.php";
include "include/login-check.php";
include "class/token.php";
$token = new token ();
$title='';
$booking_id=get('booking_id');
$booking_detls=qf("SELECT * FROM `booking` WHERE `booking_id`='".$booking_id."'");
?>

<!DOCTYPE html>
<html>
<head>
	<title><?php echo $company_name;?> | Package Booking Details</title>
	<?php include 'include/link.php'; ?>

</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">
	<?php include 'include/header.php'; ?>
	<!-- Left side column. contains the logo and sidebar -->
	<?php include 'include/menu.php'; ?>
	<!-- Content Wrapper. Contains page content -->
	<div class="content-wrapper">
		<!-- Content Header (Page header) -->
		<section class="content-header">
			<ol class="breadcrumb">
				<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
				<li class="active">Package Booking Details</li>
			</ol>
		</section>
		<?php include "alerts.php"; ?>
		<!-- Main content -->
		<section class="content">
			<!-- Info boxes -->
			<div class="row">
				<div>&nbsp;</div>
				<div class="col-md-1 col-sm-1"></div>
				<div class="col-md-10 col-sm-10">
					<div class="panel panel-primary">
						<div class="panel-heading">
							<i class="fa fa-plus-circle"></i> Package Booking Details
						</div>
						<div class="panel-body">
							<table class="table">
								<tr>
									<td><b>Package Booking Date</b></td>
									<td><b>Package Tracking Id</b></td>
									<td><b>Total Package Price</b></td>
								</tr>
								<tr>
									<td><?php echo dateu($booking_detls['booking_date']) ?></td>
									<td><b><?php echo $booking_detls['tracking_id'] ?></b></td>
									<td><strong>₹ <?php echo number_format($booking_detls['grand_total'],2) ?></strong></td>
								</tr>
								<tr>
									<td><b>Booked By</b></td>
									<td><b>Package Name</b></td>
									<td><b>Journey Start Date</b></td>
								</tr>	
								<tr>
									<td>
										<?php echo $booking_detls['cx_name']; ?>
											
										</td>
									<td><?php echo package_name($booking_detls['package_id']); ?></td>
									<td><?php echo dateu($booking_detls['arrvl_date']); ?></td>
								</tr>
								<tr>
									<td><b>Customer Name</b></td>
									<td><b>Mail Id</b></td>
									<td><b>Contact Number</b></td>
								</tr>
								<tr>
									<td><?php echo $booking_detls['cx_name']; ?></td>
									<td><?php echo $booking_detls['mail_id']; ?></td>
									<td><?php echo $booking_detls['phone']; ?></td>
								</tr>
								<tr>
									<td><b>No. Of Adults</b></td>
									<td><b>Customer's City Name</b></td>
									<td><b>Address</b></td>
									<!-- <td><b>No. Of Childs under 1-5Y</b></td>
									<td><b>No. Of Childs under 6-10Y</b></td> -->
								</tr>	
								<tr>
									<td><?php echo $booking_detls['adults']; ?></td>
									<td><?php echo $booking_detls['city_name']; ?></td>
									<td><?php echo $booking_detls['full_addres']; ?></td>
									<!-- <td><?php echo $booking_detls['one_four_child']; ?></td>
									<td><?php echo $booking_detls['five_to_eight_child']; ?></td> -->
								</tr>
								<tr style="text-align: center;">
									<td><b>No. Of Childs</b></td>
									<td colspan="3"><b>Message</b></td>
								</tr>	
								<tr style="text-align: center;">
									<td> <?php echo $booking_detls['childs']; ?></td>
									<td colspan="2"><?php echo $booking_detls['message']; ?></td>
								</tr></b>
								

							</table>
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
<?php include 'include/footer.php'; ?>
<script src="ckeditor/ckeditor.js"></script>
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
	function add_paragraph(){
		var row = Number($("#rowsid").val())+1;
		$(".paratab").append("<tr class'tabrows"+row+"'><td>Image</td><td><input  style='float:left' type='file' name='destination_file"+row+"' > <button class='btn btn-danger btn-sm' onclick='remove_row("+row+")' style='float:right' type='button'><?php fw('remove'); ?> Remove Para</button></td></tr><tr class='tabrows"+row+"'><td>Paragraph</td><td><textarea name='desti_para"+row+"' class='form-control ckeditor' placeholder='Paragraph' id='editor"+row+"'></textarea></td></tr>");
		$("#rowsid").val(row);
		CKEDITOR.replace( 'editor'+row, {
			uiColor: '#CCEAEE'
		} );
	}
	function remove_row(ID){
		if(confirm("Are you sure?")){
			$(".tabrows"+ID).remove();
		}
	}
	function deleteselimage(ID) {
		if(confirm("Are you sure?")){
            location.replace("destination_para?token=<?php echo $_SESSION['token'];?>&dq="+ID+"&delete_image");
		}
	}
</script>
</body>
</html>
