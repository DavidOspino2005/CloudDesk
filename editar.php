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

$categorias = ['Hardware', 'Software', 'Redes', 'Correo', 'Accesos', 'Otros'];
$prioridades = ['Baja', 'Media', 'Alta', 'Critica'];
$estados = ['Pendiente', 'En proceso', 'Resuelto'];

$error = '';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $campos = [
        'solicitante', 'correo', 'asunto', 'descripcion',
        'categoria', 'prioridad', 'estado', 'tecnico', 'solucion'
    ];

    foreach ($campos as $campo) {
        $ticket[$campo] = trim((string)($_POST[$campo] ?? ''));
    }

    if (!hash_equals($_SESSION['csrf_token'], (string)($_POST['csrf_token'] ?? ''))) {
        $error = 'La sesión del formulario ha expirado.';
    } elseif (
        $ticket['solicitante'] === '' ||
        $ticket['correo'] === '' ||
        $ticket['asunto'] === '' ||
        $ticket['descripcion'] === ''
    ) {
        $error = 'Completa todos los campos obligatorios.';
    } elseif (!filter_var($ticket['correo'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Ingresa un correo válido.';
    } elseif (
        mb_strlen($ticket['solicitante']) > 100 ||
        mb_strlen($ticket['correo']) > 150 ||
        mb_strlen($ticket['asunto']) > 200 ||
        mb_strlen($ticket['tecnico']) > 100
    ) {
        $error = 'Uno de los campos supera la longitud permitida.';
    } elseif (
        !in_array($ticket['categoria'], $categorias, true) ||
        !in_array($ticket['prioridad'], $prioridades, true) ||
        !in_array($ticket['estado'], $estados, true)
    ) {
        $error = 'Verifica la categoría, prioridad y estado.';
    } elseif (
        $ticket['estado'] === 'Resuelto' &&
        $ticket['solucion'] === ''
    ) {
        $error = 'Registra una solución antes de marcar el ticket como resuelto.';
    } else {

        try {
            $sql = "UPDATE tickets SET
                        solicitante = :solicitante,
                        correo = :correo,
                        asunto = :asunto,
                        descripcion = :descripcion,
                        categoria = :categoria,
                        prioridad = :prioridad,
                        estado = :estado,
                        tecnico = :tecnico,
                        solucion = :solucion
                    WHERE id = :id";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                'solicitante' => $ticket['solicitante'],
                'correo' => $ticket['correo'],
                'asunto' => $ticket['asunto'],
                'descripcion' => $ticket['descripcion'],
                'categoria' => $ticket['categoria'],
                'prioridad' => $ticket['prioridad'],
                'estado' => $ticket['estado'],
                'tecnico' => $ticket['tecnico'] ?: null,
                'solucion' => $ticket['solucion'] ?: null,
                'id' => $id
            ]);

            header('Location: index.php?mensaje=actualizado');
            exit;

        } catch (Throwable $ex) {
            error_log($ex->getMessage());
            $error = 'No fue posible actualizar el ticket.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar ticket | CloudDesk</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
        *{box-sizing:border-box}
        body{margin:0;background:#f1f5f9;color:#0f172a;font-family:'Segoe UI',Arial,sans-serif}
        .cd-header{background:#0f172a;color:white;padding:20px 6%;display:flex;justify-content:space-between;align-items:center}
        .cd-brand{color:white;text-decoration:none;font-size:25px;font-weight:800}
        .cd-brand span{color:#38bdf8}
        .cd-container{max-width:1000px;margin:35px auto;padding:0 24px}
        .cd-breadcrumb{color:#64748b;font-size:14px;margin-bottom:24px}
        .cd-breadcrumb a{color:#2563eb;text-decoration:none}
        .cd-card{background:white;border:1px solid #e2e8f0;border-radius:16px;padding:30px;margin-top:24px;box-shadow:0 4px 18px #0f172a0a}
        .cd-grid{display:grid;grid-template-columns:1fr 1fr;gap:24px}
        .cd-field{display:flex;flex-direction:column;gap:9px}
        .cd-full{grid-column:1/-1}
        .cd-field label{font-size:14px;font-weight:600;color:#334155}
        .cd-field input,.cd-field textarea,.cd-field select{width:100%;padding:13px 15px;border:1px solid #cbd5e1;border-radius:9px;background:white;color:#0f172a;font:inherit}
        .cd-field input:focus,.cd-field textarea:focus,.cd-field select:focus{outline:none;border-color:#2563eb;box-shadow:0 0 0 3px #2563eb1f}
        .cd-field textarea{min-height:120px;resize:vertical}
        .cd-actions{display:flex;justify-content:flex-end;gap:12px;margin-top:28px;padding-top:24px;border-top:1px solid #e2e8f0;flex-wrap:wrap}
        .cd-btn{padding:12px 22px;border:0;border-radius:9px;background:#2563eb;color:white;text-decoration:none;font-size:14px;font-weight:600;cursor:pointer}
        .cd-secondary{background:white;border:1px solid #cbd5e1;color:#475569}
        .cd-error{padding:16px;background:#fef2f2;border:1px solid #fecaca;border-radius:9px;color:#b91c1c;margin:20px 0}
        .cd-footer{text-align:center;color:#64748b;font-size:13px;padding:28px}
        .cd-section{font-size:19px;border-bottom:1px solid #e2e8f0;padding-bottom:15px;margin-top:0}
        @media(max-width:650px){.cd-grid{grid-template-columns:1fr}.cd-card{padding:20px}}
    </style>
</head>
<body>

<header class="cd-header">
    <a href="index.php" class="cd-brand">Cloud<span>Desk</span></a>
    <span>Mesa de ayuda TI</span>
</header>

<main class="cd-container">

    <div class="cd-breadcrumb">
        <a href="index.php">Dashboard</a> / Editar ticket
    </div>

    <h1>Editar ticket #<?= str_pad((string)$id, 4, '0', STR_PAD_LEFT) ?></h1>
    <p>Actualiza la información y el seguimiento de la solicitud.</p>

    <?php if ($error !== ''): ?>
        <div class="cd-error" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <section class="cd-card">

        <form method="POST" action="editar.php?id=<?= (int)$id ?>">

            <input type="hidden" name="csrf_token"
                   value="<?= e($_SESSION['csrf_token']) ?>">

            <h2 class="cd-section">Información general</h2>

            <div class="cd-grid">

                <div class="cd-field">
                    <label for="solicitante">Solicitante *</label>
                    <input id="solicitante" type="text" name="solicitante"
                           maxlength="100"
                           value="<?= e($ticket['solicitante']) ?>" required>
                </div>

                <div class="cd-field">
                    <label for="correo">Correo electrónico *</label>
                    <input id="correo" type="email" name="correo"
                           maxlength="150"
                           value="<?= e($ticket['correo']) ?>" required>
                </div>

                <div class="cd-field cd-full">
                    <label for="asunto">Asunto *</label>
                    <input id="asunto" type="text" name="asunto"
                           maxlength="200"
                           value="<?= e($ticket['asunto']) ?>" required>
                </div>

                <div class="cd-field">
                    <label for="categoria">Categoría *</label>
                    <select id="categoria" name="categoria" required>
                        <?php foreach ($categorias as $opcion): ?>
                            <option value="<?= e($opcion) ?>"
                                <?= $ticket['categoria'] === $opcion ? 'selected' : '' ?>>
                                <?= e($opcion) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="cd-field">
                    <label for="prioridad">Prioridad *</label>
                    <select id="prioridad" name="prioridad" required>
                        <?php foreach ($prioridades as $opcion): ?>
                            <option value="<?= e($opcion) ?>"
                                <?= $ticket['prioridad'] === $opcion ? 'selected' : '' ?>>
                                <?= $opcion === 'Critica' ? 'Crítica' : e($opcion) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="cd-field cd-full">
                    <label for="descripcion">Descripción del problema *</label>
                    <textarea id="descripcion" name="descripcion"
                              required><?= e($ticket['descripcion']) ?></textarea>
                </div>

                <div class="cd-full">
                    <h2 class="cd-section">Seguimiento técnico</h2>
                </div>

                <div class="cd-field">
                    <label for="estado">Estado *</label>
                    <select id="estado" name="estado" required>
                        <?php foreach ($estados as $opcion): ?>
                            <option value="<?= e($opcion) ?>"
                                <?= $ticket['estado'] === $opcion ? 'selected' : '' ?>>
                                <?= e($opcion) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="cd-field">
                    <label for="tecnico">Técnico asignado</label>
                    <input id="tecnico" type="text" name="tecnico"
                           maxlength="100"
                           value="<?= e($ticket['tecnico']) ?>"
                           placeholder="Ej. Técnico 01">
                </div>

                <div class="cd-field cd-full">
                    <label for="solucion">Solución aplicada</label>
                    <textarea id="solucion" name="solucion"
                              placeholder="Describe la solución..."><?= e($ticket['solucion']) ?></textarea>
                </div>

            </div>

            <div class="cd-actions">

                <a href="detalle.php?id=<?= (int)$id ?>"
                   class="cd-btn cd-secondary">
                    Cancelar
                </a>

                <button type="submit" class="cd-btn">
                    Guardar cambios
                </button>

            </div>

        </form>

    </section>

    <footer class="cd-footer">
        CloudDesk &copy; 2026 | Amazon Web Services
    </footer>

</main>
</body>
</html>
