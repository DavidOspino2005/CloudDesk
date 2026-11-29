<?php

declare(strict_types=1);

function conectarDB(): PDO
{
    $host = '172.31.14.63';
    $port = '3306';
    $dbname = 'clouddesk';
    $username = 'clouddesk_app';
    $password = getenv('CLOUDDESK_DB_PASSWORD');

    if ($password === false || $password === '') {
        throw new RuntimeException('Credenciales no configuradas.');
    }

    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

    return new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
}
