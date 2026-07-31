<?php
// Server/mercadolibre/conectar.php

$client_id = '874407524769059';
$redirect_uri = 'https://ba-mro.mx/Server/mercadolibre/callback.php';

$url = 'https://auth.mercadolibre.com.mx/authorization?' . http_build_query([
    'response_type' => 'code',
    'client_id' => $client_id,
    'redirect_uri' => $redirect_uri,
]);

header("Location: $url");
exit;