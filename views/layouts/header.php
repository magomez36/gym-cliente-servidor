<?php
$hasStaffSession = !empty($_SESSION['staff']);
$currentModule = $_GET['controller'] ?? 'dashboard';
$navigationIcons = [
    'dashboard' => '<rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/>'
        . '<rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/>',
    'member' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>'
        . '<path d="M22 21v-2a4 4 0 0 0-3-4m-3-12a4 4 0 0 1 0 8"/>',
    'access' => '<path d="M10 17l5-5-5-5m5 5H3m9-9h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>',
    'locker' => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M12 4v16M8 9v2m8-2v2"/>',
    'class' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>',
    'instructor' => '<circle cx="12" cy="8" r="4"/><path d="M4 21v-2a4 4 0 0 1 4-4h8a4 4 0 0 1 4 4v2"/>',
    'routine' => '<path d="M6 5v14m12-14v14M3 8v8m18-8v8M6 12h12"/>',
    'diet' => '<path d="M4 3v5a4 4 0 0 0 8 0V3M8 3v18M20 3c-3 2-4 6-4 10h4m0-10v18"/>',
    'payment' => '<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20m-16 5h4"/>',
    'service' => '<path d="m12 3 2.5 6.5L21 12l-6.5 2.5L12 21l-2.5-6.5L3 12l6.5-2.5L12 3Z"/>',
    'product' => '<path d="m12 3 9 5v8l-9 5-9-5V8l9-5Zm0 9 9-4M12 12 3 8m9 4v9"/>',
];
$navigation = [
    'Operación' => [
        'dashboard' => 'Inicio',
        'member' => 'Miembros',
        'access' => 'Accesos',
        'locker' => 'Casilleros',
    ],
    'Entrenamiento' => [
        'class' => 'Clases',
        'instructor' => 'Instructores',
        'routine' => 'Rutinas',
        'diet' => 'Alimentación',
    ],
    'Administración' => [
        'payment' => 'Pagos',
        'service' => 'Servicios',
        'product' => 'Productos',
    ],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pulso · Gestión de gimnasio</title>
    <script src="/assets/js/theme.js"></script>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="<?= $hasStaffSession ? 'app-shell' : 'guest-shell' ?>">
    <a class="skip-link" href="#contenido">Saltar al contenido</a>
    <header class="header <?= $hasStaffSession ? 'sidebar' : 'guest-header' ?>">
        <div class="shell-heading">
            <a class="logo" href="/">Pulso</a>
            <?php if ($hasStaffSession) : ?>
                <button class="btn btn-secondary menu-toggle" type="button" aria-controls="sidebar-panel"
                    aria-expanded="true" hidden>
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    Menú
                </button>
            <?php endif; ?>
        </div>
        <div class="shell-controls" id="sidebar-panel">
            <?php if ($hasStaffSession) : ?>
                <nav class="nav" aria-label="Navegación principal">
                    <?php foreach ($navigation as $group => $links) : ?>
                        <div class="nav-group">
                            <p class="nav-label"><?= e($group) ?></p>
                            <ul class="nav-list" aria-label="<?= e($group) ?>">
                                <?php foreach ($links as $key => $label) : ?>
                                    <li>
                                        <a href="/index.php?controller=<?= e($key) ?>" class="nav-link"
                                            <?= $currentModule === $key ? 'aria-current="page"' : '' ?>>
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                                 stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                                 stroke-linejoin="round" aria-hidden="true" focusable="false">
                                                <?= $navigationIcons[$key] ?>
                                            </svg>
                                            <?= e($label) ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endforeach; ?>
                </nav>
            <?php endif; ?>
            <div class="theme-control form-group" hidden>
                <label for="pulso-theme">Tema</label>
                <select id="pulso-theme">
                    <option value="system">Sistema</option>
                    <option value="light">Claro</option>
                    <option value="dark">Oscuro</option>
                </select>
            </div>
            <?php if ($hasStaffSession) : ?>
                <div class="account">
                    <p class="account-name">
                        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <circle cx="12" cy="12" r="10"/>
                            <circle cx="12" cy="10" r="3"/>
                            <path d="M18 18.7a6 6 0 0 0-12 0"/>
                        </svg>
                        <span><?= e($_SESSION['staff_username'] ?? 'Personal') ?></span>
                    </p>
                    <form class="logout-form" method="post" action="/index.php?controller=auth&amp;action=logout">
                        <?= csrfField() ?>
                        <button class="btn btn-secondary" type="submit">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <path d="M16 17l5-5-5-5M21 12H9"/>
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                            </svg>
                            Cerrar sesión
                        </button>
                    </form>
                </div>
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
            'stock' => 'Movimiento registrado.',
        ];
        $errorsByCode = [
            'not_found' => 'Registro no encontrado.',
            'delete_failed' => 'No se pudo eliminar el registro.',
        ];
        $feedback = $_GET['success'] ?? '';
        $failure = $_GET['error'] ?? '';
        ?>
        <?php if (is_string($feedback) && isset($success[$feedback])) : ?>
            <p class="alert alert-success" role="status"><?= e($success[$feedback]) ?></p>
        <?php endif; ?>
        <?php if (is_string($failure) && isset($errorsByCode[$failure])) : ?>
            <p class="alert alert-error" role="alert"><?= e($errorsByCode[$failure]) ?></p>
        <?php endif; ?>
