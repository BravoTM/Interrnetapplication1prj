<?php
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
 echo "Stage 0: Initializing vendor...<br>";
//Load Composer's autoloader (created by composer, not included with PHPMailer)
require 'vendor/autoload.php';

//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
     echo "Stage 1: Initializing mailer...<br>";
    //Server settings

   $mail->SMTPDebug = SMTP::DEBUG_SERVER;
    $mail->Debugoutput = function($str, $level) { echo "Debug level $level; message: $str<br>"; };                    //Enable verbose debug output
    $mail->isSMTP();   
    echo "Stage 2: Set to use SMTP...<br>";                                         //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';   
    echo "Stage 3: Host set...<br>";                  //Set the SMTP server to send through
    $mail->SMTPAuth   = true;     
    echo "Stage 4: SMTPAuth enabled...<br>";                              //Enable SMTP authentication
    $mail->Username   = 'bra81730@gmail.com';                     //SMTP username
   echo "Stage 5: Username set...<br>";
    $mail->Password   = 'lpph kszt bhks ufxt';                               //SMTP password
  $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;        //Enable implicit TLS encryption
    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom('alpha.njihia@strathmore.edu', 'Alpha Bravo');
    $mail->addAddress('ba81730@gmail.com', 'Alpha Bravo');     //Add a recipient
    //$mail->addAddress('ellen@example.com');               //Name is optional
    //$mail->addReplyTo('info@example.com', 'Information');
    //$mail->addCC('cc@example.com');
    //$mail->addBCC('bcc@example.com');

    //Attachments
   // $mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
   // $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'Welcome to ICS C Community';
    $mail->Body    = 'This is a new semester.<b>Let\'s make the most of it</b>';
    //$mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

    $mail->send();
    echo 'Message has been sent';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}