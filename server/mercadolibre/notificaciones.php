<?php
// Server/mercadolibre/notificaciones.php

date_default_timezone_set('America/Mexico_City');

$body = file_get_contents('php://input');

file_put_contents(
    __DIR__ . '/meli_notifications.log',
    date('Y-m-d H:i:s') . " - " . $body . PHP_EOL,
    FILE_APPEND
);

http_response_code(200);
echo 'OK';