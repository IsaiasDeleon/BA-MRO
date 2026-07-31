<?php
$IP = $_GET["IP"];
$IU = $_GET["IU"];
$CAN = $_GET["CAN"];

$arrayIP = explode(",", $IP);
$arrayCAN = explode(",", $CAN);
// Get connection
require_once ($_SERVER['DOCUMENT_ROOT']."/Server/Conection.php");

$conexion = conecta();
  // Insertar en la base de datos
$query = mysqli_query($conexion,"INSERT INTO notificaciones VALUES (DEFAULT, $IU, 1,0, 0, '1','Compra')");

foreach ($arrayIP as $ip) {
     
    $query2 = mysqli_query($conexion, "SELECT Stock from articulos where id = $ip");
     // Verificar si se obtuvieron resultados
    if ($query2 && mysqli_num_rows($query2) > 0) {
        echo $ip;
        // Obtener el resultado de la consulta
        $row = mysqli_fetch_assoc($query2);
        $stock = $row['Stock'];
       
        // Obtener la cantidad correspondiente de $arrayCAN para la IP actual
        $key = array_search($ip, $arrayIP);
        if ($key !== false && isset($arrayCAN[$key])) {
            $cantidad = $arrayCAN[$key];

            // Realizar la operación de resta y almacenar el resultado en el arreglo de resultados
            $result = $stock - $cantidad;
            $query3 = mysqli_query($conexion,"UPDATE articulos set Stock = $result where id = $ip");
        }
    }
}


  // Validar si la inserción fue exitosa
  if($query) {
      // Cerrar la conexión
    mysqli_close($conexion);
   
  } else {
      // Cerrar la conexión
    mysqli_close($conexion);
    echo "Error";
  }

?>