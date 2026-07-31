<?php
    //Get conection
    require_once ($_SERVER['DOCUMENT_ROOT']."/Server/Conection.php");
    //Obtenemos los datos del URL
	$metodo = $_SERVER["REQUEST_METHOD"];
	$ruta = implode("/", array_slice(explode("/", $_SERVER["REQUEST_URI"]), 3));
	$datos = json_decode(file_get_contents("php://input"));
	$permitted_chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
	switch($metodo){
		case 'GET':
		   echo $ruta;
			switch ($ruta) {
				case 'read':
				    $Resultado = read();
				    echo $Resultado;
				    //echo json_encode($Resultado);
					break;
				case 'PDFP':
					$Resultado = PDFP();
				    echo $Resultado;
					break;
				
			}
		break;
		case 'POST':
		    
			switch ($ruta) {
			    case 'getCat':
				    $Resultado = GetCategorias();
				    echo $Resultado;
					break;
				case 'PruebasBusqueda':
					$Catego = $datos->Catego;
					$value = $datos->value;
					$Oferta = $datos->Oferta;
					$Estado = $datos->Estado;
					$Texto = $datos->text;
					//echo $value[0];
					$ResultadoBusqueda = readEspesifica($Catego,$value,$Oferta,$Estado,$Texto); 
					echo $ResultadoBusqueda;
					break;
				case 'Login':
				    $user = $datos->user;
				    $pass = $datos->pass;
				    $Loguear = Loguear($user, $pass);
				    echo $Loguear;
					break;
				case 'GetNumGustos':
				    $idU = $datos->id;
					$Gustos = ElementsToGustos($idU);
					echo $Gustos;
					break;
				case 'GetNumCarrito':
				    $idU = $datos->id;
				    $Carrito = ElementsToCar($idU);
				    echo $Carrito;
				    break;
				case  'GetElementsGustos':
				    $idU = $datos->id;
				    $ElementsGustos = GetElementsGustos($idU);
				    echo $ElementsGustos;
				    break;
				case 'GetProducto':
				    $idP = $datos->idProduct;
				    $Product = GetProducto($idP);
				    echo $Product;
				    break;
				case 'GeneratePDF':
					$Resultado = PDFP();
				    echo $Resultado;
					break;
				case 'readCarrito':
				    $idU = $datos->idU;
				    $Resultado = readCarrito($idU);
				    break;
				case 'deleteItem':
				    $idP = $datos->id;
				    $idU = $datos->idU;
				    $Resultado = deleteItem($idU,$idP);
				    echo $Resultado;
				    break;
				case 'Images':
				    $data = $_FILES['file'];
				    $Resultado = saveImages($data);
				     echo $Resultado;
				    break;
		        case 'ImagesUser':
				    $data = $_FILES['file'];
				    $Resultado = saveImagesUser($data);
				     echo $Resultado;
				    break;
				case "updatePro":
				    $data=$_FILES['file'];
				    $Resultado = savePDF($data);
				    echo $Resultado;
				    break;
				case "InsertarProducto":
				    $Categoria = $datos->Categoria;
				    $Estado = $datos->Estado;
				    $Estatus = $datos->Estatus;
				    $Oferta = $datos->Oferta;
				    $Stock = $datos->Stock;
				    $descripcion = $datos->descripcion;
				    $empresa = $datos->empresa;
				    $estrellas = $datos->estrellas;
				    $img = $datos->img;
				    $monto = $datos->monto;
				    $montoOferta = $datos->montoOferta;
				    $nombre = $datos->nombre;
				    $marca = $datos->marca;
				    $codigo = $datos->codigo;
				    $peso = $datos->peso;
				    $TiempoEn = $datos->TiempoEn;
				    $TiempoEnAg = $datos->TiempoEnAg;
				    $PDF = $datos->PDF;
				    $identificadorA = $datos->identificadorA;
				    $numParte = $datos->numParte;
		    	    $almacen = $datos->almacen;
				    $almacenUbi = $datos->almacenUbi;
				    $Resultado = InsertarProducto($Categoria,$Estado,$Estatus,$Oferta,$Stock,$descripcion,$empresa,$estrellas,$img,$monto,$montoOferta,$nombre,$marca,$codigo,$peso,$TiempoEn,$TiempoEnAg,$PDF,$identificadorA,$numParte,$almacen,$almacenUbi);
				    echo $Resultado;
				    break;
				case "DataExcel":
				    $Resultado= DataExcel($datos);
				    echo $Resultado;
				    break;
				case "getMyProducts":
				    $idU = $datos->idU;
				    $Resultado = getMyProducts($idU);
				    echo $Resultado;
				    break;
				case "deleteImagen":
				    $img = $datos->img;
				    $idA = $datos->id;
				    $Resultado = deleteImagen($img, $idA);
				    echo $Resultado;
				    break;
				case "UpdateImagesA":
				    $img = $datos->NameImg;
				    $idA = $datos->idA;
				    $Resultado = UpdateImagesA($img, $idA);
				    echo $Resultado;
				    break;
		    	case "UpdateImagesUser":
				    $img = $datos->NameImg;
				    $idU = $datos->idU;
				    $Resultado = UpdateImagesUser($img, $idU);
				    echo $Resultado;
				    break;
			    case "updateProducto":
			        $Categoria = $datos->Categoria;
			        $Estado = $datos->Estado;
			        $Estatus = $datos->Estatus;
			        $Oferta = $datos->Oferta;
			        $Stock = $datos->Stock;
			        $descripcion = $datos->descripcion;
			        $id = $datos->id;
			        $monto = $datos->monto;
			        $montoOferta = $datos->montoOferta;
			        $nombre = $datos->nombre;
			        $marca = $datos->marca;
			        $codigo = $datos->codigo;
			        $peso = $datos->peso;
			        $TiempoEn = $datos->TiempoEn;
			        $TiempoEnAg = $datos->TiempoEnAg;
			        $PDF = $datos->PDF;
			        $almacen = $datos->almacen;
			        $almacenUbi = $datos->almacenUbi;
			        $Resultado = updateProducto($id,$Categoria,$Estado,$Estatus,$Oferta,$Stock,$descripcion,$monto,$montoOferta,$nombre,$marca,$codigo,$peso,$TiempoEn,$TiempoEnAg,$PDF,$almacen,$almacenUbi);
			        echo $Resultado;
			        break;
		        case "updateProductos":
		            $Resultado= updateProductos($datos);
			        echo $Resultado;
		            break;
	            case "Registrar":
	                $nombre = $datos->nombre;
	                $correo = $datos->correo;
	                $pass = $datos->pass;
	                $Resultado = Registrar($nombre,$correo,$pass);
	                echo $Resultado;
	                break;
                 case "RegistrarGoogle":
	                $nombre = $datos->nombre;
	                $correo = $datos->correo;
	                $IMG = $datos->IMG;
	                $Resultado = RegistrarGoogle($nombre,$correo,$IMG);
	                echo $Resultado;
	                break;
	            case "gustos":
	               $idU = $datos->idU;
	               $Nume = $datos->Num;
	               $Resultado = gustos($idU,$Nume);
	               echo $Resultado;
	               break;
	           case "carrito":
	               $idU = $datos->idU;
	               $Nume = $datos->Num;
	               $Resultado = carrito($idU,$Nume);
	               echo $Resultado;
	               break;
	           case "deleteItemGustos":
	                $idU = $datos->idU;
	                $iden = $datos->id;
	                $Resultado = deleteItemGustos($idU,$iden);
	                echo $Resultado;
	               break;
               case 'GetNumNoti':
    			    $idU = $datos->id;
    				$Gustos = ElementsToNoti($idU);
    				echo $Gustos;
    				break;
			   case 'GetElementsNoti':
				    $idU = $datos->id;
				    $ElementsNoti = GetElementsNoti($idU);
				    echo $ElementsNoti;
				    break;
                case "EliminarNotiFicacion":
	                $idU = $datos->idU;
	                $iden = $datos->id;
	                $Resultado = EliminarNotiFicacion($idU,$iden);
	                echo $Resultado;
	                break; 
                case "ComprarPoductoNoti":
                    $idU = $datos->idU;
	                $iden = $datos->id;
	                $Resultado = ComprarPoductoNoti($idU,$iden);
	                echo $Resultado;
	                break;
                case "getDatosGenerales":
	                $idU = $datos->IdUsuario;
	                $Resultado = getDatosGenerales($idU);
	                echo $Resultado;
	                break;
	           case "getEstado":
	               $Resultado = getEstado();
	               echo $Resultado;
	               break;
	           case "getMunicipio":
	               $idEstado = $datos->Estado;
	               $Resultado = getMunicipio($idEstado);
	               echo $Resultado;
	               break;
	           case "getNameEstado":
	               $idEstado = $datos->idEstado;
	               $Resultado = getNameEstado($idEstado);
	               echo $Resultado;
	               break;
               case "getNameMunicipio":
	               $idMunicipio = $datos->idMunicipio;
	               $Resultado = getNameMunicipio($idMunicipio);
	               echo $Resultado;
	               break;
	           case "SaveDetailsUser":
	               $idU = $datos->idU;
	               $Nombre = $datos->Nombre;
	               $Telefono = $datos->Telefono;
	               $Password = $datos->Password;
	               $Direccion = $datos->Direccion;
	               $CP = $datos->CP;
	               $Estado = $datos->Estado;
	               $Municipio = $datos->Municipio;
                   $Direccion2 = $datos->Direccion2;
	               $CP2 = $datos->CP2;
	               $Estado2 = $datos->Estado2;
	               $Municipio2 = $datos->Municipio2;
	               $OtraUbiCheck = $datos->OtraUbiCheck;
                  $Resultado = SaveDetailsUser($idU,$Nombre,$Telefono,$Password,$Direccion,$CP,$Estado,$Municipio,$Direccion2,$CP2,$Estado2,$Municipio2,$OtraUbiCheck);
	               echo $Resultado;
	               break;
	           case "saveUbicacion":
	               $latitude = $datos->latitude;
	               $longitude = $datos->longitude;
	               $idU = $datos->idU;
	               $Resultado = saveUbicacion($idU,$latitude,$longitude);
	               echo $Resultado;
	               break;
                case "getDatosGenerales2":
	                $idU = $datos->IdUsuario;
	                $Resultado = getDatosGenerales2($idU);
	                echo $Resultado;
	                break;
                 case "getCompras":
                    $idU = $datos->idUsuario;
                    $Resultado = getCompras($idU);
                    echo $Resultado;
                    break;
                 case "getDatosGenerales2Facturacion":
                    $idU = $datos->IdUsuario;
                    $Resultado = getDatosGenerales2Facturacion($idU);
                    echo $Resultado;
                    break;
                case "head2misproductos":
                    $idU = $datos->idU;
                    $BusIden = $datos->BusIden;
                    $Resultado = head2misproductos($idU,$BusIden);
                    break;
                case "GetUserByProveedor":
                    $idEmpresa = $datos->Empresa;
                    $Resultado = GetUserByProveedor($idEmpresa);
                    echo $Resultado;
                    break;
                case "EditUserByProveedor":
                    $Nombre = $datos->Nombre;
                    $Password = $datos->Password;
                    $UserType = $datos->TipoUser;
                    $Estatus = $datos->Estatus;
                    $id = $datos->id;
                    $Resultado = EditUserByProveedor($Nombre, $Password, $UserType, $Estatus, $id);
                    echo $Resultado;
                    break;
                case "NewUserByProveedor":
                    $Nombre = $datos->Nombre;
                    $Password = $datos->Password;
                    $UserType = $datos->TipoUser;
                    $Correo = $datos->Correo;
                    $id = $datos->idEmpresa;
                    $Resultado = NewUserByProveedor($Nombre, $Password, $UserType, $Correo, $id);
                    echo $Resultado;
                    break;
			}
		break;
		case 'PUT':
			switch ($ruta) {
				case 'usuario':
					echo json_encode("Actualizar un usuario");
					break;
				case 'venta':
					echo json_encode("Actualizar una venta");
					break;
			}
		break;
		case 'DELETE':
			switch ($ruta) {
				case 'usuario':
					echo json_encode("Eliminar un usuario");
					break;
				case 'venta':
					echo json_encode("Eliminar una venta");
					break;
			}
		break;
	}
	
	//FUNCIONES
    function read(){
          $query = mysqli_query(conecta(),"SELECT * FROM articulos");
          $dat=[];
          $row2 = $query->fetch_all(MYSQLI_ASSOC);
          array_push($dat, $row2);
          while($row = mysqli_fetch_array($query)){ 
              $row2 = $query->fetch_all(MYSQLI_ASSOC);
              array_push($dat, $row2);
          }
          echo json_encode($row2);
    }
    function GetCategorias(){
         $query = mysqli_query(conecta(),"SELECT DISTINCT Categoria FROM articulos");
         $d = [];
          while($row = mysqli_fetch_array($query)){ 
              $primeraMayuscula = ucfirst(strtolower($row["Categoria"]));
               array_push($d, $primeraMayuscula);
             
          }
          echo json_encode($d);
    }
    function readEspesifica($Catego,$value,$Oferta,$Estado,$Texto){
     
        $articulos = "";
        $array=[];
        $OfertAa="";
        $EstadoA = "";
        $dat=[];
        $array = explode(",", $Catego);
        $text = "";
       if($Catego != ""){
            $articulos = implode(",", array_map(function($element) {
                return "'" . $element . "'";
            }, $array));
            $articulos = " AND Categoria in (".$articulos.")";
        }
        if($Oferta == 1){
            $OfertaA = " AND Oferta = 1";
        }
        if($Estado == "1" || $Estado == "2"){
            $EstadoA = " AND Estado = ".$Estado;
        }
        if($Texto != ""){
            $text = " AND descripcion like '%$Texto%' || numParte like '%$Texto%' || Marca like '%$Texto%'";
        }
       
        $cadena = "SELECT * FROM articulos where Estatus = 1 AND empresa in ('Badger','Aplintec')".$articulos." AND monto between ". $value[0]." and " .$value[1].$OfertaA.$EstadoA.$text;
        $query = mysqli_query(conecta(),"$cadena");
        $row2 = $query->fetch_all(MYSQLI_ASSOC);
        while($row = mysqli_fetch_array($query)){ 
            $row2 = $query->fetch_all(MYSQLI_ASSOC);
        }
        echo json_encode($row2);
    }
    
 function desencriptarPassword($encryptedPassword) {
    $secretKey = 'Badger2015$'; // Clave secreta (asegúrate de usar la misma clave que en la función de encriptación)
    list($encryptedData, $iv) = explode('::', base64_decode($encryptedPassword), 2);
    return openssl_decrypt($encryptedData, 'aes-256-cbc', $secretKey, 0, $iv);
}
    function Loguear($user, $pass){
         $con = conecta();
            $query = mysqli_query($con, "SELECT id, Nombre, img, tipoUser, password, Empresa FROM usuarios WHERE Correo = '$user'");
            $row = mysqli_fetch_assoc($query);
            
            if ($row) {
                
                $hashedPassword = $row['password'];
               
                if (desencriptarPassword($hashedPassword) === $pass) {
                   $userData = array(
                        'id' => $row['id'],
                        'Nombre' => $row['Nombre'],
                        'img' => $row['img'],
                        'tipoUser' => $row['tipoUser'],
                        'Empresa' => $row['Empresa']
                    );
                    echo json_encode($userData);
                } else {
                 
                }
            } else {
          
            }
            
        
    }
    function ElementsToGustos($idU){
        $query = mysqli_query(conecta(),"SELECT IdArticulos FROM gustosarticulos where idUsuario =".$idU);
        while($row = mysqli_fetch_array($query)){
            $Num = explode(",", $row['IdArticulos']);
            $Suma = 0;
            $Con = count($Num);
            for($i=0; $i < $Con;  $i++){
                if($Num[$i] > 0 ){
                    $Suma++;
                }
            }
            echo $Suma;
        }
    }
    function ElementsToCar($idU){
        $query = mysqli_query(conecta(),"SELECT IdArticulos FROM carrito where idUsuario =".$idU);
        while($row = mysqli_fetch_array($query)){
            $Num = explode(",", $row['IdArticulos']);
            $Suma = 0;
            $Con = count($Num);
            for($i=0; $i < $Con;  $i++){
                if($Num[$i] > 0 ){
                    $Suma++;
                }
            }
            echo $Suma;
        }
    }
    function GetElementsGustos($idU){
        $query = mysqli_query(conecta(),"SELECT IdArticulos FROM gustosarticulos where idUsuario =".$idU);
        while($row = mysqli_fetch_array($query)){
            $Num = explode(",", $row['IdArticulos']);
            $NewArr=[];
            $Con = count($Num);
            for($i=0; $i < $Con;  $i++){
                if($Num[$i] > 0 ){
                  array_push($NewArr,$Num[$i]);
                }
            }
            if(count($NewArr) > 0){
                $articulos = implode(",", $NewArr);
                $query = mysqli_query(conecta(),"Select * from articulos where id in (".$articulos.")");
                $art = $query->fetch_all(MYSQLI_ASSOC);
                  while($n= mysqli_fetch_array($query)){ 
                      $art = $query->fetch_all(MYSQLI_ASSOC);
                  }
                  echo json_encode($art);
            }
           
        }
    }
    function GetProducto($idP){
        $query = mysqli_query(conecta(),"SELECT * from articulos where id =".$idP);
        $row2 = $query->fetch_all(MYSQLI_ASSOC);
         echo json_encode($row2);
    }
    
    function readCarrito($idU){
        $query = mysqli_query(conecta(),"SELECT IdArticulos FROM carrito where idUsuario =".$idU);
        while($row = mysqli_fetch_array($query)){
            $Num = explode(",", $row['IdArticulos']);
            $NewArr=[];
            $Con = count($Num);
            for($i=0; $i < $Con;  $i++){
                if($Num[$i] > 0 ){
                  array_push($NewArr,$Num[$i]);
                }
            }
            if(count($NewArr) > 0){
                $articulos = implode(",", $NewArr);
                $query = mysqli_query(conecta(),"Select * from articulos where id in (".$articulos.")");
                $art = $query->fetch_all(MYSQLI_ASSOC);
                  while($n= mysqli_fetch_array($query)){ 
                      $art = $query->fetch_all(MYSQLI_ASSOC);
                  }
                  echo json_encode($art);
            }
        }
    }
function deleteItem($idU, $idP) {
    $conn = conecta();

    // Evitar la inyección de SQL utilizando consultas preparadas
    $sql = "SELECT IdArticulos FROM carrito WHERE idUsuario = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $idU);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    while ($row = mysqli_fetch_array($result)) {
        $Num = explode(",", $row['IdArticulos']);
        if (($clave = array_search($idP, $Num)) !== false) {
            unset($Num[$clave]);
            $articulos = implode(",", $Num);

            // Actualizar la base de datos utilizando consultas preparadas
            $updateStmt = mysqli_prepare($conn, "UPDATE carrito SET IdArticulos = ? WHERE idUsuario = ?");
            mysqli_stmt_bind_param($updateStmt, "si", $articulos, $idU);
            mysqli_stmt_execute($updateStmt);

            echo "Eliminado";
        }
    }

    // Manejar errores de conexión y consulta
    if ($stmt === false || $updateStmt === false) {
        echo "Error en la consulta";
    }

    // Cerrar consultas preparadas y conexión
    mysqli_stmt_close($stmt);
    mysqli_stmt_close($updateStmt);
    mysqli_close($conn);
}


    function saveImages($data){
       
        $input = "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
        $strength = 20;
       
        $input_length = strlen($input);
        $random_string = '';
        for($z = 0; $z < $strength; $z++) {
            $random_character = $input[mt_rand(0, $input_length - 1)];
            $random_string .= $random_character;
            if($z == 19){
                $name = $random_string . ".png";
                $destination = 'Images/' . $name;
              
             // Obtener la extensión del archivo
                $extension = pathinfo($data['name'], PATHINFO_EXTENSION);
    
                // Cargar la imagen original según la extensión
                switch($extension) {
                    case 'png':
                        $image = imagecreatefrompng($data['tmp_name']);
                        break;
                    case 'jpeg':
                    case 'jpg':
                        $image = imagecreatefromjpeg($data['tmp_name']);
                        break;
                    default:
                        // No se admite la extensión del archivo
                        return;
                }
                //$image = imagecreatefrompng($data['tmp_name']);
                
                // Reducir el tamaño y la calidad de la imagen
                $maxWidth = 800;
                $maxHeight = 600;
                $quality = 50; // Ajusta la calidad de compresión (0 a 100)
                
                // Obtener las dimensiones originales de la imagen
                $width = imagesx($image);
                $height = imagesy($image);
    
                // Calcular las nuevas dimensiones proporcionales
                $ratio = min($maxWidth / $width, $maxHeight / $height);
                $newWidth = $width * $ratio;
                $newHeight = $height * $ratio;
                
                // Crear una nueva imagen con las dimensiones reducidas
               // Crear una nueva imagen con fondo blanco y las dimensiones reducidas
                $newImage = imagecreatetruecolor($newWidth, $newHeight);
                $white = imagecolorallocate($newImage, 255, 255, 255); // Color blanco
                imagefill($newImage, 0, 0, $white);
                imagecopyresampled($newImage, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
    
                // Guardar la nueva imagen con reducción de peso
                imagejpeg($newImage, $destination, $quality);
    
                // Liberar memoria
                imagedestroy($image);
                imagedestroy($newImage);
    
                echo json_encode($name);
                
              
            }
        }
            
        
        
    }
    function savePDF($data){
        $input = "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
        $strength = 20;
       
            $input_length = strlen($input);
            $random_string = '';
            for($z = 0; $z < $strength; $z++) {
                $random_character = $input[mt_rand(0, $input_length - 1)];
                $random_string .= $random_character;
                if($z == 19){
                    $name = $random_string . ".pdf";
                    if (move_uploaded_file($data['tmp_name'], 'PDF/' . $name)) {
                        echo $name;
                    } 
                }
            }
            
        
    }
    function InsertarProducto($Categoria,$Estado,$Estatus,$Oferta,$Stock,$descripcion,$empresa,$estrellas,$img,$monto,$montoOferta,$nombre,$marca,$codigo,$peso,$TiempoEn,$TiempoEnAg,$PDF,$identificadorA,$numParte,$almacen,$almacenUbi){
        $imgs = implode(",", $img);
        if($empresa == 1){
            $empresa = "Badger";
        }else{
            $empresa = "Aplintec";
        }
        
        try {
            $sqlValidacion = "SELECT * FROM articulos WHERE UPPER(identificadorA) = UPPER('$identificadorA') AND UPPER(empresa) = UPPER('".$empresa."') AND Estado = '".$Estado."'";
            $queryValidacion = mysqli_query(conecta(), $sqlValidacion);
             if(mysqli_num_rows($queryValidacion) == 0) {
                 $sql = "insert into articulos values(default,'".$identificadorA."','".$imgs."','".$empresa."','".$nombre."','".$descripcion."',".$estrellas.",".$monto.",".$montoOferta.",'".$Categoria."',".$Stock.",'".$Estatus."',NOW(),'".$Estado."',".$Oferta.",'".$numParte."','".$marca."','".$codigo."','".$peso."','".$TiempoEn."','".$TiempoEnAg."','".$PDF."','".$almacen."','".$almacenUbi."')";
                $query = mysqli_query(conecta(),$sql);
                echo "Insertado";
            }
           
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
            
    }
  function DataExcel($datos){
    $dataInsertada = 0;

    for($i = 0; $i < count($datos); $i++) {
        $Estado = "2";
        if(strtoupper($datos[$i]->D4) == "NUEVO"){
            $Estado = "1";
        }
        $Oferta = "0";
        if($datos[$i]->D7 > 0){
            $Oferta = "1";
        }
        $montoOferta = 0;
        if($datos[$i]->D7 > 0){
            $montoOferta = $datos[$i]->D7;
        }
        if($datos[$i]->IdEmpresaDB == "1"){
             $empresa = "Badger";
        } else {
            $empresa = "Aplintec";
        }
        if(strtoupper($datos[$i]->D12) == "INMEDIATO" || strtoupper($datos[$i]->D12) == "INMEDIATA"){
            $diasF1 = "1 a 3 dias habiles";
        } else {
            $diasF1 = $datos[$i]->D12;
        }

        try {
            $sqlValidacion = "SELECT * FROM articulos WHERE UPPER(identificadorA) = UPPER('".$datos[$i]->D1."') AND UPPER(empresa) = UPPER('".$empresa."') AND Estado = '".$Estado."'";
            $queryValidacion = mysqli_query(conecta(), $sqlValidacion);

            if(mysqli_num_rows($queryValidacion) == 0) {
                $sql = "INSERT INTO articulos VALUES (default, '".$datos[$i]->D1."', null, '".$empresa."', '".$datos[$i]->D2."', '".$datos[$i]->D5."', 5, ".$datos[$i]->D6.", ".$montoOferta.", '".$datos[$i]->D3."', ".$datos[$i]->D14.", '1', NOW(), '".$Estado."', ".$Oferta.", '".$datos[$i]->D8."', '".$datos[$i]->D9."', '".$datos[$i]->D10."', '".$datos[$i]->D11."', '".$diasF1."', '".$datos[$i]->D13."', null, '".$datos[$i]->D15."', '".$datos[$i]->D16."')";
                $query = mysqli_query(conecta(), $sql);
                $dataInsertada++;
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ', $e->getMessage(), "\n";
        }
        if($i == count($datos) - 1){
            echo $dataInsertada;
        }
    }
}

    function getMyProducts($idU){
        $Prov = "Aplintec";
        if($idU == 1){
         $Prov = "Badger";   
        }
        $sql = "SELECT * FROM articulos where empresa = '$Prov'";
        $query = mysqli_query(conecta(),$sql);
        $art = $query->fetch_all(MYSQLI_ASSOC);
        echo json_encode($art);
    }
    function deleteImagen($img, $idA){
        $sql = "SELECT img from articulos where id = $idA";
        $query = mysqli_query(conecta(),$sql);
         while($row = mysqli_fetch_array($query)){
            $Num = explode(",", $row['img']);
            if (($clave = array_search($img, $Num)) !== false) {
                unset($Num[$clave]);
                $arr = implode(",", $Num);
                $sql2 = mysqli_query(conecta(),"UPDATE articulos SET img ='".$arr."' where id = ".$idA);
            }
        }
    }
    function UpdateImagesA($img, $idA){
         $sql = "SELECT img from articulos where id = $idA";
        $query = mysqli_query(conecta(),$sql);
        $Num=[];
         while($row = mysqli_fetch_array($query)){
            if($row['img'] !=""){
                $Num = explode(",", $row['img']);
            }
            array_push($Num,$img);
            $arr = implode(",", $Num);
            $sql2 = mysqli_query(conecta(),"UPDATE articulos SET img ='".$arr."' where id = ".$idA);
            echo "Imagenactualizadas";
        }
    }
    function updateProducto($id,$Categoria,$Estado,$Estatus,$Oferta,$Stock,$descripcion,$monto,$montoOferta,$nombre,$marca,$codigo,$peso,$TiempoEn,$TiempoEnAg,$PDF,$almacen,$almacenUbi){
        $sql = "UPDATE articulos set nombre ='$nombre', descripcion='$descripcion', monto = $monto, montoOferta = $montoOferta, Categoria = '$Categoria', Stock = $Stock, Estado = '$Estado',Estatus = '$Estatus', Oferta = $Oferta, Marca = '$marca',CodigoProveedor = '$codigo', Peso = '$peso', TempodeEntrega = '$TiempoEn', TempoDdeEntregaAgotado = '$TiempoEnAg', PDF = '$PDF', almacen='$almacen', ubiAlma='$almacenUbi' where id = $id";
        $query = mysqli_query(conecta(),$sql);
        
        echo "Actualizado";
    }
    function updateProductos($datos){
        $dataActualizada = 0;
        for($i=0; $i<count($datos); $i++){
            if($datos[$i]->PDF == 1){
                 try {
                        $sql = "UPDATE articulos set nombre ='".$datos[$i]->Nombre."', descripcion = '".$datos[$i]->Descripcion."',monto=".$datos[$i]->Precio.",montoOferta=".$datos[$i]->PrecioOferta.",Categoria='".$datos[$i]->Categoria."',Stock=".$datos[$i]->Stock.",Estado='".$datos[$i]->Estado."',Estatus='".$datos[$i]->Estatus."',Oferta=".$datos[$i]->Oferta.",Marca='".$datos[$i]->Marca."',CodigoProveedor='".$datos[$i]->CodigoProveedor."',Peso='".$datos[$i]->Peso."',TempodeEntrega='".$datos[$i]->TempodeEntrega."',TempoDdeEntregaAgotado='".$datos[$i]->TempoDdeEntregaAgotado."',almacen= '".$datos[$i]->almacen."',ubiAlma= '".$datos[$i]->almacenUbi."' where id=".$datos[$i]->id;
                        $query = mysqli_query(conecta(),$sql);
                          $dataInsertada++;
                    } catch (Exception $e) {
                        echo 'Excepción capturada: ',  $e->getMessage(), "\n";
                    }
                 
            }else{
                $sql = "UPDATE articulos set nombre ='".$datos[$i]->Nombre."', descripcion = '".$datos[$i]->Descripcion."',monto=".$datos[$i]->Precio.",montoOferta=".$datos[$i]->PrecioOferta.",Categoria='".$datos[$i]->Categoria."',Stock=".$datos[$i]->Stock.",Estado='".$datos[$i]->Estado."',Estatus='".$datos[$i]->Estatus."',Oferta=".$datos[$i]->Oferta.",Marca='".$datos[$i]->Marca."',CodigoProveedor='".$datos[$i]->CodigoProveedor."',Peso='".$datos[$i]->Peso."',TempodeEntrega='".$datos[$i]->TempodeEntrega."',TempoDdeEntregaAgotado='".$datos[$i]->TempoDdeEntregaAgotado."', PDF = '".$datos[$i]->PDF."',almacen= '".$datos[$i]->almacen."',ubiAlma= '".$datos[$i]->almacenUbi."' where id=".$datos[$i]->id;
                 $query = mysqli_query(conecta(),$sql);
                  $dataInsertada++;
            }
           
        }
        echo "ElementosActualizados";
    }
    function encriptarPassword($password) {
    $secretKey = 'Badger2015$'; // Clave secreta (asegúrate de guardar esta clave de forma segura)
    $iv = random_bytes(openssl_cipher_iv_length('aes-256-cbc')); // Generar un vector de inicialización aleatorio
    $encrypted = openssl_encrypt($password, 'aes-256-cbc', $secretKey, 0, $iv);
    return base64_encode($encrypted . '::' . $iv); // Combinar el texto cifrado y el IV codificados en base64
}
    function Registrar($nombre,$correo,$pass){
        $conn = conecta();
        $sql1 = "SELECT * FROM usuarios WHERE Correo = '$correo'";
        $result = mysqli_query($conn, $sql1);
        if (mysqli_num_rows($result) > 0) {
            echo "YaExiste";
        } else{
            $encryptedPassword = encriptarPassword($pass);
            $sql = "INSERT INTO usuarios values(default,'".$nombre."','".$correo."','".$encryptedPassword."', null, default, '1',null,1)";
            // Ejecuta la consulta
            if (mysqli_query($conn, $sql)) {
                $lastInsertId = mysqli_insert_id($conn); // Obtiene el ID del registro insertado
    
                $sql2 = "INSERT INTO datosgenerales values(default,$lastInsertId,null,null,null,null,null,null,null,null,null,null,null,null,null)";
                $query2 = mysqli_query(conecta(),$sql2);
                echo "RegistroUsuario";
            } else {
                echo "Error al insertar el registro: " . mysqli_error($conn);
            }
        }
        
    }
    function gustos($idU,$Nume){
         $conn = conecta();
         $sql = "SELECT id, count(id) as num, IdArticulos FROM gustosarticulos where idUsuario =$idU";
         $query = mysqli_query(conecta(),$sql);
          while($row = mysqli_fetch_array($query)){
              if($row['num'] == "0"){
                $sql2 = "INSERT INTO gustosarticulos values(default,$idU,'$Nume')";
                $query2 = mysqli_query(conecta(),$sql2);
                echo "AgregadoGustos";
             }else{
              $articulos = explode(",", $row['IdArticulos']);
              $Suma = 0;
              for($i=0; $i< count($articulos); $i ++){
                  if($articulos[$i] == "$Nume"){
                      $Suma++;
                      break;
                  }
              }
              if($Suma == 0){
                  array_push($articulos, $Nume);
                  $valuesArticulos = implode(",", $articulos);
                  $sql3 = "UPDATE gustosarticulos set idArticulos = '$valuesArticulos' where id =".$row['id'];
                  $query2 = mysqli_query(conecta(),$sql3);
                  echo "AgregadoGustos";
              }else{
                  echo "ExisteGustos";
              }
              
             }
          }
    }
    
    function carrito($idU,$Nume){
         $conn = conecta();
         $sql = "SELECT id, count(id) as num, IdArticulos FROM carrito where idUsuario =$idU";
         $query = mysqli_query(conecta(),$sql);
          while($row = mysqli_fetch_array($query)){
              if($row['num'] == "0"){
                $sql2 = "INSERT INTO carrito values(default,$idU,'$Nume')";
                $query2 = mysqli_query(conecta(),$sql2);
                echo "Agregado";
             }else{
              $articulos = explode(",", $row['IdArticulos']);
              $Suma = 0;
              for($i=0; $i< count($articulos); $i ++){
                  if($articulos[$i] == "$Nume"){
                      $Suma++;
                      break;
                  }
              }
              if($Suma == 0){
                  array_push($articulos, $Nume);
                  $valuesArticulos = implode(",", $articulos);
                  $sql3 = "UPDATE carrito set idArticulos = '$valuesArticulos' where id =".$row['id'];
                  $query2 = mysqli_query(conecta(),$sql3);
                  echo "Agregado";
              }else{
                  echo "Existe";
              }
              
             }
          }
    }
 function deleteItemGustos($idU, $iden) {
    $conn = conecta();

    // Evitar la inyección de SQL utilizando consultas preparadas
    $sql = "SELECT id, count(id) as num, IdArticulos FROM gustosarticulos WHERE idUsuario = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $idU);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    while ($row = mysqli_fetch_array($result)) {
        $Num = explode(",", $row['IdArticulos']);
        if (($clave = array_search($iden, $Num)) !== false) {
            unset($Num[$clave]);
            $articulos = implode(",", $Num);

            // Actualizar la base de datos utilizando consultas preparadas
            $updateStmt = mysqli_prepare($conn, "UPDATE gustosarticulos SET IdArticulos = ? WHERE idUsuario = ?");
            mysqli_stmt_bind_param($updateStmt, "si", $articulos, $idU);
            mysqli_stmt_execute($updateStmt);

            echo "EliminadoGusto";
        }
    }

    // Manejar errores de conexión y consulta
    if ($stmt === false || $updateStmt === false) {
        echo "Error en la consulta";
    }

    // Cerrar consultas preparadas y conexión
    mysqli_stmt_close($stmt);
    mysqli_stmt_close($updateStmt);
    mysqli_close($conn);
}

     function RegistrarGoogle($nombre,$correo,$IMG){
        $conn = conecta();
        $sql1 = "SELECT * FROM usuarios WHERE Correo = '$correo'";
        $result = mysqli_query($conn, $sql1);
        if (mysqli_num_rows($result) > 0) {
                $query = mysqli_query(conecta(),"SELECT id, Nombre, img, tipoUser,google from usuarios where Correo = '".$correo."'");
                  $row2 = $query->fetch_all(MYSQLI_ASSOC);
                  while($row = mysqli_fetch_array($query)){ 
                      $row2 = $query->fetch_all(MYSQLI_ASSOC);
                  }
                  echo json_encode($row2);
        } else{
            $sql = "INSERT INTO usuarios values(default,'".$nombre."','".$correo."','123', '".$IMG."', '1', '1',null,1)";
            // Ejecuta la consulta
            if (mysqli_query($conn, $sql)) {
                $lastInsertId = mysqli_insert_id($conn); // Obtiene el ID del registro insertado
    
                $sql2 = "INSERT INTO datosgenerales values(default,$lastInsertId,null,null,null,null,null,null,null,null,null,null,null,null,null)";

                 $query2 = mysqli_query(conecta(),$sql2);
                //Get Info insertada
                $query = mysqli_query(conecta(),"SELECT id, Nombre, img, tipoUser,google from usuarios where id = ".$lastInsertId);
                  $row2 = $query->fetch_all(MYSQLI_ASSOC);
                  while($row = mysqli_fetch_array($query)){ 
                      $row2 = $query->fetch_all(MYSQLI_ASSOC);
                  }
                  echo json_encode($row2);
            } else {
                echo "Error al insertar el registro: " . mysqli_error($conn);
            }
            
            
        }
        
    }
    function ElementsToNoti($idU){
        $query = mysqli_query(conecta(),"SELECT COUNT(*) AS total FROM notificaciones WHERE idU = $idU and Estatus= '1'");
        $resultado = mysqli_fetch_assoc($query);

        $total = $resultado['total'];
        echo $total;
    }
    function EliminarNotiFicacion($idU,$iden){
         $conn = conecta();
         $query = mysqli_query(conecta(),"UPDATE notificaciones SET Estatus ='0' where idU = ".$idU." and idP = ".$iden);
         echo "ContraRechazada";
    }
 function GetElementsNoti($idU){
        $query = mysqli_query(conecta(),"SELECT idP,ContraOferta, Oferta, Tipo FROM notificaciones where idU =".$idU." and Estatus = '1'");
        $resultados = array();
        while ($row = mysqli_fetch_assoc($query)) {
            $idP = $row['idP'];
            if($idP != 0){
                $query2 = mysqli_query(conecta(),"SELECT * FROM articulos where id =".$idP);
                while ($row2 = mysqli_fetch_assoc($query2)) {
                    $row2['ContraOferta'] = $row['ContraOferta']; // Add ContraOferta value to $row2
                    $row2['OfertaNoti'] = $row['Oferta']; // Add ContraOferta value to $row2
                    $row2['TipoNoti'] = $row['Tipo']; // Add ContraOferta value to $row2
                    $resultados[] = $row2;
                }
            }else{
                 $resultados[] = $row;
            }
              
        }
     echo json_encode($resultados);
    }
   function ComprarPoductoNoti($idU,$iden){
         $conn = conecta();
         $query = mysqli_query(conecta(),"SELECT articulos.nombre, articulos.empresa, articulos.descripcion, articulos.numParte, articulos.Marca, articulos.TempodeEntrega,articulos.img, articulos.almacen, articulos.ubiAlma, notificaciones.ContraOferta, notificaciones.Oferta, notificaciones.Tipo, usuarios.Nombre as Uname, usuarios.Correo FROM articulos, notificaciones, usuarios where articulos.id = ".$iden." and usuarios.id = ".$idU."  and notificaciones.idU = ".$idU." and notificaciones.idP = ".$iden." and notificaciones.Estatus = '1'");
               $result = array();  // Array para almacenar los resultados

        while ($row = mysqli_fetch_assoc($query)) {
            $result[] = $row;  // Agregar cada fila al array de resultados
        }
        echo json_encode($result);
    }
       function getDatosGenerales($idU){
        $conn = conecta();

        $query = mysqli_query($conn, "SELECT dg.telefono, dg.pais, dg.estado, dg.municipio, dg.Direccion, dg.CP, dg.Estado2, dg.Municipio2, dg.Direccion2, dg.CP2, dg.latitude, dg.longitude, u.Nombre, u.Correo, u.Password, u.img, u.google FROM datosgenerales dg INNER JOIN usuarios u ON dg.idusuario = u.id WHERE u.id = $idU");
    
        $result = array(); // Array para almacenar los resultados
    
        while ($row = mysqli_fetch_assoc($query)) {
            // Si la contraseña está encriptada, desencriptarla antes de incluirla en el resultado
            if (isset($row['Password'])) {
                $row['Password'] = desencriptarPassword($row['Password']);
            }
            $result[] = $row; // Agregar cada fila al array de resultados
        }
    
        echo json_encode($result);
    
        // Cerrar la conexión
        mysqli_close($conn);
    }
    function getEstado(){
        $conn = conecta();
        $query = mysqli_query(conecta(),"SELECT * FROM estados");
        $result = array();  // Array para almacenar los resultados

        while ($row = mysqli_fetch_assoc($query)) {
            $result[] = $row;  // Agregar cada fila al array de resultados
        }
        echo json_encode($result);
    }
    function getMunicipio($idEstado){
        $conn = conecta();
        $query = mysqli_query(conecta(),"select * from municipios where id in (SELECT municipios_id FROM estados_municipios where estados_id = $idEstado)");
        $result = array();  // Array para almacenar los resultados

        while ($row = mysqli_fetch_assoc($query)) {
            $result[] = $row;  // Agregar cada fila al array de resultados
        }
        echo json_encode($result);
    }
    function getNameEstado($idEstado){
        $conn = conecta();
        $query = mysqli_query(conecta(),"select estado from estados where id = $idEstado");
        $result = array();  // Array para almacenar los resultados

        while ($row = mysqli_fetch_assoc($query)) {
            $result[] = $row;  // Agregar cada fila al array de resultados
        }
        echo json_encode($result);
    }
    function getNameMunicipio($idMunicipio){
         $conn = conecta();
        $query = mysqli_query(conecta(),"select municipio from municipios where id = $idMunicipio");
        $result = array();  // Array para almacenar los resultados

        while ($row = mysqli_fetch_assoc($query)) {
            $result[] = $row;  // Agregar cada fila al array de resultados
        }
        echo json_encode($result);
    }
    function SaveDetailsUser($idU,$Nombre,$Telefono,$Password,$Direccion,$CP,$Estado,$Municipio,$Direccion2,$CP2,$Estado2,$Municipio2,$OtraUbiCheck){
        $conn = conecta();
        $encryptedPassword = encriptarPassword($Password);
        $query = mysqli_query(conecta(),"UPDATE usuarios set Nombre = '$Nombre', Password = '$encryptedPassword' where id = $idU");
        if($OtraUbiCheck == 1){
             $query2 = mysqli_query(conecta(),"UPDATE datosgenerales set telefono = '$Telefono', Direccion = '$Direccion', CP = '$CP', estado = '$Estado', municipio = '$Municipio' where idusuario = $idU");
        }else{
             $query2 = mysqli_query(conecta(),"UPDATE datosgenerales set telefono = '$Telefono', Direccion = '$Direccion', CP = '$CP', estado = '$Estado', municipio = '$Municipio', Direccion2 = '$Direccion2', CP2 = '$CP2', Estado2 = '$Estado2', Municipio2 = '$Municipio2' where idusuario = $idU");
        }
       
        echo "Actualizado";
    }
    function saveUbicacion($idU,$latitude,$longitude){
        $conn = conecta();
        $query = mysqli_query(conecta(), "UPDATE datosgenerales set latitude = '$latitude', longitude = '$longitude' where idusuario = $idU");
        echo "Guardada";
    }
    function saveImagesUser($data){
        $input = "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
        $strength = 20;
        $input_length = strlen($input);
        $random_string = '';
        for($z = 0; $z < $strength; $z++) {
            $random_character = $input[mt_rand(0, $input_length - 1)];
            $random_string .= $random_character;
            if($z == 19){
                $name = $random_string . ".png";
                if (move_uploaded_file($data['tmp_name'], 'ImagesUser/' . $name)) {
                    echo json_encode($name);
                } 
            }
        }
    }
   function UpdateImagesUser($img, $idU){
            $sql2 = mysqli_query(conecta(),"UPDATE usuarios SET img ='".$img."' where id = ".$idU);
            echo "ImagenUsuario";
    }
     function getDatosGenerales2($idU){
        $conn = conecta();

        $query = mysqli_query($conn, "SELECT dg.telefono, dg.estado, dg.municipio, dg.Direccion, dg.CP,dg.latitude, dg.longitude, es.estado, mun.municipio FROM municipios mun, estados es, datosgenerales dg INNER JOIN usuarios u ON dg.idusuario = u.id WHERE es.id = dg.estado and mun.id = dg.municipio and u.id = $idU");
    
        $result = array(); // Array para almacenar los resultados
    
        while ($row = mysqli_fetch_assoc($query)) {
        
            $result[] = $row; // Agregar cada fila al array de resultados
        }
    
        echo json_encode($result);
    
        // Cerrar la conexión
        mysqli_close($conn);
    }
       function getDatosGenerales2Facturacion($idU){
         $conn = conecta();

            $query = mysqli_query($conn, "SELECT dg.Estado2, dg.Municipio2, dg.Direccion2, es.estado, mun.municipio, dg.CP2 FROM municipios mun, estados es, datosgenerales dg INNER JOIN usuarios u ON dg.idusuario = u.id WHERE es.id = dg.Estado2 and mun.id = dg.Municipio2 and u.id = $idU");
        
            $result = array(); // Array para almacenar los resultados
        
            while ($row = mysqli_fetch_assoc($query)) {
            
                $result[] = $row; // Agregar cada fila al array de resultados
            }
        
            echo json_encode($result);
        
            // Cerrar la conexión
            mysqli_close($conn);
        }
    function getCompras($idU){
        $conn = conecta();
        $query = mysqli_query($conn, "SELECT idArticulo, fechaCompra from compras where idUsuario = $idU");
        $compras = array();
        if (mysqli_num_rows($query) > 0) {
            while ($row = mysqli_fetch_assoc($query)) {
                $idArticulo = $row['idArticulo'];
                $fechaCompra = $row['fechaCompra'];
                // Realizar la segunda consulta usando el idArticulo de la primera consulta
                $query2 = mysqli_query($conn, "SELECT nombre from articulos where id = $idArticulo");
                if ($query2) {
                $row2 = mysqli_fetch_assoc($query2);
                $nombreArticulo = $row2['nombre'];

                // Agregar los resultados a un array
                $compra = array(
                    'idArticulo' => $idArticulo,
                    'fechaCompra' => $fechaCompra,
                    'nombreArticulo' => $nombreArticulo
                );

                // Agregar el array de compra al array más grande
                $compras[] = $compra;
                }
            }
            echo json_encode($compras);
        }else{
            echo "0Elements";
        }
       // Cerrar la conexión
        mysqli_close($conn); 
    }
    function head2misproductos($idU,$BusIden){
         $conn = conecta();
         $us = "";
         if($idU == 1){
             $us = "Badger";
         }else if($idU == 2){
             $us = "Aplintec";
         }
         $query = mysqli_query($conn, "SELECT * FROM articulos WHERE empresa = '".$us."' AND (identificadorA LIKE '%".$BusIden."%' OR id LIKE '%".$BusIden."%' OR numParte LIKE '%".$BusIden."%') ORDER BY Estatus, 
                                        CASE WHEN Estatus = '0' THEN 1 ELSE 0 END, id ASC;");

        $result = array(); // Array para almacenar los resultados
    
        while ($row = mysqli_fetch_assoc($query)) {
        
            $result[] = $row; // Agregar cada fila al array de resultados
        }
    
        echo json_encode($result);
    
        // Cerrar la conexión
        mysqli_close($conn);
         
    }
    function GetUserByProveedor($idEmpresa){
        $conn = conecta();
        $query = mysqli_query($conn, "SELECT * FROM usuarios  WHERE Empresa = '".$idEmpresa."'");

        $result = array(); // Array para almacenar los resultados
    
        while ($row = mysqli_fetch_assoc($query)) {
            if (isset($row['Password'])) {
                $row['Password'] = desencriptarPassword($row['Password']);
            }
            $result[] = $row;
        }
    
        echo json_encode($result);
    
        // Cerrar la conexión
        mysqli_close($conn);
    }
    function EditUserByProveedor($Nombre, $Password, $UserType, $Estatus, $id){
        $conn = conecta();
         $encryptedPassword = encriptarPassword($Password);
        $query = mysqli_query($conn, "UPDATE usuarios set Nombre = '$Nombre',Password = '$encryptedPassword', tipoUser = '$UserType', Estatus = '$Estatus'  WHERE id =$id");
    }
    function NewUserByProveedor($Nombre, $Password, $UserType, $Correo, $id){
        $conn = conecta();
        $sql1 = "SELECT * FROM usuarios WHERE Correo = '$Correo'";
        $result = mysqli_query($conn, $sql1);
        if (mysqli_num_rows($result) > 0) {
            echo "YaExiste";
        } else{
            $encryptedPassword = encriptarPassword($Password);
            $sql = "INSERT INTO usuarios values(default,'".$Nombre."','".$Correo."','".$encryptedPassword."', null, default, '$UserType','$id',1)";
            // Ejecuta la consulta
            if (mysqli_query($conn, $sql)) {
                $lastInsertId = mysqli_insert_id($conn); // Obtiene el ID del registro insertado
    
                $sql2 = "INSERT INTO datosgenerales values(default,$lastInsertId,null,null,null,null,null,null,null,null,null,null,null,null,null)";
                $query2 = mysqli_query(conecta(),$sql2);
                echo "RegistroUsuario";
            } else {
                echo "Error al insertar el registro: " . mysqli_error($conn);
            }
        }
    }
?>