<?php

$heading = $id === null ? 'Nuevo servicio' : 'Editar servicio';
$fields = [
    'name' => 'Nombre del servicio',
    'category' => 'Categoría',
    'description' => 'Descripción (opcional)',
    'price' => 'Precio (opcional)',
    'duration_minutes' => 'Duración en minutos (opcional)',
];
$hints = [
    'price' => 'Deja el precio vacío para un servicio sin tarifa o escribe 0 si es gratuito.',
];
$inputModes = ['price' => 'decimal', 'duration_minutes' => 'numeric'];
require __DIR__ . '/../layouts/header.php';
?>

<h2><?= e($heading) ?></h2>

<?php if ($errors !== []) : ?>
    <p class="alert alert-error" role="alert">Revisa los campos marcados y vuelve a enviar el formulario.</p>
<?php endif; ?>

<form method="post" class="form"
      action="/index.php?controller=service&amp;action=<?= $id === null ? 'store' : 'update' ?>">
    <?= csrfField() ?>
    <?php if ($id !== null) : ?>
        <input type="hidden" name="id" value="<?= e($id) ?>">
    <?php endif; ?>

    <?php foreach ($fields as $field => $label) : ?>
        <?php
        $error = $errors[$field] ?? null;
        $descriptionIds = [];
        if ($error !== null) {
            $descriptionIds[] = $field . '-error';
        }
        if (isset($hints[$field])) {
            $descriptionIds[] = $field . '-hint';
        }
        $describedBy = $descriptionIds === [] ? '' : 'aria-describedby="' . e(implode(' ', $descriptionIds)) . '"';
        $errorAttributes = $error === null ? '' : 'class="error" aria-invalid="true"';
        ?>
        <div class="form-group">
            <label for="<?= e($field) ?>"><?= e($label) ?></label>
            <?php if ($field === 'description') : ?>
                <textarea id="description" name="description" rows="4" maxlength="<?= e($limits[$field]) ?>"
                          <?= $errorAttributes ?> <?= $describedBy ?>><?= "\n" . e($values[$field] ?? '') ?></textarea>
            <?php else : ?>
                <input type="text" id="<?= e($field) ?>" name="<?= e($field) ?>"
                       value="<?= e($values[$field] ?? '') ?>"
                       <?php if (isset($limits[$field])) : ?>
                           required maxlength="<?= e($limits[$field]) ?>"
                       <?php endif; ?>
                       <?php if (isset($inputModes[$field])) : ?>
                           inputmode="<?= e($inputModes[$field]) ?>"
                       <?php endif; ?>
                       <?= $errorAttributes ?> <?= $describedBy ?>>
            <?php endif; ?>
            <?php if ($error !== null) : ?>
                <span class="error-message" id="<?= e($field) ?>-error"><?= e($error) ?></span>
            <?php endif; ?>
            <?php if (isset($hints[$field])) : ?>
                <small id="<?= e($field) ?>-hint"><?= e($hints[$field]) ?></small>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Guardar servicio</button>
        <a href="/index.php?controller=service<?= $id === null ? '' : '&amp;action=show&amp;id=' . e($id) ?>"
           class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
