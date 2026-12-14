<?php
/**
 * Apertura común del documento.
 *
 * @var string $pageTitle Título de la pestaña.
 * @var string $bodyClass Clase del body.
 * @var list<string> $styles Hojas adicionales bajo /assets/css/.
 */
$pageTitle ??= 'Pulso · Gestión de gimnasio';
$bodyClass ??= '';
$styles ??= [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light dark">
    <title><?= e($pageTitle) ?></title>
    <script src="/assets/js/theme.js"></script>
    <link rel="icon" href="/assets/brand/favicon.svg" type="image/svg+xml">
    <link rel="preload" href="/assets/fonts/InterVariable.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="/assets/css/style.css">
    <?php foreach ($styles as $stylesheet) : ?>
        <link rel="stylesheet" href="/assets/css/<?= e($stylesheet) ?>">
    <?php endforeach; ?>
</head>
<body class="<?= e($bodyClass) ?>">
    <a class="skip-link" href="#contenido">Saltar al contenido</a>
