<?php

namespace App;

final class AuthController
{
    public function login(): void
    {
        if (!empty($_SESSION['staff'])) {
            redirectTo('controller=dashboard');
        }
        $error = '';
        require __DIR__ . '/../views/auth/login.php';
    }

    public function authenticate(): void
    {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $id = strlen($username) <= 80 && strlen($password) <= 72
            ? (new StaffUser())->authenticate($username, $password)
            : null;
        if ($id !== null) {
            session_regenerate_id(true);
            $_SESSION = ['staff' => $id, 'staff_username' => $username, 'last_seen' => time()];
            redirectTo('controller=dashboard');
        }

        http_response_code(401);
        $error = 'Las credenciales son incorrectas.';
        require __DIR__ . '/../views/auth/login.php';
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
        redirectTo('controller=auth&action=login');
    }
}
