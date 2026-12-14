<?php

namespace App;

use PDO;

final class GymService
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /** @return list<array<string, mixed>> */
    public function search(string $query, string $category, string $status): array
    {
        $sql = <<<'SQL'
            WITH filters AS (
                SELECT lower(CAST(:query AS text)) AS term,
                       CAST(:category AS text) AS category,
                       CAST(:active AS boolean) AS active
            )
            SELECT services.*
            FROM services CROSS JOIN filters
            WHERE (filters.term = ''
                   OR strpos(lower(services.name), filters.term) > 0
                   OR strpos(lower(services.category), filters.term) > 0)
              AND (filters.category = '' OR services.category = filters.category)
              AND (filters.active IS NULL OR services.is_active = filters.active)
            ORDER BY services.name, services.id
            SQL;
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'query' => $query,
            'category' => $category,
            'active' => match ($status) {
                'active' => 'true',
                'inactive' => 'false',
                default => null,
            },
        ]);
        return $statement->fetchAll();
    }

    /** @return list<string> */
    public function categories(): array
    {
        $statement = $this->db->query('SELECT DISTINCT category FROM services ORDER BY category');
        return $statement->fetchAll(PDO::FETCH_COLUMN);
    }

    /** @return array<string, mixed>|false */
    public function find(int $id): array|false
    {
        $statement = $this->db->prepare('SELECT * FROM services WHERE id = :id');
        $statement->execute(['id' => $id]);
        return $statement->fetch();
    }

    /** @param array<string, int|string|null> $data */
    public function create(array $data): int
    {
        $statement = $this->db->prepare(
            'INSERT INTO services (name, category, description, price, duration_minutes)
             VALUES (:name, :category, :description, :price, :duration_minutes)
             RETURNING id'
        );
        $statement->execute($data);
        return (int) $statement->fetchColumn();
    }

    /** @param array<string, int|string|null> $data */
    public function update(int $id, array $data): bool
    {
        $statement = $this->db->prepare(
            'UPDATE services
             SET name = :name, category = :category, description = :description,
                 price = :price, duration_minutes = :duration_minutes
             WHERE id = :id'
        );
        $statement->execute($data + ['id' => $id]);
        return $statement->rowCount() === 1;
    }

    public function setActive(int $id, bool $active): bool
    {
        $statement = $this->db->prepare('UPDATE services SET is_active = :is_active WHERE id = :id');
        $statement->bindValue('is_active', $active, PDO::PARAM_BOOL);
        $statement->bindValue('id', $id, PDO::PARAM_INT);
        $statement->execute();
        return $statement->rowCount() === 1;
    }
}
