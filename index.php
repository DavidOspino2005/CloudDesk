<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$tickets = [];
$total = $pendientes = $proceso = $resueltos = 0;
$error = null;

try {
    $pdo = conectarDB();

    $stats = $pdo->query("
        SELECT
            COUNT(*) AS total,
            SUM(estado = 'Pendiente') AS pendientes,
            SUM(estado = 'En proceso') AS proceso,
            SUM(estado = 'Resuelto') AS resueltos
        FROM tickets
    ")->fetch();

    $total = (int)$stats['total'];
    $pendientes = (int)$stats['pendientes'];
    $proceso = (int)$stats['proceso'];
    $resueltos = (int)$stats['resueltos'];

    $tickets = $pdo->query("
        SELECT * FROM tickets
        ORDER BY id DESC
    ")->fetchAll();

} catch (Throwable $e) {
    $error = 'No se pudo establecer conexión con la base de datos.';
    error_log($e->getMessage());
}

$servidor = gethostname();

$mensajes = [
    'creado' => 'Ticket registrado correctamente.',
    'actualizado' => 'Ticket actualizado correctamente.',
    'eliminado' => 'Ticket eliminado correctamente.'
];

$mensaje = $_GET['mensaje'] ?? '';
$mensajeExito = is_string($mensaje)
    ? ($mensajes[$mensaje] ?? null)
    : null;

header('Cache-Control: no-store');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CloudDesk | Sistema de soporte técnico</title>

    <link rel="stylesheet" href="assets/css/styles.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>

<aside class="sidebar">

    <div class="brand">
        <div class="brand-icon">
            <i class="fa-solid fa-cloud"></i>
        </div>
        <div>
            <h2>CloudDesk</h2>
            <small>IT SERVICE MANAGEMENT</small>
        </div>
    </div>

    <div class="menu-label">MENÚ PRINCIPAL</div>

    <nav>
        <a href="index.php" class="nav-link active">
            <i class="fa-solid fa-chart-pie"></i>
            Dashboard
        </a>

        <a href="#tickets" class="nav-link">
            <i class="fa-solid fa-ticket"></i>
            Gestión de tickets
        </a>

        <a href="crear.php" class="nav-link">
            <i class="fa-solid fa-circle-plus"></i>
            Nuevo ticket
        </a>

        <a href="health.php" class="nav-link" target="_blank" rel="noopener">
            <i class="fa-solid fa-server"></i>
            Estado del sistema
        </a>
    </nav>

    <div class="sidebar-bottom">
        <div class="connection">
            <span class="status-dot <?= $error ? 'offline' : '' ?>"></span>
            <?= $error ? 'Sin conexión a MySQL' : 'AWS Cloud · Conectado' ?>
        </div>
        <small>CloudDesk v1.0</small>
    </div>

</aside>

<main class="main">

    <header class="topbar">
        <div class="breadcrumb">
            Mesa de ayuda / <strong>Dashboard</strong>
        </div>

        <div class="profile">
            <div class="avatar">AD</div>
            <div>
                <strong>Administrador</strong>
                <small>Mesa de soporte</small>
            </div>
        </div>
    </header>

    <section class="content">

        <div class="page-heading">
            <div>
                <span class="eyebrow">CENTRO DE OPERACIONES TI</span>
                <h1>Panel de control</h1>
                <p>Administra y monitorea las solicitudes de soporte técnico.</p>
            </div>

            <a href="crear.php" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i>
                Nuevo ticket
            </a>
        </div>

        <?php if ($error): ?>
            <div class="alert"><?= e($error) ?></div>
        <?php endif; ?>
        
       <?php if ($mensajeExito): ?>
            <div class="alert-success" role="status">
                 <i class="fa-solid fa-circle-check"></i>
                 <?= e($mensajeExito) ?>
            </div>
        <?php endif; ?>


        
        <div class="stats-grid">

            <div class="stat-card blue">
                <div class="stat-top">
                    <span>Total de tickets</span>
                    <i class="fa-solid fa-ticket"></i>
                </div>
                <h2><?= $total ?></h2>
                <small>Solicitudes registradas</small>
            </div>

            <div class="stat-card orange">
                <div class="stat-top">
                    <span>Pendientes</span>
                    <i class="fa-solid fa-clock"></i>
                </div>
                <h2><?= $pendientes ?></h2>
                <small>Esperando atención</small>
            </div>

            <div class="stat-card purple">
                <div class="stat-top">
                    <span>En proceso</span>
                    <i class="fa-solid fa-gear"></i>
                </div>
                <h2><?= $proceso ?></h2>
                <small>En atención técnica</small>
            </div>

            <div class="stat-card green">
                <div class="stat-top">
                    <span>Resueltos</span>
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <h2><?= $resueltos ?></h2>
                <small>Solicitudes finalizadas</small>
            </div>

        </div>

        <section class="table-card" id="tickets">

            <div class="table-heading">
                <div>
                    <h2>Gestión de tickets</h2>
                    <p>Consulta y administra las incidencias registradas.</p>
                </div>
            </div>

            <div class="filters">

                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" id="buscar"
                           placeholder="Buscar ticket, asunto o solicitante...">
                </div>

                <select id="filtroEstado">
                    <option value="">Todos los estados</option>
                    <option>Pendiente</option>
                    <option>En proceso</option>
                    <option>Resuelto</option>
                </select>

                <select id="filtroPrioridad">
                    <option value="">Todas las prioridades</option>
                    <option>Baja</option>
                    <option>Media</option>
                    <option>Alta</option>
                    <option>Critica</option>
                </select>

            </div>

            <div class="table-responsive">
                <table id="tablaTickets">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Solicitante</th>
                            <th>Asunto</th>
                            <th>Categoría</th>
                            <th>Prioridad</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php foreach ($tickets as $ticket): ?>

                        <tr class="ticket-row"
                            data-estado="<?= e($ticket['estado']) ?>"
                            data-prioridad="<?= e($ticket['prioridad']) ?>">

                            <td class="ticket-id">
                                #<?= str_pad((string)$ticket['id'], 4, '0', STR_PAD_LEFT) ?>
                            </td>

                            <td><?= e($ticket['solicitante']) ?></td>

                            <td class="ticket-subject">
                                <?= e($ticket['asunto']) ?>
                            </td>

                            <td><?= e($ticket['categoria']) ?></td>

                            <td>
                                <span class="tag prioridad-<?= e(strtolower($ticket['prioridad'])) ?>">
                                    <?= e($ticket['prioridad']) ?>
                                </span>
                            </td>

                            <td>
                                <span class="tag estado-<?= e(strtolower(str_replace(' ', '-', $ticket['estado']))) ?>">
                                    <?= e($ticket['estado']) ?>
                                </span>
                            </td>

                            <td>
                                <div class="actions">

                                    <a class="action view"
                                       title="Ver ticket"
                                       href="detalle.php?id=<?= (int)$ticket['id'] ?>">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>

                                    <a class="action edit"
                                       title="Editar ticket"
                                       href="editar.php?id=<?= (int)$ticket['id'] ?>">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>

                                    <a class="action delete"
                                       title="Abrir confirmación de eliminación"
                                       href="eliminar.php?id=<?= (int)$ticket['id'] ?>">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>

                                </div>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                    <tr id="sinResultados" hidden>
                        <td colspan="7" class="empty">
                            No se encontraron tickets.
                        </td>
                    </tr>

                    </tbody>
                </table>
            </div>

            <div class="table-footer">
                <span id="contadorTickets">
                    <?= count($tickets) ?> tickets registrados
                </span>
            </div>

        </section>

        <div class="infrastructure">

            <div class="infra-icon">
                <i class="fa-solid fa-cloud"></i>
            </div>

            <div>
                <strong>Infraestructura en la nube</strong>
                <p>Amazon Web Services · EC2 · PHP · MySQL</p>
            </div>

            <div class="server-info">
                <small>Servidor activo</small>
                <strong><?= e($servidor) ?></strong>
            </div>

            <span class="tag <?= $error ? 'prioridad-critica' : 'estado-resuelto' ?>">
                <?= $error ? 'Sin conexión' : 'Operativo' ?>
            </span>

        </div>

        <footer>
            © 2026 CloudDesk — Proyecto Final de Computación en la Nube
        </footer>

    </section>

</main>

<script src="assets/js/app.js"></script>
</body>
</html>
