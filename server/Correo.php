<?php
//Get conection

  require_once ($_SERVER['DOCUMENT_ROOT']."/Server/Conection.php");
  require '../vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Configuración del servidor SMTP
$mail = new PHPMailer(true);
$query = mysqli_query(conecta(),"SELECT articulos.img, articulos.descripcion, articulos.monto, articulos.montoOferta,articulos.empresa, articulos.Oferta, usuarios.Nombre, usuarios.Correo from articulos, usuarios where articulos.id =".$_GET["IP"]." and usuarios.id = ".$_GET["IU"]);
$IPEN = base64_encode($_GET["IP"]);
$IUEN = base64_encode($_GET["IU"]);
$PRE = base64_encode($_GET["Oferta"]);
while ($row = mysqli_fetch_assoc($query)) {
    $img = $row['img'];
    if (empty($img)) {
        $img = 'https://ba-mro.mx/Server/Images/Box.jpg'; // Establecer una ruta de imagen por defecto
    } else {
        $images = explode(',', $img); // Dividir el valor por comas
        $img = reset($images); // Obtener el primer elemento del arreglo
        $img = "https://ba-mro.mx/Server/Images/".$img;
    }
if($row['empresa'] == "Badger"){
    $email1= 'ventas@ba-mro.mx';
    $proveedor = "BADGER AUTOMATION";
}else{
    $email1= 'ventas@ba-mro.mx';
    $proveedor = "APLINTEC";
}
    
    
$to = $email1;
$subject = 'Oferta de producto';
$message = '
    <html>
                <head>
                    <style>
                        .conetenedor{
                            width: 80%;
                            margin-left:10%;
                            height:60%
                        }
                        h1{
                            width:100%; text-align:center; background:#221e1d; color:#fff
                        }
                        
                        .texto{
                            font-weight:400; width:80%; margin-left:10%; color:#000
                        }
                        .tdImagen{
                            width:40%; text-align:right;
                        }
                        .tdTexto{
                            padding-top: 10px;
                            padding-left: 10px;
                            width:57%;
                        }
                        .acomodo{
                            display: flex;
                        }
                        
                        @media (max-width: 1024px) {
                            .conetenedor{
                                width: 100%;
                            }
                            .texto{
                                width:90%;  font-size:18px
                            }
                            .tdImagen{
                                width:100%; text-align:center
                            }
                            .tdTexto{
                                width:100%
                            }
                            .acomodo{
                                display: block;
                            }
                        }
                    </style>
                </head>
                <body>
                    <div style="width:100%;">
                        <div class="conetenedor">
                            <h1 >Market place <b style="color:#F1C40F">B</b><b style="color:#2980B9">A</b></h1>
                            <h2 class="texto"> Buen día proveedor <b>BADGER AUTOMATION</b> tiene una nueva oferta del usuario: <b> '.$row['Nombre'].' </b> correo: <b> '.$row['Correo'].' </b>  sobre el producto <b>'.$row['descripcion'].'</b> </h2>
                            <div class="acomodo">
                                <div class="tdImagen">
                                    <img src="'.$img.'"style="width:220px;"/>
                                </div>
                                <div class="tdTexto">
                                    <h3>Precio inicial: <b style="color:#2980B9">$'.$row['monto'].' MXN</b></h3>
                                    <h3>Precio ofertado: <b style="color:#27AE60">$'.$_GET["Oferta"].' MXN </b></h3>
                                    <a style="padding:10px; font-size:18px; margin:5px; background:#212529; color:#fff; border:none; border-radius:5px; text-decoration:none" href="https://ba-mro.mx/Server/CorreoAceptarOferta.php?IP='.$IPEN.'&IU='.$IUEN.'&Pre='.$PRE.'"> Aceptar oferta</a>
                                    <a style="padding:10px; font-size:18px; margin:5px; background:#565e64; color:#fff; border:none; border-radius:5px; text-decoration:none" href="https://ba-mro.mx/Server/ContraO.php?IP='.$IPEN.'&IU='.$IUEN.'"> Hacer contra oferta </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </body>
            </html>
    
    ';

    // Configuración del servidor
     $mail->isSMTP();
$mail->Host = env('MAIL_HOST', 'smtp.hostinger.com') ?? 'smtp.hostinger.com';
$mail->SMTPAuth = true;
$mail->Username = env('MAIL_USERNAME', '') ?? '';
$mail->Password = env('MAIL_PASSWORD', '') ?? '';
$mail->SMTPSecure = 'tls'; // Use 'tls' instead of 'ssl' for Outlook
$mail->Port = (int) (env('MAIL_PORT', '587') ?? '587');
$mail->isHTML(true);
$mail->CharSet = 'UTF-8';

// Configuración del correo
$mail->setFrom('info@ba-mro.mx', 'Oferta');
 $mail->addAddress($to, 'Proveedor');
$mail->Subject = $subject;
$mail->Body    = $message;

// Enviar el correo
$mail->send();
    echo '<script>
            window.close();
        </script>';


}
 
?>
