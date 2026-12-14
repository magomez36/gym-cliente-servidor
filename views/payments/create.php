<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2>Registrar pago</h2>

<?php if ($errors !== []) : ?>
    <p class="alert alert-error" role="alert">Revisa los campos marcados y vuelve a enviar el formulario.</p>
<?php endif; ?>

<form method="post" action="/index.php?controller=payment&amp;action=store" class="form">
    <?= csrfField() ?>

    <div class="form-group">
        <label for="member_id">Miembro *</label>
        <select id="member_id" name="member_id" required
                <?= isset($errors['member_id']) ? 'class="error" aria-invalid="true" aria-describedby="member_id-error"' : '' ?>>
            <option value="">Selecciona un miembro</option>
            <?php foreach ($members as $member) : ?>
                <option value="<?= e($member['id']) ?>"
                    <?= (string) ($values['member_id'] ?? '') === (string) $member['id'] ? 'selected' : '' ?>>
                    <?= e($member['name'] . ' (' . $member['email'] . ')') ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['member_id'])) : ?>
            <span class="error-message" id="member_id-error"><?= e($errors['member_id']) ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="membership_type_id">Tipo de membresía *</label>
        <select id="membership_type_id" name="membership_type_id" required
                <?= isset($errors['membership_type_id']) ? 'class="error" aria-invalid="true" aria-describedby="membership_type_id-error"' : '' ?>>
            <option value="">Selecciona un tipo</option>
            <?php foreach ($membershipTypes as $type) : ?>
                <option value="<?= e($type['id']) ?>" data-price="<?= e($type['price']) ?>"
                    <?= (string) ($values['membership_type_id'] ?? '') === (string) $type['id'] ? 'selected' : '' ?>>
                    <?= e($type['name'] . ' ($' . number_format((float) $type['price'], 2) . ')') ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['membership_type_id'])) : ?>
            <span class="error-message" id="membership_type_id-error"><?= e($errors['membership_type_id']) ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="amount">Monto *</label>
        <input type="number" id="amount" name="amount" step="0.01" min="0.01" max="99999999.99" required
               value="<?= e($values['amount'] ?? '') ?>"
               <?= isset($errors['amount']) ? 'class="error" aria-invalid="true" aria-describedby="amount-error"' : '' ?>>
        <?php if (isset($errors['amount'])) : ?>
            <span class="error-message" id="amount-error"><?= e($errors['amount']) ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="payment_date">Fecha de pago *</label>
        <input type="date" id="payment_date" name="payment_date" required
               value="<?= e($values['payment_date'] ?? date('Y-m-d')) ?>"
               <?= isset($errors['payment_date']) ? 'class="error" aria-invalid="true" aria-describedby="payment_date-error"' : '' ?>>
        <?php if (isset($errors['payment_date'])) : ?>
            <span class="error-message" id="payment_date-error"><?= e($errors['payment_date']) ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="payment_method">Método de pago *</label>
        <select id="payment_method" name="payment_method" required
                <?= isset($errors['payment_method']) ? 'class="error" aria-invalid="true" aria-describedby="payment_method-error"' : '' ?>>
            <?php foreach (['cash' => 'Efectivo', 'card' => 'Tarjeta', 'transfer' => 'Transferencia'] as $key => $label) : ?>
                <option value="<?= e($key) ?>" <?= ($values['payment_method'] ?? 'cash') === $key ? 'selected' : '' ?>>
                    <?= e($label) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['payment_method'])) : ?>
            <span class="error-message" id="payment_method-error"><?= e($errors['payment_method']) ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="notes">Notas</label>
        <textarea id="notes" name="notes" rows="3"
                  <?= isset($errors['notes']) ? 'class="error" aria-invalid="true" aria-describedby="notes-error"' : '' ?>><?= e($values['notes'] ?? '') ?></textarea>
        <?php if (isset($errors['notes'])) : ?>
            <span class="error-message" id="notes-error"><?= e($errors['notes']) ?></span>
        <?php endif; ?>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Registrar pago</button>
        <a href="/index.php?controller=payment" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
