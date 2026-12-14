<?php

use App\AccessVisit;
use App\Database;
use App\Member;
use App\StaffUser;
use PHPUnit\Framework\TestCase;

final class AccessTest extends TestCase
{
    public function testEntryEligibilityAndHistory(): void
    {
        $db = Database::getInstance()->getConnection();
        $schema = 'test_access_' . bin2hex(random_bytes(6));
        $db->exec('CREATE SCHEMA ' . $schema);
        $db->exec('SET search_path TO ' . $schema);
        try {
            $sql = file_get_contents(__DIR__ . '/../database/schema.sql');
            self::assertIsString($sql);
            $db->exec($sql);
            $members = new Member();
            $member = $members->create([
                'name' => 'Miembro asistencia',
                'email' => 'asistencia@example.test',
                'registration_date' => '2026-01-05',
            ]);
            $staff = new StaffUser();
            $password = 'Clave temporal para prueba';
            $staff->create('recepcion', password_hash($password, PASSWORD_DEFAULT));
            $operator = $staff->authenticate('recepcion', $password);
            self::assertIsInt($operator);
            $visits = new AccessVisit();
            $this->reject(fn () => $visits->open($member, $operator));
            self::assertFalse($visits->searchMembers('asistencia')[0]['eligible']);
            $payment = $db->prepare(
                'INSERT INTO payments (member_id, membership_type_id, amount, payment_date)
                 SELECT :member, id, price, (CURRENT_TIMESTAMP AT TIME ZONE \'UTC\')::date - duration_days
                 FROM membership_types WHERE name = \'Mensual\''
            );
            $payment->execute(['member' => $member]);
            $this->reject(fn () => $visits->open($member, $operator));
            $db->exec("UPDATE payments SET payment_date = (CURRENT_TIMESTAMP AT TIME ZONE 'UTC')::date + 1");
            $this->reject(fn () => $visits->open($member, $operator));
            $db->exec("UPDATE payments SET payment_date = (CURRENT_TIMESTAMP AT TIME ZONE 'UTC')::date");
            $db->exec("UPDATE members SET status = 'inactive'");
            $this->reject(fn () => $visits->open($member, $operator));
            $db->exec("UPDATE members SET status = 'active'");
            self::assertTrue($visits->searchMembers('asistencia')[0]['eligible']);
            $first = $visits->open($member, $operator);
            $this->reject(fn () => $visits->open($member, $operator));
            self::assertTrue($visits->close($first, $operator));
            $second = $visits->open($member, $operator);
            self::assertFalse($visits->close($first, $operator));
            $today = (string) $db->query("SELECT (CURRENT_TIMESTAMP AT TIME ZONE 'UTC')::date")->fetchColumn();
            $history = $visits->history($member, $today, $today);
            self::assertCount(2, $history);
            self::assertSame($second, $history[0]['id']);
            self::assertSame('recepcion', $history[0]['entry_operator']);
            self::assertSame('recepcion', $history[1]['exit_operator']);
            self::assertNotNull($history[1]['exited_at']);
            self::assertNull($history[0]['exited_at']);
            self::assertSame([], $visits->history($member, '2000-01-01', '2000-01-01'));
            self::assertSame($member, $visits->searchMembers('asistencia')[0]['id']);
            self::assertTrue($visits->close($second, $operator));
            $this->checkCompetingEntries($db, $schema, $member, $operator);
        } finally {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            $db->exec('RESET search_path');
            $db->exec('DROP SCHEMA ' . $schema . ' CASCADE');
        }
    }

    private function reject(Closure $operation): void
    {
        try {
            $operation();
            self::fail('La entrada debía rechazarse.');
        } catch (DomainException $error) {
            self::assertNotSame('', $error->getMessage());
        }
    }

    private function checkCompetingEntries(PDO $first, string $schema, int $member, int $staff): void
    {
        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $port = getenv('DB_PORT') ?: '5432';
        $name = getenv('DB_NAME') ?: 'gimnasio_db';
        $second = new PDO("pgsql:host=$host;port=$port;dbname=$name", getenv('DB_USER'), getenv('DB_PASSWORD'), [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
        $second->exec('SET search_path TO ' . $schema);
        $second->exec("SET lock_timeout TO '250ms'");
        $sql = 'INSERT INTO access_visits (member_id, entered_by) VALUES (:member, :staff)';
        $data = ['member' => $member, 'staff' => $staff];
        $first->beginTransaction();
        $first->prepare($sql)->execute($data);
        try {
            $second->prepare($sql)->execute($data);
            self::fail('La segunda entrada debía esperar a la primera transacción.');
        } catch (PDOException $error) {
            self::assertSame('55P03', $error->getCode());
        }
        $first->commit();
        try {
            $second->prepare($sql)->execute($data);
            self::fail('No se puede guardar una segunda visita abierta.');
        } catch (PDOException $error) {
            self::assertSame('23505', $error->getCode());
        }
    }
}
