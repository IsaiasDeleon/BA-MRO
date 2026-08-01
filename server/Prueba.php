<?php
require_once __DIR__ . '/config/Environment.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php';

// Configuración del servidor SMTP
$mail = new PHPMailer(true);
try {
    // Configuración del servidor
     $mail->isSMTP();
$mail->Host = env('MAIL_HOST', 'smtp.hostinger.com') ?? 'smtp.hostinger.com';
$mail->SMTPAuth = true;
$mail->Username = env('MAIL_USERNAME', '') ?? '';
$mail->Password = env('MAIL_PASSWORD', '') ?? '';
$mail->SMTPSecure = 'tls'; // Use 'tls' instead of 'ssl' for Outlook
$mail->Port = (int) (env('MAIL_PORT', '587') ?? '587');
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
