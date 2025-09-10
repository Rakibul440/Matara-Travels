<?php
	session_start();
	include "include/url-checker.php";
	include "include/connection.php";
	if(isset($_POST['add_floor'])){
			$destination_name		=	escape($_POST['destination_name']);
			if(isset($_POST['destination_id'])){
				$destination_id	=	escape($_POST['destination_id']);
			}
			$destination_image	=	$_FILES['destination_image']['name'];
			$target_dir = "destination_img/";
			$target_file = basename($_FILES["destination_image"]["name"]);
			
			if($target_file!=''){
				
			$target_file = $target_dir . rand().basename($_FILES["destination_image"]["name"]);
			$uploadOk = 1;
			
			$imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);
			
			// Check if image file is a actual image or fake image
			$check = getimagesize($_FILES["destination_image"]["tmp_name"]);
			if($check !== false) {
				$uploadOk = 1;
			} else {
				
				$_SESSION['success'] = 1;
				$_SESSION['message'] = "File is not an image.";
				$uploadOk = 0;
				header("Location: ".$_SERVER['HTTP_REFERER']."");
				die();
			}
			// Check file size
			if ($_FILES["destination_image"]["size"] > 500000) {
				$_SESSION['success'] = 1;
				$_SESSION['message'] = "Sorry, your file is too large.";
				$uploadOk = 0;
				
				header("Location: ".$_SERVER['HTTP_REFERER']."");
				die();
			}
			// Allow certain file formats
			if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
			&& $imageFileType != "gif" ) {
				
				$_SESSION['success'] = 1;
				$_SESSION['message'] = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
				$uploadOk = 0;
				header("Location: ".$_SERVER['HTTP_REFERER']."");
				die();
			}
			// Check if $uploadOk is set to 0 by an error
			if ($uploadOk == 0) {
				$_SESSION['success'] = 1;
				$_SESSION['message'] = "Sorry, your file was not uploaded.";
				header("Location: ".$_SERVER['HTTP_REFERER']."");
				die();
			// if everything is ok, try to upload file
			} else {
				if (move_uploaded_file($_FILES["destination_image"]["tmp_name"], $target_file)) {
					
				} else {
					header("Location: ".$_SERVER['HTTP_REFERER']."");
					die();
				}
			}
		}
		
		if($destination_id!=''){
			//Updating Floor//
			if($target_file==''){
				$target_file = $_POST['old_destination_img'];
			}
			$insert_floor	=	mysqli_query($conn,"UPDATE `destination` SET `destination_name`='$destination_name',`destination_img`='$target_file' WHERE `destination_id`='$destination_id'");
		}else{
			//Adding Floor//
			$insert_floor	=	mysqli_query($conn,"INSERT INTO `destination` (`destination_name`,`destination_img`) VALUES ('$destination_name','$target_file')");
		}
		if($insert_floor){
			$_SESSION['success'] = 1;
			$_SESSION['message'] = "Category has been added!";
			header("Location: destination?token=$_SESSION[token]");
			die();
		}
	}
	if(isset($_GET['destination_id'])){
		$destination_id	=	escape($_GET['destination_id']);
	}else{
		$destination_id	=	"";
	}
	if(isset($_GET['deletefloor'])){
		$destination_id	=	escape($_GET['destination_id']);
		//Delete Floor//
		$delete_floor	=	mysqli_query($conn,"DELETE FROM `destination` WHERE `destination_id`='$destination_id'");
		if($delete_floor){
			$_SESSION['success'] = 1;
			$_SESSION['message'] = "Category has been deleted!";
			header("Location: destination?token=$_SESSION[token]");
			die();
		}
	}
?>
<!DOCTYPE html>
<html>
<head> 
  <title><?php echo $company_name; ?> | Category Master</title>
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
        <li class="active">Category</li>
      </ol>
    </section>
	<div style="clear:both;">&nbsp;</div>
	<div style="clear:both;">&nbsp;</div>
	<div class="row">
		<div class="container">
		<div class="col-md-2"></div>
		<div class="col-md-7"><button type="button" onClick="history.back()" class="btn  btn-danger btn-sm"><i class="fa fa-mail-reply"></i> Back</button> <?php if($destination_id!=''){ ?> &nbsp; <a href="destination?token=<?php echo $_SESSION['token']; ?>"><button type="button" class="btn btn-primary btn-sm"><i class="fa fa-plus-circle"></i> Add Category</button></a> <?php } ?></div>
		<br>
		<h3 style=" clear:both; text-align:center;">Category Master</h3>
		<form name="destination_add" action="#" method="post" enctype="multipart/form-data">
			<div class="col-md-2"></div>
			<?php 
				if($destination_id!=''){
				$sel_floor	=	mysqli_fetch_assoc(mysqli_query($conn,"SELECT `destination_name`,`destination_img` FROM `destination` WHERE `destination_id`='$destination_id'"));
			?>
			<input type="hidden" name="destination_id" value="<?php echo $destination_id; ?>">
            <input type="hidden" name="old_destination_img" value="<?php echo $sel_floor['destination_img']; ?>">
			<?php } ?>
			<div class="col-md-3">
              <div class="form-group">
			  <strong><?php if($destination_id!=''){ echo "Edit"; }else{ echo "Add"; } ?> Category Name <sup>*</sup></strong>
                <input required type="text" placeholder="New Category Name" name="destination_name" value="<?php if($destination_id!=''){ echo $sel_floor['destination_name']; } ?>" class="form-control">               
              </div>
		</div>
        <div class="col-md-2">
              <div class="form-group">
              <br>
              <input type="file" name="destination_image">
              </div>
        </div>
			<div class="col-md-3">
              <div class="form-group">
			  	<br>
			  	<button name="add_floor" class="btn btn-primary btn-sm"><i class="fa fa-plus-circle"></i> <?php if($destination_id!=''){ echo "Edit"; }else{ echo "Add"; } ?> Category</button>              
              </div>
		</div>
		</form>
		<div style="clear:both;"></div>
		<div class="col-md-2"></div>
		<div class="col-md-7">
		<div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">LIST OF CATEGORIES</h3>
            </div>
		<div class="box-body">
			<table class="table table-striped table-hover">
			<tr>
				<th>Sl.No.</th>
				<th>Categories Name</th>
                <th>Image</th>
				<th>Options</th>
			</tr>
			<?php 
				$sel_floor = mysqli_query($conn,"SELECT * FROM `destination`");
				$i=0;
				while($fetch_floor	=	mysqli_fetch_assoc($sel_floor)){
				$i++;
				?>
				<tr>
					<td><?php echo $i; ?>)</td>
					<td><?php echo ($fetch_floor['destination_name']); ?></td>
                    <td><img src="<?php echo $fetch_floor['destination_img']; ?>" style="width:100px;"></td>
					<td><a href="destination?token=<?php echo $_SESSION['token']; ?>&destination_id=<?php echo $fetch_floor['destination_id']; ?>"><button type="button" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i> Edit </button></a> | <a onClick="delete_floor(<?php echo $fetch_floor['destination_id']; ?>)"><button type="button" class="btn btn-primary btn-sm"><i class="fa fa-trash"></i> Delete</button></a></td>
				</tr>
				<?php
				}
			?>
		</table>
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
 <?php include 'include/footer.php'?>
 <script type="text/javascript">
 	function delete_floor(destination_id){
		if(confirm("Are you sure?")){
			location.replace("destination?token=<?php echo $_SESSION['token']; ?>&destination_id="+destination_id+"&deletefloor");
		}
	}
 </script>
</body>
</html>
