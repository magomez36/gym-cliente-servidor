<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2>Casillero <?= e($locker['code']) ?></h2>

<div class="actions">
    <a href="/index.php?controller=locker" class="btn btn-secondary">Volver a casilleros</a>
</div>

<?php if ($formError !== '') : ?>
    <p class="alert alert-error" role="alert"><?= e($formError) ?></p>
<?php endif; ?>

<dl>
    <dt>Estado</dt>
    <dd>
        <span class="badge <?= $locker['status'] === 'available' ? 'badge-success' : 'badge-warning' ?>">
            <?= e($statuses[$locker['status']]) ?>
        </span>
    </dd>
    <dt>Miembro asignado</dt>
    <dd><?= e($locker['member_name'] ?? 'Sin asignación') ?></dd>
</dl>

<?php if ($locker['status'] === 'available') : ?>
    <?php if ($members === []) : ?>
        <p>No hay miembros activos para asignar este casillero.</p>
    <?php else : ?>
        <form method="post" action="/index.php?controller=locker&amp;action=assign" class="form">
            <?= csrfField() ?>
            <input type="hidden" name="id" value="<?= e($id) ?>">
            <div class="form-group">
                <label for="member_id">Miembro activo</label>
                <select id="member_id" name="member_id" required>
                    <option value="">Selecciona un miembro</option>
                    <?php foreach ($members as $member) : ?>
                        <option value="<?= e($member['id']) ?>"
                            <?= $memberId === (int) $member['id'] ? 'selected' : '' ?>>
                            <?= e($member['name'] . ' (' . $member['email'] . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Asignar casillero</button>
            </div>
        </form>
    <?php endif; ?>
<?php endif; ?>

<div class="actions">
    <?php if ($locker['status'] === 'occupied') : ?>
        <form method="post" action="/index.php?controller=locker&amp;action=release">
            <?= csrfField() ?>
            <input type="hidden" name="id" value="<?= e($id) ?>">
            <button type="submit" class="btn btn-primary">Liberar casillero</button>
        </form>
    <?php else : ?>
        <?php $inMaintenance = $locker['status'] === 'maintenance'; ?>
        <form method="post" action="/index.php?controller=locker&amp;action=maintenance">
            <?= csrfField() ?>
            <input type="hidden" name="id" value="<?= e($id) ?>">
            <input type="hidden" name="maintenance" value="<?= $inMaintenance ? '0' : '1' ?>">
            <button type="submit" class="btn btn-secondary">
                <?= $inMaintenance ? 'Finalizar mantenimiento' : 'Marcar en mantenimiento' ?>
            </button>
        </form>
    <?php endif; ?>
</div>

<h3 id="locker-history-heading">Historial de asignaciones</h3>
<table class="table" tabindex="0" aria-labelledby="locker-history-heading">
    <thead>
        <tr>
            <th scope="col">Miembro</th>
            <th scope="col">Asignación</th>
            <th scope="col">Liberación</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($history === []) : ?>
            <tr>
                <td colspan="3" class="text-center">No hay asignaciones registradas.</td>
            </tr>
        <?php endif; ?>
        <?php foreach ($history as $assignment) : ?>
            <tr>
                <td><?= e($assignment['member_name']) ?></td>
                <td><?= e($assignment['assigned_at']) ?></td>
                <td><?= e($assignment['released_at'] ?? 'Asignación vigente') ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
