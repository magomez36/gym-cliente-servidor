<form id="<?= e($formId) ?>" method="post" class="form"
      action="/index.php?controller=diet&amp;action=<?= $planId === null ? 'store' : 'update' ?>"
      <?= $formError === '' ? '' : 'aria-describedby="' . e($formId . '-error') . '"' ?>>
    <?= csrfField() ?>
    <?php if ($planId !== null) : ?>
        <input type="hidden" name="id" value="<?= e($planId) ?>">
    <?php endif; ?>
    <?php require __DIR__ . '/_error.php'; ?>
    <div class="form-group">
        <label for="<?= e($formId) ?>-name">Nombre del plan</label>
        <input id="<?= e($formId) ?>-name" name="name" type="text" required maxlength="120"
               value="<?= e($formData['name'] ?? '') ?>">
    </div>
    <div class="form-group">
        <label for="<?= e($formId) ?>-notes">Observaciones del plan (opcional)</label>
        <textarea id="<?= e($formId) ?>-notes" name="notes" rows="3"
                  maxlength="1000"><?= "\n" . e($formData['notes'] ?? '') ?></textarea>
    </div>
    <div class="form-actions">
        <button type="submit" class="btn btn-primary"><?= $planId === null ? 'Crear plan' : 'Guardar plan' ?></button>
    </div>
</form>
