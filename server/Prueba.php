<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php';

// Configuración del servidor SMTP
$mail = new PHPMailer(true);
try {
    // Configuración del servidor
     $mail->isSMTP();
$mail->Host = 'smtp.hostinger.com'; // Outlook SMTP server
$mail->SMTPAuth = true;
$mail->Username = 'info@ba-mro.mx'; // Your Outlook email address
$mail->Password = 'Badger2015$'; // Your Outlook email password
$mail->SMTPSecure = 'tls'; // Use 'tls' instead of 'ssl' for Outlook
$mail->Port = 587;
$mail->SMTPDebug = 2;
   // Configuración del correo
    $mail->setFrom('info@ba-mro.mx', 'Reporte de retardos');
    //$mail->addAddress('vallejo@badgerautomation.com', 'Administrador');
    //$mail->addAddress('rh@badgerautomation.com', 'Administrador');
     $mail->addAddress('deleon@badgerautomation.com', 'Administrador');
    $mail->Subject = 'Reporte de Retardos y Días Trabajados';
    $mail->Body    = '¡Hola! Este es un correo de prueba enviado con PHPMailer.';

    // Enviar el correo
    $mail->send();
    echo 'El correo se envió correctamente.';
} catch (Exception $e) {
    echo 'Error al enviar el correo: ', $mail->ErrorInfo;
}
?>
