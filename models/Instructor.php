<?php

namespace App;

use PDO;

class Instructor
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /** @return list<array<string, mixed>> */
    public function getAll(): array
    {
        $sql = "SELECT * FROM instructors ORDER BY created_at DESC, id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    /** @return array<string, mixed>|false */
    public function getById(int $id): array|false
    {
        $sql = "SELECT * FROM instructors WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /** @param array<string, string|int|null> $data */
    public function create(array $data): int
    {
        $sql = "INSERT INTO instructors
                    (name, email, phone, specialization, hire_date)
                VALUES (:name, :email, :phone, :specialization, :hire_date)
                RETURNING id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'specialization' => $data['specialization'] ?? null,
            'hire_date' => $data['hire_date'],
        ]);
        return (int) $stmt->fetchColumn();
    }

    /** @param array<string, string|int|null> $data */
    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE instructors
                SET name = :name,
                    email = :email,
                    phone = :phone,
                    specialization = :specialization,
                    hire_date = :hire_date,
                    status = :status
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id' => $id,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'specialization' => $data['specialization'] ?? null,
            'hire_date' => $data['hire_date'],
            'status' => $data['status'] ?? 'active',
        ]);
        return $stmt->rowCount() === 1;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM instructors WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() === 1;
    }

    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        $sql = 'SELECT 1 FROM instructors WHERE email = :email';
        $params = ['email' => $email];

        if ($excludeId !== null) {
            $sql .= ' AND id <> :exclude_id';
            $params['exclude_id'] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() !== false;
    }
}
