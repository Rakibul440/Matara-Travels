<?php
	session_start();
	include "include/url-checker.php";
	include "include/connection.php";
	include "class/token.php";
	$token = new token ();
	/// Fetch Data
	 if(isset($_POST['update'])){	
		if($token->validate2()){
			$company_name				=	escape($_POST['company_name']);
			$address					=	escape($_POST['address']);
			$vat_no						=	escape($_POST['vat_no']);
			$contact_no					=	escape($_POST['contact_no']);
			$email_id					=	escape($_POST['email_id']);
			$website					=	escape($_POST['website']);
			$cst_no						=	escape($_POST['cst_no']);
			$id							=	escape($_POST['id']);
			//Adding The Item//
			$update_company = mysqli_query($conn,"UPDATE `company_setup` SET `company_name`='$company_name',`address`='$address',`vat_no`='$vat_no',`contact_no`='$contact_no',`email_id`='$email_id',`website`='$website',`cst_no`='$cst_no' WHERE `id`='$id'");
			
			if($update_company)
			{
				$_SESSION['success'] = 1;
				$_SESSION['message'] = "Company has been Added Successfully!";
				header("Location: company-setting?token=$_SESSION[token]");
				die();	
			}			
		}
	}	
?>
<!DOCTYPE html>
<html>
<head> 
  <title><?php echo $company_name ; ?> | Check In</title>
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
        <li class="active">Check In</li>
      </ol>
    </section>
	<div style="clear:both;">&nbsp;</div>
	<div style="clear:both;">&nbsp;</div>
	<div class="row">
		<div class="container">
		<h3 style="text-align:center; clear:both;">Company Set Up</h3>
		<!-- Trigger the modal with a button -->
			<form class="form-horizontal" role="form" method="post" action="company-setting?token=<?php echo $_SESSION['token'];?>">
                                 <input type="hidden" name="id" value="<?php echo $sel_company_details['id'];?>"></input>
                               
                                <div class="form-group">
                                    <label class="col-sm-3 control-label no-padding-right" for="form-field-1"> Company Name : </label>
                                    <div class="col-sm-9">
                                    <input type="text" name="company_name" class="col-xs-10 col-sm-5" value="<?php echo $sel_company_details['company_name'];?>">
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="col-sm-3 control-label no-padding-right" for="form-field-1"> Address : </label>
                                    <div class="col-sm-9">
                                    <textarea class="col-xs-10 col-sm-5" name="address"> <?php echo $sel_company_details['address'];?></textarea>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="col-sm-3 control-label no-padding-right" for="form-field-1"> Vat No. : </label>
                                    <div class="col-sm-9">
                                    <input type="text" name="vat_no" class="col-xs-10 col-sm-5" value="<?php echo $sel_company_details['vat_no'];?>" >
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-3 control-label no-padding-right" for="form-field-1"> CST No. : </label>
                                    <div class="col-sm-9">
                                    <input type="text" name="cst_no" class="col-xs-10 col-sm-5" value="<?php echo $sel_company_details['cst_no'];?>">
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="col-sm-3 control-label no-padding-right" for="form-field-1"> Contact No. : </label>
                                    <div class="col-sm-9">
                                   <input type="text" name="contact_no" class="col-xs-10 col-sm-5" value="<?php echo $sel_company_details['contact_no'];?>">
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="col-sm-3 control-label no-padding-right" for="form-field-1"> Email Id : </label>
                                    <div class="col-sm-9">
                                    <input type="email" name="email_id" class="col-xs-10 col-sm-5" value="<?php echo $sel_company_details['email_id'];?>">
                                    </div>
                                </div>
								
                                <div class="form-group">
                                    <label class="col-sm-3 control-label no-padding-right" for="form-field-1"> Website Name : </label>
                                    <div class="col-sm-9">
                                    <input type="text" name="website" class="col-xs-10 col-sm-5"  value="<?php echo $sel_company_details['website'];?>">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="col-sm-9 pull-right">
                                    <button type="submit" name="update" class="btn btn-primary"> Update Company</button>
                                    
                                    </div>
                                </div>
									<!-- /.row -->
					</form>
<!-- Modal -->
<div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Capture Photo</h4>
      </div>
      <div class="modal-body">
        <div style="width:330px;float:left;">
			<div id="webcam">
			</div>
			<div style="margin:5px;">
				<img src="webcamlogo.png" style="vertical-align:text-top"/>
				<select id="cameraNames" size="1" onChange="changeCamera()" style="width:245px;font-size:10px;height:25px;">
				</select>
			</div>
		</div>
		<div style="width:135px;float:left;">
			<p><button class="btn btn-small" id="btn2" onClick="base64_toimage()">Capture</button></p>
		</div>
		
      </div>
	  <div style="clear:both;"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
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
<script src="plugins/jQuery/jQuery-2.2.0.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
<script src="plugins/fastclick/fastclick.js"></script>
<script src="plugins/fastclick/fastclick.js"></script>
<script src="plugins/daterangepicker/daterangepicker.js"></script>
<!-- bootstrap datepicker -->
<script src="plugins/datepicker/bootstrap-datepicker.js"></script>

<!-- AdminLTE App -->
<script src="dist/js/app.min.js"></script>
<script src="plugins/select2/select2.full.min.js"></script>
<script language="JavaScript" src="//ajax.googleapis.com/ajax/libs/swfobject/2.2/swfobject.js"></script>
<script language="JavaScript" src="scriptcam.js"></script>
<script language="JavaScript"> 
			$(document).ready(function() {
			cal_days();
			overall_calculation();
				$("#webcam").scriptcam({
					showMicrophoneErrors:false,
					onError:onError,
					cornerRadius:20,
					cornerColor:'e3e5e2',
					onWebcamReady:onWebcamReady,
					uploadImage:'upload.gif',
					onPictureAsBase64:base64_tofield_and_image
				});
			});
			function base64_tofield() {
				$('#formfield').val($.scriptcam.getFrameAsBase64());
			};
			function base64_toimage() {
				$('#image').attr("src","data:image/png;base64,"+$.scriptcam.getFrameAsBase64());
				$('#formfield').val($.scriptcam.getFrameAsBase64());
			};
			function base64_tofield_and_image(b64) {
				$('#formfield').val(b64);
				$('#image').attr("src","data:image/png;base64,"+b64);
			};
			function changeCamera() {
				$.scriptcam.changeCamera($('#cameraNames').val());
			}
			function onError(errorId,errorMsg) {
				$( "#btn1" ).attr( "disabled", true );
				$( "#btn2" ).attr( "disabled", true );
				alert(errorMsg);
			}			
			function onWebcamReady(cameraNames,camera,microphoneNames,microphone,volume) {
				$.each(cameraNames, function(index, text) {
					$('#cameraNames').append( $('<option></option>').val(index).html(text) )
				}); 
				$('#cameraNames').val(camera);
			}
			function all_rooms(room_id){
				var rooms = new Array();
				<?php 
					$sel_rooms	=	mysqli_query($conn,"SELECT * FROM `room`");
					while($fetch_rooms	=	mysqli_fetch_assoc($sel_rooms)){
						?>
						rooms[<?php echo $fetch_rooms['room_id']; ?>] = <?php echo get_room_cost($fetch_rooms['room_id']); ?>;
						<?php
					}
				?>
				return rooms[room_id];
			}
			function overall_calculation(){
				var extra_per = $("#extra_per_id").val();
				if(extra_per==''){
					extra_per = 0;
				}
				var rooms_rate	 = 0;
				var x=document.getElementById("rooms_id");
				  for (var i = 0; i < x.options.length; i++) {
					 if(x.options[i].selected ==true){
						 rooms_rate = rooms_rate+Number(all_rooms(x.options[i].value));
					  }
				  }
				var extra_rate		=	Number($("#extra_cost_id").val());
				var extra_person	=	Number($("#extra_per_id").val());
				var no_of_days_id	=	Number($("#no_of_days_id").val());
				var total_amount	=	(rooms_rate+(extra_person*extra_rate))*no_of_days_id;
				$("#total_amt_id").val(total_amount);
				var advance_amt		=	Number($("#advance_id").val());
				var due_amt			=	total_amount-advance_amt;
				$("#due_amt_id").val(due_amt);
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
							$("#no_of_days_id").val(Number(result)+1);
							overall_calculation();
						}
					})
				}
			}
		</script>
<script type="text/javascript">
function delete_room (room_id){
		if(confirm("Are you sure to delete?"))
		{
			location.replace("room-master?token=<?php $_SESSION['token']?>&room_id="+room_id+"&delete_room");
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
