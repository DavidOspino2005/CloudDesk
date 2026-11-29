<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/config/database.php';

function e($valor): string {
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: index.php');
    exit;
}

try {
    $pdo = conectarDB();

    $stmt = $pdo->prepare("SELECT * FROM tickets WHERE id = ?");
    $stmt->execute([$id]);
    $ticket = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$ticket) {
        http_response_code(404);
        exit('Ticket no encontrado.');
    }
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    http_response_code(503);
    exit('No fue posible consultar el ticket.');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del ticket | CloudDesk</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
        *{box-sizing:border-box}
        body{margin:0;background:#f1f5f9;color:#0f172a;font-family:'Segoe UI',Arial,sans-serif}
        .cd-header{background:#0f172a;color:white;padding:20px 6%;display:flex;justify-content:space-between;align-items:center}
        .cd-brand{color:white;text-decoration:none;font-size:25px;font-weight:800}
        .cd-brand span{color:#38bdf8}
        .cd-container{max-width:1050px;margin:35px auto;padding:0 24px}
        .cd-breadcrumb{font-size:14px;color:#64748b;margin-bottom:24px}
        .cd-breadcrumb a{color:#2563eb;text-decoration:none}
        .cd-card{background:white;border:1px solid #e2e8f0;border-radius:16px;padding:30px;margin:22px 0;box-shadow:0 4px 18px #0f172a0a}
        .cd-grid{display:grid;grid-template-columns:1fr 1fr;gap:24px}
        .cd-field{padding:12px 0;border-bottom:1px solid #e2e8f0}
        .cd-field small{display:block;color:#64748b;margin-bottom:8px;font-weight:600}
        .cd-field p{margin:0;line-height:1.7;overflow-wrap:anywhere}
        .cd-full{grid-column:1/-1}
        .cd-badge{display:inline-block;padding:7px 14px;border-radius:20px;font-size:13px;font-weight:600;background:#dbeafe;color:#1d4ed8}
        .cd-pendiente{background:#fef3c7;color:#92400e}
        .cd-proceso{background:#dbeafe;color:#1d4ed8}
        .cd-resuelto{background:#dcfce7;color:#166534}
        .cd-actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:25px}
        .cd-btn{display:inline-block;text-decoration:none;padding:12px 20px;border-radius:9px;font-size:14px;font-weight:600;background:#2563eb;color:white}
        .cd-secondary{background:white;color:#475569;border:1px solid #cbd5e1}
        .cd-footer{text-align:center;color:#64748b;padding:25px;font-size:13px}
        @media(max-width:650px){.cd-grid{grid-template-columns:1fr}}
    </style>
</head>
<body>

<header class="cd-header">
    <a class="cd-brand" href="index.php">Cloud<span>Desk</span></a>
    <span>Mesa de ayuda TI</span>
</header>

<main class="cd-container">

    <div class="cd-breadcrumb">
        <a href="index.php">Dashboard</a> / Detalle del ticket
    </div>

    <h1>Ticket #<?= str_pad((string)$ticket['id'], 4, '0', STR_PAD_LEFT) ?></h1>
    <p><?= e($ticket['asunto']) ?></p>

    <?php
    $claseEstado = match ($ticket['estado']) {
        'Pendiente' => 'cd-pendiente',
        'En proceso' => 'cd-proceso',
        'Resuelto' => 'cd-resuelto',
        default => ''
    };
    ?>

    <span class="cd-badge <?= e($claseEstado) ?>">
        <?= e($ticket['estado']) ?>
    </span>

    <section class="cd-card">

        <h2>Información de la solicitud</h2>

        <div class="cd-grid">

            <div class="cd-field">
                <small>Solicitante</small>
                <p><?= e($ticket['solicitante']) ?></p>
            </div>

            <div class="cd-field">
                <small>Correo electrónico</small>
                <p><?= e($ticket['correo']) ?></p>
            </div>

            <div class="cd-field">
                <small>Categoría</small>
                <p><?= e($ticket['categoria']) ?></p>
            </div>

            <div class="cd-field">
                <small>Prioridad</small>
                <p><?= e($ticket['prioridad']) ?></p>
            </div>

            <div class="cd-field cd-full">
                <small>Descripción del problema</small>
                <p><?= nl2br(e($ticket['descripcion'])) ?></p>
            </div>

            <div class="cd-field">
                <small>Técnico asignado</small>
                <p><?= e($ticket['tecnico'] ?: 'Sin asignar') ?></p>
            </div>

            <div class="cd-field">
                <small>Estado actual</small>
                <p><?= e($ticket['estado']) ?></p>
            </div>

            <div class="cd-field cd-full">
                <small>Solución registrada</small>
                <p><?= nl2br(e($ticket['solucion'] ?: 'Sin solución registrada.')) ?></p>
            </div>

            <div class="cd-field">
                <small>Fecha de creación</small>
                <p><?= e($ticket['fecha_creacion']) ?></p>
            </div>

            <div class="cd-field">
                <small>Última actualización</small>
                <p><?= e($ticket['fecha_actualizacion']) ?></p>
            </div>

        </div>

        <div class="cd-actions">
            <a href="index.php" class="cd-btn cd-secondary">
                Volver al dashboard
            </a>

            <a href="editar.php?id=<?= (int)$ticket['id'] ?>" class="cd-btn">
                Editar ticket
            </a>
        </div>

    </section>

    <footer class="cd-footer">
        CloudDesk &copy; 2026 | Amazon Web Services
    </footer>

</main>
</body>
</html>
