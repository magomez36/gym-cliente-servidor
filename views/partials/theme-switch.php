<?php
// Selector de tema: claro (sol), oscuro (luna) y sistema (monitor). theme.js lo muestra y lo sincroniza.
$themeOptions = [
    'light' => ['sun', 'Tema claro'],
    'dark' => ['moon', 'Tema oscuro'],
    'system' => ['monitor', 'Tema del sistema'],
];
?>
<div class="theme-switch" role="group" aria-label="Tema de color" data-theme-switch hidden>
    <?php foreach ($themeOptions as $value => [$iconName, $label]) : ?>
        <button type="button" class="theme-option" data-theme-value="<?= e($value) ?>" aria-pressed="false"
                title="<?= e($label) ?>">
            <?= icon($iconName) ?>
            <span class="sr-only"><?= e($label) ?></span>
        </button>
    <?php endforeach; ?>
</div>
