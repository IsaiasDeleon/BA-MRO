<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
    //Get conection
    require_once "./Conection.php";
    //Obtenemos los datos del URL
$metodo = $_SERVER["REQUEST_METHOD"];

if ($metodo === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$uri = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$partes = explode("/", trim($uri, "/"));
$ruta = end($partes);

$datos = json_decode(file_get_contents("php://input"));
	
	$permitted_chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
	switch($metodo){
		case 'GET':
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
                    $Nombre = $datos->Nombre;
                    $Order = $datos->Order;
					//echo $value[0];
					$ResultadoBusqueda = readEspesifica($Catego,$value,$Oferta,$Estado,$Texto,$Nombre,$Order); 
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

                    $Categoria = $datos->Categoria ?? '';
                    $Estado = $datos->Estado ?? '1';
                    $Estatus = $datos->Estatus ?? '1';
                    $Oferta = $datos->Oferta ?? 0;
                    $Stock = $datos->Stock ?? 0;
                    $descripcion = $datos->descripcion ?? '';
                    $empresa = $datos->empresa ?? '';
                    $estrellas = $datos->estrellas ?? 5;
                    $img = $datos->img ?? [];
                    $monto = $datos->monto ?? 0;
                    $montoOferta = $datos->montoOferta ?? 0;
                    $nombre = $datos->nombre ?? '';
                    $marca = $datos->marca ?? '';
                    $codigo = $datos->codigo ?? '';
                    $peso = $datos->peso ?? '';
                    $TiempoEn = $datos->TiempoEn ?? '';
                    $TiempoEnAg = $datos->TiempoEnAg ?? '';
                    $PDF = $datos->PDF ?? 'N/A';
                    $numParte = $datos->numParte ?? '';
                    $almacen = $datos->almacen ?? '';
                    $almacenUbi = $datos->almacenUbi ?? '';
                
                    $publicarMeli = $datos->publicarMeli ?? 0;
                    $meliCategoryId = $datos->meliCategoryId ?? '';
                    $meliCategoryName = $datos->meliCategoryName ?? '';
                    $meliListingTypeId = $datos->meliListingTypeId ?? 'gold_special';
                
                    $Resultado = InsertarProducto(
                        $Categoria,
                        $Estado,
                        $Estatus,
                        $Oferta,
                        $Stock,
                        $descripcion,
                        $empresa,
                        $estrellas,
                        $img,
                        $monto,
                        $montoOferta,
                        $nombre,
                        $marca,
                        $codigo,
                        $peso,
                        $TiempoEn,
                        $TiempoEnAg,
                        $PDF,
                       
                        $numParte,
                        $almacen,
                        $almacenUbi,
                        $publicarMeli,
                        $meliCategoryId,
                        $meliCategoryName,
                        $meliListingTypeId
                    );
                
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
				case 'buscarCategoriasMeli':
                    require_once './MercadoLibreService.php';
                
                    $input = json_decode(file_get_contents("php://input"), true);
                    $q = $input['q'] ?? $_POST['q'] ?? '';
                
                    $data = buscarCategoriasMercadoLibre($con, $q);
                
                    echo json_encode($data, JSON_UNESCAPED_UNICODE);
                    break;
                case "accionMercadoLibreProducto":
                    $idProducto = intval($datos->idProducto ?? 0);
                    $accion = trim($datos->accion ?? '');
                
                    require_once './MercadoLibreService.php';
                
                    $data = accionMercadoLibreProducto($con, $idProducto, $accion);
                
                    echo json_encode($data, JSON_UNESCAPED_UNICODE);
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
    $numParte = $datos->numParte ?? '';

    $Resultado = updateProducto(
        $id,
        $Categoria,
        $Estado,
        $Estatus,
        $Oferta,
        $Stock,
        $descripcion,
        $monto,
        $montoOferta,
        $nombre,
        $marca,
        $codigo,
        $peso,
        $TiempoEn,
        $TiempoEnAg,
        $PDF,
        $almacen,
        $almacenUbi,
        $numParte
    );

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
                case "ProductsNews":
                    $Resultado = fetchProductsNews();
                    echo $Resultado;
                    break;
                case "ProductsVendidos":
                    $Resultado = fetchProductsVendidos();
                    echo $Resultado;
                    break;
                case "SolicitarVendedor":
                    $idU = intval($datos->idU ?? 0);
                    $nombre = $datos->nombre ?? '';
                    $correoUsuario = $datos->correoUsuario ?? '';
                    $empresa = $datos->empresa ?? '';
                    $telefono = $datos->telefono ?? '';
                    $correo = $datos->correo ?? '';
                    $rfc = $datos->rfc ?? '';
                    $comentarios = $datos->comentarios ?? '';
                
                    $Resultado = SolicitarVendedor(
                        $idU,
                        $nombre,
                        $correoUsuario,
                        $empresa,
                        $telefono,
                        $correo,
                        $rfc,
                        $comentarios
                    );
                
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

    function getNombreEmpresaById($idEmpresa) {
    $conn = conecta();
    $idEmpresa = intval($idEmpresa);

    if ($idEmpresa <= 0) {
        return '';
    }

    $query = mysqli_query($conn, "
        SELECT nombre
        FROM empresas
        WHERE id = $idEmpresa
        LIMIT 1
    ");

    if (!$query || mysqli_num_rows($query) === 0) {
        return '';
    }

    $row = mysqli_fetch_assoc($query);
    return trim($row['nombre'] ?? '');
}

    function read(){
          $query = mysqli_query(conecta(),"SELECT * FROM articulos WHERE Estatus = '1'");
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
    function readEspesifica($Catego, $value, $Oferta, $Estado, $Texto, $Nombre, $Order) {
        $OfertaA = "";
        $EstadoA = "";
        $NombreA = "";
        $articulos = "";
        $text = "";
        
        // Sanitización básica
        $Catego = mysqli_real_escape_string(conecta(), $Catego);
        $Texto = mysqli_real_escape_string(conecta(), $Texto);
        $Nombre = mysqli_real_escape_string(conecta(), $Nombre);
    
        if ($Catego != "") {
            $array = explode(",", $Catego);
            $articulos = implode(",", array_map(function($element) {
                return "'" . mysqli_real_escape_string(conecta(), $element) . "'";
            }, $array));
            $articulos = " AND Categoria in (" . $articulos . ")";
        }
    
        if ($Oferta == 1) {
            $OfertaA = " AND Oferta = 1";
        }
    
        if ($Estado == "1" || $Estado == "2") {
            $EstadoA = " AND Estado = " . mysqli_real_escape_string(conecta(), $Estado);
        }
    
        if ($Texto != "") {
            $text = " AND (descripcion LIKE '%$Texto%' OR numParte LIKE '%$Texto%' OR Marca LIKE '%$Texto%')";
        }
    
        if ($Nombre != "") {
            $NombreA = " AND nombre LIKE '%" . $Nombre . "%'";
        }
    
        switch ($Order) {
            case 1:
                $OrdenarPor = " ORDER BY monto ASC";
                break;
            case 2:
                $OrdenarPor = " ORDER BY monto DESC";
                break;
            case 3:
                $OrdenarPor = " ORDER BY Fecha DESC";
                break;
            default:
                $OrdenarPor = " ORDER BY monto ASC";
                break;
        }
    
        $cadena = "SELECT * FROM articulos WHERE Estatus = 1 " . $articulos . " AND monto BETWEEN " . mysqli_real_escape_string(conecta(), $value[0]) . " AND " . mysqli_real_escape_string(conecta(), $value[1]) . $OfertaA . $EstadoA . $text . $NombreA . $OrdenarPor;
        
        $query = mysqli_query(conecta(), $cadena);
    
        if (!$query) {
            die('Error: ' . mysqli_error(conecta()));
        }
    
        $row2 = $query->fetch_all(MYSQLI_ASSOC);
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
    $conn = conecta();
    $idU = intval($idU);

    $query = mysqli_query($conn, "SELECT IdArticulos FROM gustosarticulos WHERE idUsuario = $idU");

    $ids = [];

    while($row = mysqli_fetch_array($query)){
        $Num = explode(",", $row['IdArticulos']);

        foreach($Num as $idArticulo){
            $idArticulo = intval($idArticulo);
            if($idArticulo > 0){
                $ids[] = $idArticulo;
            }
        }
    }

    if(count($ids) === 0){
        echo 0;
        return;
    }

    $articulos = implode(",", $ids);

    $queryCount = mysqli_query($conn, "
        SELECT COUNT(*) AS total
        FROM articulos
        WHERE id IN ($articulos)
          AND Estatus = '1'
    ");

    $row = mysqli_fetch_assoc($queryCount);
    echo intval($row['total'] ?? 0);
}
function ElementsToCar($idU){
    $conn = conecta();
    $idU = intval($idU);

    $query = mysqli_query($conn, "SELECT IdArticulos FROM carrito WHERE idUsuario = $idU");

    $ids = [];

    while($row = mysqli_fetch_array($query)){
        $Num = explode(",", $row['IdArticulos']);

        foreach($Num as $idArticulo){
            $idArticulo = intval($idArticulo);
            if($idArticulo > 0){
                $ids[] = $idArticulo;
            }
        }
    }

    if(count($ids) === 0){
        echo 0;
        return;
    }

    $articulos = implode(",", $ids);

    $queryCount = mysqli_query($conn, "
        SELECT COUNT(*) AS total
        FROM articulos
        WHERE id IN ($articulos)
          AND Estatus = '1'
    ");

    $row = mysqli_fetch_assoc($queryCount);
    echo intval($row['total'] ?? 0);
}
    function GetElementsGustos($idU){
    $conn = conecta();
    $idU = intval($idU);

    $query = mysqli_query($conn, "SELECT IdArticulos FROM gustosarticulos WHERE idUsuario = $idU");

    $result = [];

    while($row = mysqli_fetch_array($query)){
        $Num = explode(",", $row['IdArticulos']);
        $NewArr = [];

        for($i = 0; $i < count($Num); $i++){
            $idArticulo = intval($Num[$i]);
            if($idArticulo > 0){
                $NewArr[] = $idArticulo;
            }
        }

        if(count($NewArr) > 0){
            $articulos = implode(",", $NewArr);

            $queryArt = mysqli_query($conn, "
                SELECT *
                FROM articulos
                WHERE id IN ($articulos)
                  AND Estatus = '1'
            ");

            if($queryArt){
                while($art = mysqli_fetch_assoc($queryArt)){
                    $result[] = $art;
                }
            }
        }
    }

    echo json_encode($result, JSON_UNESCAPED_UNICODE);
}
    function GetProducto($idP){
        $query = mysqli_query(conecta(),"SELECT * from articulos where id =".$idP);
        $row2 = $query->fetch_all(MYSQLI_ASSOC);
         echo json_encode($row2);
    }
    
    function readCarrito($idU){
    $conn = conecta();
    $idU = intval($idU);

    $query = mysqli_query($conn, "SELECT IdArticulos FROM carrito WHERE idUsuario = $idU");

    $result = [];

    while($row = mysqli_fetch_array($query)){
        $Num = explode(",", $row['IdArticulos']);
        $NewArr = [];

        for($i = 0; $i < count($Num); $i++){
            $idArticulo = intval($Num[$i]);
            if($idArticulo > 0){
                $NewArr[] = $idArticulo;
            }
        }

        if(count($NewArr) > 0){
            $articulos = implode(",", $NewArr);

            $queryArt = mysqli_query($conn, "
                SELECT *
                FROM articulos
                WHERE id IN ($articulos)
                  AND Estatus = '1'
            ");

            if($queryArt){
                while($art = mysqli_fetch_assoc($queryArt)){
                    $result[] = $art;
                }
            }
        }
    }

    echo json_encode($result, JSON_UNESCAPED_UNICODE);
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


    function saveImages($data) {
    header('Content-Type: application/json; charset=utf-8');

    if (!isset($data) || !isset($data['tmp_name']) || $data['error'] !== UPLOAD_ERR_OK) {
        echo json_encode([
            "ok" => false,
            "message" => "No se recibió la imagen correctamente.",
            "error_code" => $data['error'] ?? null
        ], JSON_UNESCAPED_UNICODE);
        return;
    }

    $extension = strtolower(pathinfo($data['name'], PATHINFO_EXTENSION));

    if (!in_array($extension, ['jpg', 'jpeg', 'png'])) {
        echo json_encode([
            "ok" => false,
            "message" => "Formato de imagen no permitido. Solo JPG, JPEG o PNG.",
            "extension" => $extension
        ], JSON_UNESCAPED_UNICODE);
        return;
    }

    $carpeta = __DIR__ . '/Images/';

    if (!is_dir($carpeta)) {
        mkdir($carpeta, 0775, true);
    }

    if (!is_writable($carpeta)) {
        echo json_encode([
            "ok" => false,
            "message" => "La carpeta Images no tiene permisos de escritura."
        ], JSON_UNESCAPED_UNICODE);
        return;
    }

    $name = bin2hex(random_bytes(10)) . ".png";
    $destination = $carpeta . $name;

    switch ($extension) {
        case 'png':
            $image = imagecreatefrompng($data['tmp_name']);
            break;

        case 'jpeg':
        case 'jpg':
            $image = imagecreatefromjpeg($data['tmp_name']);
            break;

        default:
            $image = false;
            break;
    }

    if (!$image) {
        echo json_encode([
            "ok" => false,
            "message" => "No se pudo procesar la imagen. Puede estar dañada o no ser una imagen válida."
        ], JSON_UNESCAPED_UNICODE);
        return;
    }

    $maxWidth = 800;
    $maxHeight = 600;
    $quality = 50;

    $width = imagesx($image);
    $height = imagesy($image);

    if ($width <= 0 || $height <= 0) {
        imagedestroy($image);

        echo json_encode([
            "ok" => false,
            "message" => "La imagen no tiene dimensiones válidas."
        ], JSON_UNESCAPED_UNICODE);
        return;
    }

    $ratio = min($maxWidth / $width, $maxHeight / $height, 1);
    $newWidth = (int) round($width * $ratio);
    $newHeight = (int) round($height * $ratio);

    $newImage = imagecreatetruecolor($newWidth, $newHeight);

    $white = imagecolorallocate($newImage, 255, 255, 255);
    imagefill($newImage, 0, 0, $white);

    imagecopyresampled(
        $newImage,
        $image,
        0,
        0,
        0,
        0,
        $newWidth,
        $newHeight,
        $width,
        $height
    );

    $guardado = imagejpeg($newImage, $destination, $quality);

    imagedestroy($image);
    imagedestroy($newImage);

    if (!$guardado) {
        echo json_encode([
            "ok" => false,
            "message" => "No se pudo guardar la imagen en el servidor."
        ], JSON_UNESCAPED_UNICODE);
        return;
    }

    echo json_encode([
        "ok" => true,
        "filename" => $name
    ], JSON_UNESCAPED_UNICODE);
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
function limpiarTextoParaCodigo($texto) {
    $texto = trim((string)$texto);

    $reemplazos = [
        'Á' => 'A',
        'É' => 'E',
        'Í' => 'I',
        'Ó' => 'O',
        'Ú' => 'U',
        'Ü' => 'U',
        'Ñ' => 'N',
        'á' => 'A',
        'é' => 'E',
        'í' => 'I',
        'ó' => 'O',
        'ú' => 'U',
        'ü' => 'U',
        'ñ' => 'N'
    ];

    $texto = strtr($texto, $reemplazos);
    $texto = strtoupper($texto);

    // Solamente dejamos letras, números y espacios.
    $texto = preg_replace('/[^A-Z0-9\s]/', ' ', $texto);

    // Eliminamos espacios repetidos.
    $texto = preg_replace('/\s+/', ' ', $texto);

    return trim($texto);
}

function obtenerCodigoTipoMaterial($categoria) {
    $categoria = limpiarTextoParaCodigo($categoria);

    if ($categoria === '') {
        return 'MAT';
    }

    /*
     * Códigos controlados para categorías conocidas.
     * Aquí podemos agregar excepciones cuando sea necesario.
     */
    $codigosEspeciales = [
        'REFACCION' => 'REF',
        'TRATAMIENTO Y CONTROL DE AIRE' => 'TCA',
        'PREPARACION DE AIRE' => 'PDA',
        'SISTEMA Y SENSOR DE VISION' => 'SSV'
    ];

    if (isset($codigosEspeciales[$categoria])) {
        return $codigosEspeciales[$categoria];
    }

    $palabrasIgnoradas = [
        'Y',
        'DE',
        'DEL',
        'LA',
        'EL',
        'LOS',
        'LAS',
        'PARA',
        'POR',
        'CON',
        'EN'
    ];

    $palabras = explode(' ', $categoria);

    $palabrasValidas = array_values(
        array_filter(
            $palabras,
            function ($palabra) use ($palabrasIgnoradas) {
                return $palabra !== ''
                    && !in_array($palabra, $palabrasIgnoradas, true);
            }
        )
    );

    if (count($palabrasValidas) === 0) {
        return 'MAT';
    }

    if (count($palabrasValidas) === 1) {
        return str_pad(
            substr($palabrasValidas[0], 0, 3),
            3,
            'X'
        );
    }

    $codigo = '';

    foreach ($palabrasValidas as $palabra) {
        $codigo .= substr($palabra, 0, 1);

        if (strlen($codigo) >= 3) {
            break;
        }
    }

    return str_pad(
        substr($codigo, 0, 3),
        3,
        'X'
    );
}

function generarIdentificadorAlmacen($categoria, $idProducto) {
    $codigoMaterial = obtenerCodigoTipoMaterial($categoria);
    $fecha = date('Ymd');
    $consecutivo = str_pad((string)intval($idProducto), 6, '0', STR_PAD_LEFT);

    return "MRO-{$codigoMaterial}-{$fecha}-{$consecutivo}";
}
function InsertarProducto(
    $Categoria,
    $Estado,
    $Estatus,
    $Oferta,
    $Stock,
    $descripcion,
    $empresa,
    $estrellas,
    $img,
    $monto,
    $montoOferta,
    $nombre,
    $marca,
    $codigo,
    $peso,
    $TiempoEn,
    $TiempoEnAg,
    $PDF,
    $numParte,
    $almacen,
    $almacenUbi,
    $publicarMeli = 0,
    $meliCategoryId = '',
    $meliCategoryName = '',
    $meliListingTypeId = 'gold_special'
) {
    $con = conecta();
$categoriaOriginal = trim((string)$Categoria);
    require_once __DIR__ . '/MercadoLibreService.php';

    $imgs = is_array($img) ? implode(",", $img) : $img;

    $idEmpresa = intval($empresa);

    if ($idEmpresa <= 0) {
        return json_encode([
            "ok" => false,
            "status" => "EmpresaInvalida",
            "message" => "No se recibió una empresa válida."
        ], JSON_UNESCAPED_UNICODE);
    }

    $sqlEmpresa = "SELECT id, nombre FROM empresas WHERE id = $idEmpresa LIMIT 1";
    $queryEmpresa = mysqli_query($con, $sqlEmpresa);

    if (!$queryEmpresa || mysqli_num_rows($queryEmpresa) === 0) {
        return json_encode([
            "ok" => false,
            "status" => "EmpresaNoExiste",
            "message" => "No se encontró la empresa seleccionada."
        ], JSON_UNESCAPED_UNICODE);
    }

    $rowEmpresa = mysqli_fetch_assoc($queryEmpresa);
    $empresaNombre = $rowEmpresa['nombre'] ?? '';

    try {
        $imgs = mysqli_real_escape_string($con, $imgs);
        $nombre = mysqli_real_escape_string($con, $nombre);
        $descripcion = mysqli_real_escape_string($con, $descripcion);
        $Categoria = mysqli_real_escape_string($con, $Categoria);
        $Estatus = mysqli_real_escape_string($con, $Estatus);
        $Estado = mysqli_real_escape_string($con, $Estado);
        $numParte = mysqli_real_escape_string($con, $numParte);
        $marca = mysqli_real_escape_string($con, $marca);
        $codigo = mysqli_real_escape_string($con, $codigo);
        $peso = mysqli_real_escape_string($con, $peso);
        $TiempoEn = mysqli_real_escape_string($con, $TiempoEn);
        $TiempoEnAg = mysqli_real_escape_string($con, $TiempoEnAg);
        $PDF = mysqli_real_escape_string($con, $PDF);
        $almacen = mysqli_real_escape_string($con, $almacen);
        $almacenUbi = mysqli_real_escape_string($con, $almacenUbi);
        $meliCategoryId = mysqli_real_escape_string($con, $meliCategoryId);
        $meliCategoryName = mysqli_real_escape_string($con, $meliCategoryName);
        $meliListingTypeId = mysqli_real_escape_string($con, $meliListingTypeId);

        $publicarMeli = intval($publicarMeli);

        $sqlValidacion = "
    SELECT id
    FROM articulos
    WHERE empresa = $idEmpresa
      AND Estado = '$Estado'
      AND (
            UPPER(CodigoProveedor) = UPPER('$codigo')
            OR UPPER(numParte) = UPPER('$numParte')
          )
    LIMIT 1
";

        $queryValidacion = mysqli_query($con, $sqlValidacion);

        if (!$queryValidacion) {
            return json_encode([
                "ok" => false,
                "status" => "ErrorValidacion",
                "message" => mysqli_error($con)
            ], JSON_UNESCAPED_UNICODE);
        }

        if (mysqli_num_rows($queryValidacion) > 0) {
            return json_encode([
                "ok" => false,
                "status" => "Existe",
                "message" => "El producto ya existe para esta empresa."
            ], JSON_UNESCAPED_UNICODE);
        }

        $meliStatusSql = $publicarMeli === 1 ? "'pendiente'" : "NULL";
        $meliCategorySql = $publicarMeli === 1 && $meliCategoryId !== '' ? "'$meliCategoryId'" : "NULL";
        $meliCategoryNameSql = $publicarMeli === 1 && $meliCategoryName !== '' ? "'$meliCategoryName'" : "NULL";
        $meliListingSql = $publicarMeli === 1 && $meliListingTypeId !== '' ? "'$meliListingTypeId'" : "NULL";
$identificadorTemporal = 'TMP-' . bin2hex(random_bytes(10));
$identificadorTemporal = mysqli_real_escape_string($con, $identificadorTemporal);
        $sql = "
            INSERT INTO articulos (
                identificadorA,
                img,
                empresa,
                nombre,
                descripcion,
                estrellas,
                monto,
                montoOferta,
                Categoria,
                Stock,
                Estatus,
                Fecha,
                Estado,
                Oferta,
                numParte,
                Marca,
                CodigoProveedor,
                Peso,
                TempodeEntrega,
                TempoDdeEntregaAgotado,
                PDF,
                almacen,
                ubiAlma,
                meli_item_id,
                meli_status,
                meli_category_id,
                meli_category_name,
                meli_listing_type_id
            ) VALUES (
                '$identificadorTemporal',
                '$imgs',
                $idEmpresa,
                '$nombre',
                '$descripcion',
                " . intval($estrellas) . ",
                " . floatval($monto) . ",
                " . floatval($montoOferta) . ",
                '$Categoria',
                " . intval($Stock) . ",
                '$Estatus',
                CURDATE(),
                '$Estado',
                " . intval($Oferta) . ",
                '$numParte',
                '$marca',
                '$codigo',
                '$peso',
                '$TiempoEn',
                '$TiempoEnAg',
                '$PDF',
                '$almacen',
                '$almacenUbi',
                NULL,
                $meliStatusSql,
                $meliCategorySql,
                $meliCategoryNameSql,
                $meliListingSql
            )
        ";

        $query = mysqli_query($con, $sql);

        if (!$query) {
            return json_encode([
                "ok" => false,
                "status" => "ErrorInsertar",
                "message" => mysqli_error($con),
                "sql" => $sql
            ], JSON_UNESCAPED_UNICODE);
        }

        $idProducto = mysqli_insert_id($con);
$identificadorA = generarIdentificadorAlmacen(
    $categoriaOriginal,
    $idProducto
);

$identificadorAEscapado = mysqli_real_escape_string(
    $con,
    $identificadorA
);

$sqlIdentificador = "
    UPDATE articulos
    SET identificadorA = '$identificadorAEscapado'
    WHERE id = $idProducto
    LIMIT 1
";

$queryIdentificador = mysqli_query($con, $sqlIdentificador);

if (!$queryIdentificador) {
    return json_encode([
        "ok" => false,
        "status" => "ErrorIdentificador",
        "message" => "El producto se creó, pero no se pudo generar su identificador de almacén.",
        "error" => mysqli_error($con),
        "idProducto" => $idProducto
    ], JSON_UNESCAPED_UNICODE);
}
        if ($publicarMeli === 1) {

            $productoMeli = [
                "id" => $idProducto,
                "identificadorA" => $identificadorA,
                "img" => $imgs,

                // Para Mercado Libre puedes seguir mandando el nombre,
                // aunque en la tabla guardes el id.
                "empresa" => $empresaNombre,
                "idEmpresa" => $idEmpresa,

                "nombre" => $nombre,
                "descripcion" => $descripcion,
                "estrellas" => $estrellas,
                "monto" => $monto,
                "montoOferta" => $montoOferta,
                "Categoria" => $Categoria,
                "Stock" => $Stock,
                "Estatus" => $Estatus,
                "Estado" => $Estado,
                "Oferta" => $Oferta,
                "numParte" => $numParte,

                "Marca" => $marca,
                "marca" => $marca,

                "CodigoProveedor" => $codigo,
                "codigo" => $codigo,

                "Peso" => $peso,
                "TempodeEntrega" => $TiempoEn,
                "TempoDdeEntregaAgotado" => $TiempoEnAg,
                "PDF" => $PDF,
                "almacen" => $almacen,
                "ubiAlma" => $almacenUbi,

                "meli_category_id" => $meliCategoryId,
                "meli_category_name" => $meliCategoryName,
                "meli_listing_type_id" => $meliListingTypeId
            ];

            $resMeli = publicarProductoMercadoLibreCuentaPrincipal($con, $productoMeli);

            if (!empty($resMeli["ok"])) {
                $meliItemId = mysqli_real_escape_string($con, $resMeli["meli_item_id"] ?? '');

                $sqlUpdateMeli = "
                    UPDATE articulos SET 
                        meli_item_id = '$meliItemId',
                        meli_status = 'publicado'
                    WHERE id = $idProducto
                ";

                mysqli_query($con, $sqlUpdateMeli);

                return json_encode([
                    "ok" => true,
                    "status" => "Insertado",
                    "idProducto" => $idProducto,
                    "empresa" => $idEmpresa,
                    "meli" => "publicado",
                    "meli_item_id" => $meliItemId,
                    "responseMeli" => $resMeli
                ], JSON_UNESCAPED_UNICODE);
            }

            mysqli_query($con, "
                UPDATE articulos SET 
                    meli_status = 'error'
                WHERE id = $idProducto
            ");

            return json_encode([
                "ok" => true,
                "status" => "Insertado",
                "idProducto" => $idProducto,
                "empresa" => $idEmpresa,
                "meli" => "error",
                "meli_error" => $resMeli
            ], JSON_UNESCAPED_UNICODE);
        }

        return json_encode([
            "ok" => true,
            "status" => "Insertado",
            "idProducto" => $idProducto,
            "empresa" => $idEmpresa,
            "meli" => "no_publicado"
        ], JSON_UNESCAPED_UNICODE);

    } catch (Exception $e) {
        return json_encode([
            "ok" => false,
            "status" => "Excepcion",
            "message" => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
}
function DataExcel($datos) {
    $conn = conecta();
    $dataInsertada = 0;

    if (!is_array($datos)) {
        echo 0;
        return;
    }

    for ($i = 0; $i < count($datos); $i++) {
        $item = $datos[$i];

        $idEmpresa = intval($item->IdEmpresaDB ?? 0);

        if ($idEmpresa <= 0) {
            continue;
        }

        $empresaExiste = mysqli_query($conn, "
            SELECT id 
            FROM empresas 
            WHERE id = $idEmpresa 
            LIMIT 1
        ");

        if (!$empresaExiste || mysqli_num_rows($empresaExiste) === 0) {
            continue;
        }

        $Estado = "2";
        if (strtoupper(trim((string)($item->D4 ?? ''))) === "NUEVO") {
            $Estado = "1";
        }

        $Oferta = "0";
        if (floatval($item->D7 ?? 0) > 0) {
            $Oferta = "1";
        }

        $montoOferta = 0;
        if (floatval($item->D7 ?? 0) > 0) {
            $montoOferta = floatval($item->D7);
        }

        if (
            strtoupper(trim((string)($item->D12 ?? ''))) === "INMEDIATO" ||
            strtoupper(trim((string)($item->D12 ?? ''))) === "INMEDIATA"
        ) {
            $diasF1 = "1 a 3 dias habiles";
        } else {
            $diasF1 = $item->D12 ?? '';
        }

        $identificadorA = mysqli_real_escape_string($conn, trim((string)($item->D1 ?? '')));
        $nombre = mysqli_real_escape_string($conn, trim((string)($item->D2 ?? '')));
        $categoria = mysqli_real_escape_string($conn, trim((string)($item->D3 ?? '')));
        $descripcion = mysqli_real_escape_string($conn, trim((string)($item->D5 ?? '')));
        $monto = floatval($item->D6 ?? 0);
        $numParte = mysqli_real_escape_string($conn, trim((string)($item->D8 ?? '')));
        $marca = mysqli_real_escape_string($conn, trim((string)($item->D9 ?? '')));
        $codigoProveedor = mysqli_real_escape_string($conn, trim((string)($item->D10 ?? '')));
        $peso = mysqli_real_escape_string($conn, trim((string)($item->D11 ?? '')));
        $diasF1 = mysqli_real_escape_string($conn, trim((string)$diasF1));
        $tiempoAgotado = mysqli_real_escape_string($conn, trim((string)($item->D13 ?? '')));
        $stock = intval($item->D14 ?? 0);
        $almacen = mysqli_real_escape_string($conn, trim((string)($item->D15 ?? '')));
        $ubiAlma = mysqli_real_escape_string($conn, trim((string)($item->D16 ?? '')));

        if ($identificadorA === '') {
            continue;
        }

        try {
            $sqlValidacion = "
                SELECT id 
                FROM articulos 
                WHERE UPPER(identificadorA) = UPPER('$identificadorA') 
                  AND empresa = $idEmpresa
                  AND Estado = '$Estado'
                LIMIT 1
            ";

            $queryValidacion = mysqli_query($conn, $sqlValidacion);

            if ($queryValidacion && mysqli_num_rows($queryValidacion) == 0) {
                $sql = "
                    INSERT INTO articulos (
                        identificadorA,
                        img,
                        empresa,
                        nombre,
                        descripcion,
                        estrellas,
                        monto,
                        montoOferta,
                        Categoria,
                        Stock,
                        Estatus,
                        Fecha,
                        Estado,
                        Oferta,
                        numParte,
                        Marca,
                        CodigoProveedor,
                        Peso,
                        TempodeEntrega,
                        TempoDdeEntregaAgotado,
                        PDF,
                        almacen,
                        ubiAlma,
                        meli_item_id,
                        meli_status,
                        meli_category_id,
                        meli_category_name,
                        meli_listing_type_id
                    ) VALUES (
                        '$identificadorA',
                        NULL,
                        $idEmpresa,
                        '$nombre',
                        '$descripcion',
                        5,
                        $monto,
                        $montoOferta,
                        '$categoria',
                        $stock,
                        '1',
                        CURDATE(),
                        '$Estado',
                        $Oferta,
                        '$numParte',
                        '$marca',
                        '$codigoProveedor',
                        '$peso',
                        '$diasF1',
                        '$tiempoAgotado',
                        NULL,
                        '$almacen',
                        '$ubiAlma',
                        NULL,
                        NULL,
                        NULL,
                        NULL,
                        NULL
                    )
                ";

                $query = mysqli_query($conn, $sql);

                if ($query) {
                    $dataInsertada++;
                }
            }
        } catch (Exception $e) {
            // Puedes activar log si quieres
        }
    }

    echo $dataInsertada;
}

function getMyProducts($idEmpresa) {
    $conn = conecta();
    $idEmpresa = intval($idEmpresa);

    if ($idEmpresa <= 0) {
        echo json_encode([]);
        return;
    }

    $sql = "
        SELECT 
            a.*,
            e.nombre AS nombreEmpresa
        FROM articulos a
        LEFT JOIN empresas e ON e.id = a.empresa
        WHERE a.empresa = $idEmpresa
        ORDER BY a.id DESC
    ";

    $query = mysqli_query($conn, $sql);
    $art = $query ? $query->fetch_all(MYSQLI_ASSOC) : [];

    echo json_encode($art, JSON_UNESCAPED_UNICODE);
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
function updateProducto(
    $id,
    $Categoria,
    $Estado,
    $Estatus,
    $Oferta,
    $Stock,
    $descripcion,
    $monto,
    $montoOferta,
    $nombre,
    $marca,
    $codigo,
    $peso,
    $TiempoEn,
    $TiempoEnAg,
    $PDF,
    $almacen,
    $almacenUbi,
    $numParte
) {
    $con = conecta();

    $id = intval($id);
    $Stock = intval($Stock);
    $Oferta = intval($Oferta);
    $monto = floatval($monto);
    $montoOferta = floatval($montoOferta);

    $Categoria = mysqli_real_escape_string($con, $Categoria);
    $Estado = mysqli_real_escape_string($con, $Estado);
    $Estatus = mysqli_real_escape_string($con, $Estatus);
    $descripcion = mysqli_real_escape_string($con, $descripcion);
    $nombre = mysqli_real_escape_string($con, $nombre);
    $marca = mysqli_real_escape_string($con, $marca);
    $codigo = mysqli_real_escape_string($con, $codigo);
    $peso = mysqli_real_escape_string($con, $peso);
    $TiempoEn = mysqli_real_escape_string($con, $TiempoEn);
    $TiempoEnAg = mysqli_real_escape_string($con, $TiempoEnAg);
    $PDF = mysqli_real_escape_string($con, $PDF);
    $almacen = mysqli_real_escape_string($con, $almacen);
    $almacenUbi = mysqli_real_escape_string($con, $almacenUbi);
    $numParte = mysqli_real_escape_string($con, $numParte);

    $sql = "
        UPDATE articulos SET
            nombre = '$nombre',
            descripcion = '$descripcion',
            monto = $monto,
            montoOferta = $montoOferta,
            Categoria = '$Categoria',
            Stock = $Stock,
            Estado = '$Estado',
            Estatus = '$Estatus',
            Oferta = $Oferta,
            Marca = '$marca',
            CodigoProveedor = '$codigo',
            Peso = '$peso',
            TempodeEntrega = '$TiempoEn',
            TempoDdeEntregaAgotado = '$TiempoEnAg',
            PDF = '$PDF',
            almacen = '$almacen',
            ubiAlma = '$almacenUbi',
            numParte = '$numParte'
        WHERE id = $id
    ";

    $query = mysqli_query($con, $sql);

    if (!$query) {
        echo json_encode([
            "ok" => false,
            "message" => mysqli_error($con),
            "sql" => $sql
        ], JSON_UNESCAPED_UNICODE);
        return;
    }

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
    function head2misproductos($idEmpresa, $BusIden) {
    $conn = conecta();

    $idEmpresa = intval($idEmpresa);
    $BusIden = mysqli_real_escape_string($conn, trim((string)$BusIden));

    if ($idEmpresa <= 0) {
        echo json_encode([]);
        return;
    }

    $query = mysqli_query($conn, "
        SELECT 
            a.*,
            e.nombre AS nombreEmpresa
        FROM articulos a
        LEFT JOIN empresas e ON e.id = a.empresa
        WHERE a.empresa = $idEmpresa
          AND (
                a.identificadorA LIKE '%$BusIden%'
                OR a.id LIKE '%$BusIden%'
                OR a.numParte LIKE '%$BusIden%'
              )
        ORDER BY 
            a.Estatus,
            CASE WHEN a.Estatus = '0' THEN 1 ELSE 0 END,
            a.id ASC
    ");

    $result = [];

    if ($query) {
        while ($row = mysqli_fetch_assoc($query)) {
            $result[] = $row;
        }
    }

    echo json_encode($result, JSON_UNESCAPED_UNICODE);
    mysqli_close($conn);
}
    function GetUserByProveedor($idEmpresa){
        $conn = conecta();
        $idEmpresa = intval($idEmpresa);

        $query = mysqli_query($conn, "
            SELECT
                u.*,
                e.nombre AS nombreEmpresa
            FROM usuarios u
            LEFT JOIN empresas e ON e.id = u.Empresa
            WHERE u.Empresa = $idEmpresa
            ORDER BY u.id ASC
        ");

        $result = array();

        if ($query) {
            while ($row = mysqli_fetch_assoc($query)) {
                if (isset($row['Password']) && $row['Password'] !== '' && $row['Password'] !== '123') {
                    $desencriptada = desencriptarPassword($row['Password']);
                    $row['Password'] = $desencriptada !== false ? $desencriptada : '';
                }
                $result[] = $row;
            }
        }

        echo json_encode($result);
        mysqli_close($conn);
    }
    function EditUserByProveedor($Nombre, $Password, $UserType, $Estatus, $id){
        $conn = conecta();
         $encryptedPassword = encriptarPassword($Password);
        $query = mysqli_query($conn, "UPDATE usuarios set Nombre = '$Nombre',Password = '$encryptedPassword', tipoUser = '$UserType', Estatus = '$Estatus'  WHERE id =$id");
    }
    function NewUserByProveedor($Nombre, $Password, $UserType, $Correo, $id){
        $conn = conecta();

        $Nombre = mysqli_real_escape_string($conn, trim((string)$Nombre));
        $Correo = mysqli_real_escape_string($conn, trim((string)$Correo));
        $UserType = intval($UserType);
        $id = intval($id);

        if ($Nombre === '' || $Correo === '' || trim((string)$Password) === '') {
            echo "DatosIncompletos";
            return;
        }

        $sql1 = "SELECT id FROM usuarios WHERE Correo = '$Correo' LIMIT 1";
        $result = mysqli_query($conn, $sql1);

        if ($result && mysqli_num_rows($result) > 0) {
            echo "YaExiste";
            return;
        }

        $empresaExiste = mysqli_query($conn, "SELECT id FROM empresas WHERE id = $id LIMIT 1");
        if (!$empresaExiste || mysqli_num_rows($empresaExiste) === 0) {
            echo "EmpresaNoExiste";
            return;
        }

        $encryptedPassword = encriptarPassword($Password);
        $encryptedPassword = mysqli_real_escape_string($conn, $encryptedPassword);

        $sql = "
            INSERT INTO usuarios (
                Nombre,
                Correo,
                Password,
                img,
                google,
                tipoUser,
                Empresa,
                Estatus
            ) VALUES (
                '$Nombre',
                '$Correo',
                '$encryptedPassword',
                NULL,
                0,
                '$UserType',
                $id,
                1
            )
        ";

        if (mysqli_query($conn, $sql)) {
            $lastInsertId = mysqli_insert_id($conn);

            mysqli_query($conn, "
                INSERT INTO datosgenerales (
                    idusuario,
                    telefono,
                    pais,
                    estado,
                    municipio,
                    Direccion,
                    CP,
                    latitude,
                    longitude,
                    Pais2,
                    Estado2,
                    Municipio2,
                    Direccion2,
                    CP2
                ) VALUES (
                    $lastInsertId,
                    NULL,
                    NULL,
                    NULL,
                    NULL,
                    NULL,
                    NULL,
                    NULL,
                    NULL,
                    NULL,
                    NULL,
                    NULL,
                    NULL,
                    NULL
                )
            ");

            echo "RegistroUsuario";
            return;
        }

        echo "Error al insertar el registro: " . mysqli_error($conn);
    }
    function fetchProductsNews(){
            $query = mysqli_query(conecta(),"SELECT * FROM articulos order by id desc limit 10");
            $dat=[];
            $row2 = $query->fetch_all(MYSQLI_ASSOC);
            array_push($dat, $row2);
            while($row = mysqli_fetch_array($query)){ 
                $row2 = $query->fetch_all(MYSQLI_ASSOC);
                array_push($dat, $row2);
            }
            echo json_encode($row2);
      
    }
    function SolicitarVendedor($idU, $nombre, $correoUsuario, $empresa, $telefono, $correo, $rfc, $comentarios) {
    date_default_timezone_set('America/Mexico_City');

    $adminEmail = 'deleon@badgerautomation.com';

    $idU = intval($idU);
    $nombre = trim((string)$nombre);
    $correoUsuario = trim((string)$correoUsuario);
    $empresa = trim((string)$empresa);
    $telefono = trim((string)$telefono);
    $correo = trim((string)$correo);
    $rfc = trim((string)$rfc);
    $comentarios = trim((string)$comentarios);

    if ($empresa === '') {
        return 'FaltaEmpresa';
    }

    if ($telefono === '') {
        return 'FaltaTelefono';
    }

    if ($correo === '') {
        return 'FaltaCorreo';
    }

    $fecha = date('Y-m-d H:i:s');

    $asunto = 'Nueva solicitud de vendedor BA-MRO';

    $mensajeHtml = '
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Nueva solicitud de vendedor</title>
        </head>
        <body style="margin:0;padding:0;background:#f4f6f8;font-family:Arial,Helvetica,sans-serif;color:#111827;">
            <div style="max-width:680px;margin:0 auto;padding:24px;">
                <div style="background:#111827;color:#ffffff;padding:22px 26px;border-radius:16px 16px 0 0;">
                    <h2 style="margin:0;font-size:22px;">Nueva solicitud de vendedor</h2>
                    <p style="margin:8px 0 0;color:#d1d5db;font-size:14px;">BA-MRO Marketplace</p>
                </div>

                <div style="background:#ffffff;padding:26px;border-radius:0 0 16px 16px;box-shadow:0 10px 30px rgba(15,23,42,0.08);">
                    <p style="font-size:15px;margin-top:0;">
                        Un usuario solicitó convertirse en vendedor dentro de BA-MRO.
                    </p>

                    <table style="width:100%;border-collapse:collapse;margin-top:18px;">
                        <tr>
                            <td style="padding:10px;border-bottom:1px solid #e5e7eb;font-weight:bold;width:210px;">ID Usuario</td>
                            <td style="padding:10px;border-bottom:1px solid #e5e7eb;">' . htmlspecialchars((string)$idU, ENT_QUOTES, 'UTF-8') . '</td>
                        </tr>
                        <tr>
                            <td style="padding:10px;border-bottom:1px solid #e5e7eb;font-weight:bold;">Nombre usuario</td>
                            <td style="padding:10px;border-bottom:1px solid #e5e7eb;">' . htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') . '</td>
                        </tr>
                        <tr>
                            <td style="padding:10px;border-bottom:1px solid #e5e7eb;font-weight:bold;">Correo usuario</td>
                            <td style="padding:10px;border-bottom:1px solid #e5e7eb;">' . htmlspecialchars($correoUsuario, ENT_QUOTES, 'UTF-8') . '</td>
                        </tr>
                        <tr>
                            <td style="padding:10px;border-bottom:1px solid #e5e7eb;font-weight:bold;">Empresa solicitante</td>
                            <td style="padding:10px;border-bottom:1px solid #e5e7eb;">' . htmlspecialchars($empresa, ENT_QUOTES, 'UTF-8') . '</td>
                        </tr>
                        <tr>
                            <td style="padding:10px;border-bottom:1px solid #e5e7eb;font-weight:bold;">Teléfono</td>
                            <td style="padding:10px;border-bottom:1px solid #e5e7eb;">' . htmlspecialchars($telefono, ENT_QUOTES, 'UTF-8') . '</td>
                        </tr>
                        <tr>
                            <td style="padding:10px;border-bottom:1px solid #e5e7eb;font-weight:bold;">Correo contacto</td>
                            <td style="padding:10px;border-bottom:1px solid #e5e7eb;">' . htmlspecialchars($correo, ENT_QUOTES, 'UTF-8') . '</td>
                        </tr>
                        <tr>
                            <td style="padding:10px;border-bottom:1px solid #e5e7eb;font-weight:bold;">RFC</td>
                            <td style="padding:10px;border-bottom:1px solid #e5e7eb;">' . htmlspecialchars($rfc !== '' ? $rfc : 'No capturado', ENT_QUOTES, 'UTF-8') . '</td>
                        </tr>
                        <tr>
                            <td style="padding:10px;border-bottom:1px solid #e5e7eb;font-weight:bold;">Fecha</td>
                            <td style="padding:10px;border-bottom:1px solid #e5e7eb;">' . htmlspecialchars($fecha, ENT_QUOTES, 'UTF-8') . '</td>
                        </tr>
                    </table>

                    <div style="margin-top:22px;">
                        <h3 style="font-size:16px;margin:0 0 8px;">Comentarios</h3>
                        <div style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:12px;padding:14px;line-height:1.5;">
                            ' . nl2br(htmlspecialchars($comentarios !== '' ? $comentarios : 'Sin comentarios.', ENT_QUOTES, 'UTF-8')) . '
                        </div>
                    </div>
                </div>
            </div>
        </body>
        </html>
    ';

    $headers = [];
    $headers[] = 'MIME-Version: 1.0';
    $headers[] = 'Content-type: text/html; charset=UTF-8';
    $headers[] = 'From: BA-MRO <no-reply@badgercore.cloud>';
    $headers[] = 'Reply-To: ' . $correo;

    $enviado = mail(
        $adminEmail,
        '=?UTF-8?B?' . base64_encode($asunto) . '?=',
        $mensajeHtml,
        implode("\r\n", $headers)
    );

    if (!$enviado) {
        return 'ErrorCorreo';
    }

    return 'SolicitudEnviada';
}
    function fetchProductsVendidos(){
        $query = mysqli_query(conecta(),"SELECT * FROM articulos order by monto desc limit 10");
        $dat=[];
        $row2 = $query->fetch_all(MYSQLI_ASSOC);
        array_push($dat, $row2);
        while($row = mysqli_fetch_array($query)){ 
            $row2 = $query->fetch_all(MYSQLI_ASSOC);
            array_push($dat, $row2);
        }
        echo json_encode($row2);
  
}
?>