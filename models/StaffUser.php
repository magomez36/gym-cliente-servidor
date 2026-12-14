<?php

namespace App;

final class StaffUser
{
    public function authenticate(string $username, string $password): ?int
    {
        $db = Database::getInstance()->getConnection();
        $query = $db->prepare('SELECT id, password_hash FROM staff_users WHERE username = :username');
        $query->execute(['username' => $username]);
        $staff = $query->fetch();
        $hash = $staff['password_hash'] ?? '$2y$12$YCkRzvSOIwecQ7BKb0o0n.QMd0wuQELty/cw5Un92iS.JC8IsYlme';
        $valid = password_verify($password, $hash);
        return $valid && $staff ? (int) $staff['id'] : null;
    }

    public function create(string $username, string $hash): void
    {
        $db = Database::getInstance()->getConnection();
        $query = $db->prepare('INSERT INTO staff_users (username, password_hash) VALUES (:username, :hash)');
        $query->execute(['username' => $username, 'hash' => $hash]);
    }
}
