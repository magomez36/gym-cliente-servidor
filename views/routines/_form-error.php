<?php if ($formError !== '') : ?>
    <p id="<?= e($formId) ?>-error" class="alert alert-error" role="alert" tabindex="-1" autofocus>
        <?= e($formError) ?>
    </p>
<?php endif; ?>
