<?php

require_once '../Conection.php'; 

$sql = "SELECT access_token FROM mercado_libre_tokens WHERE id = 1 LIMIT 1";
$res = mysqli_query($con, $sql);

if (!$res || mysqli_num_rows($res) === 0) {
    die('No hay token guardado');
}

$row = mysqli_fetch_assoc($res);
$access_token = $row['access_token'];

$ch = curl_init('https://api.mercadolibre.com/users/me');

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer ' . $access_token
    ],
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "<h2>Respuesta /users/me</h2>";
echo "<p>HTTP Code: $httpCode</p>";
echo "<pre>";
print_r(json_decode($response, true));
echo "</pre>";