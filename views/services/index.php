<?php require __DIR__ . '/../layouts/header.php'; ?>

<?php
$bannerTitle = 'Servicios';
$bannerText = 'Catálogo de servicios con precio, duración y estado.';
$bannerImage = ['clase-grupal-yoga-1200.webp', 1200, 675];
$bannerFocus = '60% 35%';
$bannerId = 'services-heading';
require __DIR__ . '/../partials/page-banner.php';
?>

<div class="actions">
    <a href="/index.php?controller=service&amp;action=create" class="btn btn-primary">Nuevo servicio</a>
</div>

<form method="get" action="/index.php" class="form" aria-label="Filtrar servicios">
    <input type="hidden" name="controller" value="service">
    <div class="form-group">
        <label for="q">Buscar por nombre o categoría</label>
        <input type="search" id="q" name="q" value="<?= e($q) ?>" maxlength="<?= e($queryLimit) ?>">
    </div>
    <div class="form-group">
        <label for="filter-category">Categoría</label>
        <select id="filter-category" name="category">
            <option value="">Todas las categorías</option>
            <?php foreach ($categories as $option) : ?>
                <option value="<?= e($option) ?>" <?= $category === $option ? 'selected' : '' ?>>
                    <?= e($option) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label for="status">Estado</label>
        <select id="status" name="status">
            <?php foreach ($statuses as $value => $label) : ?>
                <option value="<?= e($value) ?>" <?= $status === $value ? 'selected' : '' ?>>
                    <?= e($label) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Filtrar</button>
        <a href="/index.php?controller=service" class="btn btn-secondary">Limpiar filtros</a>
    </div>
</form>

<table class="table" tabindex="0" aria-labelledby="services-heading">
    <thead>
        <tr>
            <th scope="col">Nombre</th>
            <th scope="col">Categoría</th>
            <th scope="col">Precio</th>
            <th scope="col">Duración</th>
            <th scope="col">Estado</th>
            <th scope="col">Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($services === []) : ?>
            <tr>
                <td colspan="6" class="text-center">No se encontraron servicios.</td>
            </tr>
        <?php endif; ?>
        <?php foreach ($services as $service) : ?>
            <tr>
                <td>
                    <span class="cell-main"><?= e($service['name']) ?></span>
                    <?php if (($service['description'] ?? '') !== '') : ?>
                        <span class="cell-sub"><?= e($service['description']) ?></span>
                    <?php endif; ?>
                </td>
                <td><span class="badge badge-neutral"><?= e($service['category']) ?></span></td>
                <td>
                    <?= $service['price'] === null
                        ? 'Sin tarifa' : e('$' . number_format((float) $service['price'], 2, ',', '.')) ?>
                </td>
                <td>
                    <?= $service['duration_minutes'] === null
                        ? 'Sin duración' : e($service['duration_minutes']) . ' min' ?>
                </td>
                <td>
                    <span class="badge <?= $service['is_active'] ? 'badge-success' : 'badge-neutral' ?>">
                        <?= $service['is_active'] ? 'Activo' : 'Inactivo' ?>
                    </span>
                </td>
                <td class="actions-cell">
                    <a class="btn btn-sm btn-secondary" aria-label="Ver ficha de <?= e($service['name']) ?>"
                       href="/index.php?controller=service&amp;action=show&amp;id=<?= e($service['id']) ?>">
                        Ver ficha
                    </a>
                    <a class="btn btn-sm btn-secondary" aria-label="Editar <?= e($service['name']) ?>"
                       href="/index.php?controller=service&amp;action=edit&amp;id=<?= e($service['id']) ?>">Editar</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
