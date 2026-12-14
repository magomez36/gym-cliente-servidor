<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2 id="lockers-heading">Casilleros</h2>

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

<h3 id="locker-filters-heading">Filtrar casilleros</h3>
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
        <button type="submit" class="btn btn-primary">Filtrar</button>
        <a href="/index.php?controller=locker" class="btn btn-secondary">Limpiar filtros</a>
    </div>
</form>

<table class="table" tabindex="0" aria-labelledby="lockers-heading">
    <thead>
        <tr>
            <th scope="col">Código</th>
            <th scope="col">Estado</th>
            <th scope="col">Miembro asignado</th>
            <th scope="col">Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($lockers === []) : ?>
            <tr>
                <td colspan="4" class="text-center">No se encontraron casilleros.</td>
            </tr>
        <?php endif; ?>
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

<?php require __DIR__ . '/../layouts/footer.php'; ?>
