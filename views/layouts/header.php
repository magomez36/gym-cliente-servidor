<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pulso · Gestión de gimnasio</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <a class="skip-link" href="#contenido">Saltar al contenido</a>
    <header class="header">
        <div class="container">
            <a class="logo" href="/">Pulso</a>
            <?php if (!empty($_SESSION['staff'])): ?>
                <nav class="nav" aria-label="Operación">
                    <?php
                    $menu = [
                        'member' => 'Miembros',
                        'class' => 'Clases',
                        'instructor' => 'Instructores',
                        'payment' => 'Pagos',
                        'service' => 'Servicios',
                        'locker' => 'Casilleros',
                        'routine' => 'Rutinas',
                        'diet' => 'Alimentación',
                        'access' => 'Accesos',
                    ];
                    foreach ($menu as $key => $label):
                    ?>
                        <a href="/index.php?controller=<?= e($key) ?>" class="nav-link"
                            <?= ($_GET['controller'] ?? 'member') === $key ? 'aria-current="page"' : '' ?>><?= e($label) ?></a>
                    <?php endforeach; ?>
                </nav>
                <form method="post" action="/index.php?controller=auth&amp;action=logout">
                    <?= csrfField() ?>
                    <button class="btn btn-secondary">Cerrar sesión</button>
                </form>
            <?php endif; ?>
        </div>
    </header>
    <main class="main container" id="contenido" tabindex="-1">
        <?php
        $success = [
            'created' => 'Registro creado.',
            'updated' => 'Registro actualizado.',
            'deleted' => 'Registro eliminado.',
            'activated' => 'Servicio activado.',
            'deactivated' => 'Servicio desactivado.',
            'checkin' => 'Entrada registrada.',
            'checkout' => 'Salida registrada.',
        ];
        $errorsByCode = ['not_found' => 'Registro no encontrado.', 'delete_failed' => 'No se pudo eliminar el registro.'];
        $feedback = $_GET['success'] ?? '';
        $failure = $_GET['error'] ?? '';
        ?>
        <?php if (is_string($feedback) && isset($success[$feedback])): ?>
            <p class="alert alert-success" role="status"><?= e($success[$feedback]) ?></p>
        <?php endif; ?>
        <?php if (is_string($failure) && isset($errorsByCode[$failure])): ?>
            <p class="alert alert-error" role="alert"><?= e($errorsByCode[$failure]) ?></p>
        <?php endif; ?>
