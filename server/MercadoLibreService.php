<?php
// Server/MercadoLibreService.php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

date_default_timezone_set('America/Mexico_City');

require_once __DIR__ . '/meli_config.php';

/**
 * Publicar producto usando la cuenta principal de Mercado Libre.
 */
function publicarProductoMercadoLibreCuentaPrincipal($con, $producto)
{
    try {
        $accessToken = obtenerAccessTokenMercadoLibrePrincipal($con);

        if (!$accessToken) {
            return [
                "ok" => false,
                "message" => "No hay cuenta de Mercado Libre configurada."
            ];
        }

        return publicarProductoMercadoLibre($con, $accessToken, $producto);

    } catch (Exception $e) {
        return [
            "ok" => false,
            "message" => $e->getMessage()
        ];
    }
}

/**
 * Obtener access token vigente.
 * Si ya venció, lo renueva.
 */
function obtenerAccessTokenMercadoLibrePrincipal($con)
{
    $sql = "
        SELECT id, access_token, refresh_token, expires_at
        FROM mercado_libre_tokens
        WHERE id = 1
        LIMIT 1
    ";

    $query = mysqli_query($con, $sql);

    if (!$query || mysqli_num_rows($query) == 0) {
        return null;
    }

    $tokenData = mysqli_fetch_assoc($query);

    $expiresAt = !empty($tokenData["expires_at"])
        ? strtotime($tokenData["expires_at"])
        : 0;

    if ($expiresAt > time()) {
        return $tokenData["access_token"];
    }

    return renovarTokenMercadoLibrePrincipal($con, $tokenData["refresh_token"]);
}

/**
 * Renovar access token usando refresh token.
 */
function renovarTokenMercadoLibrePrincipal($con, $refreshToken)
{
    $url = "https://api.mercadolibre.com/oauth/token";

    $postData = [
        "grant_type" => "refresh_token",
        "client_id" => MELI_CLIENT_ID,
        "client_secret" => MELI_CLIENT_SECRET,
        "refresh_token" => $refreshToken
    ];

    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query($postData),
        CURLOPT_HTTPHEADER => [
            "Content-Type: application/x-www-form-urlencoded",
            "Accept: application/json"
        ]
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);

    curl_close($ch);

    if ($error) {
        throw new Exception("Error CURL al renovar token: " . $error);
    }

    $data = json_decode($response, true);

    if ($httpCode < 200 || $httpCode >= 300 || empty($data["access_token"])) {
        throw new Exception("No se pudo renovar token ML. HTTP $httpCode: " . $response);
    }

    $access_token = mysqli_real_escape_string($con, $data["access_token"]);
    $new_refresh_token = mysqli_real_escape_string($con, $data["refresh_token"] ?? $refreshToken);
    $token_type = mysqli_real_escape_string($con, $data["token_type"] ?? "Bearer");
    $expires_in = intval($data["expires_in"] ?? 21600);
    $scope = mysqli_real_escape_string($con, $data["scope"] ?? "");
    $user_id = mysqli_real_escape_string($con, $data["user_id"] ?? "");
    $expires_at = date("Y-m-d H:i:s", time() + $expires_in - 300);

    $sqlUpdate = "
        UPDATE mercado_libre_tokens SET
            user_id = '$user_id',
            access_token = '$access_token',
            refresh_token = '$new_refresh_token',
            token_type = '$token_type',
            expires_in = $expires_in,
            expires_at = '$expires_at',
            scope = '$scope',
            updated_at = NOW()
        WHERE id = 1
    ";

    if (!mysqli_query($con, $sqlUpdate)) {
        throw new Exception("Error actualizando token ML: " . mysqli_error($con));
    }

    return $data["access_token"];
}

/**
 * Publicar producto en Mercado Libre.
 */
function publicarProductoMercadoLibre($con, $accessToken, $producto)
{
    $url = "https://api.mercadolibre.com/items";

    $pictures = prepararImagenesMercadoLibre($producto);

    if (empty($pictures)) {
        return [
            "ok" => false,
            "message" => "El producto no tiene imágenes válidas para Mercado Libre."
        ];
    }

    $categoria = obtenerCategoriaMercadoLibre($con, $producto, $accessToken);

    if (empty($categoria) || strpos($categoria, "MLM") !== 0) {
        return [
            "ok" => false,
            "message" => "No se pudo obtener una categoría válida de Mercado Libre.",
            "categoria_interna" => $producto["Categoria"] ?? null,
            "meli_category_id_recibido" => $producto["meli_category_id"] ?? null
        ];
    }

    $nombre = trim($producto["nombre"] ?? "");
    $monto = floatval($producto["monto"] ?? 0);
    $stock = intval($producto["Stock"] ?? 0);
    $estado = $producto["Estado"] ?? "1";

    $marca = trim($producto["Marca"] ?? $producto["marca"] ?? "Genérica");
    $numParte = trim($producto["numParte"] ?? "");
    $codigo = trim($producto["CodigoProveedor"] ?? $producto["codigo"] ?? $producto["identificadorA"] ?? "");

    if ($nombre === "") {
        return [
            "ok" => false,
            "message" => "El producto no tiene nombre."
        ];
    }

    if ($monto <= 0) {
        return [
            "ok" => false,
            "message" => "El producto debe tener precio mayor a 0."
        ];
    }

    if ($stock <= 0) {
        return [
            "ok" => false,
            "message" => "El producto debe tener stock mayor a 0."
        ];
    }

    $titleMeli = construirTituloMercadoLibre($producto, $categoria);

    $baseAttributes = [
        [
            "id" => "BRAND",
            "value_name" => $marca !== "" ? $marca : "Genérica"
        ],
        [
            "id" => "MODEL",
            "value_name" => $numParte !== "" ? $numParte : $codigo
        ],
        [
            "id" => "SELLER_SKU",
            "value_name" => $codigo !== "" ? $codigo : $numParte
        ]
    ];

    $attributes = prepararAtributosMercadoLibre($accessToken, $categoria, $producto, $baseAttributes);

    $payload = [
        "title" => $titleMeli,
        "category_id" => $categoria,
        "price" => $monto,
        "currency_id" => "MXN",
        "available_quantity" => $stock,
        "buying_mode" => "buy_it_now",
        "condition" => ($estado == "1") ? "new" : "used",
        "listing_type_id" => !empty($producto["meli_listing_type_id"])
            ? $producto["meli_listing_type_id"]
            : (!empty($producto["meliListingTypeId"]) ? $producto["meliListingTypeId"] : "gold_special"),
        "pictures" => $pictures,
        "attributes" => $attributes
    ];

    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            "Authorization: Bearer " . $accessToken,
            "Content-Type: application/json",
            "Accept: application/json"
        ],
        CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);

    curl_close($ch);

    if ($error) {
        return [
            "ok" => false,
            "message" => $error,
            "payload" => $payload
        ];
    }

    $data = json_decode($response, true);

    if ($httpCode >= 200 && $httpCode < 300) {
        return [
            "ok" => true,
            "meli_item_id" => $data["id"] ?? null,
            "response" => $data,
            "payload" => $payload
        ];
    }

    $precioMinimo = extraerPrecioMinimoMercadoLibre($data);
    $atributosFaltantes = extraerAtributosFaltantesMercadoLibre($data);
    $mensajeUsuario = extraerMensajeValidacionMercadoLibre($data, $precioMinimo, $atributosFaltantes);

    return [
        "ok" => false,
        "httpCode" => $httpCode,
        "message" => $mensajeUsuario,
        "precio_minimo_meli" => $precioMinimo,
        "atributos_faltantes" => $atributosFaltantes,
        "response" => $data,
        "raw" => $response,
        "payload" => $payload
    ];
}

/**
 * Construir título más descriptivo para evitar error de título corto.
 */
function construirTituloMercadoLibre($producto, $categoria = '')
{
    $nombre = trim($producto["nombre"] ?? "");
    $marca = trim($producto["Marca"] ?? $producto["marca"] ?? "");
    $modelo = trim($producto["numParte"] ?? "");
    $categoriaInterna = trim($producto["Categoria"] ?? "");
    $codigo = trim($producto["CodigoProveedor"] ?? $producto["codigo"] ?? "");

    $partes = [];

    if ($marca !== "") {
        $partes[] = $marca;
    }

    if ($nombre !== "") {
        $partes[] = $nombre;
    }

    if ($modelo !== "") {
        $partes[] = "Modelo " . $modelo;
    } elseif ($codigo !== "") {
        $partes[] = "SKU " . $codigo;
    }

    if ($categoriaInterna !== "") {
        $partes[] = $categoriaInterna;
    }

    $titulo = trim(implode(" ", $partes));

    if (mb_strlen($titulo, "UTF-8") < 20) {
        $titulo .= " Producto Industrial Nuevo";
    }

    return mb_substr($titulo, 0, 60, "UTF-8");
}

/**
 * Preparar imágenes.
 */
function prepararImagenesMercadoLibre($producto)
{
    $pictures = [];

    $imgRaw = $producto["img"] ?? "";

    if (is_array($imgRaw)) {
        $imagenes = $imgRaw;
    } else {
        $imagenes = explode(",", $imgRaw);
    }

    foreach ($imagenes as $img) {
        $img = trim($img);

        if ($img === "" || strtoupper($img) === "N/A") {
            continue;
        }

        $pictures[] = [
            "source" => "https://ba-mro.mx/Server/Images/" . rawurlencode($img)
        ];
    }

    return $pictures;
}

/**
 * Obtener categoría ML.
 */
function obtenerCategoriaMercadoLibre($con, $producto, $accessToken)
{
    $meliCategoryId = trim(
        $producto["meli_category_id"]
        ?? $producto["meliCategoryId"]
        ?? ""
    );

    if ($meliCategoryId !== "" && strpos($meliCategoryId, "MLM") === 0) {
        return $meliCategoryId;
    }

    return predecirCategoriaMercadoLibre($accessToken, $producto);
}

/**
 * Predecir categoría usando título y descripción.
 */
function predecirCategoriaMercadoLibre($accessToken, $producto)
{
    $titulo = trim(
        ($producto["nombre"] ?? "") . " " .
        ($producto["descripcion"] ?? "") . " " .
        ($producto["Marca"] ?? $producto["marca"] ?? "") . " " .
        ($producto["numParte"] ?? "") . " " .
        ($producto["Categoria"] ?? "")
    );

    if ($titulo === "") {
        return null;
    }

    $url = "https://api.mercadolibre.com/sites/MLM/domain_discovery/search?" . http_build_query([
        "q" => $titulo,
        "limit" => 1
    ]);

    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            "Authorization: Bearer " . $accessToken,
            "Accept: application/json"
        ]
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);

    curl_close($ch);

    if ($error || $httpCode < 200 || $httpCode >= 300) {
        return null;
    }

    $data = json_decode($response, true);

    if (!is_array($data) || empty($data[0]["category_id"])) {
        return null;
    }

    return $data[0]["category_id"];
}

/**
 * Buscar categorías para el frontend.
 */
function buscarCategoriasMercadoLibre($con, $q)
{
    try {
        $accessToken = obtenerAccessTokenMercadoLibrePrincipal($con);

        $q = trim($q);

        if ($q === '') {
            return [
                "ok" => false,
                "message" => "Texto vacío",
                "data" => []
            ];
        }

        $url = "https://api.mercadolibre.com/sites/MLM/domain_discovery/search?" . http_build_query([
            "q" => $q,
            "limit" => 8
        ]);

        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer " . $accessToken,
                "Accept: application/json"
            ]
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);

        curl_close($ch);

        if ($error) {
            return [
                "ok" => false,
                "message" => $error,
                "data" => []
            ];
        }

        $data = json_decode($response, true);

        if ($httpCode < 200 || $httpCode >= 300) {
            return [
                "ok" => false,
                "httpCode" => $httpCode,
                "response" => $data,
                "data" => []
            ];
        }

        $categorias = [];

        foreach ($data as $item) {
            $categorias[] = [
                "category_id" => $item["category_id"] ?? "",
                "category_name" => $item["category_name"] ?? "",
                "domain_id" => $item["domain_id"] ?? "",
                "domain_name" => $item["domain_name"] ?? ""
            ];
        }

        return [
            "ok" => true,
            "data" => $categorias
        ];

    } catch (Exception $e) {
        return [
            "ok" => false,
            "message" => $e->getMessage(),
            "data" => []
        ];
    }
}

/**
 * Obtiene atributos obligatorios de la categoría y los completa si puede.
 */
function prepararAtributosMercadoLibre($accessToken, $categoryId, $producto, $baseAttributes = [])
{
    $attributes = limpiarAtributosMercadoLibre($baseAttributes);

    $requiredAttributes = obtenerAtributosRequeridosMercadoLibre($accessToken, $categoryId);

    foreach ($requiredAttributes as $attr) {
        $id = $attr["id"] ?? "";

        if ($id === "") {
            continue;
        }

        if (atributoYaExiste($attributes, $id)) {
            continue;
        }

        $valor = obtenerValorAtributoDinamico($id, $producto, $attr);

        if ($valor !== "") {
            $attributes[] = [
                "id" => $id,
                "value_name" => $valor
            ];
        }
    }

    return limpiarAtributosMercadoLibre($attributes);
}

/**
 * Lee atributos requeridos desde la categoría.
 */
function obtenerAtributosRequeridosMercadoLibre($accessToken, $categoryId)
{
    static $cache = [];

    if (isset($cache[$categoryId])) {
        return $cache[$categoryId];
    }

    $url = "https://api.mercadolibre.com/categories/" . urlencode($categoryId) . "/attributes";

    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            "Authorization: Bearer " . $accessToken,
            "Accept: application/json"
        ]
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);

    curl_close($ch);

    if ($error || $httpCode < 200 || $httpCode >= 300) {
        $cache[$categoryId] = [];
        return [];
    }

    $data = json_decode($response, true);

    if (!is_array($data)) {
        $cache[$categoryId] = [];
        return [];
    }

    $required = [];

    foreach ($data as $attr) {
        $tags = $attr["tags"] ?? [];

        $isRequired =
            !empty($tags["required"]) ||
            !empty($tags["catalog_required"]) ||
            !empty($tags["required_for_publication"]);

        if ($isRequired) {
            $required[] = $attr;
        }
    }

    $cache[$categoryId] = $required;

    return $required;
}

/**
 * Detecta si un atributo ya existe.
 */
function atributoYaExiste($attributes, $id)
{
    foreach ($attributes as $attr) {
        if (($attr["id"] ?? "") === $id) {
            return true;
        }
    }

    return false;
}

/**
 * Completa valores dinámicos para atributos comunes.
 */
function obtenerValorAtributoDinamico($attributeId, $producto, $attrDefinition = [])
{
    $nombre = trim($producto["nombre"] ?? "");
    $marca = trim($producto["Marca"] ?? $producto["marca"] ?? "");
    $modelo = trim($producto["numParte"] ?? "");
    $codigo = trim($producto["CodigoProveedor"] ?? $producto["codigo"] ?? $producto["identificadorA"] ?? "");
    $descripcion = trim($producto["descripcion"] ?? "");
    $categoria = trim($producto["Categoria"] ?? "");

    $map = [
        "BRAND" => $marca ?: "Genérica",
        "MODEL" => $modelo ?: $codigo,
        "SELLER_SKU" => $codigo ?: $modelo,

        "MANUFACTURER" => $marca ?: "Genérico",
        "PART_NUMBER" => $modelo ?: $codigo,
        "MPN" => $modelo ?: $codigo,

        "SOFTWARE_NAME" => $nombre ?: $descripcion,
        "DEVELOPER" => $marca ?: "Genérico",

        "IS_FACTORY_KIT" => "No",
        "IS_KIT" => "No",
        "IS_FLAMMABLE" => "No",
        "IS_EXPIRABLE" => "No",

        "PRODUCT_NAME" => $nombre ?: $categoria,
        "LINE" => $categoria ?: $nombre,

        "GTIN" => "",
        "UPC" => "",
        "EAN" => "",
    ];

    if (isset($map[$attributeId])) {
        return trim($map[$attributeId]);
    }

    // Si Mercado Libre trae valores permitidos tipo Sí/No y es requerido,
    // intentamos usar "No" como valor seguro para flags booleanos.
    $valueType = $attrDefinition["value_type"] ?? "";
    $values = $attrDefinition["values"] ?? [];

    if ($valueType === "boolean") {
        return "No";
    }

    if (is_array($values) && count($values) > 0) {
        foreach ($values as $value) {
            $name = $value["name"] ?? "";

            if (strcasecmp($name, "No") === 0) {
                return "No";
            }
        }
    }

    return "";
}

/**
 * Limpia atributos vacíos para evitar errores.
 */
function limpiarAtributosMercadoLibre($attributes)
{
    $clean = [];

    foreach ($attributes as $attr) {
        $id = trim($attr["id"] ?? "");
        $valueName = trim($attr["value_name"] ?? "");

        if ($id === "" || $valueName === "") {
            continue;
        }

        $clean[] = [
            "id" => $id,
            "value_name" => $valueName
        ];
    }

    return $clean;
}

/**
 * Extrae precio mínimo cuando ML lo indica.
 */
function extraerPrecioMinimoMercadoLibre($response)
{
    if (empty($response["cause"]) || !is_array($response["cause"])) {
        return null;
    }

    foreach ($response["cause"] as $cause) {
        $code = $cause["code"] ?? "";
        $message = $cause["message"] ?? "";

        if ($code === "item.price.invalid") {
            if (preg_match('/minimum of price\s+([0-9]+(?:\.[0-9]+)?)/i', $message, $matches)) {
                return floatval($matches[1]);
            }
        }
    }

    return null;
}

/**
 * Extrae atributos faltantes desde errores de ML.
 */
function extraerAtributosFaltantesMercadoLibre($response)
{
    $faltantes = [];

    if (empty($response["cause"]) || !is_array($response["cause"])) {
        return $faltantes;
    }

    foreach ($response["cause"] as $cause) {
        $message = $cause["message"] ?? "";

        if (preg_match('/attributes\s+\[([^\]]+)\]/i', $message, $matches)) {
            $attrs = explode(",", $matches[1]);

            foreach ($attrs as $attr) {
                $attr = trim($attr);

                if ($attr !== "" && !in_array($attr, $faltantes)) {
                    $faltantes[] = $attr;
                }
            }
        }
    }

    return $faltantes;
}

/**
 * Mensaje claro para el usuario.
 */
function extraerMensajeValidacionMercadoLibre($data, $precioMinimo = null, $atributosFaltantes = [])
{
    if ($precioMinimo !== null) {
        return "Mercado Libre requiere un precio mínimo de $" . number_format($precioMinimo, 2) . " MXN para esta categoría. Podrás modificarlo en Mis productos e intentar publicarlo nuevamente en Mercado Libre.";
    }

    if (!empty($atributosFaltantes)) {
        return "Mercado Libre requiere atributos obligatorios para esta categoría: " . implode(", ", $atributosFaltantes) . ". Podrás modificarlo en Mis productos e intentar publicarlo nuevamente en Mercado Libre.";
    }

    if (!empty($data["cause"]) && is_array($data["cause"])) {
        foreach ($data["cause"] as $cause) {
            $type = $cause["type"] ?? "";
            $message = $cause["message"] ?? "";

            if ($type === "error" && $message !== "") {
                return "Mercado Libre rechazó la publicación. Podrás modificarlo en Mis productos e intentar publicarlo nuevamente en Mercado Libre. Detalle: " . $message;
            }
        }
    }

    return "Mercado Libre rechazó la publicación. Podrás modificarlo en Mis productos e intentar publicarlo nuevamente en Mercado Libre.";
}

/**
 * Ejecuta acciones de Mercado Libre desde editar producto:
 * publicar, pausar, reactivar, stock_cero, sincronizar.
 */
function accionMercadoLibreProducto($con, $idProducto, $accion)
{
    $idProducto = intval($idProducto);
    $accion = trim($accion);

    if ($idProducto <= 0) {
        return [
            "ok" => false,
            "message" => "Producto inválido."
        ];
    }

    $sql = "SELECT * FROM articulos WHERE id = $idProducto LIMIT 1";
    $query = mysqli_query($con, $sql);

    if (!$query) {
        return [
            "ok" => false,
            "message" => "Error consultando producto: " . mysqli_error($con)
        ];
    }

    if (mysqli_num_rows($query) === 0) {
        return [
            "ok" => false,
            "message" => "No se encontró el producto."
        ];
    }

    $producto = mysqli_fetch_assoc($query);

    try {
        if ($accion === "publicar") {
            return publicarProductoExistenteMeli($con, $producto);
        }

        if (empty($producto["meli_item_id"])) {
            return [
                "ok" => false,
                "message" => "Este producto todavía no está publicado en Mercado Libre."
            ];
        }

        if ($accion === "pausar") {
            return actualizarEstadoMeliProducto($con, $producto, "paused");
        }

        if ($accion === "reactivar") {
            return actualizarEstadoMeliProducto($con, $producto, "active");
        }

        if ($accion === "stock_cero") {
            return actualizarStockMeliProducto($con, $producto, 0);
        }

        if ($accion === "sincronizar") {
            return sincronizarProductoMercadoLibre($con, $producto);
        }

        return [
            "ok" => false,
            "message" => "Acción no válida."
        ];

    } catch (Exception $e) {
        return [
            "ok" => false,
            "message" => $e->getMessage()
        ];
    }
}

/**
 * Publica un producto existente en Mercado Libre y actualiza la BD.
 */
function publicarProductoExistenteMeli($con, $producto)
{
    $idProducto = intval($producto["id"]);

    $result = publicarProductoMercadoLibreCuentaPrincipal($con, $producto);

    if (!empty($result["ok"])) {
        $meliItemId = mysqli_real_escape_string($con, $result["meli_item_id"] ?? "");
        $permalink = mysqli_real_escape_string($con, $result["response"]["permalink"] ?? "");
        $status = mysqli_real_escape_string($con, $result["response"]["status"] ?? "active");

        mysqli_query($con, "
            UPDATE articulos SET
                meli_item_id = '$meliItemId',
                meli_status = '$status',
                meli_permalink = '$permalink',
                meli_last_error = NULL,
                meli_updated_at = NOW()
            WHERE id = $idProducto
        ");

        return [
            "ok" => true,
            "message" => "Producto publicado en Mercado Libre.",
            "meli_item_id" => $meliItemId,
            "meli_status" => $status,
            "meli_permalink" => $permalink,
            "response" => $result["response"] ?? null
        ];
    }

    $error = mysqli_real_escape_string(
        $con,
        $result["message"] ?? "Error al publicar en Mercado Libre."
    );

    mysqli_query($con, "
        UPDATE articulos SET
            meli_status = 'error',
            meli_last_error = '$error',
            meli_updated_at = NOW()
        WHERE id = $idProducto
    ");

    return [
        "ok" => false,
        "message" => $result["message"] ?? "Error al publicar en Mercado Libre.",
        "meli_status" => "error",
        "meli_error" => $result
    ];
}

/**
 * Pausar o reactivar publicación en Mercado Libre.
 */
function actualizarEstadoMeliProducto($con, $producto, $status)
{
    $accessToken = obtenerAccessTokenMercadoLibrePrincipal($con);

    if (!$accessToken) {
        return [
            "ok" => false,
            "message" => "No hay cuenta de Mercado Libre configurada."
        ];
    }

    $idProducto = intval($producto["id"]);
    $meliItemId = $producto["meli_item_id"];

    $url = "https://api.mercadolibre.com/items/" . urlencode($meliItemId);

    $payload = [
        "status" => $status
    ];

    $res = meliPutJson($url, $accessToken, $payload);

    if (!empty($res["ok"])) {
        $statusEsc = mysqli_real_escape_string($con, $status);

        mysqli_query($con, "
            UPDATE articulos SET
                meli_status = '$statusEsc',
                meli_last_error = NULL,
                meli_updated_at = NOW()
            WHERE id = $idProducto
        ");

        return [
            "ok" => true,
            "message" => $status === "active"
                ? "Publicación reactivada correctamente."
                : "Publicación pausada correctamente.",
            "meli_item_id" => $meliItemId,
            "meli_status" => $status,
            "response" => $res["response"] ?? null
        ];
    }

    $error = mysqli_real_escape_string(
        $con,
        $res["message"] ?? "No se pudo actualizar el estado en Mercado Libre."
    );

    mysqli_query($con, "
        UPDATE articulos SET
            meli_status = 'error',
            meli_last_error = '$error',
            meli_updated_at = NOW()
        WHERE id = $idProducto
    ");

    return [
        "ok" => false,
        "message" => $res["message"] ?? "No se pudo actualizar el estado en Mercado Libre.",
        "meli_status" => "error",
        "meli_error" => $res
    ];
}

/**
 * Actualiza stock en Mercado Libre.
 */
function actualizarStockMeliProducto($con, $producto, $stock)
{
    $accessToken = obtenerAccessTokenMercadoLibrePrincipal($con);

    if (!$accessToken) {
        return [
            "ok" => false,
            "message" => "No hay cuenta de Mercado Libre configurada."
        ];
    }

    $idProducto = intval($producto["id"]);
    $meliItemId = $producto["meli_item_id"];
    $stock = intval($stock);

    $url = "https://api.mercadolibre.com/items/" . urlencode($meliItemId);

    $payload = [
        "available_quantity" => $stock
    ];

    $res = meliPutJson($url, $accessToken, $payload);

    if (!empty($res["ok"])) {
        mysqli_query($con, "
            UPDATE articulos SET
                Stock = $stock,
                meli_last_error = NULL,
                meli_updated_at = NOW()
            WHERE id = $idProducto
        ");

        return [
            "ok" => true,
            "message" => "Stock actualizado correctamente en Mercado Libre.",
            "meli_item_id" => $meliItemId,
            "meli_status" => $producto["meli_status"] ?? "",
            "response" => $res["response"] ?? null
        ];
    }

    $error = mysqli_real_escape_string(
        $con,
        $res["message"] ?? "No se pudo actualizar el stock en Mercado Libre."
    );

    mysqli_query($con, "
        UPDATE articulos SET
            meli_last_error = '$error',
            meli_updated_at = NOW()
        WHERE id = $idProducto
    ");

    return [
        "ok" => false,
        "message" => $res["message"] ?? "No se pudo actualizar el stock en Mercado Libre.",
        "meli_error" => $res
    ];
}

/**
 * Sincroniza datos principales con Mercado Libre.
 * Sincroniza título, precio y stock.
 */
function sincronizarProductoMercadoLibre($con, $producto)
{
    $accessToken = obtenerAccessTokenMercadoLibrePrincipal($con);

    if (!$accessToken) {
        return [
            "ok" => false,
            "message" => "No hay cuenta de Mercado Libre configurada."
        ];
    }

    $idProducto = intval($producto["id"]);
    $meliItemId = $producto["meli_item_id"];

    $titleMeli = construirTituloMercadoLibre(
        $producto,
        $producto["meli_category_id"] ?? ""
    );

    $payload = [
        "title" => $titleMeli,
        "price" => floatval($producto["monto"] ?? 0),
        "available_quantity" => intval($producto["Stock"] ?? 0)
    ];

    $url = "https://api.mercadolibre.com/items/" . urlencode($meliItemId);

    $res = meliPutJson($url, $accessToken, $payload);

    if (!empty($res["ok"])) {
        $status = mysqli_real_escape_string(
            $con,
            $res["response"]["status"] ?? ($producto["meli_status"] ?? "")
        );

        mysqli_query($con, "
            UPDATE articulos SET
                meli_status = '$status',
                meli_last_error = NULL,
                meli_updated_at = NOW()
            WHERE id = $idProducto
        ");

        return [
            "ok" => true,
            "message" => "Producto sincronizado con Mercado Libre.",
            "meli_item_id" => $meliItemId,
            "meli_status" => $status,
            "response" => $res["response"] ?? null
        ];
    }

    $error = mysqli_real_escape_string(
        $con,
        $res["message"] ?? "No se pudo sincronizar con Mercado Libre."
    );

    mysqli_query($con, "
        UPDATE articulos SET
            meli_status = 'error',
            meli_last_error = '$error',
            meli_updated_at = NOW()
        WHERE id = $idProducto
    ");

    return [
        "ok" => false,
        "message" => $res["message"] ?? "No se pudo sincronizar con Mercado Libre.",
        "meli_status" => "error",
        "meli_error" => $res
    ];
}

/**
 * Helper genérico PUT a Mercado Libre.
 */
function meliPutJson($url, $accessToken, $payload)
{
    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => "PUT",
        CURLOPT_HTTPHEADER => [
            "Authorization: Bearer " . $accessToken,
            "Content-Type: application/json",
            "Accept: application/json"
        ],
        CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);

    curl_close($ch);

    if ($error) {
        return [
            "ok" => false,
            "message" => "Error CURL: " . $error
        ];
    }

    $data = json_decode($response, true);

    if ($httpCode >= 200 && $httpCode < 300) {
        return [
            "ok" => true,
            "response" => $data
        ];
    }

    $precioMinimo = extraerPrecioMinimoMercadoLibre($data);
    $atributosFaltantes = extraerAtributosFaltantesMercadoLibre($data);
    $mensajeUsuario = extraerMensajeValidacionMercadoLibre($data, $precioMinimo, $atributosFaltantes);

    return [
        "ok" => false,
        "httpCode" => $httpCode,
        "message" => $mensajeUsuario,
        "precio_minimo_meli" => $precioMinimo,
        "atributos_faltantes" => $atributosFaltantes,
        "response" => $data,
        "raw" => $response,
        "payload" => $payload
    ];
}