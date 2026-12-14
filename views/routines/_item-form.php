<?php
$formId = 'session-' . ($itemId ?? 'new');
$selectedExerciseId = validId($formData['exercise_id']) ? (int) $formData['exercise_id'] : null;
?>
<form id="<?= e($formId) ?>" method="post" action="/index.php?controller=routine&amp;action=saveItem"
      class="form" <?= $formError === '' ? '' : 'aria-describedby="' . e($formId . '-error') . '"' ?>>
    <?= csrfField() ?>
    <input type="hidden" name="id" value="<?= e($id) ?>">
    <?php if ($itemId !== null) : ?>
        <input type="hidden" name="item_id" value="<?= e($itemId) ?>">
    <?php endif; ?>
    <?php require __DIR__ . '/_form-error.php'; ?>
    <div class="form-group">
        <label for="<?= e($formId) ?>-exercise">Ejercicio</label>
        <select id="<?= e($formId) ?>-exercise" name="exercise_id" required>
            <option value="">Selecciona un ejercicio</option>
            <?php foreach ($exercises as $exerciseOption) : ?>
                <option value="<?= e($exerciseOption['id']) ?>"
                    <?= $selectedExerciseId === (int) $exerciseOption['id'] ? 'selected' : '' ?>>
                    <?= e($exerciseOption['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label for="<?= e($formId) ?>-day">Día de la semana</label>
        <select id="<?= e($formId) ?>-day" name="day_of_week" required>
            <option value="">Selecciona un día</option>
            <?php foreach ($days as $dayNumber => $dayLabel) : ?>
                <option value="<?= e($dayNumber) ?>"
                    <?= (string) $formData['day_of_week'] === (string) $dayNumber ? 'selected' : '' ?>>
                    <?= e($dayLabel) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <?php foreach ($itemNumbers as $field => [$label, $min, $max]) : ?>
        <?php
        $fieldValue = (string) $formData[$field];
        $invalidNumber = $formError !== '' && $fieldValue !== '' && preg_match('/\A-?[0-9]+\z/', $fieldValue) !== 1;
        $fieldId = $formId . '-' . $field;
        ?>
        <div class="form-group">
            <label for="<?= e($fieldId) ?>"><?= e($label) ?></label>
            <input id="<?= e($fieldId) ?>" name="<?= e($field) ?>" required value="<?= e($fieldValue) ?>"
                <?php if ($invalidNumber) : ?>
                    type="text" inputmode="numeric" pattern="[+]?[0-9]+"
                <?php else : ?>
                    type="number" min="<?= e($min) ?>" max="<?= e($max) ?>" step="1"
                <?php endif; ?>>
        </div>
    <?php endforeach; ?>
    <div class="form-group">
        <label for="<?= e($formId) ?>-notes">Indicaciones para la sesión (opcional)</label>
        <textarea id="<?= e($formId) ?>-notes" name="notes" rows="3"
                  maxlength="<?= e($textLimit) ?>"><?= "\n" . e($formData['notes']) ?></textarea>
    </div>
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">
            <?= $itemId === null ? 'Añadir ejercicio' : 'Guardar sesión' ?>
        </button>
    </div>
</form>
