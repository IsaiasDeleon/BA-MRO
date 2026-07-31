<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../Conection.php'; 
require_once '../MercadoLibreService.php';

$accessToken = obtenerAccessTokenMercadoLibrePrincipal($con);

$titulo = $_GET['titulo'] ?? 'sensor industrial';

$url = "https://api.mercadolibre.com/sites/MLM/domain_discovery/search?" . http_build_query([
    "q" => $titulo,
    "limit" => 5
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

echo "<h2>Resultado categoría Mercado Libre</h2>";
echo "<p>HTTP Code: $httpCode</p>";

if ($error) {
    echo "<pre>Error CURL: $error</pre>";
    exit;
}

$data = json_decode($response, true);

echo "<pre>";
print_r($data);
echo "</pre>";

echo "<hr>";

if (is_array($data) && count($data) > 0) {
    echo "<h3>Categorías sugeridas:</h3>";

    foreach ($data as $item) {
        echo "<div style='padding:10px;border:1px solid #ddd;margin-bottom:8px;'>";
        echo "<b>Domain ID:</b> " . htmlspecialchars($item['domain_id'] ?? '') . "<br>";
        echo "<b>Domain Name:</b> " . htmlspecialchars($item['domain_name'] ?? '') . "<br>";
        echo "<b>Category ID:</b> " . htmlspecialchars($item['category_id'] ?? '') . "<br>";
        echo "<b>Category Name:</b> " . htmlspecialchars($item['category_name'] ?? '') . "<br>";
        echo "</div>";
    }
} else {
    echo "<h3>No se encontraron sugerencias.</h3>";
}