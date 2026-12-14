<?php

namespace App;

use PDO;

class Payment
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /** @return list<array<string, mixed>> */
    public function getAll(): array
    {
        $sql = "SELECT p.*, m.name AS member_name, m.email AS member_email,
                       mt.name AS membership_type_name, mt.price AS membership_price
                FROM payments p
                JOIN members m ON p.member_id = m.id
                JOIN membership_types mt ON p.membership_type_id = mt.id
                ORDER BY p.payment_date DESC, p.created_at DESC, p.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    /** @return array<string, mixed>|false */
    public function getById(int $id): array|false
    {
        $sql = "SELECT p.*, m.name AS member_name, m.email AS member_email,
                       mt.name AS membership_type_name, mt.price AS membership_price
                FROM payments p
                JOIN members m ON p.member_id = m.id
                JOIN membership_types mt ON p.membership_type_id = mt.id
                WHERE p.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /** @param array<string, string|int|null> $data */
    public function create(array $data): int
    {
        $sql = "INSERT INTO payments
                    (member_id, membership_type_id, amount, payment_date, payment_method, notes)
                VALUES (:member_id, :membership_type_id, :amount, :payment_date, :payment_method, :notes)
                RETURNING id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'member_id' => $data['member_id'],
            'membership_type_id' => $data['membership_type_id'],
            'amount' => $data['amount'],
            'payment_date' => $data['payment_date'],
            'payment_method' => $data['payment_method'] ?? 'cash',
            'notes' => $data['notes'] ?? null,
        ]);
        return (int) $stmt->fetchColumn();
    }

    /** @return list<array<string, mixed>> */
    public function getByMemberId(int $memberId): array
    {
        $sql = "SELECT p.*, mt.name AS membership_type_name, mt.price AS membership_price
                FROM payments p
                JOIN membership_types mt ON p.membership_type_id = mt.id
                WHERE p.member_id = :member_id
                ORDER BY p.payment_date DESC, p.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['member_id' => $memberId]);
        return $stmt->fetchAll();
    }

    /** @return list<array<string, mixed>> */
    public function getMembershipTypes(): array
    {
        $sql = 'SELECT * FROM membership_types ORDER BY price, id';
        return $this->db->query($sql)->fetchAll();
    }

    public function membershipTypeExists(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM membership_types WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetchColumn() !== false;
    }
}
