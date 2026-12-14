<?php
require __DIR__ . '/../layouts/header.php';
$statusLabels = ['active' => 'Activo', 'inactive' => 'Inactivo', 'suspended' => 'Suspendido'];
$statusBadges = ['active' => 'badge-success', 'inactive' => 'badge-neutral', 'suspended' => 'badge-warning'];
$filtered = $q !== '' || $status !== '';
$initials = static function (string $name): string {
    $parts = preg_split('/\s+/', trim($name)) ?: [];
    return mb_strtoupper(mb_substr($parts[0] ?? '', 0, 1) . mb_substr($parts[1] ?? '', 0, 1));
};
?>

<div class="page-header">
    <div>
        <h2 class="page-title" id="members-heading">Miembros</h2>
        <p>Registro de socios, datos de contacto y estado de la membresía.</p>
    </div>
    <div class="actions">
        <a href="/index.php?controller=member&amp;action=create" class="btn btn-primary"><?= icon('plus') ?>Nuevo miembro</a>
    </div>
</div>

<ul class="summary-strip" aria-label="Miembros por estado">
    <li><span>Total</span><strong><?= e(array_sum($counts)) ?></strong></li>
    <?php foreach ($statusLabels as $key => $label) : ?>
        <li><span><?= e($label) ?>s</span><strong><?= e($counts[$key] ?? 0) ?></strong></li>
    <?php endforeach; ?>
</ul>

<form method="get" action="/index.php" class="form" aria-label="Buscar miembros">
    <input type="hidden" name="controller" value="member">
    <div class="form-group">
        <label for="member-query">Nombre o correo electrónico</label>
        <input type="search" id="member-query" name="q" value="<?= e($q) ?>" maxlength="100">
    </div>
    <div class="form-group">
        <label for="member-status">Estado</label>
        <select id="member-status" name="status">
            <option value="">Todos los estados</option>
            <?php foreach ($statusLabels as $key => $label) : ?>
                <option value="<?= e($key) ?>" <?= $status === $key ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-actions">
        <button type="submit" class="btn btn-primary"><?= icon('search') ?>Buscar</button>
        <?php if ($filtered) : ?>
            <a href="/index.php?controller=member" class="btn btn-secondary">Limpiar filtros</a>
        <?php endif; ?>
    </div>
</form>

<?php if ($members === []) : ?>
    <p class="empty-state" role="status">
        <strong><?= $filtered ? 'Sin coincidencias' : 'Todavía no hay miembros' ?></strong>
        <?= $filtered
            ? 'Ningún miembro coincide con la búsqueda. Prueba con otro nombre o limpia los filtros.'
            : 'Registra el primer miembro para empezar a gestionar accesos y pagos.' ?>
    </p>
<?php else : ?>
    <table class="table" tabindex="0" aria-labelledby="members-heading">
        <thead>
            <tr>
                <th scope="col">Miembro</th>
                <th scope="col">Teléfono</th>
                <th scope="col">Inscripción</th>
                <th scope="col">Estado</th>
                <th scope="col">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($members as $member) : ?>
                <tr>
                    <td>
                        <span class="identity">
                            <span class="avatar" aria-hidden="true"><?= e($initials($member['name'])) ?></span>
                            <span>
                                <span class="cell-main"><?= e($member['name']) ?></span>
                                <span class="cell-sub"><?= e($member['email']) ?> · ID <?= e($member['id']) ?></span>
                            </span>
                        </span>
                    </td>
                    <td><?= e($member['phone'] ?: '—') ?></td>
                    <td>
                        <time datetime="<?= e($member['registration_date']) ?>">
                            <?= e(date('d/m/Y', strtotime($member['registration_date']))) ?>
                        </time>
                    </td>
                    <td>
                        <span class="badge <?= e($statusBadges[$member['status']] ?? 'badge-neutral') ?>">
                            <?= e($statusLabels[$member['status'] ?? ''] ?? 'Sin especificar') ?>
                        </span>
                    </td>
                    <td class="actions-cell">
                        <form method="post" action="/index.php?controller=member&amp;action=delete"
                              data-confirm="¿Eliminar a <?= e($member['name']) ?>? Esta acción no se puede deshacer.">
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
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
