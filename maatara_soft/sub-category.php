<?php
	session_start();
	include "include/url-checker.php";
	include "include/connection.php";
	if(isset($_POST['add_floor'])){
		$category_name		=	escape($_POST['category_name']);
		if(isset($_POST['cat_id'])){
			$cat_id	=	escape($_POST['cat_id']);
		}
		if($cat_id!=''){
			//Updating Floor//
			$insert_floor	=	mysqli_query($conn,"UPDATE `category` SET `category_name`='$category_name' WHERE `cat_id`='$cat_id'");
		}else{
			//Adding Floor//
			$insert_floor	=	mysqli_query($conn,"INSERT INTO `category` (`category_name`) VALUES ('$category_name')");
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
		<div class="col-md-3"></div>
		<div class="col-md-6"><button type="button" onClick="history.back()" class="btn  btn-danger btn-sm"><i class="fa fa-mail-reply"></i> Back</button> <?php if($cat_id!=''){ ?> &nbsp; <a href="floor?token=<?php echo $_SESSION['token']; ?>"><button type="button" class="btn btn-primary btn-sm"><i class="fa fa-plus-circle"></i> Add Category</button></a> <?php } ?></div>
		<br>
		<h3 style=" clear:both; text-align:center;">Category Master</h3>
		<form name="category_add" action="#" method="post">
			<div class="col-md-3"></div>
			<?php 
				if($cat_id!=''){
				$sel_floor	=	mysqli_fetch_assoc(mysqli_query($conn,"SELECT `category_name` FROM `category` WHERE `cat_id`='$cat_id'"));
			?>
			<input type="hidden" name="cat_id" value="<?php echo $cat_id; ?>">
			<?php } ?>
			<div class="col-md-4">
              <div class="form-group">
			  <strong><?php if($cat_id!=''){ echo "Edit"; }else{ echo "Add"; } ?> Category Name <sup>*</sup></strong>
                <input required type="text" placeholder="New Category Name" name="category_name" value="<?php if($cat_id!=''){ echo $sel_floor['category_name']; } ?>" class="form-control">               
              </div>
		</div>
			<div class="col-md-4">
              <div class="form-group">
			  	<br>
			  	<button name="add_floor" class="btn btn-primary btn-sm"><i class="fa fa-plus-circle"></i> <?php if($cat_id!=''){ echo "Edit"; }else{ echo "Add"; } ?> Category</button>              
              </div>
		</div>
		</form>
		<div style="clear:both;"></div>
		<div class="col-md-3"></div>
		<div class="col-md-6">
		<div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">LIST OF Sub-CATEGORY</h3>
            </div>
		<div class="box-body">
			<table class="table table-striped table-hover">
			<tr>
				<th>Sl.No.</th>
				<th>Category Name</th>
				<th>Options</th>
			</tr>
			<?php 
				$sel_floor = mysqli_query($conn,"SELECT * FROM `category`");
				$i=0;
				while($fetch_floor	=	mysqli_fetch_assoc($sel_floor)){
				$i++;
				?>
				<tr>
					<td><?php echo $i; ?>)</td>
					<td><?php echo ($fetch_floor['category_name']); ?></td>
					<td><a href="category?token=<?php echo $_SESSION['token']; ?>&cat_id=<?php echo $fetch_floor['cat_id']; ?>"><button type="button" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i> Edit </button></a> | <a onClick="delete_floor(<?php echo $fetch_floor['cat_id']; ?>)"><button type="button" class="btn btn-primary btn-sm"><i class="fa fa-trash"></i> Delete</button></a></td>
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
