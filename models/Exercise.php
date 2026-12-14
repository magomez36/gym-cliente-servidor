<?php

namespace App;

use PDO;

final class Exercise
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /** @return list<array{id: int, name: string, instructions: string}> */
    public function all(): array
    {
        $sql = 'SELECT id, name, instructions FROM exercises ORDER BY lower(name), id';
        return $this->db->query($sql)->fetchAll();
    }

    public function create(string $name, string $instructions): int
    {
        $sql = 'INSERT INTO exercises (name, instructions) VALUES (:name, :instructions) RETURNING id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['name' => $name, 'instructions' => $instructions]);
        return (int) $stmt->fetchColumn();
    }

    public function update(int $id, string $name, string $instructions): bool
    {
        $sql = 'UPDATE exercises SET name = :name, instructions = :instructions WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id, 'name' => $name, 'instructions' => $instructions]);
        return $stmt->rowCount() === 1;
    }
}
