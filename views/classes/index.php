<?php
require __DIR__ . '/../layouts/header.php';
?>

<?php
$bannerTitle = 'Clases';
$bannerText = 'Horarios, instructor asignado y capacidad de cada clase grupal.';
$bannerImage = ['clase-grupal-yoga-1200.webp', 1200, 675];
$bannerFocus = '70% 30%';
$bannerId = 'classes-heading';
require __DIR__ . '/../partials/page-banner.php';
?>

<div class="actions">
    <a href="/index.php?controller=class&amp;action=create" class="btn btn-primary">Nueva clase</a>
</div>

<table class="table" tabindex="0" aria-labelledby="classes-heading">
    <thead>
        <tr>
            <th scope="col">Clase</th>
            <th scope="col">Instructor</th>
            <th scope="col">Horario</th>
            <th scope="col">Días</th>
            <th scope="col">Capacidad</th>
            <th scope="col">Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($classes === []) : ?>
            <tr>
                <td colspan="6" class="text-center">No hay clases registradas.</td>
            </tr>
        <?php endif; ?>
        <?php foreach ($classes as $class) : ?>
            <tr>
                <td>
                    <span class="cell-main"><?= e($class['name']) ?></span>
                    <?php if (($class['description'] ?? '') !== '') : ?>
                        <span class="cell-sub"><?= e($class['description']) ?></span>
                    <?php endif; ?>
                </td>
                <td><?= e($class['instructor_name'] ?: 'Sin asignar') ?></td>
                <td><time class="cell-main"><?= e(substr($class['schedule_time'], 0, 5)) ?></time></td>
                <td><span class="badge badge-neutral"><?= e($class['schedule_days']) ?></span></td>
                <td><?= e($class['capacity']) ?> plazas</td>
                <td class="actions-cell">
                    <form method="post" action="/index.php?controller=class&amp;action=delete"
                          data-confirm="¿Eliminar esta clase?">
                        <?= csrfField() ?>
                        <input type="hidden" name="id" value="<?= e($class['id']) ?>">
                        <a href="/index.php?controller=class&amp;action=edit&amp;id=<?= e($class['id']) ?>"
                           class="btn btn-sm btn-secondary" aria-label="Editar <?= e($class['name']) ?>">Editar</a>
                        <button type="submit" class="btn btn-sm btn-danger"
                                aria-label="Eliminar <?= e($class['name']) ?>">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
