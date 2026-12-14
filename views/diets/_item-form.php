<?php $formId = 'diet-item-' . ($itemId ?? 'new'); ?>
<form id="<?= e($formId) ?>" method="post" action="/index.php?controller=diet&amp;action=saveDietItem"
      class="form" <?= $formError === '' ? '' : 'aria-describedby="' . e($formId . '-error') . '"' ?>>
    <?= csrfField() ?>
    <input type="hidden" name="id" value="<?= e($planId) ?>">
    <?php if ($itemId !== null) : ?>
        <input type="hidden" name="item_id" value="<?= e($itemId) ?>">
    <?php endif; ?>
    <?php require __DIR__ . '/_error.php'; ?>
    <div class="form-group">
        <label for="<?= e($formId) ?>-day">Día de la semana</label>
        <select id="<?= e($formId) ?>-day" name="day_of_week" required>
            <option value="">Selecciona un día</option>
            <?php foreach ($days as $dayValue => $dayLabel) : ?>
                <option value="<?= e($dayValue) ?>"
                    <?= (string) $dayValue === (string) ($formData['day_of_week'] ?? '') ? 'selected' : '' ?>>
                    <?= e($dayLabel) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label for="<?= e($formId) ?>-meal">Comida</label>
        <select id="<?= e($formId) ?>-meal" name="meal" required>
            <option value="">Selecciona una comida</option>
            <?php foreach ($meals as $mealCode => $mealLabel) : ?>
                <option value="<?= e($mealCode) ?>"
                    <?= $mealCode === ($formData['meal'] ?? '') ? 'selected' : '' ?>>
                    <?= e($mealLabel) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label for="<?= e($formId) ?>-food">Alimento</label>
        <input id="<?= e($formId) ?>-food" name="food" type="text" required maxlength="120"
               value="<?= e($formData['food'] ?? '') ?>">
    </div>
    <div class="form-group">
        <label for="<?= e($formId) ?>-quantity">Cantidad</label>
        <input id="<?= e($formId) ?>-quantity" name="quantity" type="text" inputmode="decimal" required
               aria-describedby="<?= e($formId) ?>-quantity-hint" value="<?= e($formData['quantity'] ?? '') ?>">
        <small id="<?= e($formId) ?>-quantity-hint">Ingresa una cantidad positiva con hasta dos decimales.</small>
    </div>
    <div class="form-group">
        <label for="<?= e($formId) ?>-unit">Unidad</label>
        <input id="<?= e($formId) ?>-unit" name="unit" type="text" required maxlength="30"
               value="<?= e($formData['unit'] ?? '') ?>">
    </div>
    <div class="form-group">
        <label for="<?= e($formId) ?>-notes">Observaciones de esta comida (opcional)</label>
        <textarea id="<?= e($formId) ?>-notes" name="notes" rows="3"
                  maxlength="1000"><?= "\n" . e($formData['notes'] ?? '') ?></textarea>
    </div>
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">
            <?= $itemId === null ? 'Añadir alimento' : 'Guardar alimento' ?>
        </button>
    </div>
</form>
