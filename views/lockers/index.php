<?php
require __DIR__ . '/../layouts/header.php';
$statusCounts = array_count_values(array_column($lockers, 'status'));
$tileClasses = ['available' => 'is-available', 'occupied' => 'is-occupied', 'maintenance' => 'is-maintenance'];
$bannerTitle = 'Casilleros';
$bannerText = 'Disponibilidad, asignación a miembros activos e historial de uso.';
$bannerImage = ['vestuario-casilleros.webp', 800, 1200];
$bannerFocus = '50% 40%';
$bannerId = 'lockers-heading';
require __DIR__ . '/../partials/page-banner.php';
?>

<ul class="summary-strip" aria-label="Casilleros en el listado por estado">
    <li><span>En el listado</span><strong><?= e(count($lockers)) ?></strong></li>
    <?php foreach ($statuses as $value => $label) : ?>
        <li><span><?= e($label) ?></span><strong><?= e($statusCounts[$value] ?? 0) ?></strong></li>
    <?php endforeach; ?>
</ul>

<h3 id="locker-filters-heading" class="sr-only">Filtrar casilleros</h3>
<form method="get" action="/index.php" class="form" aria-labelledby="locker-filters-heading">
    <input type="hidden" name="controller" value="locker">
    <div class="form-group">
        <label for="q">Buscar por código</label>
        <input type="search" id="q" name="q" value="<?= e($q) ?>" maxlength="<?= e($queryLimit) ?>">
    </div>
    <div class="form-group">
        <label for="status">Estado</label>
        <select id="status" name="status">
            <option value="">Todos los estados</option>
            <?php foreach ($statuses as $value => $label) : ?>
                <option value="<?= e($value) ?>" <?= $status === $value ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-actions">
        <button type="submit" class="btn btn-primary"><?= icon('search') ?>Filtrar</button>
        <a href="/index.php?controller=locker" class="btn btn-secondary">Limpiar filtros</a>
    </div>
</form>

<?php if ($lockers === []) : ?>
    <p class="empty-state" role="status">
        <strong>Sin casilleros</strong>
        No se encontraron casilleros con esos filtros.
    </p>
<?php else : ?>
    <ul class="locker-grid" aria-labelledby="lockers-heading">
        <?php foreach ($lockers as $locker) : ?>
            <li>
                <a class="locker-tile <?= e($tileClasses[$locker['status']] ?? '') ?>"
                   href="/index.php?controller=locker&amp;action=show&amp;id=<?= e($locker['id']) ?>">
                    <strong><span class="sr-only">Casillero </span><?= e($locker['code']) ?></strong>
                    <span class="cell-sub"><?= e($statuses[$locker['status']]) ?></span>
                    <span class="cell-sub"><?= e($locker['member_name'] ?? 'Sin asignación') ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

    <details class="form">
        <summary>Ver como tabla</summary>
        <table class="table" tabindex="0" aria-label="Casilleros en formato de tabla">
            <thead>
                <tr>
                    <th scope="col">Código</th>
                    <th scope="col">Estado</th>
                    <th scope="col">Miembro asignado</th>
                    <th scope="col">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lockers as $locker) : ?>
                    <tr>
                        <td><?= e($locker['code']) ?></td>
                        <td>
                            <span class="badge <?= $locker['status'] === 'available' ? 'badge-success' : 'badge-warning' ?>">
                                <?= e($statuses[$locker['status']]) ?>
                            </span>
                        </td>
                        <td><?= e($locker['member_name'] ?? 'Sin asignación') ?></td>
                        <td class="actions-cell">
                            <a class="btn btn-sm btn-secondary" aria-label="Ver ficha del casillero <?= e($locker['code']) ?>"
                               href="/index.php?controller=locker&amp;action=show&amp;id=<?= e($locker['id']) ?>">
                                Ver ficha
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </details>
<?php endif; ?>

<details class="form" <?= $formError !== '' ? 'open' : '' ?>>
    <summary id="locker-create-heading">Registrar casillero</summary>
    <form method="post" action="/index.php?controller=locker&amp;action=store" aria-labelledby="locker-create-heading">
        <?= csrfField() ?>
        <div class="form-group">
            <label for="code">Código</label>
            <input type="text" id="code" name="code" value="<?= e($code) ?>" maxlength="<?= e($codeLimit) ?>" required
                   <?= $formError !== '' ? 'class="error" aria-invalid="true" aria-describedby="code-error"' : '' ?>>
            <?php if ($formError !== '') : ?>
                <p class="error-message" id="code-error" role="alert"><?= e($formError) ?></p>
            <?php endif; ?>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Registrar casillero</button>
        </div>
    </form>
</details>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
