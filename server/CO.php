<?php
// Get connection
  require_once ($_SERVER['DOCUMENT_ROOT']."/Server/Conection.php");

// Validar si se recibieron los datos del formulario
if(isset($_POST["contraOferta"]) && isset($_POST["IU"]) && isset($_POST["IP"])) {
  // Obtener los datos del formulario
  $contraOferta = $_POST["contraOferta"];
  $IU = $_POST["IU"];
  $IP = $_POST["IP"];

  // Insertar en la base de datos
 $query = mysqli_query(conecta(),"INSERT INTO notificaciones VALUES (DEFAULT, $IU, $IP,0, $contraOferta, '1','ContraOferta')");

  // Validar si la inserción fue exitosa
  if($query) {
    echo "La contra oferta se insertó correctamente.";
  } else {
    echo "Error al insertar la contraoferta.";
  }
} else {
  echo "No se recibieron los datos del formulario.";
}
?>