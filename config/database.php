<?php

namespace App;

use PDO;
use RuntimeException;

final class Database
{
    private static ?self $instance = null;
    private PDO $connection;

    private function __construct()
    {
        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $port = getenv('DB_PORT') ?: '5432';
        $name = getenv('DB_NAME') ?: 'gimnasio_db';
        $user = getenv('DB_USER');
        $password = getenv('DB_PASSWORD');
        if (!$user || !$password) {
            throw new RuntimeException('Falta configurar el usuario y la contraseña de PostgreSQL.');
        }
        $this->connection = new PDO("pgsql:host=$host;port=$port;dbname=$name", $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    public static function getInstance(): self
    {
        return self::$instance ??= new self();
    }

    public function getConnection(): PDO
    {
        return $this->connection;
    }
}
