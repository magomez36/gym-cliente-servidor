<?php

namespace App;

use PDO;

class ClassModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /** @return list<array<string, mixed>> */
    public function getAll(): array
    {
        $sql = "SELECT c.*, COALESCE(i.name, c.instructor) AS instructor_name
                FROM classes c
                LEFT JOIN instructors i ON c.instructor_id = i.id
                ORDER BY c.schedule_time, c.id";
        return $this->db->query($sql)->fetchAll();
    }

    /** @return array<string, mixed>|false */
    public function getById(int $id): array|false
    {
        $sql = "SELECT c.*, COALESCE(i.name, c.instructor) AS instructor_name
                FROM classes c
                LEFT JOIN instructors i ON c.instructor_id = i.id
                WHERE c.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /** @param array<string, string|int|null> $data */
    public function create(array $data): int
    {
        $sql = "INSERT INTO classes
                    (name, instructor, instructor_id, schedule_time, schedule_days, capacity, description)
                VALUES (:name, :instructor, :instructor_id, :schedule_time, :schedule_days, :capacity, :description)
                RETURNING id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'name' => $data['name'],
            'instructor' => $data['instructor'] ?? null,
            'instructor_id' => $data['instructor_id'] ?? null,
            'schedule_time' => $data['schedule_time'],
            'schedule_days' => $data['schedule_days'],
            'capacity' => $data['capacity'],
            'description' => $data['description'] ?? null,
        ]);
        return (int) $stmt->fetchColumn();
    }

    /** @param array<string, string|int|null> $data */
    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE classes
                SET name = :name,
                    instructor = COALESCE(:instructor, instructor),
                    instructor_id = :instructor_id,
                    schedule_time = :schedule_time,
                    schedule_days = :schedule_days,
                    capacity = :capacity,
                    description = :description
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id' => $id,
            'name' => $data['name'],
            'instructor' => $data['instructor'] ?? null,
            'instructor_id' => $data['instructor_id'] ?? null,
            'schedule_time' => $data['schedule_time'],
            'schedule_days' => $data['schedule_days'],
            'capacity' => $data['capacity'],
            'description' => $data['description'] ?? null,
        ]);
        return $stmt->rowCount() === 1;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM classes WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() === 1;
    }
}
