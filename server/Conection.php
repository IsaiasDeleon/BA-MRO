<?php
	
	define('DB_HOST','localhost');
	define('DB_USER','u602471265_rootBad2');
	define('DB_PASS','Badger2015$');
	define('DB_NAME','u602471265_MarketPlace2');
	# conectare la base de datos
    $con=@mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if(!$con){
        die("imposible conectarse: ".mysqli_error($con));
    }
    if (@mysqli_connect_errno()) {
        die("Conexión falló: ".mysqli_connect_errno()." : ". mysqli_connect_error());
    }
    function conecta(){
		$con=mysqli_connect("localhost","u602471265_rootBad2","Badger2015$","u602471265_MarketPlace2");
		if (mysqli_connect_errno()){
			echo "problemas al conectar la base de datos:".mysqli_connect_error();
		}
		return $con;
	}
	
?>
