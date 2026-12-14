<?php
/**
 * Encabezado de módulo con fotografía contextual decorativa.
 *
 * @var string $bannerTitle Título visible (nivel h2, título de la página).
 * @var string $bannerText Descripción breve.
 * @var array{0: string, 1: int, 2: int} $bannerImage Archivo en /assets/images, ancho y alto.
 * @var string|null $bannerFocus Posición del encuadre (object-position).
 * @var string|null $bannerId Identificador del título.
 */
$bannerFocus ??= 'center';
$bannerId ??= null;
?>
<div class="page-banner" style="--focus: <?= e($bannerFocus) ?>">
    <img src="/assets/images/<?= e($bannerImage[0]) ?>" alt="" width="<?= e($bannerImage[1]) ?>"
         height="<?= e($bannerImage[2]) ?>">
    <h2 class="page-title" <?= $bannerId !== null ? 'id="' . e($bannerId) . '"' : '' ?>><?= e($bannerTitle) ?></h2>
    <p><?= e($bannerText) ?></p>
</div>
