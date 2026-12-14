<?php

use App\Database;
use App\Locker;
use App\Member;
use PHPUnit\Framework\TestCase;

final class LockerTest extends TestCase
{
    public function testLockerLifecycleAndAssignmentConflicts(): void
    {
        $db = Database::getInstance()->getConnection();
        $schema = 'test_lockers_' . bin2hex(random_bytes(6));
        $db->exec('CREATE SCHEMA ' . $schema);
        $db->exec('SET search_path TO ' . $schema);
        try {
            $sql = file_get_contents(__DIR__ . '/../database/schema.sql');
            self::assertIsString($sql);
            $db->exec($sql);
            $members = new Member();
            $first = $members->create([
                'name' => 'Miembro de prueba',
                'email' => 'primero@example.test',
                'registration_date' => '2026-01-05',
            ]);
            $second = $members->create([
                'name' => 'Segundo miembro',
                'email' => 'segundo@example.test',
                'registration_date' => '2026-01-05',
            ]);
            $lockers = new Locker();
            $a = $lockers->create('A-01');
            $b = $lockers->create('A-02');

            $lockers->assign($a, $first);
            $current = $lockers->find($a);
            self::assertIsArray($current);
            self::assertSame('occupied', $current['status']);
            $firstAssignment = $current['assignment_id'];
            $this->assertRejected(fn () => $lockers->assign($a, $second));
            $this->assertRejected(fn () => $lockers->assign($b, $first));
            $this->assertRejected(fn () => $lockers->setMaintenance($a, true));

            $lockers->release($a, $firstAssignment);
            self::assertSame('available', $lockers->find($a)['status']);
            self::assertNotNull($lockers->history($a)[0]['released_at']);
            $this->assertRejected(fn () => $lockers->release($a, $firstAssignment));

            $lockers->setMaintenance($a, true);
            self::assertSame($a, $lockers->search('A-01', 'maintenance')[0]['id']);
            $this->assertRejected(fn () => $lockers->assign($a, $second));
            $lockers->setMaintenance($a, false);
            $lockers->assign($a, $second);
            $this->assertRejected(fn () => $lockers->release($a, $firstAssignment));
            $detail = $lockers->detail($a);
            self::assertIsArray($detail);
            self::assertSame('occupied', $detail['locker']['status']);
            self::assertSame('Segundo miembro', $detail['locker']['member_name']);
            self::assertCount(2, $detail['history']);
            self::assertNull($detail['history'][0]['released_at']);
        } finally {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            $db->exec('RESET search_path');
            $db->exec('DROP SCHEMA ' . $schema . ' CASCADE');
        }
    }

    private function assertRejected(Closure $operation): void
    {
        try {
            $operation();
            self::fail('La operación incompatible debía rechazarse.');
        } catch (DomainException $error) {
            self::assertNotSame('', $error->getMessage());
        }
    }
}
