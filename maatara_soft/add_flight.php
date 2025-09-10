<?php
	session_start();
	include "include/url-checker.php";
	include "include/connection.php";
	include "include/login-check.php";
	include "class/token.php";
	$token = new token ();
	if(pisset('add_destination')){
		if($token->validate2()){
			//Inserting destination//
			$table 			  = "flight";
			$values['f_from'] = post('f_from');
			$values['f_to'] = post('f_to');
			if(pisset('flight_id')){
				$destination_id = post('flight_id');
				$update_details = q("UPDATE $table SET `f_from`='".$values['f_from']."',`f_to`='".$values['f_to']."' WHERE `fid`='".$destination_id."'");
				if($update_details){					
					redirect("flight_list?token=".sess('token')."");
					die();
				}
			}else{
				$insert_desti 	  = insert($table,$values);
				if($insert_desti){
					$destination_id   = mysqli_insert_id($conn);
					redirect("flight_list?token=".sess('token')."");
					die();
				}else{
					warning("Something went wrong!");
					redirect("");
					die();
				}
			}
		}
	}
	$destination_id   = "";
	$is_edit 		  = 0;
	$f_from = "";
	$f_to           = "";
	if(gisset('edit_id')){
		$destination_id = get('edit_id');
		$is_edit        = 1;
		$get_destination = qf("SELECT * FROM `flight` WHERE `fid`='".$destination_id."'");
		$f_from = $get_destination['f_from'];
		$f_to          = $get_destination['f_to'];
	}
?>
<!DOCTYPE html>
<html>
<head>
  <title><?php echo $company_name;?> | Add Flight</title>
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
        <li class="active">Add Flight</li>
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
                            <i class="fa fa-plus-circle"></i> Add Flight
                        </div>
                        <div class="panel-body">
						<form method="post" enctype="multipart/form-data">
						<?php $token->outputtoken(); ?>
						<?php 
							if($is_edit==1){
								?>
								<input type="hidden" name="old_img_name" value="<?php echo $home_img?>">
							<input type="hidden" name="flight_id" value="<?php echo get('edit_id'); ?>">
							<?php }?>
                <table class="table table-striped" >
			  					<tr>
			  						<td><strong>Flight From</strong></td>
			  						<td><input value="<?php echo $f_from; ?>" type="text" name="f_from" class="form-control" placeholder="Flight From" autocomplete="off"  required></td>
			  					</tr>
			  					<tr>
			  						<td><strong>Flight to</strong></td>
			  						<td>
			  							<input type="text" placeholder="Flight to" value="<?php echo $f_to; ?>" name="f_to" class="form-control" autocomplete="off" required>
			  						</td>
			  					</tr>
								<tr>
									<td></td>
									<td><button class="btn btn-primary" type="submit" name="add_destination">Proceed</button></td>
								</tr>
						  </table>
			  			</form>
                        </div>
                      
                    </div>
                </div>
              
            </div>
    </section>
  </div>
  <footer class="main-footer">
    <div class="pull-right hidden-xs">
      <b></b> 
    </div>
    <strong>Copyright &copy; 2016-2017.</strong>All rights reserved.
  </footer>
</div>
  <div class="control-sidebar-bg"></div>
 <?php include 'include/footer.php'; ?>
  <script src="ckeditor/ckeditor.js"></script>
  <script type="text/javascript">
  	function open_img(is_popular){
       var p_type = is_popular;
       if(p_type == '1' || $is_popular == '1'){
          $('.home_img').show();
       }else{
         $('.home_img').hide();
       }
    }
  </script>
</body>
</html>
