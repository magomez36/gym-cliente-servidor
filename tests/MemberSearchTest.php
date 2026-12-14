<?php

use App\Database;
use App\Member;
use PHPUnit\Framework\TestCase;

final class MemberSearchTest extends TestCase
{
    public function testSearchFiltersByTextAndStatusAndCountsByStatus(): void
    {
        $db = Database::getInstance()->getConnection();
        $db->beginTransaction();
        try {
            $members = new Member();
            $before = $members->statusCounts();
            $tag = 'busqueda' . bin2hex(random_bytes(4));
            $active = $members->create([
                'name' => 'Ágata ' . $tag,
                'email' => $tag . '.activa@example.test',
                'registration_date' => '2026-03-01',
            ]);
            $suspended = $members->create([
                'name' => 'Bruno Prueba',
                'email' => $tag . '.suspendido@example.test',
                'registration_date' => '2026-03-02',
            ]);
            $members->update($suspended, [
                'name' => 'Bruno Prueba',
                'email' => $tag . '.suspendido@example.test',
                'phone' => '',
                'registration_date' => '2026-03-02',
                'status' => 'suspended',
            ]);

            $ids = static fn (array $rows): array => array_map('intval', array_column($rows, 'id'));
            self::assertSame([$suspended, $active], $ids($members->search(strtoupper($tag), '')));
            self::assertSame([$active], $ids($members->search('ágata ' . $tag, '')));
            self::assertSame([$suspended], $ids($members->search($tag, 'suspended')));
            self::assertSame([], $members->search($tag, 'inactive'));
            self::assertSame([], $members->search("' OR 1=1 --", ''));

            $after = $members->statusCounts();
            self::assertSame(($before['active'] ?? 0) + 1, $after['active']);
            self::assertSame(($before['suspended'] ?? 0) + 1, $after['suspended']);
        } finally {
            $db->rollBack();
        }
    }
}
