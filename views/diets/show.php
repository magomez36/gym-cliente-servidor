<?php
$planId = $plan['id'];
$items = array_merge(...array_values($week));
$submittedItemId = $values['item_id'] ?? '';
$failedItemId = $form === 'item' && validId($submittedItemId) ? (int) $submittedItemId : null;
$itemIds = array_map('intval', array_column($items, 'id'));
$missingItem = $failedItemId !== null && !in_array($failedItemId, $itemIds, true);
require __DIR__ . '/../layouts/header.php';
?>

<h2><?= e($plan['name']) ?></h2>
<div class="actions">
    <a href="/index.php?controller=diet" class="btn btn-secondary">Volver a dietas</a>
    <a href="/index.php?controller=diet&amp;action=assigned" class="btn btn-secondary">Consultar asignaciones</a>
</div>

<h3>Editar plan de alimentación</h3>
<?php
$formId = 'diet-update';
$formData = $form === 'plan' ? $values : $plan;
$formError = $form === 'plan' ? $error : '';
require __DIR__ . '/_plan-form.php';
?>

<h3>Semana de alimentación</h3>
<?php
$formId = 'diet-week';
$formError = in_array($form, ['plan', 'item', 'assign'], true) ? '' : $error;
require __DIR__ . '/_error.php';
?>
<?php if ($items === []) : ?>
    <p>El plan todavía no tiene alimentos.</p>
<?php endif; ?>
<?php
$editableWeek = true;
require __DIR__ . '/_week.php';
?>

<?php if ($missingItem) : ?>
    <h3>Editar alimento</h3>
    <?php
    $itemId = $failedItemId;
    $formData = $values;
    $formError = $error;
    require __DIR__ . '/_item-form.php';
    ?>
<?php endif; ?>

<h3>Añadir alimento</h3>
<?php
$itemId = null;
$addingItem = $form === 'item' && $failedItemId === null;
$formData = $addingItem ? $values : [];
$formError = $addingItem ? $error : '';
require __DIR__ . '/_item-form.php';
?>

<h3>Asignar plan</h3>
<?php
$formId = 'diet-assign';
$formError = $form === 'assign' ? $error : '';
?>
<?php if ($items === [] || $members === []) : ?>
    <?php require __DIR__ . '/_error.php'; ?>
    <?php if ($items === []) : ?>
        <p>Añade al menos un alimento para asignar este plan.</p>
    <?php endif; ?>
    <?php if ($members === []) : ?>
        <p>No hay miembros registrados para recibir el plan.</p>
    <?php endif; ?>
<?php else : ?>
    <?php
    $submittedMemberId = $values['member_id'] ?? '';
    $selectedMemberId = $form === 'assign' && validId($submittedMemberId) ? (int) $submittedMemberId : null;
    ?>
    <form id="<?= e($formId) ?>" method="post" action="/index.php?controller=diet&amp;action=assignDiet"
          class="form" <?= $formError === '' ? '' : 'aria-describedby="diet-assign-error"' ?>>
        <?= csrfField() ?>
        <input type="hidden" name="id" value="<?= e($planId) ?>">
        <?php require __DIR__ . '/_error.php'; ?>
        <?php require __DIR__ . '/_member-select.php'; ?>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Asignar plan</button>
        </div>
    </form>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
