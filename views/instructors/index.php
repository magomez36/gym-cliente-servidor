<?php
require __DIR__ . '/../layouts/header.php';
$statusLabels = ['active' => 'Activo', 'inactive' => 'Inactivo', 'suspended' => 'Suspendido'];
?>

<h2 id="instructors-heading">Instructores</h2>

<div class="actions">
    <a href="/index.php?controller=instructor&amp;action=create" class="btn btn-primary">Nuevo instructor</a>
</div>

<table class="table" tabindex="0" aria-labelledby="instructors-heading">
    <thead>
        <tr>
            <th scope="col">ID</th>
            <th scope="col">Nombre</th>
            <th scope="col">Correo electrónico</th>
            <th scope="col">Teléfono</th>
            <th scope="col">Especialidad</th>
            <th scope="col">Fecha de contratación</th>
            <th scope="col">Estado</th>
            <th scope="col">Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($instructors === []) : ?>
            <tr>
                <td colspan="8" class="text-center">No hay instructores registrados.</td>
            </tr>
        <?php endif; ?>
        <?php foreach ($instructors as $instructor) : ?>
            <tr>
                <td><?= e($instructor['id']) ?></td>
                <td><?= e($instructor['name']) ?></td>
                <td><?= e($instructor['email']) ?></td>
                <td><?= e($instructor['phone'] ?: '—') ?></td>
                <td><?= e($instructor['specialization'] ?: '—') ?></td>
                <td><?= e($instructor['hire_date']) ?></td>
                <td>
                    <span class="badge badge-<?= $instructor['status'] === 'active' ? 'success' : 'warning' ?>">
                        <?= e($statusLabels[$instructor['status'] ?? ''] ?? 'Sin especificar') ?>
                    </span>
                </td>
                <td class="actions-cell">
                    <form method="post" action="/index.php?controller=instructor&amp;action=delete"
                          onsubmit="return confirm('¿Eliminar este instructor?')">
                        <?= csrfField() ?>
                        <input type="hidden" name="id" value="<?= e($instructor['id']) ?>">
                        <a href="/index.php?controller=instructor&amp;action=edit&amp;id=<?= e($instructor['id']) ?>"
                           class="btn btn-sm btn-secondary" aria-label="Editar <?= e($instructor['name']) ?>">Editar</a>
                        <button type="submit" class="btn btn-sm btn-danger"
                                aria-label="Eliminar <?= e($instructor['name']) ?>">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
