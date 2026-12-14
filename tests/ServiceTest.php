<?php

use App\Database;
use App\GymService;
use PHPUnit\Framework\TestCase;

final class ServiceTest extends TestCase
{
    public function testCatalogCanBeMaintainedAndFiltered(): void
    {
        $db = Database::getInstance()->getConnection();
        $db->beginTransaction();
        try {
            $catalog = new GymService();
            $category = 'Recuperación ' . bin2hex(random_bytes(5));
            $data = [
                'name' => 'Estiramiento asistido ' . bin2hex(random_bytes(4)),
                'category' => $category,
                'description' => 'Sesión individual',
                'price' => '14.50',
                'duration_minutes' => 25,
            ];
            $id = $catalog->create($data);
            self::assertSame($id, $catalog->search('asistido', $category, 'active')[0]['id']);
            self::assertSame([], $catalog->search('%', $category, 'active'));
            self::assertSame('14.50', $catalog->find($id)['price']);
            $data['price'] = null;
            self::assertTrue($catalog->update($id, $data));
            self::assertNull($catalog->find($id)['price']);
            self::assertTrue($catalog->setActive($id, false));
            self::assertSame([], $catalog->search('', $category, 'active'));
            self::assertSame($id, $catalog->search('', $category, 'inactive')[0]['id']);
            self::assertTrue($catalog->setActive($id, true));
            self::assertSame($id, $catalog->search('', $category, 'active')[0]['id']);
        } finally {
            $db->rollBack();
        }
    }

    public function testServiceNameIsUniqueRegardlessOfCapitalization(): void
    {
        $db = Database::getInstance()->getConnection();
        $db->beginTransaction();
        try {
            $catalog = new GymService();
            $name = 'Masaje ' . bin2hex(random_bytes(4));
            $data = [
                'category' => 'Recuperación',
                'description' => null,
                'price' => '0.00',
                'duration_minutes' => null,
            ];
            $catalog->create(['name' => $name] + $data);
            $this->expectExceptionCode('23505');
            $catalog->create(['name' => strtoupper($name)] + $data);
        } finally {
            $db->rollBack();
        }
    }
}
