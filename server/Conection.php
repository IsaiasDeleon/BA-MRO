<?php

declare(strict_types=1);

require_once __DIR__ . '/config/Environment.php';

function conecta(): mysqli
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $host = env('DB_HOST');
    $user = env('DB_USER');
    $password = env('DB_PASS');
    $database = env('DB_NAME');
    $port = (int) (env('DB_PORT', '3306') ?? '3306');

    if (!$host || !$user || $password === null || !$database) {
        throw new RuntimeException('La configuración de la base de datos está incompleta.');
    }

    $connection = new mysqli($host, $user, $password, $database, $port);
    $connection->set_charset('utf8mb4');
    return $connection;
}

$con = conecta();
