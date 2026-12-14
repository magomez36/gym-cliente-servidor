<?php
$formId = 'product-movement';
$formError = $movementError;
?>
<form id="product-movement" method="post" class="form"
      action="/index.php?controller=product&amp;action=moveStock"
      aria-labelledby="product-movement-heading"
      <?= $formError === '' ? '' : 'aria-describedby="product-movement-error"' ?>>
    <?= csrfField() ?>
    <input type="hidden" name="id" value="<?= e($productId) ?>">
    <input type="hidden" name="expected_stock" value="<?= e($product['stock']) ?>">
    <?php require __DIR__ . '/_error.php'; ?>
    <div class="form-group">
        <label for="product-movement-kind">Tipo de movimiento</label>
        <select id="product-movement-kind" name="kind" required>
            <?php foreach ($movementKinds as $kind => $label) : ?>
                <option value="<?= e($kind) ?>" <?= ($movementValues['kind'] ?? '') === $kind ? 'selected' : '' ?>>
                    <?= e($label) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label for="product-movement-quantity">Cantidad</label>
        <input type="text" inputmode="numeric" pattern="[0-9]+" id="product-movement-quantity" name="quantity"
               aria-describedby="product-movement-quantity-help" value="<?= e($movementValues['quantity'] ?? '') ?>"
               required>
        <p id="product-movement-quantity-help">
            En una entrada o salida, indica cuántas unidades se mueven. En un ajuste, escribe el total contado.
        </p>
    </div>
    <div class="form-group">
        <label for="product-movement-reason">Motivo</label>
        <input type="text" id="product-movement-reason" name="reason"
               value="<?= e($movementValues['reason'] ?? '') ?>" maxlength="200" required>
    </div>
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Registrar movimiento</button>
    </div>
</form>
