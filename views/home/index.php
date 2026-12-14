<?php
$pageTitle = 'Pulso · Gestión de gimnasio';
$bodyClass = 'public-page';
$styles = ['public.css'];
$primaryAction = $authenticated
    ? ['/index.php?controller=dashboard', 'Ir al panel']
    : ['/index.php?controller=auth&action=login', 'Iniciar sesión'];
$sections = ['#propuesta' => 'Propuesta', '#funciones' => 'Funciones', '#arquitectura' => 'Arquitectura'];
$features = [
    [
        'service', 'Servicios y clases', 'clase-grupal-yoga-800.webp', 800, 450,
        'Catálogo de servicios con precio, duración y estado, y clases con instructor, horario y capacidad.',
    ],
    [
        'routine', 'Rutinas semanales', 'mancuernas-en-rack.webp', 800, 1200,
        'Biblioteca de ejercicios y planes por día con series, repeticiones y descanso, asignados a cada miembro.',
    ],
    [
        'diet', 'Alimentación semanal', 'comidas-preparadas-semana.webp', 800, 800,
        'Planes por día y tipo de comida con cantidades y unidades exactas.',
    ],
    [
        'locker', 'Casilleros e inventario', 'vestuario-casilleros.webp', 800, 1200,
        'Asignación y liberación de casilleros con historial, y stock con entradas, salidas y ajustes trazables.',
    ],
];
require __DIR__ . '/../partials/document-start.php';
?>
<header class="site-header" data-menu-root>
    <div class="site-header-inner">
        <?php require __DIR__ . '/../partials/brand.php'; ?>
        <button class="btn btn-ghost btn-icon-text menu-toggle" type="button" aria-controls="site-menu"
                aria-expanded="true" hidden>
            <?= icon('menu') ?>
            Menú
        </button>
        <div class="site-menu" id="site-menu">
            <nav aria-label="Secciones">
                <ul class="site-nav">
                    <?php foreach ($sections as $anchor => $label) : ?>
                        <li><a href="<?= e($anchor) ?>"><?= e($label) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </nav>
            <?php require __DIR__ . '/../partials/theme-switch.php'; ?>
            <a class="btn btn-primary btn-icon-text" href="<?= e($primaryAction[0]) ?>">
                <?= icon('login') ?>
                <?= e($primaryAction[1]) ?>
            </a>
        </div>
    </div>
</header>

<main id="contenido" tabindex="-1">
    <section class="hero" aria-labelledby="hero-title">
        <picture>
            <source type="image/webp" media="(max-width: 48rem)"
                    srcset="/assets/images/gimnasio-sala-principal-960.webp">
            <img class="hero-photo" src="/assets/images/gimnasio-sala-principal-1920.webp" alt=""
                 width="1920" height="1282" fetchpriority="high">
        </picture>
        <div class="hero-inner">
            <p class="eyebrow">Gestión para gimnasios</p>
            <h1 id="hero-title">El ritmo de tu gimnasio, en un solo panel.</h1>
            <p class="hero-lead">
                Pulso organiza miembros, accesos, entrenamiento, alimentación, pagos e inventario.
                Se ejecuta en tu propia red y guarda cada operación en PostgreSQL.
            </p>
            <div class="hero-actions">
                <a class="btn btn-light btn-lg" href="<?= e($primaryAction[0]) ?>"><?= e($primaryAction[1]) ?></a>
                <a class="btn btn-outline-light btn-lg" href="#propuesta">Conoce Pulso</a>
            </div>
        </div>
    </section>

    <section class="section" id="propuesta" aria-labelledby="propuesta-title">
        <div class="section-inner split">
            <figure class="split-media">
                <img src="/assets/images/entrenador-sesion-personal-1200.webp" alt="" width="1200" height="675"
                     loading="lazy"
                     srcset="/assets/images/entrenador-sesion-personal-800.webp 800w,
                             /assets/images/entrenador-sesion-personal-1200.webp 1200w"
                     sizes="(max-width: 56rem) 100vw, 50vw">
            </figure>
            <div class="split-copy">
                <p class="eyebrow">Propuesta</p>
                <h2 id="propuesta-title">Menos papeleo en recepción. Más tiempo en la sala.</h2>
                <p>
                    Cada pantalla responde a una tarea concreta del personal: registrar, buscar, asignar y consultar
                    sin cambiar de herramienta.
                </p>
                <ul class="value-list">
                    <li>
                        <?= icon('member') ?>
                        <div>
                            <strong>Miembros y pagos</strong>
                            <span>Altas, estados y pagos con historial y precisión decimal en USD.</span>
                        </div>
                    </li>
                    <li>
                        <?= icon('access') ?>
                        <div>
                            <strong>Recepción ágil</strong>
                            <span>Búsqueda rápida, entrada y salida validadas y visitas abiertas a la vista.</span>
                        </div>
                    </li>
                    <li>
                        <?= icon('dashboard') ?>
                        <div>
                            <strong>Operación con datos</strong>
                            <span>Un tablero con ingresos, visitas, casilleros y stock calculados en el servidor.</span>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <section class="section section-muted" id="funciones" aria-labelledby="funciones-title">
        <div class="section-inner">
            <div class="section-heading">
                <p class="eyebrow">Funciones</p>
                <h2 id="funciones-title">Todo el gimnasio, módulo por módulo.</h2>
            </div>
            <ul class="feature-grid">
                <?php foreach ($features as [$iconName, $title, $image, $width, $height, $text]) : ?>
                    <li class="feature-card">
                        <img src="/assets/images/<?= e($image) ?>" alt="" width="<?= e($width) ?>"
                             height="<?= e($height) ?>" loading="lazy">
                        <div class="feature-body">
                            <span class="feature-icon"><?= icon($iconName) ?></span>
                            <h3><?= e($title) ?></h3>
                            <p><?= e($text) ?></p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>

    <section class="section section-dark" id="arquitectura" aria-labelledby="arquitectura-title">
        <div class="section-inner">
            <div class="section-heading">
                <p class="eyebrow">Arquitectura</p>
                <h2 id="arquitectura-title">Cliente–servidor, en tu red local.</h2>
                <p>
                    El navegador de recepción solo habla HTTP con el servidor. La base de datos nunca queda expuesta
                    al equipo cliente.
                </p>
            </div>
            <ol class="flow">
                <li>
                    <?= icon('monitor') ?>
                    <strong>Nodo cliente</strong>
                    <span>Navegador del personal</span>
                </li>
                <li>
                    <?= icon('server') ?>
                    <strong>Servidor PHP</strong>
                    <span>MVC con sesión, CSRF y validación</span>
                </li>
                <li>
                    <?= icon('database') ?>
                    <strong>PostgreSQL</strong>
                    <span>Restricciones y transacciones</span>
                </li>
            </ol>
            <p class="flow-note">
                <?= icon('shield') ?>
                Cada incremento pasa por un pipeline DevSecOps: pruebas, análisis estático, secretos y dependencias.
            </p>
        </div>
    </section>

    <section class="section cta" aria-labelledby="cta-title">
        <div class="section-inner cta-inner">
            <h2 id="cta-title">¿Listo para el turno?</h2>
            <a class="btn btn-primary btn-lg" href="<?= e($primaryAction[0]) ?>"><?= e($primaryAction[1]) ?></a>
        </div>
    </section>
</main>

<footer class="site-footer">
    <div class="section-inner site-footer-inner">
        <?php require __DIR__ . '/../partials/brand.php'; ?>
        <nav aria-label="Pie de página">
            <ul class="site-nav">
                <?php foreach ($sections as $anchor => $label) : ?>
                    <li><a href="<?= e($anchor) ?>"><?= e($label) ?></a></li>
                <?php endforeach; ?>
                <li><a href="<?= e($primaryAction[0]) ?>"><?= e($primaryAction[1]) ?></a></li>
            </ul>
        </nav>
        <p class="site-footer-note">Fotografías de Pexels bajo su licencia. Proyecto académico de arquitectura de software.</p>
    </div>
</footer>
<script src="/assets/js/main.js" defer></script>
</body>
</html>
