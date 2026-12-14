<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2>Planes de alimentación asignados</h2>
<div class="actions">
    <a href="/index.php?controller=diet" class="btn btn-secondary">Volver a dietas</a>
</div>

<?php if ($members === []) : ?>
    <p>No hay miembros registrados para consultar.</p>
<?php else : ?>
    <?php
    $formId = 'diet-assigned';
    $selectedMemberId = $member === null ? null : (int) $member['id'];
    ?>
    <form id="<?= e($formId) ?>" method="get" action="/index.php" class="form">
        <input type="hidden" name="controller" value="diet">
        <input type="hidden" name="action" value="assigned">
        <?php require __DIR__ . '/_member-select.php'; ?>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Consultar planes</button>
        </div>
    </form>
<?php endif; ?>

<?php if ($member !== null && $plans === []) : ?>
    <p><?= e($member['name']) ?> aún no tiene planes asignados.</p>
<?php endif; ?>

<?php
$editableWeek = false;
?>
<?php foreach ($plans as $assignedPlan) : ?>
    <article>
        <h3><?= e($assignedPlan['name']) ?></h3>
        <?php if ($assignedPlan['notes'] !== '') : ?>
            <p><?= nl2br(e($assignedPlan['notes'])) ?></p>
        <?php endif; ?>
        <?php
        $week = $assignedPlan['week'];
        require __DIR__ . '/_week.php';
        ?>
    </article>
<?php endforeach; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
