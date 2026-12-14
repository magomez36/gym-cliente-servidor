<?php

use App\StaffUser;

require dirname(__DIR__) . '/vendor/autoload.php';

$username = $argv[1] ?? '';
if (preg_match('/\A[A-Za-z0-9._-]{3,80}\z/', $username) !== 1) {
    fwrite(STDERR, "Uso: php bin/create-staff.php usuario (recibe el hash por entrada estándar).\n");
    exit(1);
}
$hash = trim(fgets(STDIN, 256) ?: '');
if (password_get_info($hash)['algo'] === null) {
    fwrite(STDERR, "Proporciona un hash creado con password_hash de PHP.\n");
    exit(1);
}

try {
    (new StaffUser())->create($username, $hash);
    fwrite(STDOUT, "Cuenta registrada.\n");
} catch (PDOException $error) {
    fwrite(STDERR, $error->getCode() === '23505' ? "El usuario ya existe.\n" : "Error al registrar la cuenta.\n");
    exit(1);
} catch (RuntimeException $error) {
    fwrite(STDERR, "Verifica la configuración de PostgreSQL.\n");
    exit(1);
}
