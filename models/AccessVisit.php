<?php

namespace App;

use DomainException;
use PDO;
use PDOException;
use Throwable;

/**
 * @phpstan-type MemberRow array{
 *     id: int, name: string, email: string, status: ?string, eligible: bool, open_visit_id: ?int
 * }
 * @phpstan-type HistoryRow array{
 *     id: int, member_id: int, member_name: string, entered_at: string, exited_at: ?string,
 *     entry_operator: string, exit_operator: ?string
 * }
 */
final class AccessVisit
{
    private const CURRENT_PAYMENT = "EXISTS (
        SELECT 1
        FROM payments p
        JOIN membership_types mt ON mt.id = p.membership_type_id
        WHERE p.member_id = m.id
          AND p.payment_date <= (statement_timestamp() AT TIME ZONE 'UTC')::date
          AND p.payment_date + mt.duration_days > (statement_timestamp() AT TIME ZONE 'UTC')::date
    )";

    private const OPEN_VISIT_MESSAGE = 'El miembro ya tiene una visita abierta.';

    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /** @return list<MemberRow> */
    public function searchMembers(string $q): array
    {
        $q = trim($q);
        if ($q === '') {
            return [];
        }

        $sql = "SELECT m.id, m.name, m.email, m.status,
                       (m.status IS NOT DISTINCT FROM 'active' AND " . self::CURRENT_PAYMENT . ") AS eligible,
                       v.id AS open_visit_id
                FROM members m
                LEFT JOIN access_visits v ON v.member_id = m.id AND v.exited_at IS NULL
                WHERE strpos(lower(m.name), lower(:name_query)) > 0
                   OR strpos(lower(m.email), lower(:email_query)) > 0
                ORDER BY lower(m.name), m.id
                LIMIT 50";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['name_query' => $q, 'email_query' => $q]);
        return $stmt->fetchAll();
    }

    public function open(int $member, int $operator): int
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare('SELECT status FROM members WHERE id = :member FOR UPDATE');
            $stmt->execute(['member' => $member]);
            $status = $stmt->fetchColumn();
            if ($status === false) {
                throw new DomainException('El miembro no existe.');
            }
            if ($status !== 'active') {
                throw new DomainException('El miembro debe estar activo para registrar una entrada.');
            }

            $stmt = $this->db->prepare(
                'SELECT 1 FROM access_visits WHERE member_id = :member AND exited_at IS NULL'
            );
            $stmt->execute(['member' => $member]);
            if ($stmt->fetchColumn() !== false) {
                throw new DomainException(self::OPEN_VISIT_MESSAGE);
            }

            $sql = 'INSERT INTO access_visits (member_id, entered_by, entered_at)
                    SELECT m.id, :operator, statement_timestamp()
                    FROM members m
                    WHERE m.id = :member AND ' . self::CURRENT_PAYMENT . '
                    RETURNING id';
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['member' => $member, 'operator' => $operator]);
            $id = $stmt->fetchColumn();
            if ($id === false) {
                throw new DomainException('El miembro no tiene un pago vigente.');
            }

            $this->db->commit();
            return (int) $id;
        } catch (Throwable $error) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            if ($error instanceof PDOException && $error->getCode() === '23505') {
                throw new DomainException(self::OPEN_VISIT_MESSAGE, 0, $error);
            }
            throw $error;
        }
    }

    public function close(int $visit, int $operator): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE access_visits SET exited_at = clock_timestamp(), exited_by = :operator
             WHERE id = :visit AND exited_at IS NULL'
        );
        $stmt->execute(['visit' => $visit, 'operator' => $operator]);
        return $stmt->rowCount() === 1;
    }

    /** @return list<HistoryRow> */
    public function history(?int $member, string $from, string $to): array
    {
        $sql = 'SELECT v.id, v.member_id, m.name AS member_name, v.entered_at, v.exited_at,
                       entry.username AS entry_operator, exit_staff.username AS exit_operator
                FROM access_visits v
                JOIN members m ON m.id = v.member_id
                JOIN staff_users entry ON entry.id = v.entered_by
                LEFT JOIN staff_users exit_staff ON exit_staff.id = v.exited_by';
        $filters = [];
        $params = [];
        if ($member !== null) {
            $filters[] = 'v.member_id = :member';
            $params['member'] = $member;
        }
        if ($from !== '') {
            $filters[] = "v.entered_at >= (CAST(:from_date AS date)::timestamp AT TIME ZONE 'UTC')";
            $params['from_date'] = $from;
        }
        if ($to !== '') {
            $filters[] = "v.entered_at < ((CAST(:to_date AS date) + 1)::timestamp AT TIME ZONE 'UTC')";
            $params['to_date'] = $to;
        }
        if ($filters !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $filters);
        }

        $stmt = $this->db->prepare($sql . ' ORDER BY v.entered_at DESC, v.id DESC');
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
