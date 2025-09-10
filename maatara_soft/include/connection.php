<?php
	if(isset($dir)){
		require $dir."/class/connector.php";
		include $dir."/include/function.php";
		include $dir."/include/common-function.php";
	}else{
		require "class/connector.php";
		include "include/function.php";
		include "include/common-function.php";
	}
	date_default_timezone_set("Asia/Kolkata");
	$conn = conn();
	global $conn;
	$sel_company_details = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `company_setup` WHERE `id`='1'"));
	$cdate				 = date("Y-m-d");
	$company_name		 = $sel_company_details['company_name'];
	$expired			 = 0;
	$alert				 = 0;
	$date1				 =	date_create($cdate);
	$date2				 =	date_create($sel_company_details['expiry_date']);
	$diff				 =	date_diff($date1,$date2);
	$days_left 			 =	$diff->format("%a");
	if($days_left<30){
		$alert		  =		1;
	}
	if(strtotime($cdate) > strtotime($sel_company_details['expiry_date'])){
		$expired		=	1;
	}
?>