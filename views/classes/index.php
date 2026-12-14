<?php
require __DIR__ . '/../layouts/header.php';
?>

<h2 id="classes-heading">Clases</h2>

<div class="actions">
    <a href="/index.php?controller=class&amp;action=create" class="btn btn-primary">Nueva clase</a>
</div>

<table class="table" tabindex="0" aria-labelledby="classes-heading">
    <thead>
        <tr>
            <th scope="col">ID</th>
            <th scope="col">Nombre</th>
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
                <td colspan="7" class="text-center">No hay clases registradas.</td>
            </tr>
        <?php endif; ?>
        <?php foreach ($classes as $class) : ?>
            <tr>
                <td><?= e($class['id']) ?></td>
                <td><?= e($class['name']) ?></td>
                <td><?= e($class['instructor_name'] ?: 'Sin asignar') ?></td>
                <td><?= e(substr($class['schedule_time'], 0, 5)) ?></td>
                <td><?= e($class['schedule_days']) ?></td>
                <td><?= e($class['capacity']) ?></td>
                <td class="actions-cell">
                    <form method="post" action="/index.php?controller=class&amp;action=delete"
                          onsubmit="return confirm('¿Eliminar esta clase?')">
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
