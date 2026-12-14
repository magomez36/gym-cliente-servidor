<?php

namespace App;

use PDO;

class Member
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /** @return list<array<string, mixed>> */
    public function getAll(): array
    {
        $sql = "SELECT * FROM members ORDER BY created_at DESC, id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Busca por nombre o correo y filtra por estado; cadenas vacías no filtran.
     *
     * @return list<array<string, mixed>>
     */
    public function search(string $query, string $status): array
    {
        $sql = "SELECT * FROM members
                WHERE (strpos(lower(name), lower(:name_query)) > 0 OR strpos(lower(email), lower(:email_query)) > 0)";
        $params = ['name_query' => $query, 'email_query' => $query];
        if ($status !== '') {
            $sql .= ' AND status = :status';
            $params['status'] = $status;
        }
        $stmt = $this->db->prepare($sql . ' ORDER BY created_at DESC, id DESC');
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** @return array<string, int> Recuento de miembros por estado. */
    public function statusCounts(): array
    {
        $sql = "SELECT status, count(*) AS total FROM members GROUP BY status";
        return array_map('intval', $this->db->query($sql)->fetchAll(PDO::FETCH_KEY_PAIR));
    }

    /** @return array<string, mixed>|false */
    public function getById(int $id): array|false
    {
        $sql = "SELECT * FROM members WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /** @param array<string, string|int|null> $data */
    public function create(array $data): int
    {
        $sql = "INSERT INTO members
                    (name, email, phone, registration_date)
                VALUES (:name, :email, :phone, :registration_date)
                RETURNING id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'registration_date' => $data['registration_date'],
        ]);
        return (int) $stmt->fetchColumn();
    }

    /** @param array<string, string|int|null> $data */
    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE members
                SET name = :name,
                    email = :email,
                    phone = :phone,
                    registration_date = :registration_date,
                    status = :status
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id' => $id,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'registration_date' => $data['registration_date'],
            'status' => $data['status'] ?? 'active',
        ]);
        return $stmt->rowCount() === 1;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM members WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() === 1;
    }

    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        $sql = 'SELECT 1 FROM members WHERE email = :email';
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
