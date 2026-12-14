<?php require __DIR__ . '/../layouts/header.php'; ?>
<form class="form login-card" method="post" action="/index.php?controller=auth&amp;action=authenticate"
    aria-labelledby="login-heading">
    <h1 id="login-heading">Ingresar a Pulso</h1>
    <?= csrfField() ?>
    <?php if ($error !== '') : ?>
        <p class="alert alert-error" role="alert"><?= e($error) ?></p>
    <?php endif; ?>
    <div class="form-group">
        <label for="username">Usuario</label>
        <input id="username" name="username" autocomplete="username" required>
    </div>
    <div class="form-group">
        <label for="password">Contraseña</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
    </div>
    <button class="btn btn-primary" type="submit">Ingresar</button>
</form>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
