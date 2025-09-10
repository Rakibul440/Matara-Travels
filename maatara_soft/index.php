<?php
	session_start();
	include "include/url-checker.php";
	include "include/connection.php";
	require "class/login.php";
	$login = new login();
	if(isset($_POST['login'])){
		if($expired==1){
			$_SESSION['warning'] = 1;
			$_SESSION['message'] = "Software has been expired! Please renew now...";
			header("Location: ".$_SERVER['HTTP_REFERER']."");
			die();
		}
		$uname 		= escape($_POST['username']);
		$pasw  		= escape($_POST['password']);
		$loginstat  = $login->get_login($conn,$uname,$pasw);
		
		if($loginstat[0]){
			
			$_SESSION['uname'] = $loginstat[1];
			$_SESSION['token'] = $loginstat[2];
			$_SESSION['utype'] = $loginstat[3];
			
			header("Location: dashboard.php?token=".$loginstat[2]."");
			die();
		}else{
			$_SESSION['warning'] = 1;
			$_SESSION['message'] = "Invalid username/Password";
			header("Location:index");
			die();	
		}
	}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo $company_name; ?> | Log in</title>
  <?php include 'include/link.php'; ?>
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo">
    <a href="index"><?php echo $company_name; ?></a>
  </div>
   <?php include "alerts.php"; ?>
  <!-- /.login-logo -->
  <div class="login-box-body">
    <p class="login-box-msg">Sign in to start your session</p>

    <form action="#" method="post">
      <div class="form-group has-feedback">
        <input type="text" autofocus id="username" name="username" value="" placeholder="Username" class="form-control">
        <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
      </div>
      <div class="form-group has-feedback">
        <input type="password"  id="password" name="password" value="" placeholder="Password" class="form-control">
        <span class="glyphicon glyphicon-lock form-control-feedback"></span>
      </div>
      <div class="row">
        <div class="col-xs-12" style="text-align:center;">
          <div class="checkbox icheck">
            <label>
              <button type="submit" name="login" class="btn btn-primary btn-block btn-flat">Sign In</button>
            </label>
          </div>
        </div>
        <!-- /.col -->
       
        <!-- /.col -->
      </div>
    </form>
   
  </div>
  <!-- /.login-box-body -->
</div>
<!-- /.login-box -->

<!-- jQuery 2.2.0 -->
<script src="plugins/jQuery/jQuery-2.2.0.min.js"></script>
<!-- Bootstrap 3.3.6 -->
<script src="bootstrap/js/bootstrap.min.js"></script>
<!-- iCheck -->
<script src="plugins/iCheck/icheck.min.js"></script>
<script>
  $(function () {
    $('input').iCheck({
      checkboxClass: 'icheckbox_square-blue',
      radioClass: 'iradio_square-blue',
      increaseArea: '20%' // optional
    });
  });
</script>
</body>
</html>
