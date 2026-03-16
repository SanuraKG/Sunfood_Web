<?php

include "SMTP.php";
include "Exception.php";
include "PHPMailer.php";

use PHPMailer\PHPMailer\PHPMailer;

$name = $_POST["sn"];
$email = $_POST["e"];
$subject = $_POST["sub"];
$msg = $_POST["m1"];

$mail = new PHPMailer;
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'info.skgthegreat@gmail.com';
$mail->Password = 'xuobgfkdwhxkxoda';
$mail->SMTPSecure = 'ssl';
$mail->Port = 465;

$mail->setFrom('info.skgthegreat@gmail.com', 'Portfolio Contact Form');
$mail->addReplyTo($email, $name); 
$mail->addAddress('info.skgthegreat@gmail.com');

$mail->isHTML(true);
$mail->Subject = $subject;
$bodyContent = '
<style>
.msgbar{

}
</style>




<div class="msgbar">Message from Contact Form</h4> ';
$bodyContent .= "<p><strong>Name:</strong> " . $name . "</p>";
$bodyContent .= "<p><strong>Email:</strong> " . $email . "</p>";
$bodyContent .= "<p><strong>Subject:</strong> " . $subject . "</p>";
$bodyContent .= "<p><strong>Message:</strong><br>" . $msg . "</p>";
$mail->Body = $bodyContent;

if (!$mail->send()) {
    echo "Send Failed: " . $mail->ErrorInfo;
} else {
    echo "Email Sent Successfully!";
}
?>