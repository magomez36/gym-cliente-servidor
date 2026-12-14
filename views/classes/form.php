<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2><?= e($heading) ?></h2>

<?php if ($errors !== []) : ?>
    <p class="alert alert-error" role="alert">Revisa los campos marcados y vuelve a enviar el formulario.</p>
<?php endif; ?>

<form method="post" action="/index.php?controller=class&amp;action=<?= $id === null ? 'store' : 'update' ?>" class="form">
    <?= csrfField() ?>
    <?php if ($id !== null) : ?>
        <input type="hidden" name="id" value="<?= e($id) ?>">
    <?php endif; ?>

    <div class="form-group">
        <label for="name">Nombre de la clase *</label>
        <input type="text" id="name" name="name" maxlength="100" required
               value="<?= e($values['name'] ?? '') ?>"
               <?= isset($errors['name']) ? 'class="error" aria-invalid="true" aria-describedby="name-error"' : '' ?>>
        <?php if (isset($errors['name'])) : ?>
            <span class="error-message" id="name-error"><?= e($errors['name']) ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="instructor_id">Instructor</label>
        <select id="instructor_id" name="instructor_id"
                <?= isset($errors['instructor_id']) ? 'class="error" aria-invalid="true" aria-describedby="instructor_id-error"' : '' ?>>
            <option value="">Sin instructor vinculado</option>
            <?php foreach ($instructors as $instructor) : ?>
                <option value="<?= e($instructor['id']) ?>"
                    <?= (string) ($values['instructor_id'] ?? '') === (string) $instructor['id'] ? 'selected' : '' ?>>
                    <?= e($instructor['name'] . ' (' . $instructor['email'] . ')') ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['instructor_id'])) : ?>
            <span class="error-message" id="instructor_id-error"><?= e($errors['instructor_id']) ?></span>
        <?php endif; ?>
    </div>

    <?php if (!empty($record['instructor'])) : ?>
        <p>Instructor registrado anteriormente: <?= e($record['instructor']) ?></p>
    <?php endif; ?>

    <div class="form-group">
        <label for="schedule_time">Horario *</label>
        <input type="time" id="schedule_time" name="schedule_time" step="1" required
               value="<?= e($values['schedule_time'] ?? '') ?>"
               <?= isset($errors['schedule_time']) ? 'class="error" aria-invalid="true" aria-describedby="schedule_time-error"' : '' ?>>
        <?php if (isset($errors['schedule_time'])) : ?>
            <span class="error-message" id="schedule_time-error"><?= e($errors['schedule_time']) ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="schedule_days">Días de la semana *</label>
        <input type="text" id="schedule_days" name="schedule_days" maxlength="50" required
               value="<?= e($values['schedule_days'] ?? '') ?>"
               <?= isset($errors['schedule_days']) ? 'class="error" aria-invalid="true" aria-describedby="schedule_days-error"' : '' ?>>
        <?php if (isset($errors['schedule_days'])) : ?>
            <span class="error-message" id="schedule_days-error"><?= e($errors['schedule_days']) ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="capacity">Capacidad *</label>
        <input type="number" id="capacity" name="capacity" min="1" max="2147483647" step="1" required
               value="<?= e($values['capacity'] ?? '') ?>"
               <?= isset($errors['capacity']) ? 'class="error" aria-invalid="true" aria-describedby="capacity-error"' : '' ?>>
        <?php if (isset($errors['capacity'])) : ?>
            <span class="error-message" id="capacity-error"><?= e($errors['capacity']) ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="description">Descripción</label>
        <textarea id="description" name="description" rows="3"
                  <?= isset($errors['description']) ? 'class="error" aria-invalid="true" aria-describedby="description-error"' : '' ?>><?= e($values['description'] ?? '') ?></textarea>
        <?php if (isset($errors['description'])) : ?>
            <span class="error-message" id="description-error"><?= e($errors['description']) ?></span>
        <?php endif; ?>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="/index.php?controller=class" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
