<?php
	session_start();
	include "include/url-checker.php";
	include "include/connection.php";
	$dynamic_page = "destination-list.php";
	if(gisset('del_destination')){
		$del_destination = get('desti_id');
		$sel_des = q("SELECT * FROM `destinations` WHERE `did`='".$del_destination."'");
		while($fetch_des = f($sel_des)){
			if($fetch_des['home_img']!=''){
				unlink("../file_store/products/deatination_home_img/".$fetch_des['home_img']);
			}
		}
		$del_details = q("DELETE FROM `destinations` WHERE `did`='".$del_destination."'");
		$sel_des_img = q("SELECT * FROM `destination_para` WHERE `des_id`='".$del_destination."'");
		while($fetch_des_img = f($sel_des_img)){
			if($fetch_des_img['image_link']!=''){
				unlink("../destination-img/".$fetch_des_img['image_link']);
				unlink("../destination-img/".$fetch_des_img['img2']);
			}
		}
		$del_details_para = q("DELETE FROM `destination_para` WHERE `des_id`='".$del_destination."'");
		success("Destination has been deleted!");
		redirect("");
		die();
	}
?>
<!DOCTYPE html>
<html>
<head> 
  <title><?php echo $company_name; ?> | Destination List</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
 <?php include 'include/link.php'; ?>
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">
  <?php include 'include/header.php'; ?>
 <?php include 'include/menu.php'; ?>
  <div class="content-wrapper">
		<?php include "alerts.php"; ?>
	    <section class="content-header">     
	      <ol class="breadcrumb">
	        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
	        <li class="active">User List</li>
	      </ol>
	    </section>
		<div style="clear:both;">&nbsp;</div>
		<div class="row">
		   <div class="container">
		      <div class="col-md-6"><button type="button" onClick="history.back()" class="btn  btn-danger btn-sm"><i class="fa fa-mail-reply"></i> Back</button> </div>
		      <br><br>
		      <div style="clear:both;"></div>
		      <div class="col-md-10 col-md-offset-1">
		         <div class="panel panel-primary">
		            <div class="panel-heading">
		               <i class="fa fa-plus-circle"></i> Destination List
		            </div>
		            <div class="panel-body">
		               <table class="table table-striped table-hover" style="text-align:center;">
		                  <tr style="text-align:center;">
		                     <th style="text-align:center;">Sl.No.</th>
		                     <th style="text-align:center;">Destination Name</th>	
		                     <th style="text-align: center;">Is Popular Destinations?</th>							
		                     <th style="text-align:center;">Options</th>
		                  </tr>
		                  <?php 
                                 $i=0;
                                    $dealer_query = "SELECT * FROM `destinations` WHERE `did`>'0'";
                                    $per_page      = 10;
                                    $seltransac    = mysqli_query($conn,$dealer_query);
                                    $pg_count      = mysqli_num_rows($seltransac);
                                    $pages         = ceil($pg_count/$per_page);
                                    $page          = (isset($_GET['page'])) ? (int)$_GET['page'] : 1; 
                                    $start         = ($page-1) * $per_page;
                                    $dealer_query .= " ORDER BY did DESC LIMIT $start,$per_page";
                                    $dealer_query  = mysqli_query($conn,$dealer_query);
                                    while ($fetch_cat=mysqli_fetch_assoc($dealer_query)){
                                    $i++;
                                      ?>
		                  <tr>
		                     <td><?php echo ($per_page*($page-1))+$i;?>)</td>
		                     <td><?php echo $fetch_cat['desti_name']; ?></td>	
		                     <td>
		                     	<?php if($fetch_cat['is_popular'] == 1){?>
		                     	 Yes
		                     	<?php }elseif($fetch_cat['is_popular'] ==2 ){?>
		                     		No
		                     	<?php }?>
		                     </td>	
		                     <td>
		                        <button onclick="delete_destination(<?php echo $fetch_cat['did']; ?>)" type="button" class="btn btn-danger btn-xs"><?php fw('remove'); ?> Delete</button>
		                        <a href="add-destination?token=<?php echo sess('token'); ?>&edit_id=<?php echo $fetch_cat['did']; ?>"><button type="button" class="btn btn-primary btn-xs"><?php fw('edit'); ?> Edit</button></a>
		                     </td>
		                  </tr>
		                  <?php
		                     }
		                     ?>
		               </table>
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
  <div class="control-sidebar-bg"></div>
 <?php include 'include/footer.php'; ?>
<script type="text/javascript">
 function delete_destination(ID){
 	if(confirm("Are you sure?")){
 		location.replace("destination-list?token=<?php echo sess('token'); ?>&desti_id="+ID+"&del_destination");
 	}
 }
</script>
</body>
</html>
