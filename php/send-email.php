<?php
use PHPMailer\PHPMailer\{PHPMailer,SMTP,Exception};

require '../phpmailer/src/PHPMailer.php';
require '../phpmailer/src/SMTP.php';
require '../phpmailer/src/Exception.php';

//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;  //SMTP::DEBUG_OFF;                    //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'cristhiang181998@gmail.com';                     //SMTP username
    $mail->Password   = '1105275497';                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom('cristhiang181998@gmail.com', 'MyProyects');
    $mail->addAddress('cristhian.giron@unl.edu.ec', 'Joe User');     //Add a recipient

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'Detalles de transaccion';
    $cuerpo='<h4>Cracias por su donacion</h4>';
    $cuerpo.='<p>El id de su transaccion es: '.$id_transaccion.'</p>';
    $mail->Body    = utf8_decode($cuerpo);
    $mail->AltBody = 'Le eviamos los detalles';
    $mail->setLanguage('es','../phpmailer/languaje/phpmailer.lang-es.php');
    $mail->send();
} catch (Exception $e) {
    echo "Error de envio: {$mail->ErrorInfo}";
}
?>