<?php
	session_start();
	include "include/url-checker.php";
	include "include/connection.php";
	
	
?>
<!DOCTYPE html>
<html>
<head>
  <title><?php echo $company_name; ?> | Dashboard</title>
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
        <li class="active">Dashboard</li>
      </ol>
    </section>
	<div style="clear:both;">&nbsp;</div>
	<div style="clear:both;">&nbsp;</div>
     <div class="row" style="margin-left:10px;">
        
        <div class="col-md-3 col-sm-6 col-xs-12">
          
          <!-- /.info-box -->
        </div>
        <div class="col-md-11 col-sm-11 col-xs-11">
          <div class="form-group">
		   
          </div>
          <!-- /.info-box -->
        </div>
      </div>
   
	
    <!-- Main content -->
    
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <footer class="main-footer">
    <div class="pull-right hidden-xs">
      <b></b> 
    </div>
    <strong>Copyright &copy; 2021. All rights reserved.
  </footer>


</div>

  <!-- Control Sidebar -->
  
  
  <div class="control-sidebar-bg"></div>
 <?php include 'include/footer.php'?>
 <script type="text/javascript">
 $('.date-picker').datepicker({
      autoclose: true
    });
	
	$(document).ready(function(){
    $('[data-toggle="popover"]').popover(); 
});
</script>
</body>
</html>
