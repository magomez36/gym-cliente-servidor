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
            try {
                $products->movement($id, 'entry', 1, 'Operador inexistente', 2147483647);
                self::fail('El movimiento sin operador debe revertirse.');
            } catch (PDOException $error) {
                self::assertSame('23503', $error->getCode());
            }
            self::assertSame(2, $products->find($id)['stock']);
            self::assertCount(3, $products->history($id));
            $counts = (new Dashboard())->counts();
            self::assertSame(1, $counts['products']);
            self::assertSame(1, $counts['low_stock']);

            $db->exec(<<<'SQL'
                INSERT INTO members (name, email) VALUES ('Miembro de prueba', 'dashboard@example.test');
                INSERT INTO membership_types (name, price, duration_days) VALUES ('Prueba', 25, 30);
                INSERT INTO payments (member_id, membership_type_id, amount, payment_date)
                SELECT m.id, t.id, amount, (CURRENT_TIMESTAMP AT TIME ZONE 'UTC')::date + day_offset
                FROM members m CROSS JOIN membership_types t
                CROSS JOIN (VALUES (25.75, 0), (9.50, 0), (999.00, 1)) AS fixture(amount, day_offset)
                WHERE t.name = 'Prueba';
                INSERT INTO access_visits (member_id, entered_by, entered_at)
                SELECT m.id, s.id, statement_timestamp()
                FROM members m CROSS JOIN staff_users s WHERE s.username = 'bodega';
                SQL);
            $dashboard = new Dashboard();
            $series = $dashboard->dailySeries();
            self::assertCount(7, $series);
            self::assertSame('0', $series[0]['income']);
            self::assertSame(0, $series[0]['visits']);
            self::assertSame('35.25', $series[6]['income']);
            self::assertSame(1, $series[6]['visits']);
            self::assertSame('35.25', $dashboard->summary()['monthly_income']);
            $activity = $dashboard->recentActivity();
            self::assertCount(6, $activity);
            self::assertContains('payment', array_column($activity, 'kind'));
            self::assertContains('visit', array_column($activity, 'kind'));
            self::assertContains('stock', array_column($activity, 'kind'));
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
