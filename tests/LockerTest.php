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
            self::assertSame('occupied', $lockers->find($a)['status']);
            $this->assertRejected(fn () => $lockers->assign($a, $second));
            $this->assertRejected(fn () => $lockers->assign($b, $first));
            $this->assertRejected(fn () => $lockers->setMaintenance($a, true));

            $lockers->release($a);
            self::assertSame('available', $lockers->find($a)['status']);
            self::assertNotNull($lockers->history($a)[0]['released_at']);
            $this->assertRejected(fn () => $lockers->release($a));

            $lockers->setMaintenance($a, true);
            self::assertSame($a, $lockers->search('A-01', 'maintenance')[0]['id']);
            $this->assertRejected(fn () => $lockers->assign($a, $second));
            $lockers->setMaintenance($a, false);
            $lockers->assign($a, $second);
            self::assertCount(2, $lockers->history($a));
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
