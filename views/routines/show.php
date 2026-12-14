<?php
$items = array_merge(...array_values($week));
$failedItemId = $form === 'item' && $values['item_id'] !== '' ? (int) $values['item_id'] : null;
$missingItem = $failedItemId !== null && !in_array($failedItemId, array_column($items, 'id'), true);
require __DIR__ . '/../layouts/header.php';
?>

<h2><?= e($routine['name']) ?></h2>
<div class="actions">
    <a href="/index.php?controller=routine" class="btn btn-secondary">Volver a rutinas</a>
    <a href="/index.php?controller=routine&amp;action=assigned" class="btn btn-secondary">Consultar asignaciones</a>
</div>

<h3>Editar rutina</h3>
<?php
$formId = 'routine-edit';
$formAction = 'update';
$hiddenFields = ['id' => $id];
$nameLabel = 'Nombre de la rutina';
$textField = 'notes';
$textLabel = 'Notas de la rutina';
$submitLabel = 'Guardar rutina';
$formData = $form === 'routine' ? $values : $routine;
$formError = $form === 'routine' ? $message : '';
require __DIR__ . '/_text-form.php';
?>

<h3>Semana de entrenamiento</h3>
<?php if ($form === 'delete') : ?>
    <p class="alert alert-error" role="alert" tabindex="-1" autofocus><?= e($message) ?></p>
<?php endif; ?>

<?php if ($items === []) : ?>
    <p>La rutina todavía no tiene ejercicios.</p>
<?php endif; ?>

<?php
$editableWeek = true;
require __DIR__ . '/_week.php';
?>

<?php if ($missingItem) : ?>
    <h3>Editar sesión</h3>
    <?php
    $itemId = $failedItemId;
    $formData = $values;
    $formError = $message;
    require __DIR__ . '/_item-form.php';
    ?>
<?php endif; ?>

<h3>Añadir ejercicio a la semana</h3>
<?php $addingItem = $form === 'item' && $failedItemId === null; ?>
<?php if ($exercises === []) : ?>
    <p>Registra un ejercicio en el catálogo para añadirlo a la rutina.</p>
    <div class="actions">
        <a href="/index.php?controller=routine#exercise-catalog" class="btn btn-secondary">Ir al catálogo</a>
    </div>
<?php endif; ?>
<?php if ($exercises !== [] || $addingItem) : ?>
    <?php
    $itemId = null;
    $formData = $addingItem ? $values : [
        'exercise_id' => '',
        'day_of_week' => '',
        'sets' => '',
        'reps' => '',
        'rest_seconds' => 0,
        'notes' => '',
    ];
    $formError = $addingItem ? $message : '';
    require __DIR__ . '/_item-form.php';
    ?>
<?php endif; ?>

<h3>Asignar rutina</h3>
<?php if ($items === [] || $members === []) : ?>
    <?php if ($form === 'assign') : ?>
        <p class="alert alert-error" role="alert" tabindex="-1" autofocus><?= e($message) ?></p>
    <?php endif; ?>
    <?php if ($items === []) : ?>
        <p>Añade al menos un ejercicio para asignar esta rutina.</p>
    <?php endif; ?>
    <?php if ($members === []) : ?>
        <p>No hay miembros registrados para recibir la rutina.</p>
    <?php endif; ?>
<?php else : ?>
    <?php
    $formId = 'routine-assign';
    $formError = $form === 'assign' ? $message : '';
    $selectedMemberId = $form === 'assign' && validId($values['member_id']) ? (int) $values['member_id'] : null;
    ?>
    <form id="<?= e($formId) ?>" method="post" action="/index.php?controller=routine&amp;action=assignRoutine"
          class="form" <?= $formError === '' ? '' : 'aria-describedby="routine-assign-error"' ?>>
        <?= csrfField() ?>
        <input type="hidden" name="id" value="<?= e($id) ?>">
        <?php require __DIR__ . '/_form-error.php'; ?>
        <?php require __DIR__ . '/_member-select.php'; ?>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Asignar rutina</button>
        </div>
    </form>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
