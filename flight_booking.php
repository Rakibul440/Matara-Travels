<?php
	include "dir.php";
	include $dir."/include/connection.php";
	if(isset($_POST['flight_bookings'])){
		$cx_name            = $_POST['cx_name'];
		$cx_phone           = $_POST['cx_phone'];
		$destination 		= $_POST['destination'];
		$flying_to 			= $_POST['flying_to'];
		$check_in 			= $_POST['check_in'];
		$peoples_count 		= $_POST['peoples_count'];
		$type   			= $_POST['type'];
		$qury_date  		= date("Y-m-d");
		$query 		= mysqli_query($conn,"INSERT INTO `flight_bookings`(`cx_name`,`cx_phone`,`destination`, `check_in`, `peoples_count`, `flying_to`, `type`,`enquiry_date`) VALUES ('$cx_name','$cx_phone','$destination','$check_in','$peoples_count','$flying_to','$type', '$qury_date')");
		header("Location: thank-you.php?&query=1");
		die();
	}
	if(isset($_POST['tour_bookings'])){
		$cx_name            = $_POST['cx_name'];
		$cx_phone           = $_POST['cx_phone'];
		$destination 		= $_POST['destination'];
		$check_out 			= $_POST['check_out'];
		$check_in 			= $_POST['check_in'];
		$peoples_count 		= $_POST['peoples_count'];
		$type   			= $_POST['type'];
		$qury_date  		= date("Y-m-d");
		$query 		= mysqli_query($conn,"INSERT INTO `flight_bookings`(`cx_name`,`cx_phone`,`destination`, `check_in`, `peoples_count`, `check_out`, `type`,`enquiry_date`) VALUES ('$cx_name','$cx_phone','$destination','$check_in','$peoples_count','$check_out','$type', '$qury_date')");
		header("Location: thank-you.php?&query=1");
		die();
	}
	if(isset($_POST['cab_bookings'])){
		$cx_name            = $_POST['cx_name'];
		$cx_phone           = $_POST['cx_phone'];
		$destination 		= $_POST['destination'];
		$check_in 			= $_POST['check_in'];
		$peoples_count 		= $_POST['peoples_count'];
		$type   			= $_POST['type'];
		$qury_date  		= date("Y-m-d");
		$query 		= mysqli_query($conn,"INSERT INTO `flight_bookings`(`cx_name`,`cx_phone`,`destination`, `check_in`, `peoples_count`, `type`,`enquiry_date`) VALUES ('$cx_name','$cx_phone','$destination','$check_in','$peoples_count','$type', '$qury_date')");
		header("Location: thank-you.php?&query=1");
		die();
	}
	if(isset($_POST['hotel_bookings'])){
		$cx_name            = $_POST['cx_name'];
		$cx_phone           = $_POST['cx_phone'];
		$destination 		= $_POST['destination'];
		$check_in 			= $_POST['check_in'];
		$check_out 			= $_POST['check_out'];
		$peoples_count      = $_POST['peoples_count'];
		$rooms_count 		= $_POST['rooms_count'];
		$type   			= $_POST['type'];
		$qury_date  		= date("Y-m-d");
		$query 		= mysqli_query($conn,"INSERT INTO `flight_bookings`(`cx_name`,`cx_phone`,`destination`, `check_in`,`check_out`, `peoples_count`,`rooms_count`, `type`,`enquiry_date`) VALUES ('$cx_name','$cx_phone','$destination','$check_in','$check_out','$peoples_count','$rooms_count','$type', '$qury_date')");
		header("Location: thank-you.php?&query=1");
		die();
	}
	if(isset($_POST['flight_fixed'])){
		$cx_name            = $_POST['cx_name'];
		$cx_phone           = $_POST['cx_phone'];
		// $destination 		= $_POST['destination'];
		$check_in 			= $_POST['check_in'];
		// $check_out 			= $_POST['check_out'];
		$peoples_count      = $_POST['peoples_count'];
		// $rooms_count 		= $_POST['rooms_count'];
		$type   			= 5;
		$qury_date  		= date("Y-m-d");
		$fid 				= $_POST['f_to'];
		// echo "INSERT INTO `flight_bookings`(`cx_name`,`cx_phone`, `check_in`, `peoples_count`, `type`,`enquiry_date`,`fixed_flight_id`) VALUES ('$cx_name','$cx_phone','$check_in','$peoples_count','$rooms_count','$type', '$qury_date','$fid')";
		// die();
		$query 		= mysqli_query($conn,"INSERT INTO `flight_bookings`(`cx_name`,`cx_phone`, `check_in`, `peoples_count`, `type`,`enquiry_date`,`fixed_flight_id`) VALUES ('$cx_name','$cx_phone','$check_in','$peoples_count','$type', '$qury_date','$fid')");
		header("Location: thank-you.php?&query=1");
		die();
	}
?>