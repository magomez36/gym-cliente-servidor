<?php

namespace App;

use DomainException;
use PDO;
use PDOException;
use Throwable;

final class Locker
{
    private const CATALOG = "
        SELECT l.id, l.code, CASE
            WHEN a.id IS NOT NULL THEN 'occupied'
            WHEN l.is_maintenance THEN 'maintenance'
            ELSE 'available'
        END AS status, m.name AS member_name
        FROM lockers l
        LEFT JOIN locker_assignments a ON a.locker_id = l.id AND a.released_at IS NULL
        LEFT JOIN members m ON m.id = a.member_id";

    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /** @return list<array{id: int, code: string, status: string, member_name: ?string}> */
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

    /** @return array{id: int, code: string, status: string, member_name: ?string}|false */
    public function find(int $id): array|false
    {
        $stmt = $this->db->prepare(self::CATALOG . ' WHERE l.id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /** @return list<array{member_name: string, assigned_at: string, released_at: ?string}> */
    public function history(int $id): array
    {
        $sql = 'SELECT m.name AS member_name, a.assigned_at, a.released_at
                FROM locker_assignments a
                JOIN members m ON m.id = a.member_id
                WHERE a.locker_id = :id
                ORDER BY a.assigned_at DESC, a.id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetchAll();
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

    public function release(int $locker): void
    {
        $this->transaction(function () use ($locker): void {
            $this->lockLocker($locker);
            $stmt = $this->db->prepare(
                'UPDATE locker_assignments SET released_at = clock_timestamp()
                 WHERE locker_id = :locker AND released_at IS NULL'
            );
            $stmt->execute(['locker' => $locker]);
            if ($stmt->rowCount() !== 1) {
                throw new DomainException('El casillero no tiene una asignación activa.');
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
