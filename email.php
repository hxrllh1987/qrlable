<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require './emailsrc/Exception.php';
require './emailsrc/PHPMailer.php';
require './emailsrc/SMTP.php';

//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

$message='Client:'.$_COOKIE['client'].'<br>';
$message.='Project:'.$_COOKIE['num'].' - '.$_COOKIE['name'].'<br>';
if(isset($_COOKIE['stage']))$message.='Stage:'.$_COOKIE['stage'].'<br>';
$message.='Mark:'.$_COOKIE['mark'].'<br>';
if (strpos($_GET['host'], 'ruiqiss') !== false) $_GET['host'].='/qr';
$url = 'https://'.$_GET['host'].'/'.$_GET['search'];
$message.='Link:'.$url;

try {
    //Server settings
    $mail->SMTPDebug = 0;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.exmail.qq.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'jl@ruiqiss.com';                     //SMTP username
    $mail->Password   = 'Jackielu@1987';                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom('jl@ruiqiss.com', $_GET['user']);
    $mail->addAddress('jeremy@ruiqiss.com');               //Name is optional

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'Miss Dimension';
    $mail->Body    = $message;

    $mail->send();
    echo 'Message has been sent';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
