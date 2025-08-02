<?php
include_once('../Incl/dbconnection.php');
include_once('../Incl/session.php');
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';
//check if two password are the same


if ($_POST['password1'] == $_POST['password2']) {

    //lets check if the mail exit in the db---->SELECT
    //COUNT(*) can help to take a step
    $dbconnect = new dbconnection();
    $aantalgevonden =$dbconnect->checkEmailadres($_POST['email']);
    if ($aantalgevonden == 0){
        $gehashedpassword=password_hash($_POST['password2'],PASSWORD_DEFAULT);
        $userid=$dbconnect->insertUser($_POST['email'],$gehashedpassword);
        $verificationcode =$userid."ftsnt".substr($gehashedpassword,4,40);
        $mail = new PHPMailer(true);

        try {
            //Server settings
            //$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
            $mail->isSMTP();                                            //Send using SMTP
            $mail->Host       = 'smtp.ziggo.nl';                     //Set the SMTP server to send through
            $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
            $mail->Username   = 'reservation@ziggo.nl';                     //SMTP username
            $mail->Password   = 'BY@gyENh*Ntz2';                               //SMTP password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;         //Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
            $mail->Port       = 587;                                    //TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above

            //Recipients
            $mail->setFrom('reservation@ziggo.nl');
            //$mail->addAddress('joe@example.net', 'Joe User');     //Add a recipient
            $mail->addAddress($_POST['email']);               //Name is optional
            $mail->isHTML(true);                                  //Set email format to HTML
            $mail->Subject = "Activation email for your registration";
            $mail->Body    ="click here <a href='http://localhost/reservation/app/verification.php?id=".$verificationcode."'>this link</a> to active your account" ;
            //$mail->AltBody = 'This is the body in plain text for non-HTML mail clients';
            $mail->send();
            echo "Congratulation there is an verification  email send to your eamil. click in the verify me to success your registration";
        } catch (Exception $e) {
            header("Location:LogIn.php?verified=0");
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }

    }else{
        header("Location:signUp.php?error=2");
    }
} else{
    header("Location:signUp.php?error=1");
}

?>
