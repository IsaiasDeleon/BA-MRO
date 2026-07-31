<?php
$decodeIP = base64_decode($_GET["IP"]);
$decodeIU = base64_decode($_GET["IU"]);
$decodePrecio = base64_decode($_GET["Pre"]);
// Get connection
  require_once ($_SERVER['DOCUMENT_ROOT']."/Server/Conection.php");


  // Insertar en la base de datos
$query = mysqli_query(conecta(),"INSERT INTO notificaciones VALUES (DEFAULT, $decodeIU, $decodeIP,$decodePrecio, 0, '1','AceptarOferta')");

  // Validar si la inserción fue exitosa
  if($query) {
    echo '<script>
            window.close();
        </script>';
  } else {
    echo "Error al insertar la Oferta.";
  }

?>