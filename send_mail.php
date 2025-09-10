<?php include 'includes/function.php'?>
<?php 

    if(isset($_POST['send_mail'])) {
        $full_name    = $_POST['cx_name'];
        $email        = $_POST['cx_email'];
        $phone_number = $_POST['cx_phone'];
        $message      = $_POST['message'];
        $to           = "info@maataratravels.com";
        $subject      = "Maa Tara Travels Query";
        $reason       = "
<html>
<head>
<style>
table,td, th {
  border: 1px solid #000;
  padding: 8px;
}
table {
  border-collapse: collapse;
}
tr th{
     text-align:center;
}
tr:hover {background-color: #ddd;}

 th {
  padding-top: 12px;
  padding-bottom: 12px;
  text-align: left;
  background-color: #31B6F0;
  color: #fff;
}
td{
    text-align:center;
}
</style>
<title>Maa Tara Travels Query</title>
</head>
<body>
<table>
<tr>
     <th colspan='2'>Maa Tara Travels Query</th>
</tr>
<tr>
    <td>Full Name</td>
    <td>".$full_name."</td>
</tr>
<tr>
    <td>Phone Number</td>
    <td>".$phone_number."</td>
</tr>";
}
?>
<?php if($email!=''){
  $reason.="<tr>
    <td>Email Id</td>
    <td>".$email."</td>
</tr>"
?>
<?php }?>
<?php if($message!=''){
  $reason.="<tr>
    <td>Message</td>
    <td>".$message."</td>
</tr>"
?>
<?php }?>
</table>
</body>
</html>
<?php
send_email($to,$subject,$reason);
?>
<script>
  location.replace('thank-you.php');
</script>