<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
//Function for SQL Injection//
function send_email($to,$subject,$reason){

require 'mailer/src/Exception.php';
require 'mailer/src/PHPMailer.php';
require 'mailer/src/SMTP.php';


//SMTP needs accurate times, and the PHP time zone MUST be set
//This should be done in your php.ini, but this is how to do it if you don't have access to that

//Create a new PHPMailer instance
$mail = new PHPMailer();
try {

//Tell PHPMailer to use SMTP
/* SMTP configuration */

    $mail->isSMTP();
    $mail->Host     = 'smtp.hostinger.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'noreply@maataratravels.com';
    $mail->Password = 'NoreplyMaa@321';
    $mail->SMTPSecure = 'ssl';
    $mail->Port     = 465;
   
    $mail->setFrom('noreply@maataratravels.com', 'Maa Tara Travels');
    $mail->addReplyTo('noreply@maataratravels.com', 'Maa Tara Travels');
   
   	$filter_email = explode(",",$to);
   	foreach($filter_email AS $email){
    	/* Add a recipient */
    	$mail->addAddress($email);
	}

    /* Add cc or bcc */
    /* Email subject */
    $mail->Subject = $subject;
   
    /* Set email format to HTML */
    $mail->isHTML(true);
    $mail->Body = $reason;
        /* Send email */
     $mail->send();
     } catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
}
?>
