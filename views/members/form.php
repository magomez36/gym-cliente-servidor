<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2><?= e($heading) ?></h2>

<?php if ($errors !== []) : ?>
    <p class="alert alert-error" role="alert">Revisa los campos marcados y vuelve a enviar el formulario.</p>
<?php endif; ?>

<form method="post" action="/index.php?controller=member&amp;action=<?= $id === null ? 'store' : 'update' ?>" class="form">
    <?= csrfField() ?>
    <?php if ($id !== null) : ?>
        <input type="hidden" name="id" value="<?= e($id) ?>">
    <?php endif; ?>

    <div class="form-group">
        <label for="name">Nombre *</label>
        <input type="text" id="name" name="name" maxlength="100" required
               value="<?= e($values['name'] ?? '') ?>"
               <?= isset($errors['name']) ? 'class="error" aria-invalid="true" aria-describedby="name-error"' : '' ?>>
        <?php if (isset($errors['name'])) : ?>
            <span class="error-message" id="name-error"><?= e($errors['name']) ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="email">Correo electrónico *</label>
        <input type="email" id="email" name="email" maxlength="100" required
               value="<?= e($values['email'] ?? '') ?>"
               <?= isset($errors['email']) ? 'class="error" aria-invalid="true" aria-describedby="email-error"' : '' ?>>
        <?php if (isset($errors['email'])) : ?>
            <span class="error-message" id="email-error"><?= e($errors['email']) ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="phone">Teléfono</label>
        <input type="tel" id="phone" name="phone" maxlength="20"
               value="<?= e($values['phone'] ?? '') ?>"
               <?= isset($errors['phone']) ? 'class="error" aria-invalid="true" aria-describedby="phone-error"' : '' ?>>
        <?php if (isset($errors['phone'])) : ?>
            <span class="error-message" id="phone-error"><?= e($errors['phone']) ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="registration_date">Fecha de inscripción *</label>
        <input type="date" id="registration_date" name="registration_date" required
               value="<?= e($values['registration_date'] ?? date('Y-m-d')) ?>"
               <?= isset($errors['registration_date']) ? 'class="error" aria-invalid="true" aria-describedby="registration_date-error"' : '' ?>>
        <?php if (isset($errors['registration_date'])) : ?>
            <span class="error-message" id="registration_date-error"><?= e($errors['registration_date']) ?></span>
        <?php endif; ?>
    </div>

    <?php if ($id !== null) : ?>
        <div class="form-group">
            <label for="status">Estado *</label>
            <select id="status" name="status" required
                    <?= isset($errors['status']) ? 'class="error" aria-invalid="true" aria-describedby="status-error"' : '' ?>>
                <?php foreach (['active' => 'Activo', 'inactive' => 'Inactivo', 'suspended' => 'Suspendido'] as $key => $label) : ?>
                    <option value="<?= e($key) ?>" <?= ($values['status'] ?? 'active') === $key ? 'selected' : '' ?>>
                        <?= e($label) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['status'])) : ?>
                <span class="error-message" id="status-error"><?= e($errors['status']) ?></span>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="/index.php?controller=member" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
