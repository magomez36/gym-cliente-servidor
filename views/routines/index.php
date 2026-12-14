<?php
$failedExerciseId = $form === 'exercise' && $values['exercise_id'] !== '' ? (int) $values['exercise_id'] : null;
require __DIR__ . '/../layouts/header.php';
?>

<?php
$bannerTitle = 'Rutinas';
$bannerText = 'Biblioteca de ejercicios, planes semanales y asignación a miembros.';
$bannerImage = ['mancuernas-en-rack.webp', 800, 1200];
$bannerFocus = '50% 40%';
require __DIR__ . '/../partials/page-banner.php';
?>
<div class="actions">
    <a href="#new-routine" class="btn btn-primary">Nueva rutina</a>
    <a href="#exercise-catalog" class="btn btn-secondary">Catálogo de ejercicios</a>
    <a href="/index.php?controller=routine&amp;action=assigned" class="btn btn-secondary">Consultar asignaciones</a>
</div>

<?php if ($routines === []) : ?>
    <p>Todavía no hay rutinas registradas.</p>
<?php else : ?>
    <table class="table" tabindex="0" aria-label="Rutinas registradas">
        <thead>
            <tr>
                <th scope="col">Rutina</th>
                <th scope="col">Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($routines as $listedRoutine) : ?>
                <tr>
                    <td><?= e($listedRoutine['name']) ?></td>
                    <td class="actions-cell">
                        <a class="btn btn-secondary btn-sm"
                           href="/index.php?controller=routine&amp;action=show&amp;id=<?= e($listedRoutine['id']) ?>"
                           aria-label="Ver rutina <?= e($listedRoutine['name']) ?>">Ver rutina</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<h3 id="new-routine">Nueva rutina</h3>
<?php
$formId = 'routine-new';
$formAction = 'store';
$hiddenFields = [];
$nameLabel = 'Nombre de la rutina';
$textField = 'notes';
$textLabel = 'Notas de la rutina';
$submitLabel = 'Crear rutina';
$formData = $form === 'routine' ? $values : ['name' => '', 'notes' => ''];
$formError = $form === 'routine' ? $message : '';
require __DIR__ . '/_text-form.php';
?>

<h3 id="exercise-catalog">Catálogo de ejercicios</h3>
<h4>Nuevo ejercicio</h4>
<?php
$exerciseId = null;
$creatingExercise = $form === 'exercise' && $failedExerciseId === null;
$formData = $creatingExercise ? $values : ['name' => '', 'instructions' => ''];
$formError = $creatingExercise ? $message : '';
require __DIR__ . '/_exercise-form.php';
?>

<?php if ($exercises === []) : ?>
    <p>Todavía no hay ejercicios en el catálogo.</p>
<?php endif; ?>

<div class="card-grid">
<?php foreach ($exercises as $exercise) : ?>
    <?php
    $exerciseId = (int) $exercise['id'];
    $editingExercise = $exerciseId === $failedExerciseId;
    $formData = $editingExercise ? $values : $exercise;
    $formError = $editingExercise ? $message : '';
    ?>
    <article class="card">
        <h4><?= e($exercise['name']) ?></h4>
        <?php if ($exercise['instructions'] !== '') : ?>
            <p><?= nl2br(e($exercise['instructions'])) ?></p>
        <?php endif; ?>
        <details <?= $editingExercise ? 'open' : '' ?>>
            <summary class="btn btn-secondary" aria-label="Editar ejercicio <?= e($exercise['name']) ?>">
                Editar ejercicio
            </summary>
            <?php require __DIR__ . '/_exercise-form.php'; ?>
        </details>
    </article>
<?php endforeach; ?>
</div>

<?php if ($failedExerciseId !== null && !in_array($failedExerciseId, array_column($exercises, 'id'), true)) : ?>
    <h4>Editar ejercicio</h4>
    <?php
    $exerciseId = $failedExerciseId;
    $formData = $values;
    $formError = $message;
    require __DIR__ . '/_exercise-form.php';
    ?>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
