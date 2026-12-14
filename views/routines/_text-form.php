<form id="<?= e($formId) ?>" method="post" action="/index.php?controller=routine&amp;action=<?= e($formAction) ?>"
      class="form" <?= $formError === '' ? '' : 'aria-describedby="' . e($formId . '-error') . '"' ?>>
    <?= csrfField() ?>
    <?php foreach ($hiddenFields as $field => $value) : ?>
        <input type="hidden" name="<?= e($field) ?>" value="<?= e($value) ?>">
    <?php endforeach; ?>
    <?php require __DIR__ . '/_form-error.php'; ?>
    <div class="form-group">
        <label for="<?= e($formId) ?>-name"><?= e($nameLabel) ?></label>
        <input type="text" id="<?= e($formId) ?>-name" name="name" required maxlength="<?= e($nameLimit) ?>"
               value="<?= e($formData['name']) ?>">
    </div>
    <div class="form-group">
        <label for="<?= e($formId) ?>-<?= e($textField) ?>"><?= e($textLabel) ?> (opcional)</label>
        <textarea id="<?= e($formId) ?>-<?= e($textField) ?>" name="<?= e($textField) ?>"
                  rows="3" maxlength="<?= e($textLimit) ?>"><?= "\n" . e($formData[$textField]) ?></textarea>
    </div>
    <div class="form-actions">
        <button type="submit" class="btn btn-primary"><?= e($submitLabel) ?></button>
    </div>
</form>
