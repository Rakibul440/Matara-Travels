<?php
	session_start();
	include "include/url-checker.php";
	include "include/connection.php";
	$dynamic_page = "flight_list.php";
	if(gisset('del_destination')){
		$del_destination = get('desti_id');
		$del_details = q("UPDATE `flight` SET `is_delete`='1' WHERE `fid`='".$del_destination."'");
		success("Destination has been deleted!");
		redirect("");
		die();
	}
?>
<!DOCTYPE html>
<html>
<head> 
  <title><?php echo $company_name; ?> | Flight List</title>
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
	        <li class="active">Flight List</li>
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
		               <i class="fa fa-plus-circle"></i> Flight List
		            </div>
		            <div class="panel-body">
		               <table class="table table-striped table-hover" style="text-align:center;">
		                  <tr style="text-align:center;">
		                     <th style="text-align:center;">Sl.No.</th>
		                     <th style="text-align:center;">From</th>	
		                     <th style="text-align: center;">TO</th>							
		                     <th style="text-align:center;">Options</th>
		                  </tr>
		                  <?php 
                                 $i=0;
                                    $dealer_query = "SELECT * FROM `flight` WHERE `is_delete`='0'";
                                    $per_page      = 20;
                                    $seltransac    = mysqli_query($conn,$dealer_query);
                                    $pg_count      = mysqli_num_rows($seltransac);
                                    $pages         = ceil($pg_count/$per_page);
                                    $page          = (isset($_GET['page'])) ? (int)$_GET['page'] : 1; 
                                    $start         = ($page-1) * $per_page;
                                    $dealer_query .= " ORDER BY f_from ASC LIMIT $start,$per_page";
                                    $dealer_query  = mysqli_query($conn,$dealer_query);
                                    while ($fetch_cat=mysqli_fetch_assoc($dealer_query)){
                                    $i++;
                                      ?>
		                  <tr>
		                     <td><?php echo ($per_page*($page-1))+$i;?>)</td>
		                     <td><?php echo $fetch_cat['f_from']; ?></td>	
		                     <td><?php echo $fetch_cat['f_to']; ?></td>	
		                     <td>
		                     	<a href="add_flight?token=<?php echo sess('token'); ?>&edit_id=<?php echo $fetch_cat['fid']; ?>"><button type="button" class="btn btn-primary btn-xs"><?php fw('edit'); ?> Edit</button></a>
		                       <button onclick="delete_flight(<?php echo $fetch_cat['fid']; ?>)" type="button" class="btn btn-danger btn-xs"><?php fw('remove'); ?> Delete</button>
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
 function delete_flight(ID){
 	if(confirm("Are you sure?")){
 		location.replace("flight_list?token=<?php echo sess('token'); ?>&desti_id="+ID+"&del_destination");
 	}
 }
</script>
</body>
</html>
