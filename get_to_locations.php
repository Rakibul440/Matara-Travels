<?php
	$conn = mysqli_connect("localhost","u442385118_maatara","84ffkn9]B","u442385118_maatara");
	$from = $_GET['id'];
   	$data = mysqli_query($conn,"SELECT * FROM `flight` WHERE `is_delete`='0' AND `f_from`='$from' GROUP BY `f_to`");
   	$array = array();
  	while ($row = mysqli_fetch_assoc($data)) {
     	$array[$row['fid']] = $row['f_to'];
  	}
  	echo json_encode($array); 
?>