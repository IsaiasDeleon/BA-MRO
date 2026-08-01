<?php
// Server/mercadolibre/callback.php

date_default_timezone_set('America/Mexico_City');

require_once dirname(__DIR__) . '/config/Environment.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$client_id = env('MELI_CLIENT_ID', '') ?? '';
$client_secret = env('MELI_CLIENT_SECRET', '') ?? '';
$redirect_uri = env('MELI_REDIRECT_URI', '') ?? '';

if ($client_id === '' || $client_secret === '' || $redirect_uri === '') {
    http_response_code(500);
    exit('Configuración de Mercado Libre incompleta.');
}

if (!isset($_GET['code']) || trim($_GET['code']) === '') {
    echo "<h3>No llegó el código de Mercado Libre</h3>";
    echo "<pre>";
    print_r($_GET);
    echo "</pre>";
    exit;
}

$code = $_GET['code'];

$url = 'https://api.mercadolibre.com/oauth/token';

$data = [
    'grant_type' => 'authorization_code',
    'client_id' => $client_id,
    'client_secret' => $client_secret,
    'code' => $code,
    'redirect_uri' => $redirect_uri,
];

$ch = curl_init($url);

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => http_build_query($data),
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/x-www-form-urlencoded',
        'Accept: application/json',
    ],
]);

$response = curl_exec($ch);
$error = curl_error($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

if ($error) {
    echo "<h3>Error CURL</h3>";
    echo "<pre>" . htmlspecialchars($error) . "</pre>";
    exit;
}

$result = json_decode($response, true);

echo "<h2>Respuesta Mercado Libre</h2>";
echo "<p><b>HTTP Code:</b> {$httpCode}</p>";
echo "<pre>";
print_r($result);
echo "</pre>";

if (isset($result['access_token'])) {
    // ===============================
// GUARDAR TOKEN EN BASE DE DATOS
// ===============================
require_once '../Conection.php'; 
// Ajusta esta ruta según donde tengas tu conexión.
// Debe dejar disponible la variable $con.

$user_id = mysqli_real_escape_string($con, $result['user_id']);
$access_token = mysqli_real_escape_string($con, $result['access_token']);
$refresh_token = mysqli_real_escape_string($con, $result['refresh_token']);
$token_type = mysqli_real_escape_string($con, $result['token_type'] ?? 'Bearer');
$expires_in = intval($result['expires_in'] ?? 0);
$scope = mysqli_real_escape_string($con, $result['scope'] ?? '');

$expires_at = date('Y-m-d H:i:s', time() + $expires_in - 300);

$sql = "
    INSERT INTO mercado_libre_tokens 
    (
        id,
        user_id,
        access_token,
        refresh_token,
        token_type,
        expires_in,
        expires_at,
        scope
    )
    VALUES 
    (
        1,
        '$user_id',
        '$access_token',
        '$refresh_token',
        '$token_type',
        $expires_in,
        '$expires_at',
        '$scope'
    )
    ON DUPLICATE KEY UPDATE
        user_id = VALUES(user_id),
        access_token = VALUES(access_token),
        refresh_token = VALUES(refresh_token),
        token_type = VALUES(token_type),
        expires_in = VALUES(expires_in),
        expires_at = VALUES(expires_at),
        scope = VALUES(scope),
        updated_at = NOW()
";

if (mysqli_query($con, $sql)) {
    echo "<h3 style='color:green;'>Token guardado en base de datos correctamente</h3>";
} else {
    echo "<h3 style='color:red;'>Error al guardar token</h3>";
    echo "<pre>" . mysqli_error($con) . "</pre>";
}
    echo "<h3 style='color:green;'>Access token obtenido correctamente</h3>";

    echo "<p><b>Access Token:</b></p>";
    echo "<textarea style='width:100%;height:120px;'>" . htmlspecialchars($result['access_token']) . "</textarea>";

    echo "<p><b>Refresh Token:</b></p>";
    echo "<textarea style='width:100%;height:120px;'>" . htmlspecialchars($result['refresh_token'] ?? '') . "</textarea>";
} else {
    echo "<h3 style='color:red;'>No se pudo obtener el access_token</h3>";
}
