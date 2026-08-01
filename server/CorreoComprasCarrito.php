<?php
require_once ($_SERVER['DOCUMENT_ROOT']."/Server/Conection.php");
require '../vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Configuración del servidor SMTP
$mail = new PHPMailer(true);
$mail2 = new PHPMailer(true);
$IP = $_GET["IP"];
$IU = $_GET["IU"];
$Can = $_GET["cantidades"];

$Telefono = $_GET["Telefono"];
$direccion = $_GET["direccion"];
$CP = $_GET["CP"];
$estado = $_GET["estado"];
$municipio = $_GET["municipio"];
$latitude = $_GET["latitude"];
$longitude = $_GET["longitude"];
// Convertir la cadena en un array utilizando la coma (",") como delimitador
$array = explode(",", $Can);

$Name = "";
$Email = "";

$query = mysqli_query(conecta(),"SELECT * from usuarios where id =".$IU);
while ($row = mysqli_fetch_assoc($query)) {
    $Name = $row['Nombre'];
    $Email = $row['Correo'];
    $to = $Email;
    $subject = 'Articulo comprado';
   $message = '
  <!DOCTYPE html>
    <html>
    <head>
        <style>
            body{
                background:#ECF0F1;
            }
            .contenedor {
                width: 80%;
                margin-left: 10%;
                height: 60%;
            }
    
            h1 {
                width: 100%;
                text-align: center;
                background: #221e1d;
                color: #fff;
            }
    
            .texto {
                font-weight: 400;
                width: 100%;
                color: #000;
                text-align:center;
            }
    
            .card-container {
                display: flex;
                flex-wrap: wrap;
                justify-content: space-between;
                width:70%;
                margin-left:15%;
                
            }
    
            .card {
                width: 100%;
                background: #fff;
                overflow: hidden;
                margin: 0 auto;
                border-radius: 6px;
                border-right-width: 1px;
                border-top-width: 1px;
                border-bottom-width: 2px;
                border-left-width: 1px;
                border-style: solid;
                border-color: #e5e5e5;
                margin-bottom:10px;
                padding:15px;
            }
    
            .card-left {
                width: 70%;
            }
    
            .card-image {
                width: 30%;
                text-align: center;
            }
    
            .card-title {
                font-weight: bold;
                margin-bottom: 10px;
            }
    
            .card-text {
                margin-bottom: 0;
            }
    
            .provider {
                font-weight: bold;
                color: #333;
            }
        </style>
    </head>
    <body>
        <div style="width: 100%;">
            <div class="contenedor">
                <h1>Market place <b style="color:#F1C40F">B</b><b style="color:#2980B9">A</b></h1>
                <h2 class="texto">Buen día <b>'.$row['Nombre'].'</b> ¡Gracias por su compra!</h2>';
}





$query2 = mysqli_query(conecta(),"SELECT * from articulos where id in(".$IP.") order by empresa desc");
$empresaAnterior = null; // Valor inicial de $empresaAnterior
$primeraIteracion = true; // Variable para indicar la primera iteración
// Obtener el número total de filas del resultado de la consulta
$totalFilas = mysqli_num_rows($query2);

// Inicializar un contador
$contador = 0;
$contador2 = 0;
while ($row2 = mysqli_fetch_assoc($query2)) {
    $contador++; // Incrementar el contador en cada iteración
    $img = $row2['img'];
    if (empty($img)) {
        $img = 'https://ba-mro.mx/Server/Images/Box.jpg'; // Establecer una ruta de imagen por defecto
    } else {
        $images = explode(',', $img); // Dividir el valor por comas
        $img = reset($images); // Obtener el primer elemento del arreglo
        $img = "https://ba-mro.mx/Server/Images/".$img;
    }
    $message .= '<div class="card-container">
                    <div class="card card-left">
                        <h2 class="card-title">Detalles del Producto</h2>
                        <p class="card-text"><span class="provider">Nombre del Producto:</span> '.$row2['nombre'].'</p>
                        <p class="card-text"><span class="provider">Descripción del producto:</span> '.$row2['descripcion'].'</p>
                        <p class="card-text"><span class="provider">Marca del producto:</span> '.$row2['Marca'].'</p>
                        <p class="card-text"><span class="provider">Número de parte del producto:</span> '.$row2['numParte'].'</p>
                        <p class="card-text"><span class="provider">Precio:</span> <b style="color:#52BE80"> $'.$row2['monto'].' C/U </b></p>
                        <p class="card-text"><span class="provider">Cantidad:</span> '.$array[$contador2].'</p>
                        <p class="card-text"><span class="provider">Tiempo de entrega:</span> '.$row2['TiempodeEntrega'].' dias habiles</p>
                    </div>
                    <div class="card card-image">
                        <img src="'.$img.'" style="width: 100px;">
                    </div>
                </div>';
                $contador2++;
    if ($contador == $totalFilas) {
            $name = "BA-MRO";
            $email = "contact@badgerautomation.com";
            $tel = "686 582 7223";
            $ubi = "Calzada Robleo Industrial 460, Col. Huertas del Colorado, Mexicali, BC 21384, MX";
             $message .= '
            <div class="card-container">
                <div class="card">
                   <h2 class="card-title">Detalles del Proveedor</h2>
                    <p class="card-text"><span class="provider">Nombre:</span> '.$name.'</p>
                    <p class="card-text"><span class="provider">Email:</span> '.$email.'</p>
                    <p class="card-text"><span class="provider">Teléfono:</span> '.$tel.'</p>
                    <p class="card-text"><span class="provider">Ubicación:</span> '.$ubi.'</p>
                    
                </div>
            </div>
         
        </div>
    </div>
</body>
</html>
            ';
    }       
}

$headers = 'From: developer.badger@gmail.com' . "\r\n" .
            
           'Content-type: text/html; charset=UTF-8' . "\r\n" .
           'X-Mailer: PHP/' . phpversion();
           
   
    $to2 = "ventas@ba-mro.mx";
   
    $subject2 = 'Articulo comprado';
   $message2 = '
  <!DOCTYPE html>
    <html>
    <head>
        <style>
            body{
                background:#ECF0F1;
            }
            .contenedor {
                width: 80%;
                margin-left: 10%;
                height: 60%;
            }
    
            h1 {
                width: 100%;
                text-align: center;
                background: #221e1d;
                color: #fff;
            }
    
            .texto {
                font-weight: 400;
                width: 100%;
                color: #000;
                text-align:center;
            }
    
            .card-container {
                display: flex;
                flex-wrap: wrap;
                justify-content: space-between;
                width:70%;
                margin-left:15%;
                
            }
    
            .card {
                width: 100%;
                background: #fff;
                overflow: hidden;
                margin: 0 auto;
                border-radius: 6px;
                border-right-width: 1px;
                border-top-width: 1px;
                border-bottom-width: 2px;
                border-left-width: 1px;
                border-style: solid;
                border-color: #e5e5e5;
                margin-bottom:10px;
                padding:15px;
            }
    
            .card-left {
                width: 70%;
            }
    
            .card-image {
                width: 30%;
                text-align: center;
            }
    
            .card-title {
                font-weight: bold;
                margin-bottom: 10px;
            }
    
            .card-text {
                margin-bottom: 0;
            }
    
            .provider {
                font-weight: bold;
                color: #333;
            }
        </style>
    </head>
    <body>
        <div style="width: 100%;">
            <div class="contenedor">
                <h1>Market place <b style="color:#F1C40F">B</b><b style="color:#2980B9">A</b></h1>
                <h2 class="texto">Buen día <b> BA-MRO</b> se ha realizado una compra</h2>';






$query2 = mysqli_query(conecta(),"SELECT * from articulos where id in(".$IP.") order by empresa desc");
$empresaAnterior = null; // Valor inicial de $empresaAnterior
$primeraIteracion = true; // Variable para indicar la primera iteración
// Obtener el número total de filas del resultado de la consulta
$totalFilas = mysqli_num_rows($query2);

// Inicializar un contador
$contador3 = 0;
$contador2 = 0;
while ($row2 = mysqli_fetch_assoc($query2)) {
    $contador3++; // Incrementar el contador en cada iteración
    $img = $row2['img'];
    if (empty($img)) {
        $img = 'https://ba-mro.mx/Server/Images/Box.jpg'; // Establecer una ruta de imagen por defecto
    } else {
        $images = explode(',', $img); // Dividir el valor por comas
        $img = reset($images); // Obtener el primer elemento del arreglo
        $img = "https://ba-mro.mx/Server/Images/".$img;
    }
    $message2 .= '<div class="card-container">
                    <div class="card card-left">
                        <h2 class="card-title">Detalles del Producto</h2>
                        <p class="card-text"><span class="provider">Nombre del Producto:</span> '.$row2['nombre'].'</p>
                        <p class="card-text"><span class="provider">Descripción del producto:</span> '.$row2['descripcion'].'</p>
                        <p class="card-text"><span class="provider">Marca del producto:</span> '.$row2['Marca'].'</p>
                        <p class="card-text"><span class="provider">Número de parte del producto:</span> '.$row2['numParte'].'</p>
                        <p class="card-text"><span class="provider">Precio:</span> <b style="color:#52BE80"> $'.$row2['monto'].' C/U </b></p>
                        <p class="card-text"><span class="provider">Cantidad:</span> '.$array[$contador2].'</p>
                        <p class="card-text"><span class="provider">Tiempo de entrega:</span> '.$row2['TempodeEntrega'].'</p>
                        <p class="card-text"><span class="provider">Almacen:</span> '.$row2['almacen'].'</p>
                        <p class="card-text"><span class="provider">Ubicacíon de almacen:</span> '.$row2['ubiAlma'].'</p>
                    </div>
                    <div class="card card-image">
                        <img src="'.$img.'" style="width: 100px;">
                    </div>
                </div>';
                      $contador2++;
    if ($contador3 == $totalFilas) {
           
             $message2 .= '
            <div class="card-container">
                <div class="card">
                    <h2 class="card-title">Detalles del Comprador</h2>
                    <div style="display: flex; justify-content: space-between">
                      <p class="card-text" style="flex: 1; padding: 10px">
                          <span class="provider">Nombre:</span>
                          '.$Name.'
                      </p>
                       <p class="card-text" style="flex: 1; padding: 10px">
                          <span class="provider">Email:</span>
                         '.$Email.'
                      </p>
                       <p class="card-text" style="flex: 1; padding: 10px">
                          <span class="provider">Teléfono:</span>
                         '.$Telefono.'
                      </p>
                  </div>
                  <div style="display: flex; justify-content: space-between">
                      <p class="card-text" style="flex: 1; padding: 10px">
                          <span class="provider">País:</span>
                         México
                      </p>
                       <p class="card-text" style="flex: 1; padding: 10px">
                          <span class="provider">Estado:</span>
                         '.$estado.'
                      </p>
                       <p class="card-text" style="flex: 1; padding: 10px">
                          <span class="provider">Municipio:</span>
                         '.$municipio.'
                      </p>
                  </div>
                  <div style="display: flex; justify-content: space-between">
                       <p class="card-text" style="flex: 2; padding: 10px">
                          <span class="provider">Ubicación:</span>
                         '.$direccion.'
                      </p>
                       <p class="card-text" style="flex: 1; padding: 10px">
                          <span class="provider">Código Postal:</span>
                         '.$CP.'
                      </p>
                  </div>
                    <div>
                        <a style="padding:10px; font-size:18px; margin:5px; background:#212529; color:#fff; border:none; border-radius:5px; text-decoration:none; float:right" href="https://maps.google.com/maps?q='.$latitude.','.$longitude.'"> Ver mapa</a>
                        <a style="padding:10px; font-size:18px; margin:5px; background:#212529; color:#fff; border:none; border-radius:5px; text-decoration:none; float:right" href="https://ba-mro.mx/Server/ConfirmacionPago.php?IP='.$IP.'&IU='.$IU.'&CAN='.$Can.'"> Confirmación de pago</a>
                    </div>
                </div>
            </div>
         
        </div>
    </div>
</body>
</html>
            ';
    }     
           
} 

try {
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
$mail->setFrom('info@ba-mro.mx', 'Compra');
 $mail->addAddress($to, 'Cliente');
$mail->Subject = $subject;
$mail->Body    = $message;

// Enviar el correo
$mail->send();
$mail2->isSMTP();
$mail2->Host = env('MAIL_HOST', 'smtp.hostinger.com') ?? 'smtp.hostinger.com';
$mail2->SMTPAuth = true;
$mail2->Username = env('MAIL_USERNAME', '') ?? '';
$mail2->Password = env('MAIL_PASSWORD', '') ?? '';
$mail2->SMTPSecure = 'tls'; // Use 'tls' instead of 'ssl' for Outlook
$mail2->Port = (int) (env('MAIL_PORT', '587') ?? '587');
$mail2->isHTML(true);
$mail2->CharSet = 'UTF-8';

$mail2->setFrom('info@ba-mro.mx', 'Proveedor');
 $mail2->addAddress($to2, 'Proveedor');
$mail2->Subject = $subject2;
$mail2->Body    = $message2;

// Enviar el correo
$mail2->send();
   echo '<script>
            window.close();
        </script>';
} catch (Exception $e) {
    echo 'Error al enviar el correo: ', $mail->ErrorInfo;
}



?>
