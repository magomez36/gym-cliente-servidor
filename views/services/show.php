<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2><?= e($service['name']) ?></h2>

<div class="actions">
    <a href="/index.php?controller=service&amp;action=edit&amp;id=<?= e($id) ?>" class="btn btn-primary">
        Editar servicio
    </a>
    <a href="/index.php?controller=service" class="btn btn-secondary">Volver a servicios</a>
</div>

<div class="form">
    <dl>
        <dt>Categoría</dt>
        <dd><?= e($service['category']) ?></dd>
        <dt>Descripción</dt>
        <dd><?= nl2br(e($service['description'] ?? 'Sin descripción'), false) ?></dd>
        <dt>Precio</dt>
        <dd><?= $service['price'] === null ? 'Sin tarifa' : e(str_replace('.', ',', (string) $service['price'])) ?></dd>
        <dt>Duración</dt>
        <dd>
            <?= $service['duration_minutes'] === null ? 'Sin duración' : e($service['duration_minutes']) . ' min' ?>
        </dd>
        <dt>Estado</dt>
        <dd>
            <span class="badge <?= $service['is_active'] ? 'badge-success' : 'badge-warning' ?>">
                <?= $service['is_active'] ? 'Activo' : 'Inactivo' ?>
            </span>
        </dd>
    </dl>

    <form method="post" action="/index.php?controller=service&amp;action=toggle" class="form-actions">
        <?= csrfField() ?>
        <input type="hidden" name="id" value="<?= e($id) ?>">
        <input type="hidden" name="is_active" value="<?= $service['is_active'] ? '0' : '1' ?>">
        <button type="submit" class="btn <?= $service['is_active'] ? 'btn-danger' : 'btn-secondary' ?>">
            <?= $service['is_active'] ? 'Desactivar servicio' : 'Activar servicio' ?>
        </button>
    </form>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
