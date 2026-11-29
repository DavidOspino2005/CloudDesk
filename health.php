<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

require_once __DIR__ . '/config/database.php';

try {
    $pdo = conectarDB();
    $pdo->query('SELECT 1');

    http_response_code(200);

    echo json_encode([
        'status' => 'healthy',
        'application' => 'CloudDesk',
        'server' => gethostname(),
        'database' => 'connected'
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    http_response_code(503);

    echo json_encode([
        'status' => 'unhealthy',
        'application' => 'CloudDesk',
        'database' => 'disconnected'
    ], JSON_UNESCAPED_UNICODE);
}
