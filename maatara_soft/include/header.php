<header class="main-header">
    <!-- Logo -->
    <a href="dashboard?token=<?php echo $_SESSION['token']; ?>" class="logo">
      <!-- mini logo for sidebar mini 50x50 pixels -->
      <span class="logo-mini"><b>D</b>B</span>
      <!-- logo for regular state and mobile devices -->
      <span class="logo-lg"><?php echo $company_name; ?></span>
    </a>
    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar navbar-static-top">
      <!-- Sidebar toggle button-->
      <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
        <span class="sr-only">Toggle navigation</span>
      </a>
	  <div style="line-height:50px; color:#fff; font-weight:600; float:right; margin-right:10px;"><?php  $_SESSION['utype']='admin' ?>
      <div class="navbar-custom-menu">
        
      </div>

    </nav>
	<?php 
		if($alert==1){
	?>
	<div class="alert alert-danger fade in">
		<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
		<i class="glyphicon glyphicon-exclamation-sign"></i>
		Please renew your software, Expiration Date is : <?php echo date_for_user($sel_company_details['expiry_date']); ?>
	</div>
	<?php } ?>
  </header>
  