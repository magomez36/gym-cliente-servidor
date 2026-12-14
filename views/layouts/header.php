<?php
$hasStaffSession = !empty($_SESSION['staff']);
$currentModule = $_GET['controller'] ?? 'dashboard';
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
$currentGroup = '';
$currentLabel = '';
foreach ($navigation as $group => $links) {
    if (is_string($currentModule) && isset($links[$currentModule])) {
        [$currentGroup, $currentLabel] = [$group, $links[$currentModule]];
    }
}
$operator = (string) ($_SESSION['staff_username'] ?? 'Personal');
$pageTitle = ($currentLabel !== '' ? $currentLabel . ' · ' : '') . 'Pulso';
$bodyClass = $hasStaffSession ? 'app-shell' : 'guest-shell';
$styles = $styles ?? [];
require __DIR__ . '/../partials/document-start.php';
?>
<?php if ($hasStaffSession) : ?>
    <header class="sidebar" data-menu-root>
        <div class="sidebar-top">
            <?php $brandHref = '/index.php?controller=dashboard'; require __DIR__ . '/../partials/brand.php'; ?>
            <button class="btn btn-ghost btn-icon-text menu-toggle" type="button" aria-controls="sidebar-panel"
                aria-expanded="true" hidden>
                <?= icon('menu') ?>
                Menú
            </button>
        </div>
        <div class="sidebar-panel" id="sidebar-panel">
            <nav class="nav" aria-label="Navegación principal">
                <?php foreach ($navigation as $group => $links) : ?>
                    <div class="nav-group">
                        <p class="nav-label"><?= e($group) ?></p>
                        <ul class="nav-list" aria-label="<?= e($group) ?>">
                            <?php foreach ($links as $key => $label) : ?>
                                <li>
                                    <a href="/index.php?controller=<?= e($key) ?>" class="nav-link"
                                        <?= $currentModule === $key ? 'aria-current="page"' : '' ?>>
                                        <?= icon($key) ?>
                                        <?= e($label) ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            </nav>
            <div class="account">
                <p class="account-card">
                    <span class="avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($operator, 0, 2))) ?></span>
                    <span class="account-text">
                        <span class="account-name"><?= e($operator) ?></span>
                        <span class="account-role">Personal en turno</span>
                    </span>
                </p>
                <form class="logout-form" method="post" action="/index.php?controller=auth&amp;action=logout">
                    <?= csrfField() ?>
                    <button class="btn btn-secondary btn-icon-text" type="submit">
                        <?= icon('logout') ?>
                        Cerrar sesión
                    </button>
                </form>
            </div>
        </div>
    </header>
    <div class="app-main">
        <div class="topbar">
            <p class="topbar-trail">
                <?php if ($currentGroup !== '') : ?>
                    <span><?= e($currentGroup) ?></span>
                    <span aria-hidden="true">/</span>
                    <strong><?= e($currentLabel) ?></strong>
                <?php else : ?>
                    <strong>Pulso</strong>
                <?php endif; ?>
            </p>
            <div class="topbar-actions">
                <a class="topbar-link" href="/index.php?controller=home">Sitio público</a>
                <?php require __DIR__ . '/../partials/theme-switch.php'; ?>
            </div>
        </div>
<?php else : ?>
    <header class="guest-header">
        <?php require __DIR__ . '/../partials/brand.php'; ?>
        <?php require __DIR__ . '/../partials/theme-switch.php'; ?>
    </header>
<?php endif; ?>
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
