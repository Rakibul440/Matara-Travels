<?php
session_start();
include "include/url-checker.php";
include "include/connection.php";
include "include/login-check.php";
include "class/token.php";
$token = new token ();
//Delete Single Images

if(pisset('add_para')){
	if($token->validate2()){
		unset($_SESSION['form_token']);
		$desti_id = post('desti_id');
		$rows     = post('rows');
		$file_type = array("images");
		$all_ids = array();
		for($i=1; $i<=$rows; $i++){
			$desti_para       = post('desti_para'.$i);
			$file_name        = $_FILES['destination_file'.$i]['name'];
			$file_name2        = $_FILES['destination_file2'.$i]['name'];
			if(pisset('desti_para'.$i)){
				$is_error_file_upload = 0;
				if($file_name!=''){
					//Validating the image//
					if(valid_file('destination_file'.$i,$file_type)){
						//Uploding the file//
						$file_name = time().rand().$file_name;
						$img_tmp   = $_FILES['destination_file'.$i]['tmp_name'];
						$path_tmp  = $file_name;
						if(move_uploaded_file($img_tmp, $path_tmp)){
							list($width, $height)  = getimagesize($path_tmp);
							$width_limit           = 900;
							$rate_of_height        = $width/$height;
							$new_height            = $width_limit/$rate_of_height;
							$target_location       = "../destination-img/".$file_name;
							image_resize($path_tmp,$target_location,$width_limit,$new_height);
							unlink($path_tmp);
							//if Old image Exist//
							if(pisset('old_img'.$i)){
								$old_img = post('old_img'.$i);
								unlink("../destination-img/".$old_img);
							}
						}
					}else{
						$is_error_file_upload = 1;
					}
				}else{
					if(pisset('old_img'.$i)){
						$file_name = post('old_img'.$i);
					}
				}
				if($file_name2!=''){
					//Validating the image//
					if(valid_file('destination_file2'.$i,$file_type)){
						//Uploding the file//
						$file_name2 = time().rand().$file_name2;
						$img_tmp2   = $_FILES['destination_file2'.$i]['tmp_name'];
						$path_tmp2  = $file_name2;
						if(move_uploaded_file($img_tmp2, $path_tmp2)){
							list($width, $height)  = getimagesize($path_tmp2);
							$width_limit           = 900;
							$rate_of_height        = $width/$height;
							$new_height            = $width_limit/$rate_of_height;
							$target_location       = "../destination-img/".$file_name2;
							image_resize($path_tmp2,$target_location,$width_limit,$new_height);
							unlink($path_tmp2);
							//if Old image Exist//
							if(pisset('old_img2'.$i)){
								$old_img = post('old_img2'.$i);
								unlink("../destination-img/".$old_img);
							}
							//echo '<img src="'.$target_location.'" alt="">';die();
						}
					}else{
						$is_error_file2_upload = 1;
					}
				}else{
					if(pisset('old_img2'.$i)){
						$file_name2 = post('old_img2'.$i);
					}
				}
				if(pisset('old_para_id'.$i)){
					$para_id = post('old_para_id'.$i);
					//Updating the details//
					$update_details = q("UPDATE `destination_para` SET `para`='".$desti_para."',`image_link`='".$file_name."',`img2`='".$file_name2."' WHERE `dp_id`='".$para_id."'");
					$all_ids[] = $para_id;
				}else{
					//Inserting the details//
					$insert_details = q("INSERT INTO `destination_para` (des_id,para,image_link,img2) VALUES ('".$desti_id."','".$desti_para."','".$file_name."','".$file_name2."')");
					$all_ids[] = mysqli_insert_id($conn);
				}
			}
		}
		//Deleting unwanted//
		$all_ids = implode(",", $all_ids);
		if(empty($all_ids)){
			$all_ids = 0;
		}
		//Getting all unwanted image link//
		$sel_unwanted = q("SELECT * FROM `destination_para` WHERE `des_id`='".$desti_id."' AND `dp_id` NOT IN ($all_ids)");
		while($fetch_unwamted = f($sel_unwanted)){
			if($fetch_unwamted['image_link']!=''){
				unlink("../destination-img/".$fetch_unwamted['image_link']);
			}
		}
		$del_unwanted = q("DELETE FROM `destination_para` WHERE `des_id`='".$desti_id."' AND `dp_id` NOT IN ($all_ids)");
		if($insert_detals || $update_details || $del_unwanted){
			success('Destination has been added!');
			redirect("destination_para?token=".sess('token')."&destination_id=".$desti_id."");
			die();
		}
	}
}

if(gisset('delete_image')){
	$get_del_id = get('dq');$sel_fetch_image = qf("SELECT * FROM `destination_para` WHERE `dp_id`='".$get_del_id."'");
	unlink("../destination-img/".$sel_fetch_image['image_link']);
	$sel_sel_image = q("UPDATE `destination_para` SET `image_link`='' WHERE `dp_id`='".$get_del_id."'");
	success("Image has been deleted successfully!");
	redirect('');
	die();
}
?>

<!DOCTYPE html>
<html>
<head>
	<title><?php echo $company_name;?> | Add Destination Paragraph</title>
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
				<li class="active">Add Destination Paragraph</li>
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
							<i class="fa fa-plus-circle"></i> Add Destination Paragraph
						</div>
						<div class="panel-body">
							<form name="add_destination" method="post" action="#" enctype="multipart/form-data">
								<input type="hidden" name="desti_id" value="<?php echo get('destination_id'); ?>">

								<?php $token->outputtoken(); ?>

								<table class="table table-striped paratab">
									<tr>
										<td colspan="2"><button onclick="add_paragraph()" type="button" class="btn btn-primary btn-sm"><?php echo fw('plus-circle'); ?> Add More Paragraph</button>
										</td>
									</tr>
									<?php
									$sel_des_para = q("SELECT * FROM `destination_para`  WHERE `des_id`='".get('destination_id')."'");
									$i=0;
									while($fetch_des_para = f($sel_des_para)){
										$i++;
										?>
										<?php if(!empty($fetch_des_para['dp_id'])){?>
										<input type="hidden" name="old_para_id<?php echo $i; ?>" value="<?php echo $fetch_des_para['dp_id']; ?>">
									<?php }?>
										<tr class="tabrows<?php echo $i; ?>">
											<td><strong>Image</strong></td>
											<td style="color: red;">
												<?php if(!empty($fetch_des_para['image_link'])){ ?>
													<img style="width: 89px;" src="../destination-img/<?php echo $fetch_des_para['image_link']; ?>" alt="">
												<?php } ?>
												<div class="clearfix">&nbsp;</div>
												<input type="file" name="destination_file<?php echo $i; ?>" <?php if(empty($fetch_des_para['image_link'])){ echo "required"; } ?> > (Select Only if you want to change current Image)
												
												<div class="clearfix"></div>
												<button type="button" onclick="deleteselimage('<?php echo $fetch_des_para['dp_id'];?>')" class="btn btn-danger btn-xs pull-left"><i class="fa fa-trash-o"></i> Remove Image</button>
												<button type="button" onclick="remove_row(<?php echo $i; ?>)" class="btn btn-danger pull-right btn-xs"><?php echo fw('remove'); ?> Remove Image &amp; Data</button>
											</td>
											<td>
												<?php if(!empty($fetch_des_para['img2'])){ ?>
													<img style="width: 89px;" src="../destination-img/<?php echo $fetch_des_para['img2']; ?>" alt="">
												<?php } ?>
												<input type="file" name="destination_file2<?php echo $i; ?>" <?php if(empty($fetch_des_para['img2'])){ echo "required"; } ?> > (Select Only if you want to change current Image2)
											</td>
											<input type="hidden" name="old_img<?php echo $i; ?>" value="<?php echo $fetch_des_para['image_link']; ?>">
											<input type="hidden" name="old_img2<?php echo $i; ?>" value="<?php echo $fetch_des_para['img2']; ?>">
										</tr>
										<tr class="tabrows<?php echo $i; ?>">
											<td><strong>Paragraph</strong></td>
											<td colspan="3">
												<textarea name="desti_para<?php echo $i; ?>" class="form-control ckeditor" placeholder="Paragraph"><?php echo $fetch_des_para['para']; ?></textarea>
											</td>
										</tr>
										<?php
									}
									if($i==0){
										$i++;
										?>
										<tr class="tabrows1">
											<td><strong>Image</strong></td>
											<td><input type="file" name="destination_file1" class="form-control" required></td>
										</tr>
										<tr class="tabrows1">
											<td><strong>Image2</strong></td>
											<td><input type="file" name="destination_file21" class="form-control" required></td>
										</tr>
										<tr class="tabrows1">
											<td><strong>Paragraph</strong></td>
											<td>
												<textarea name="desti_para1" class="form-control ckeditor" placeholder="Paragraph"></textarea>
											</td>
										</tr>
									<?php } ?>
								</table>
								<input type="hidden" name="rows" value="<?php echo $i; ?>" id="rowsid">
								<button class="btn btn-primary form-control" type="submit" name="add_para"><?php fw('save'); ?> Save Paragraph</button>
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
		$(".paratab").append("<tr class'tabrows"+row+"'><td>Image</td><td><input  style='float:left' type='file' name='destination_file"+row+"' ><td>Image2<input type='file' name='destination_file2"+row+"' ></td> <button class='btn btn-danger btn-sm' onclick='remove_row("+row+")' style='float:right' type='button'><?php fw('remove'); ?> Remove Para</button></td></tr><tr class='tabrows"+row+"'><td>Paragraph</td><td colspan='3'><textarea name='desti_para"+row+"' class='form-control ckeditor'  placeholder='Paragraph' id='editor"+row+"'></textarea></td></tr>");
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
