<?php
require __DIR__ . '/../layouts/header.php';
$statusLabels = ['active' => 'Activo', 'inactive' => 'Inactivo', 'suspended' => 'Suspendido'];
?>

<?php
$bannerTitle = 'Instructores';
$bannerText = 'Equipo de entrenamiento, especialidades y estado.';
$bannerImage = ['entrenador-sesion-personal-1200.webp', 1200, 675];
$bannerFocus = '70% 45%';
$bannerId = 'instructors-heading';
require __DIR__ . '/../partials/page-banner.php';
?>

<div class="actions">
    <a href="/index.php?controller=instructor&amp;action=create" class="btn btn-primary">Nuevo instructor</a>
</div>

<table class="table" tabindex="0" aria-labelledby="instructors-heading">
    <thead>
        <tr>
            <th scope="col">Instructor</th>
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
                <td colspan="6" class="text-center">No hay instructores registrados.</td>
            </tr>
        <?php endif; ?>
        <?php foreach ($instructors as $instructor) : ?>
            <tr>
                <td>
                    <span class="identity">
                        <span class="avatar" aria-hidden="true">
                            <?= e(mb_strtoupper(mb_substr($instructor['name'], 0, 1))) ?>
                        </span>
                        <span>
                            <span class="cell-main"><?= e($instructor['name']) ?></span>
                            <span class="cell-sub"><?= e($instructor['email']) ?></span>
                        </span>
                    </span>
                </td>
                <td><?= e($instructor['phone'] ?: '—') ?></td>
                <td>
                    <?php if ($instructor['specialization']) : ?>
                        <span class="badge badge-info"><?= e($instructor['specialization']) ?></span>
                    <?php else : ?>
                        —
                    <?php endif; ?>
                </td>
                <td><?= e(date('d/m/Y', strtotime($instructor['hire_date']))) ?></td>
                <td>
                    <span class="badge badge-<?= $instructor['status'] === 'active' ? 'success' : 'neutral' ?>">
                        <?= e($statusLabels[$instructor['status'] ?? ''] ?? 'Sin especificar') ?>
                    </span>
                </td>
                <td class="actions-cell">
                    <form method="post" action="/index.php?controller=instructor&amp;action=delete"
                          data-confirm="¿Eliminar este instructor?">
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
