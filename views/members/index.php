<?php
require __DIR__ . '/../layouts/header.php';
$statusLabels = ['active' => 'Activo', 'inactive' => 'Inactivo', 'suspended' => 'Suspendido'];
?>

<h2 id="members-heading">Miembros</h2>

<div class="actions">
    <a href="/index.php?controller=member&amp;action=create" class="btn btn-primary">Nuevo miembro</a>
</div>

<table class="table" tabindex="0" aria-labelledby="members-heading">
    <thead>
        <tr>
            <th scope="col">ID</th>
            <th scope="col">Nombre</th>
            <th scope="col">Correo electrónico</th>
            <th scope="col">Teléfono</th>
            <th scope="col">Fecha de inscripción</th>
            <th scope="col">Estado</th>
            <th scope="col">Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($members === []) : ?>
            <tr>
                <td colspan="7" class="text-center">No hay miembros registrados.</td>
            </tr>
        <?php endif; ?>
        <?php foreach ($members as $member) : ?>
            <tr>
                <td><?= e($member['id']) ?></td>
                <td><?= e($member['name']) ?></td>
                <td><?= e($member['email']) ?></td>
                <td><?= e($member['phone'] ?: '—') ?></td>
                <td><?= e($member['registration_date']) ?></td>
                <td>
                    <span class="badge badge-<?= $member['status'] === 'active' ? 'success' : 'warning' ?>">
                        <?= e($statusLabels[$member['status'] ?? ''] ?? 'Sin especificar') ?>
                    </span>
                </td>
                <td class="actions-cell">
                    <form method="post" action="/index.php?controller=member&amp;action=delete"
                          onsubmit="return confirm('¿Eliminar este miembro?')">
                        <?= csrfField() ?>
                        <input type="hidden" name="id" value="<?= e($member['id']) ?>">
                        <a href="/index.php?controller=member&amp;action=edit&amp;id=<?= e($member['id']) ?>"
                           class="btn btn-sm btn-secondary" aria-label="Editar <?= e($member['name']) ?>">Editar</a>
                        <button type="submit" class="btn btn-sm btn-danger"
                                aria-label="Eliminar <?= e($member['name']) ?>">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
