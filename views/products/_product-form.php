<?php
$creatingProduct = $productId === null;
$formId = $creatingProduct ? 'product-new' : 'product-edit';
?>
<form id="<?= e($formId) ?>" method="post" class="form"
      action="/index.php?controller=product&amp;action=<?= $creatingProduct ? 'store' : 'update' ?>"
      aria-labelledby="<?= e($formId) ?>-heading"
      <?= $formError === '' ? '' : 'aria-describedby="' . e($formId . '-error') . '"' ?>>
    <?= csrfField() ?>
    <?php if (!$creatingProduct) : ?>
        <input type="hidden" name="id" value="<?= e($productId) ?>">
    <?php endif; ?>
    <?php require __DIR__ . '/_error.php'; ?>
    <div class="form-group">
        <label for="<?= e($formId) ?>-sku">SKU</label>
        <input type="text" id="<?= e($formId) ?>-sku" name="sku"
               value="<?= e($formData['sku'] ?? '') ?>" maxlength="40" required>
    </div>
    <div class="form-group">
        <label for="<?= e($formId) ?>-name">Nombre del producto</label>
        <input type="text" id="<?= e($formId) ?>-name" name="name"
               value="<?= e($formData['name'] ?? '') ?>" maxlength="120" required>
    </div>
    <div class="form-group">
        <label for="<?= e($formId) ?>-category">Categoría</label>
        <input type="text" id="<?= e($formId) ?>-category" name="category"
               value="<?= e($formData['category'] ?? '') ?>" maxlength="80" required>
    </div>
    <div class="form-group">
        <label for="<?= e($formId) ?>-price">Precio</label>
        <input type="text" inputmode="decimal" id="<?= e($formId) ?>-price" name="price"
               value="<?= e(str_replace('.', ',', (string) ($formData['price'] ?? ''))) ?>" required>
    </div>
    <div class="form-group">
        <label for="<?= e($formId) ?>-minimum">Stock mínimo</label>
        <input type="text" inputmode="numeric" pattern="[0-9]+" id="<?= e($formId) ?>-minimum" name="minimum_stock"
               value="<?= e($formData['minimum_stock'] ?? '') ?>" required>
    </div>
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">
            <?= $creatingProduct ? 'Crear producto' : 'Guardar producto' ?>
        </button>
    </div>
</form>
