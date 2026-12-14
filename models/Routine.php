<?php

namespace App;

use PDO;

/**
 * @phpstan-type RoutineRow array{id: int, name: string, notes: string}
 * @phpstan-type ItemData array{
 *     exercise_id: int, day_of_week: int, sets: int, reps: int, rest_seconds: int, notes: string
 * }
 * @phpstan-type ItemRow array{
 *     id: int, exercise_id: int, exercise_name: string, exercise_instructions: string,
 *     day_of_week: int, sets: int, reps: int, rest_seconds: int, notes: string
 * }
 */
final class Routine
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /** @return list<RoutineRow> */
    public function all(): array
    {
        $sql = 'SELECT id, name, notes FROM routines ORDER BY lower(name), id';
        return $this->db->query($sql)->fetchAll();
    }

    /** @return RoutineRow|false */
    public function find(int $id): array|false
    {
        $stmt = $this->db->prepare('SELECT id, name, notes FROM routines WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function create(string $name, string $notes): int
    {
        $stmt = $this->db->prepare('INSERT INTO routines (name, notes) VALUES (:name, :notes) RETURNING id');
        $stmt->execute(['name' => $name, 'notes' => $notes]);
        return (int) $stmt->fetchColumn();
    }

    public function update(int $id, string $name, string $notes): bool
    {
        $stmt = $this->db->prepare('UPDATE routines SET name = :name, notes = :notes WHERE id = :id');
        $stmt->execute(['id' => $id, 'name' => $name, 'notes' => $notes]);
        return $stmt->rowCount() === 1;
    }

    /** @return list<ItemRow> */
    public function items(int $id): array
    {
        $sql = 'SELECT i.id, i.exercise_id, e.name AS exercise_name, e.instructions AS exercise_instructions,
                       i.day_of_week, i.sets, i.reps, i.rest_seconds, i.notes
                FROM routine_items i
                JOIN exercises e ON e.id = i.exercise_id
                WHERE i.routine_id = :id
                ORDER BY i.day_of_week, i.id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetchAll();
    }

    /** @param ItemData $data */
    public function saveItem(int $routine, ?int $item, array $data): bool
    {
        $params = [
            'routine' => $routine,
            'exercise_id' => $data['exercise_id'],
            'day_of_week' => $data['day_of_week'],
            'sets' => $data['sets'],
            'reps' => $data['reps'],
            'rest_seconds' => $data['rest_seconds'],
            'notes' => $data['notes'],
        ];

        if ($item === null) {
            $sql = 'INSERT INTO routine_items (routine_id, exercise_id, day_of_week, sets, reps, rest_seconds, notes)
                    VALUES (:routine, :exercise_id, :day_of_week, :sets, :reps, :rest_seconds, :notes)';
        } else {
            $sql = 'UPDATE routine_items
                    SET exercise_id = :exercise_id, day_of_week = :day_of_week, sets = :sets,
                        reps = :reps, rest_seconds = :rest_seconds, notes = :notes
                    WHERE routine_id = :routine AND id = :item';
            $params['item'] = $item;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount() === 1;
    }

    public function deleteItem(int $routine, int $item): bool
    {
        $stmt = $this->db->prepare('DELETE FROM routine_items WHERE routine_id = :routine AND id = :item');
        $stmt->execute(['routine' => $routine, 'item' => $item]);
        return $stmt->rowCount() === 1;
    }

    public function assign(int $routine, int $member): bool
    {
        // El elemento seleccionado permanece en la rutina hasta que termina la asignación.
        $sql = 'INSERT INTO routine_members (routine_id, member_id)
                SELECT i.routine_id, :member
                FROM routine_items i
                WHERE i.routine_id = :routine
                ORDER BY i.day_of_week, i.id
                LIMIT 1 FOR KEY SHARE OF i
                ON CONFLICT (member_id, routine_id) DO NOTHING';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['routine' => $routine, 'member' => $member]);
        return $stmt->rowCount() === 1;
    }

    /** @return list<RoutineRow> */
    public function assigned(int $member): array
    {
        $sql = 'SELECT r.id, r.name, r.notes
                FROM routine_members rm
                JOIN routines r ON r.id = rm.routine_id
                WHERE rm.member_id = :member
                ORDER BY lower(r.name), r.id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['member' => $member]);
        return $stmt->fetchAll();
    }
}
