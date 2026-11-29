<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/config/database.php';

$categorias = ['Hardware', 'Software', 'Redes', 'Correo', 'Accesos', 'Otros'];
$prioridades = ['Baja', 'Media', 'Alta', 'Critica'];

$solicitante = '';
$correo = '';
$asunto = '';
$descripcion = '';
$categoria = '';
$prioridad = 'Media';
$error = '';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function escapar(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $solicitante = trim($_POST['solicitante'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $asunto = trim($_POST['asunto'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');
    $prioridad = trim($_POST['prioridad'] ?? 'Media');

    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $error = 'La sesión del formulario ha expirado. Intenta nuevamente.';
    } elseif (
        $solicitante === '' ||
        $correo === '' ||
        $asunto === '' ||
        $descripcion === ''
    ) {
        $error = 'Completa todos los campos obligatorios.';
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $error = 'Ingresa un correo electrónico válido.';
    } elseif (
        mb_strlen($solicitante) > 100 ||
        mb_strlen($correo) > 150 ||
        mb_strlen($asunto) > 200
    ) {
        $error = 'Uno de los campos supera la longitud permitida.';
    } elseif (!in_array($categoria, $categorias, true)) {
        $error = 'Selecciona una categoría válida.';
    } elseif (!in_array($prioridad, $prioridades, true)) {
        $error = 'Selecciona una prioridad válida.';
    } else {

        try {
            $pdo = conectarDB();

            $sql = "INSERT INTO tickets
                    (solicitante, correo, asunto, descripcion,
                     categoria, prioridad, estado)
                    VALUES
                    (:solicitante, :correo, :asunto, :descripcion,
                     :categoria, :prioridad, 'Pendiente')";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                'solicitante' => $solicitante,
                'correo' => $correo,
                'asunto' => $asunto,
                'descripcion' => $descripcion,
                'categoria' => $categoria,
                'prioridad' => $prioridad
            ]);

            header('Location: index.php?mensaje=creado');
            exit;

        } catch (Throwable $e) {
            error_log($e->getMessage());
            $error = 'No fue posible registrar el ticket. Intenta nuevamente.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Nuevo ticket | CloudDesk</title>

    <link rel="stylesheet" href="assets/css/styles.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f1f5f9;
            color: #0f172a;
        }

        .cd-header {
            background: #0f172a;
            color: white;
            padding: 20px 6%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .cd-brand {
            font-size: 25px;
            font-weight: 800;
            color: white;
            text-decoration: none;
        }

        .cd-brand span {
            color: #38bdf8;
        }

        .cd-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 24px;
        }

        .cd-breadcrumb {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 24px;
        }

        .cd-breadcrumb a {
            color: #2563eb;
            text-decoration: none;
        }

        .cd-heading h1 {
            font-size: 30px;
            margin: 0 0 8px;
        }

        .cd-heading p {
            color: #64748b;
            margin-bottom: 26px;
        }

        .cd-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(15, 23, 42, .05);
        }

        .cd-card-header {
            padding: 24px 30px;
            border-bottom: 1px solid #e2e8f0;
        }

        .cd-card-header h2 {
            margin: 0 0 6px;
            font-size: 19px;
        }

        .cd-card-header p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
        }

        .cd-form {
            padding: 30px;
        }

        .cd-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        .cd-field {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .cd-full {
            grid-column: 1 / -1;
        }

        .cd-field label {
            font-size: 14px;
            font-weight: 600;
            color: #334155;
        }

        .cd-required {
            color: #dc2626;
        }

        .cd-field input,
        .cd-field select,
        .cd-field textarea {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: white;
            color: #0f172a;
            font: inherit;
        }

        .cd-field input:focus,
        .cd-field select:focus,
        .cd-field textarea:focus {
            border-color: #2563eb;
            outline: none;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
        }

        .cd-field textarea {
            min-height: 145px;
            resize: vertical;
        }

        .cd-info {
            margin-top: 24px;
            padding: 15px 18px;
            border-radius: 9px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 14px;
            line-height: 1.6;
        }

        .cd-error {
            padding: 15px;
            margin-bottom: 20px;
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            border-radius: 9px;
        }

        .cd-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            padding-top: 25px;
            margin-top: 25px;
            border-top: 1px solid #e2e8f0;
        }

        .cd-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 23px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .cd-primary {
            background: #2563eb;
            color: white;
        }

        .cd-primary:hover {
            background: #1d4ed8;
        }

        .cd-secondary {
            background: white;
            color: #475569;
            border-color: #cbd5e1;
        }

        .cd-footer {
            text-align: center;
            color: #64748b;
            padding: 28px;
            font-size: 13px;
        }

        @media (max-width: 650px) {
            .cd-grid {
                grid-template-columns: 1fr;
            }

            .cd-form {
                padding: 20px;
            }

            .cd-actions {
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>

<header class="cd-header">
    <a href="index.php" class="cd-brand">
        Cloud<span>Desk</span>
    </a>

    <span>Mesa de ayuda TI</span>
</header>

<main class="cd-container">

    <div class="cd-breadcrumb">
        <a href="index.php">Dashboard</a>
        / Nuevo ticket
    </div>

    <section class="cd-heading">
        <h1>Crear nuevo ticket</h1>
        <p>Registra una solicitud de soporte técnico en CloudDesk.</p>
    </section>

    <?php if ($error !== ''): ?>
        <div class="cd-error" role="alert">
            <?= escapar($error) ?>
        </div>
    <?php endif; ?>

    <section class="cd-card">

        <div class="cd-card-header">
            <h2>Información de la solicitud</h2>
            <p>Completa los datos del incidente o requerimiento técnico.</p>
        </div>

        <form method="POST" action="crear.php" class="cd-form">

            <input type="hidden" name="csrf_token"
                   value="<?= escapar($_SESSION['csrf_token']) ?>">

            <div class="cd-grid">

                <div class="cd-field">
                    <label for="solicitante">
                        Nombre del solicitante
                        <span class="cd-required">*</span>
                    </label>

                    <input type="text"
                           id="solicitante"
                           name="solicitante"
                           maxlength="100"
                           placeholder="Ej. Juan Pérez"
                           value="<?= escapar($solicitante) ?>"
                           required>
                </div>

                <div class="cd-field">
                    <label for="correo">
                        Correo electrónico
                        <span class="cd-required">*</span>
                    </label>

                    <input type="email"
                           id="correo"
                           name="correo"
                           maxlength="150"
                           placeholder="usuario@example.com"
                           value="<?= escapar($correo) ?>"
                           required>
                </div>

                <div class="cd-field cd-full">
                    <label for="asunto">
                        Asunto del ticket
                        <span class="cd-required">*</span>
                    </label>

                    <input type="text"
                           id="asunto"
                           name="asunto"
                           maxlength="200"
                           placeholder="Ej. Problemas de conexión a Internet"
                           value="<?= escapar($asunto) ?>"
                           required>
                </div>

                <div class="cd-field">
                    <label for="categoria">
                        Categoría
                        <span class="cd-required">*</span>
                    </label>

                    <select name="categoria" id="categoria" required>
                        <option value="">Seleccionar categoría</option>

                        <?php foreach ($categorias as $opcion): ?>
                            <option value="<?= escapar($opcion) ?>"
                                <?= $categoria === $opcion ? 'selected' : '' ?>>
                                <?= escapar($opcion) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="cd-field">
                    <label for="prioridad">
                        Nivel de prioridad
                        <span class="cd-required">*</span>
                    </label>

                    <select name="prioridad" id="prioridad" required>

                        <?php foreach ($prioridades as $opcion): ?>
                            <option value="<?= escapar($opcion) ?>"
                                <?= $prioridad === $opcion ? 'selected' : '' ?>>
                                <?= $opcion === 'Critica' ? 'Crítica' : escapar($opcion) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="cd-field cd-full">
                    <label for="descripcion">
                        Descripción del problema
                        <span class="cd-required">*</span>
                    </label>

                    <textarea id="descripcion"
                              name="descripcion"
                              placeholder="Describe detalladamente el problema o solicitud..."
                              required><?= escapar($descripcion) ?></textarea>
                </div>

            </div>

            <div class="cd-info">
                El ticket será registrado automáticamente con estado
                <strong>Pendiente</strong>. Posteriormente podrá ser
                asignado a un técnico y actualizado desde el sistema.
            </div>

            <div class="cd-actions">
                <a href="index.php" class="cd-button cd-secondary">
                    Cancelar
                </a>

                <button type="submit" class="cd-button cd-primary">
                    + Registrar ticket
                </button>
            </div>

        </form>
    </section>

    <footer class="cd-footer">
        CloudDesk &copy; 2026 |
        Sistema de soporte técnico |
        Amazon Web Services
    </footer>

</main>

</body>
</html>
