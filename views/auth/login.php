<?php
$pageTitle = 'Iniciar sesión · Pulso';
$bodyClass = 'auth-page';
$styles = ['public.css'];
require __DIR__ . '/../partials/document-start.php';
?>
<div class="auth">
    <aside class="auth-visual">
        <img src="/assets/images/entrenadora-cuerdas-de-batalla.webp" alt="" width="900" height="1350"
             fetchpriority="high">
        <div class="auth-visual-copy">
            <p class="eyebrow">Panel del personal</p>
            <p class="auth-quote">Recepción, entrenamiento e inventario en el mismo ritmo.</p>
        </div>
    </aside>
    <main class="auth-panel" id="contenido" tabindex="-1">
        <div class="auth-toolbar">
            <a class="link-quiet" href="/index.php?controller=home">
                <?= icon('arrow-left') ?>
                Volver a la página de inicio
            </a>
            <?php require __DIR__ . '/../partials/theme-switch.php'; ?>
        </div>
        <div class="auth-body">
            <?php require __DIR__ . '/../partials/brand.php'; ?>
            <h1 id="login-heading">Inicia sesión</h1>
            <p class="auth-lead">Acceso exclusivo para el personal del gimnasio.</p>
            <form class="auth-form" method="post" action="/index.php?controller=auth&amp;action=authenticate"
                  aria-labelledby="login-heading" <?= $error !== '' ? 'aria-describedby="login-error"' : '' ?>>
                <?= csrfField() ?>
                <?php if ($error !== '') : ?>
                    <p class="alert alert-error" id="login-error" role="alert"><?= e($error) ?></p>
                <?php endif; ?>
                <div class="form-group">
                    <label for="username">Usuario</label>
                    <input id="username" name="username" autocomplete="username" maxlength="80" required
                           autocapitalize="none" spellcheck="false"
                           <?= $error !== '' ? 'aria-invalid="true"' : '' ?>>
                </div>
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <div class="password-field">
                        <input id="password" name="password" type="password" autocomplete="current-password"
                               maxlength="72" required <?= $error !== '' ? 'aria-invalid="true"' : '' ?>>
                        <button type="button" class="password-toggle" aria-controls="password" aria-pressed="false"
                                data-password-toggle hidden>
                            <?= icon('eye') ?>
                            <span data-label>Mostrar</span><span class="sr-only"> contraseña</span>
                        </button>
                    </div>
                </div>
                <button class="btn btn-primary btn-block" type="submit">Ingresar</button>
            </form>
            <p class="auth-note">Si no tienes cuenta, solicítala al administrador del sistema.</p>
        </div>
    </main>
</div>
<script src="/assets/js/main.js" defer></script>
</body>
</html>
