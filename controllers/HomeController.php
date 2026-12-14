<?php

namespace App;

/**
 * Presentación pública de Pulso. No consulta la base de datos ni expone datos internos.
 */
final class HomeController
{
    public function index(): void
    {
        $authenticated = !empty($_SESSION['staff']);
        require __DIR__ . '/../views/home/index.php';
    }
}
