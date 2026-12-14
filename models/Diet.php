<?php

namespace App;

use InvalidArgumentException;
use PDO;

/**
 * @phpstan-type DietRow array{id: int, name: string, notes: string}
 * @phpstan-type Meal 'breakfast'|'lunch'|'dinner'|'snack'
 * @phpstan-type ItemData array{
 *     day_of_week: int, meal: Meal, food: string, quantity: string, unit: string, notes: string
 * }
 * @phpstan-type ItemRow array{
 *     id: int, day_of_week: int, meal: Meal, food: string, quantity: string, unit: string, notes: string
 * }
 */
final class Diet
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /** @return list<DietRow> */
    public function all(): array
    {
        $sql = 'SELECT id, name, notes FROM diet_plans ORDER BY lower(name), id';
        return $this->db->query($sql)->fetchAll();
    }

    /** @return DietRow|false */
    public function find(int $id): array|false
    {
        $stmt = $this->db->prepare('SELECT id, name, notes FROM diet_plans WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function create(string $name, string $notes): int
    {
        $stmt = $this->db->prepare('INSERT INTO diet_plans (name, notes) VALUES (:name, :notes) RETURNING id');
        $stmt->execute(['name' => $name, 'notes' => $notes]);
        return (int) $stmt->fetchColumn();
    }

    public function update(int $id, string $name, string $notes): bool
    {
        $stmt = $this->db->prepare('UPDATE diet_plans SET name = :name, notes = :notes WHERE id = :id');
        $stmt->execute(['id' => $id, 'name' => $name, 'notes' => $notes]);
        return $stmt->rowCount() === 1;
    }

    /** @return list<ItemRow> */
    public function items(int $id): array
    {
        $sql = "SELECT id, day_of_week, meal, food, quantity, unit, notes
                FROM diet_items
                WHERE plan_id = :id
                ORDER BY day_of_week,
                    CASE meal
                        WHEN 'breakfast' THEN 1
                        WHEN 'lunch' THEN 2
                        WHEN 'snack' THEN 3
                        WHEN 'dinner' THEN 4
                    END,
                    id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetchAll();
    }

    /** @param ItemData $data */
    public function saveItem(int $plan, ?int $item, array $data): bool
    {
        if (!self::validQuantity($data['quantity'])) {
            throw new InvalidArgumentException('La cantidad debe ser positiva y tener hasta dos decimales.');
        }

        $params = [
            'plan' => $plan,
            'day_of_week' => $data['day_of_week'],
            'meal' => $data['meal'],
            'food' => $data['food'],
            'quantity' => $data['quantity'],
            'unit' => $data['unit'],
            'notes' => $data['notes'],
        ];

        if ($item === null) {
            $sql = 'INSERT INTO diet_items (plan_id, day_of_week, meal, food, quantity, unit, notes)
                    VALUES (:plan, :day_of_week, :meal, :food, :quantity, :unit, :notes)';
        } else {
            $sql = 'UPDATE diet_items
                    SET day_of_week = :day_of_week, meal = :meal, food = :food,
                        quantity = :quantity, unit = :unit, notes = :notes
                    WHERE plan_id = :plan AND id = :item';
            $params['item'] = $item;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount() === 1;
    }

    public static function validQuantity(string $quantity): bool
    {
        return preg_match('/\A\d{1,6}(?:\.\d{1,2})?\z/', $quantity) === 1 && (float) $quantity > 0;
    }

    public function deleteItem(int $plan, int $item): bool
    {
        $stmt = $this->db->prepare('DELETE FROM diet_items WHERE plan_id = :plan AND id = :item');
        $stmt->execute(['plan' => $plan, 'item' => $item]);
        return $stmt->rowCount() === 1;
    }

    public function assign(int $plan, int $member): bool
    {
        // El alimento seleccionado permanece en el plan hasta que termina la asignación.
        $sql = 'INSERT INTO diet_members (plan_id, member_id)
                SELECT i.plan_id, :member
                FROM diet_items i
                WHERE i.plan_id = :plan
                ORDER BY i.day_of_week, i.id
                LIMIT 1 FOR KEY SHARE OF i
                ON CONFLICT (member_id, plan_id) DO NOTHING';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['plan' => $plan, 'member' => $member]);
        return $stmt->rowCount() === 1;
    }

    /** @return list<DietRow> */
    public function assigned(int $member): array
    {
        $sql = 'SELECT p.id, p.name, p.notes
                FROM diet_members dm
                JOIN diet_plans p ON p.id = dm.plan_id
                WHERE dm.member_id = :member
                ORDER BY lower(p.name), p.id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['member' => $member]);
        return $stmt->fetchAll();
    }
}
