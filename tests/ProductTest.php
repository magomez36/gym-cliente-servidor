<?php

use App\Dashboard;
use App\Database;
use App\Product;
use App\StaffUser;
use PHPUnit\Framework\TestCase;

final class ProductTest extends TestCase
{
    public function testMovementsMaintainAccurateStockAndDashboard(): void
    {
        $db = Database::getInstance()->getConnection();
        $schema = 'test_products_' . bin2hex(random_bytes(6));
        $db->exec('CREATE SCHEMA ' . $schema);
        $db->exec('SET search_path TO ' . $schema);
        try {
            $sql = file_get_contents(__DIR__ . '/../database/schema.sql');
            self::assertIsString($sql);
            $db->exec($sql);
            $users = new StaffUser();
            $password = 'Operador de prueba';
            $users->create('bodega', password_hash($password, PASSWORD_DEFAULT));
            $operator = $users->authenticate('bodega', $password);
            self::assertIsInt($operator);

            $products = new Product();
            $data = [
                'sku' => 'SUP-01',
                'name' => 'Botella',
                'category' => 'Accesorios',
                'price' => '9.50',
                'minimum_stock' => 5,
            ];
            $id = $products->create($data);
            self::assertSame(0, $products->find($id)['stock']);
            self::assertTrue($products->update($id, ['name' => 'Botella deportiva'] + $data));
            $products->movement($id, 'entry', 12, 'Compra', $operator);
            $products->movement($id, 'exit', 7, 'Entrega', $operator);
            self::assertSame($id, $products->search('sup-01', 'Accesorios', true)[0]['id']);
            self::assertSame(5, $products->find($id)['stock']);
            $this->reject(fn () => $products->movement($id, 'exit', 6, 'Sin stock suficiente', $operator));
            $this->reject(fn () => $products->movement($id, 'adjustment', 4, 'Conteo anterior', $operator, 12));
            self::assertCount(2, $products->history($id));
            $products->movement($id, 'adjustment', 2, 'Conteo físico', $operator, 5);
            $history = $products->history($id);
            self::assertCount(3, $history);
            self::assertSame(5, $history[0]['stock_before']);
            self::assertSame(2, $history[0]['stock_after']);
            self::assertSame('bodega', $history[0]['operator']);
            self::assertSame(2, $products->find($id)['stock']);
            $counts = (new Dashboard())->counts();
            self::assertSame(1, $counts['products']);
            self::assertSame(1, $counts['low_stock']);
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
            self::fail('El movimiento incompatible debía rechazarse.');
        } catch (DomainException $error) {
            self::assertNotSame('', $error->getMessage());
        }
    }
}
