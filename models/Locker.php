<?php

namespace App;

use DomainException;
use PDO;
use PDOException;
use Throwable;

/**
 * @phpstan-type LockerRow array{id: int, code: string, status: string, member_name: ?string, assignment_id: ?int}
 * @phpstan-type HistoryRow array{member_name: string, assigned_at: string, released_at: ?string}
 */
final class Locker
{
    private const CATALOG = "
        SELECT l.id, l.code, CASE
            WHEN a.id IS NOT NULL THEN 'occupied'
            WHEN l.is_maintenance THEN 'maintenance'
            ELSE 'available'
        END AS status, m.name AS member_name, a.id AS assignment_id
        FROM lockers l
        LEFT JOIN locker_assignments a ON a.locker_id = l.id AND a.released_at IS NULL
        LEFT JOIN members m ON m.id = a.member_id";

    private const HISTORY = "
        SELECT a.id, a.locker_id, m.name AS member_name, a.assigned_at, a.released_at
        FROM locker_assignments a
        JOIN members m ON m.id = a.member_id";

    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /** @return list<LockerRow> */
    public function search(string $query, string $status): array
    {
        $sql = 'SELECT * FROM (' . self::CATALOG . ') AS catalog WHERE strpos(lower(code), lower(:query)) > 0';
        $params = ['query' => $query];
        if ($status !== '') {
            $sql .= ' AND status = :status';
            $params['status'] = $status;
        }

        $sql .= ' ORDER BY lower(code), id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** @return LockerRow|false */
    public function find(int $id): array|false
    {
        $stmt = $this->db->prepare(self::CATALOG . ' WHERE l.id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /** @return list<HistoryRow> */
    public function history(int $id): array
    {
        $sql = 'SELECT member_name, assigned_at, released_at
                FROM (' . self::HISTORY . ') AS h
                WHERE h.locker_id = :id
                ORDER BY h.assigned_at DESC, h.id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetchAll();
    }

    /** @return array{locker: LockerRow, history: list<HistoryRow>}|false */
    public function detail(int $id): array|false
    {
        $sql = 'SELECT catalog.*, h.member_name AS history_member_name, h.assigned_at, h.released_at
                FROM (' . self::CATALOG . ' WHERE l.id = :id) AS catalog
                LEFT JOIN (' . self::HISTORY . ') AS h ON h.locker_id = catalog.id
                ORDER BY h.assigned_at DESC, h.id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $rows = $stmt->fetchAll();
        if ($rows === []) {
            return false;
        }

        $first = $rows[0];
        $history = [];
        foreach ($rows as $row) {
            if ($row['assigned_at'] !== null) {
                $history[] = [
                    'member_name' => $row['history_member_name'],
                    'assigned_at' => $row['assigned_at'],
                    'released_at' => $row['released_at'],
                ];
            }
        }

        return [
            'locker' => [
                'id' => $first['id'],
                'code' => $first['code'],
                'status' => $first['status'],
                'member_name' => $first['member_name'],
                'assignment_id' => $first['assignment_id'],
            ],
            'history' => $history,
        ];
    }

    public function create(string $code): int
    {
        $stmt = $this->db->prepare('INSERT INTO lockers (code) VALUES (:code) RETURNING id');
        $stmt->execute(['code' => $code]);
        return (int) $stmt->fetchColumn();
    }

    public function assign(int $locker, int $member): void
    {
        $this->transaction(function () use ($locker, $member): void {
            if ($this->lockLocker($locker)) {
                throw new DomainException('El casillero está en mantenimiento.');
            }

            $stmt = $this->db->prepare('SELECT status FROM members WHERE id = :id FOR UPDATE');
            $stmt->execute(['id' => $member]);
            if ($stmt->fetchColumn() !== 'active') {
                throw new DomainException('Selecciona un miembro activo.');
            }

            $stmt = $this->db->prepare(
                'INSERT INTO locker_assignments (locker_id, member_id) VALUES (:locker, :member)'
            );
            try {
                $stmt->execute(['locker' => $locker, 'member' => $member]);
            } catch (PDOException $error) {
                if ($error->getCode() === '23505') {
                    throw new DomainException('El casillero o el miembro ya tiene una asignación activa.', 0, $error);
                }
                throw $error;
            }
        });
    }

    public function release(int $locker, int $assignment): void
    {
        $this->transaction(function () use ($locker, $assignment): void {
            $this->lockLocker($locker);
            $stmt = $this->db->prepare(
                'UPDATE locker_assignments SET released_at = clock_timestamp()
                 WHERE locker_id = :locker AND id = :assignment AND released_at IS NULL'
            );
            $stmt->execute(['locker' => $locker, 'assignment' => $assignment]);
            if ($stmt->rowCount() !== 1) {
                throw new DomainException('La asignación indicada ya no está activa en este casillero.');
            }
        });
    }

    public function setMaintenance(int $locker, bool $maintenance): void
    {
        $this->transaction(function () use ($locker, $maintenance): void {
            $this->lockLocker($locker);
            $stmt = $this->db->prepare(
                'SELECT 1 FROM locker_assignments WHERE locker_id = :locker AND released_at IS NULL'
            );
            $stmt->execute(['locker' => $locker]);
            if ($stmt->fetchColumn() !== false) {
                throw new DomainException('Libera el casillero antes de cambiar su estado de mantenimiento.');
            }

            $stmt = $this->db->prepare('UPDATE lockers SET is_maintenance = :maintenance WHERE id = :id');
            $stmt->bindValue(':maintenance', $maintenance, PDO::PARAM_BOOL);
            $stmt->bindValue(':id', $locker, PDO::PARAM_INT);
            $stmt->execute();
        });
    }

    private function lockLocker(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT is_maintenance FROM lockers WHERE id = :id FOR UPDATE');
        $stmt->execute(['id' => $id]);
        $locker = $stmt->fetch();
        if ($locker === false) {
            throw new DomainException('El casillero no existe.');
        }
        return (bool) $locker['is_maintenance'];
    }

    /** @param callable(): void $operation */
    private function transaction(callable $operation): void
    {
        $this->db->beginTransaction();
        try {
            $operation();
            $this->db->commit();
        } catch (Throwable $error) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $error;
        }
    }
}
