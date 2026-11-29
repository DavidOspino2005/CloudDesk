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

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';

try {
    $pdo = conectarDB();

    $stmt = $pdo->prepare(
        "SELECT id, solicitante, asunto, estado FROM tickets WHERE id = ?"
    );

    $stmt->execute([$id]);
    $ticket = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$ticket) {
        http_response_code(404);
        exit('Ticket no encontrado.');
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        if (!hash_equals(
            $_SESSION['csrf_token'],
            (string)($_POST['csrf_token'] ?? '')
        )) {
            $error = 'La sesión del formulario ha expirado.';
        } else {

            $stmt = $pdo->prepare("DELETE FROM tickets WHERE id = ?");
            $stmt->execute([$id]);

            header('Location: index.php?mensaje=eliminado');
            exit;
        }
    }

} catch (Throwable $ex) {
    error_log($ex->getMessage());
    http_response_code(503);
    exit('No fue posible completar la operación.');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar ticket | CloudDesk</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
        *{box-sizing:border-box}
        body{margin:0;background:#f1f5f9;color:#0f172a;font-family:'Segoe UI',Arial,sans-serif}
        .cd-header{background:#0f172a;padding:20px 6%;color:white;display:flex;justify-content:space-between;align-items:center}
        .cd-brand{color:white;font-size:25px;font-weight:800;text-decoration:none}
        .cd-brand span{color:#38bdf8}
        .cd-container{max-width:650px;margin:70px auto;padding:0 20px}
        .cd-card{background:white;border:1px solid #e2e8f0;border-radius:16px;padding:35px;box-shadow:0 8px 30px #0f172a0a}
        .cd-icon{width:65px;height:65px;background:#fee2e2;color:#dc2626;border-radius:50%;display:grid;place-items:center;font-size:32px;font-weight:700}
        .cd-info{background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:18px;margin:22px 0;overflow-wrap:anywhere}
        .cd-warning{color:#b91c1c;line-height:1.6;font-size:14px}
        .cd-actions{display:flex;justify-content:flex-end;gap:12px;margin-top:26px;flex-wrap:wrap}
        .cd-btn{padding:12px 20px;border:1px solid #cbd5e1;border-radius:9px;text-decoration:none;background:white;color:#475569;font-size:14px;font-weight:600;cursor:pointer}
        .cd-danger{background:#dc2626;border-color:#dc2626;color:white}
        .cd-danger:hover{background:#b91c1c}
        .cd-footer{text-align:center;color:#64748b;font-size:13px;padding:25px}
    </style>
</head>
<body>

<header class="cd-header">
    <a href="index.php" class="cd-brand">Cloud<span>Desk</span></a>
    <span>Mesa de ayuda TI</span>
</header>

<main class="cd-container">

    <section class="cd-card">

        <div class="cd-icon">!</div>

        <h1>¿Eliminar ticket?</h1>

        <p>Confirma si deseas eliminar la siguiente solicitud.</p>

        <div class="cd-info">
            <p><strong>ID:</strong> #<?= str_pad((string)$id, 4, '0', STR_PAD_LEFT) ?></p>
            <p><strong>Solicitante:</strong> <?= e($ticket['solicitante']) ?></p>
            <p><strong>Asunto:</strong> <?= e($ticket['asunto']) ?></p>
            <p><strong>Estado:</strong> <?= e($ticket['estado']) ?></p>
        </div>

        <p class="cd-warning">
            Esta acción eliminará permanentemente el registro
            de la base de datos y no podrá deshacerse.
        </p>

        <?php if ($error !== ''): ?>
            <p class="cd-warning" role="alert"><?= e($error) ?></p>
        <?php endif; ?>

        <form method="POST" action="eliminar.php?id=<?= (int)$id ?>">

            <input type="hidden" name="csrf_token"
                   value="<?= e($_SESSION['csrf_token']) ?>">

            <div class="cd-actions">

                <a href="index.php" class="cd-btn">
                    Cancelar
                </a>

                <button type="submit" class="cd-btn cd-danger">
                    Eliminar definitivamente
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
