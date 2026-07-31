<?php
require_once ($_SERVER['DOCUMENT_ROOT']."/Server/Conection.php");
$CO = $_GET["CO"];
$MARCA = $_GET["MARCA"];
$TempodeEntrega = $_GET["TempodeEntrega"];
$nombre = $_GET["nombre"];
$numParte = $_GET["numParte"];
$Uname = $_GET["Uname"];
$Correo = $_GET["Correo"];
$imagenes = $_GET["imagenes"];
$empresa = $_GET["empresa"];
$descripcion = $_GET["descripcion"];
//$ubica = $_GET["ubica"];
$Telefono = $_GET["Telefono"];
$direccion = $_GET["direccion"];
$CP = $_GET["CP"];
$estado = $_GET["estado"];
$municipio = $_GET["municipio"];
$almacen = $_GET["almacen"];
$ubiAlma = $_GET["ubiAlma"];
$id = $_GET["id"];
$idU = $_GET["idU"];
$latitude = $_GET["latitude"];
$longitude = $_GET["longitude"];
    $img = $imagenes;
    if (empty($img)) {
        $img = 'https://ba-mro.mx/Server/Images/Box.jpg'; // Establecer una ruta de imagen por defecto
    } else {
        $images = explode(',', $img); // Dividir el valor por comas
        $img = reset($images); // Obtener el primer elemento del arreglo
        $img = "https://ba-mro.mx/Server/Images/".$img;
    }
if($empresa == "Badger"){
     
        $name = "BA-MRO";
        $email = "info@ba-mro.mx";
        $tel = "686 582 7223";
        $ubi = "Calzada Robleo Industrial 460, Col. Huertas del Colorado, Mexicali, BC 21384, MX";
}else{

     
    
        $name = "BA-MRO";
        $email = "info@ba-mro.mx";
        $tel = "686 582 7223";
        $ubi = "Calzada Robleo Industrial 460, Col. Huertas del Colorado, Mexicali, BC 21384, MX";
}
    
    
$to = $Correo;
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
            <h2 class="texto">Buen día <b>'.$Uname.'</b> ¡Gracias por su compra!</h2>
            <div class="card-container">
                <div class="card card-left">
                    <h2 class="card-title">Detalles del Producto</h2>
                    <p class="card-text"><span class="provider">Nombre del Producto:</span> '.$nombre.'</p>
                    <p class="card-text"><span class="provider">Descripción del producto:</span> '.$descripcion.'</p>
                    <p class="card-text"><span class="provider">Marca del producto:</span> '.$MARCA.'</p>
                    <p class="card-text"><span class="provider">Número de parte del producto:</span> '.$numParte.'</p>
                    <p class="card-text"><span class="provider">Precio:</span> <b style="color:#52BE80"> $'.$CO.'</b></p>
                    <p class="card-text"><span class="provider">Tiempo de entrega:</span> '.$TempodeEntrega.' dias habiles</p>
                
                </div>
                <div class="card card-image">
                    <img src="'.$img.'" style="width: 100px;">
                </div>
            </div>

            <div class="card-container">
                <div class="card">
                   <h2 class="card-title">Detalles del Proveedor</h2>
                   <div style="display: flex; justify-content: space-between">
                      <p class="card-text" style="flex: 1; padding: 10px">
                          <span class="provider">Nombre:</span>
                          '.$name.'
                      </p>
                       <p class="card-text" style="flex: 1; padding: 10px">
                          <span class="provider">Email:</span>
                         '.$email.'
                      </p>
                  </div>
                  <div style="display: flex; justify-content: space-between">
                    <p class="card-text" style="flex: 2; padding: 10px">
                          <span class="provider">Ubicación:</span>
                         '.$ubi.'
                      </p>
                      <p class="card-text" style="flex: 1; padding: 10px">
                          <span class="provider">Teléfono:</span>
                          '.$tel.'
                      </p>
                      
                  </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

    
    ';

$headers = 'From: developer.badger@gmail.com' . "\r\n" .
            
           'Content-type: text/html; charset=UTF-8' . "\r\n" .
           'X-Mailer: PHP/' . phpversion();
           
           
//ESTE ES EL CODIGO PARA EL CORREO PARA EL PROVEEDOR
$to2 = "isaiasdeleonsalazar@gmail.com";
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
            <h2 class="texto">Buen día <b> BA-MRO</b> se ha realizado una compra</h2>
             
            <div class="card-container">
                <div class="card card-left">
                    <h2 class="card-title">Detalles del Producto</h2>
                    <p class="card-text"><span class="provider">Nombre del Producto:</span> '.$nombre.'</p>
                    <p class="card-text"><span class="provider">Descripción del producto:</span> '.$descripcion.'</p>
                    <p class="card-text"><span class="provider">Marca del producto:</span> '.$MARCA.'</p>
                    <p class="card-text"><span class="provider">Número de parte del producto:</span> '.$numParte.'</p>
                    <p class="card-text"><span class="provider">Precio:</span> <b style="color:#52BE80"> $'.$CO.'</b></p>
                    <p class="card-text"><span class="provider">Tiempo de entrega:</span> '.$TempodeEntrega.'</p>
                    <p class="card-text"><span class="provider">Almacen:</span> '.$almacen.'</p>
                     <p class="card-text"><span class="provider">Ubicacíon de almacen:</span> '.$ubiAlma.'</p>
                </div>
                <div class="card card-image">
                    <img src="'.$img.'" style="width: 100px;">
                </div>
            </div>

            

            <div class="card-container">
                <div class="card">
                    <h2 class="card-title">Detalles del Comprador</h2>
                    <div style="display: flex; justify-content: space-between">
                      <p class="card-text" style="flex: 1; padding: 10px">
                          <span class="provider">Nombre:</span>
                          '.$Uname.'
                      </p>
                       <p class="card-text" style="flex: 1; padding: 10px">
                          <span class="provider">Email:</span>
                         '.$Correo.'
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
                        <a style="padding:10px; font-size:18px; margin:5px; background:#212529; color:#fff; border:none; border-radius:5px; text-decoration:none; float:right" href="https://ba-mro.mx/Server/ConfirmacionPago.php?IP='.$id.'&IU='.$idU.'&CAN=1"> Confirmación de pago</a>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</body>
</html>

    
    ';


           
           

if (mail($to, $subject, $message, $headers) && mail($to2, $subject2, $message2, $headers)) {
    echo '<script>
            window.close();
        </script>';
        $query = mysqli_query(conecta(),"UPDATE notificaciones set Estatus = '0' where idU = $idU and idP = $id");
} else {
    echo 'Error al enviar el correo';
}


 
?>
