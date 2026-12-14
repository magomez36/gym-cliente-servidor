<?php
/**
 * Marca Pulso: símbolo «P» con trazo de impulso y wordmark.
 *
 * @var string|null $brandHref Destino del enlace.
 */
$brandHref ??= '/';
?>
<a class="brand" href="<?= e($brandHref) ?>">
    <svg class="brand-mark" viewBox="0 0 32 32" aria-hidden="true" focusable="false">
        <path fill="currentColor" fill-rule="evenodd"
              d="M8 0h16a8 8 0 0 1 8 8v16a8 8 0 0 1-8 8H8a8 8 0 0 1-8-8V8a8 8 0 0 1 8-8Zm1 7v18h5v-5h3.5a6.5 6.5 0 0 0 0-13H9Zm5 4h3.5a2.5 2.5 0 0 1 0 5H14v-5Zm6.4 14 2-4h3.2l-2 4h-3.2Z"/>
    </svg>
    <span class="brand-word">Pulso</span>
</a>
