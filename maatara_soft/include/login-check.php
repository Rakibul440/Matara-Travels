<?php 
	
	if(isset($_SESSION['uname']) && isset($_SESSION['token']))
	{
		
	}else{
		$_SESSION['warning'] =  1;
		$_SESSION['message'] = 	"You must login to access the page!";

		if(isset($_SESSION['uname'])){
			unset($_SESSION['uname']);
		}
		if(isset($_SESSION['token'])){
			unset($_SESSION['token']);
		}
		header("Location: index");
		die();
	}
	
	if(!isset($_GET['token'])){
		
		$_SESSION['warning'] =  1;
		$_SESSION['message'] = 	"Missing token please Login to continue!";
		if(isset($_SESSION['uname'])){
			unset($_SESSION['uname']);
		}
		if(isset($_SESSION['token'])){
			unset($_SESSION['token']);
		}
		if(isset($_SESSION['utype'])){
			
				$page = "index";
		}else{
			$page = "index";
		}
		header("Location: ".$page."");
		die();
	}else{
		if($_GET['token']==$_SESSION['token']){
			
		}else{
			$_SESSION['warning'] =  1;
			$_SESSION['message'] = 	"Invalid Token please Login to continue!";
			if(isset($_SESSION['uname'])){
				unset($_SESSION['uname']);
			}
			if(isset($_SESSION['token'])){
				unset($_SESSION['token']);
			}
		if(isset($_SESSION['utype'])){
			
				$page = "index";
		}else{
			$page = "index";
		}
		header("Location: ".$page."");
		die();
			}
	}
?>