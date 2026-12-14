<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2>Rutinas asignadas</h2>
<div class="actions">
    <a href="/index.php?controller=routine" class="btn btn-secondary">Volver a rutinas</a>
</div>

<?php if ($members === []) : ?>
    <p>No hay miembros registrados para consultar.</p>
<?php else : ?>
    <?php
    $formId = 'assigned-routines';
    $selectedMemberId = $member === null ? null : (int) $member['id'];
    ?>
    <form method="get" action="/index.php" class="form">
        <input type="hidden" name="controller" value="routine">
        <input type="hidden" name="action" value="assigned">
        <?php require __DIR__ . '/_member-select.php'; ?>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Consultar rutinas</button>
        </div>
    </form>
<?php endif; ?>

<?php if ($member !== null) : ?>
    <?php if ($assignedRoutines === []) : ?>
        <p><?= e($member['name']) ?> aún no tiene rutinas asignadas.</p>
    <?php endif; ?>
    <?php $editableWeek = false; ?>
    <?php foreach ($assignedRoutines as $assignedRoutine) : ?>
        <article>
            <h3><?= e($assignedRoutine['name']) ?></h3>
            <?php if ($assignedRoutine['notes'] !== '') : ?>
                <p><?= nl2br(e($assignedRoutine['notes'])) ?></p>
            <?php endif; ?>
            <?php
            $week = $assignedRoutine['week'];
            require __DIR__ . '/_week.php';
            ?>
        </article>
    <?php endforeach; ?>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
