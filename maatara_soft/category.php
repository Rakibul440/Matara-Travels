<?php
	session_start();
	include "include/url-checker.php";
	include "include/connection.php";
	if(isset($_POST['add_floor'])){
		$category_name		=	escape($_POST['category_name']);
		if(isset($_POST['cat_id'])){
			$cat_id	=	escape($_POST['cat_id']);
		}
		$parent				=	escape($_POST['parent']);
		if($cat_id!=''){
			//Updating Floor//
			$insert_floor	=	mysqli_query($conn,"UPDATE `category` SET `category_name`='$category_name',`parent`='$parent' WHERE `cat_id`='$cat_id'");
		}else{
			//Adding Floor//
			$insert_floor	=	mysqli_query($conn,"INSERT INTO `category` (`category_name`,`parent`) VALUES ('$category_name','$parent')");
		}
		if($insert_floor){
			$_SESSION['success'] = 1;
			$_SESSION['message'] = "Category has been added!";
			header("Location: category?token=$_SESSION[token]");
			die();
		}
	}
	if(isset($_GET['cat_id'])){
		$cat_id	=	escape($_GET['cat_id']);
	}else{
		$cat_id	=	"";
	}
	if(isset($_GET['deletefloor'])){
		$cat_id	=	escape($_GET['cat_id']);
		//Delete Floor//
		$delete_floor	=	mysqli_query($conn,"DELETE FROM `category` WHERE `cat_id`='$cat_id'");
		if($delete_floor){
			$_SESSION['success'] = 1;
			$_SESSION['message'] = "Category has been deleted!";
			header("Location: category?token=$_SESSION[token]");
			die();
		}
	}
?>
<!DOCTYPE html>
<html>
<head> 
  <title><?php echo $company_name; ?> | Category Master</title>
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
					width:5%;
				}
				.report_table td:nth-child(4){
					width:8%;
				}
				.report_table td:nth-child(5){
					width:8%;
				}
				.report_table td:nth-child(6){
					width:5%;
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
    <div class="row">
		<div class="container">
        </br>
		<div class="col-md-3"></div>
		<div class="col-md-6"><button type="button" onClick="history.back()" class="btn  btn-danger btn-xs"><i class="fa fa-mail-reply"></i> Back</button> <?php if($cat_id!=''){ ?> &nbsp; <a href="category?token=<?php echo $_SESSION['token']; ?>"><button type="button" class="btn btn-primary btn-xs"><i class="fa fa-plus-circle"></i> Add Category</button></a> <?php } ?></div>
		<h3 style=" clear:both; text-align:center;">Category Master</h3>
		<form name="category_add" action="#" method="post">
			<div class="col-md-3"></div>
			<?php 
				if($cat_id!=''){
				$sel_floor	=	mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `category` WHERE `cat_id`='$cat_id'"));
			?>
			<input type="hidden" name="cat_id" value="<?php echo $cat_id; ?>">
			<?php } ?>
			<div class="col-md-2">
              <div class="form-group">
			  <strong><?php if($cat_id!=''){ echo "Edit"; }else{ echo "Add"; } ?> Category Name <sup>*</sup></strong>
                <input autocomplete="off" required type="text" placeholder="Enter Location " autofocus name="category_name" value="<?php if($cat_id!=''){ echo $sel_floor['category_name']; } ?>" class="form-control">               
              </div>
			</div>
            <div class="col-md-2">
              <div class="form-group">
			  <strong> Type <sup>*</sup></strong><br>
                <select name="parent" required class="form-control">
                <option value="">Select Type</option>
				<?php echo type_list($sel_floor['parent']) ;?>        
                </select>          
              </div>
			</div>
			<div class="col-md-4">
              <div class="form-group">
			  	<br>
			  	<button name="add_floor" class="btn btn-primary btn-xs"><i class="fa fa-plus-circle"></i> <?php if($cat_id!=''){ echo "Edit"; }else{ echo "Add"; } ?> Location</button>              
              </div>
		</div>
		</form>
		<div style="clear:both;"></div>
		<div class="col-md-2"></div>
		<div class="col-md-8">
		<div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">LIST OF Location</h3>
            </div>
		<div class="box-body">
			<table class="table table-responsive table-bordered table-hover report_table" style="background:#fff; text-align:center; margin-bottom:0px;">
			<tr style="text-align:center; background-color:#3C8DBC; color:#fff; height:20px;">
				<td>Sl.No.</td>
				<td>Location Name</td>
                <td>Type</td>
				<td>Options</td>
			</tr>
            </table>
            <div style="height:300px; overflow:scroll; overflow-x:hidden; background-color:#fff;">
            <table class="table table-responsive table-bordered table-hover report_table" style="background:#fff; text-align:center; margin-bottom:0px;">
			<?php 
				$sel_floor = mysqli_query($conn,"SELECT * FROM `category`");
				$i=0;
				while($fetch_floor	=	mysqli_fetch_assoc($sel_floor)){
				$i++;
				?>
				<tr>
					<td><?php echo $i; ?>)</td>
					<td><?php echo ($fetch_floor['category_name']); ?></td>
                    <td><?php echo type_name($fetch_floor['parent']); ?></td>
					<td><a href="category?token=<?php echo $_SESSION['token']; ?>&cat_id=<?php echo $fetch_floor['cat_id']; ?>"><button type="button" class="btn btn-primary btn-xs"><i class="fa fa-edit"></i> Edit </button></a> | <a onClick="delete_floor(<?php echo $fetch_floor['cat_id']; ?>)"><button type="button" class="btn btn-primary btn-xs"><i class="fa fa-trash"></i> Delete</button></a></td>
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
 	function delete_floor(cat_id){
		if(confirm("Are you sure?")){
			location.replace("category?token=<?php echo $_SESSION['token']; ?>&cat_id="+cat_id+"&deletefloor");
		}
	}
 </script>
</body>
</html>
