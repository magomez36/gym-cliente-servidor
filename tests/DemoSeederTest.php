<?php

use App\Database;
use App\Product;
use App\StaffUser;
use PHPUnit\Framework\TestCase;

final class DemoSeederTest extends TestCase
{
    public function testCliRequiresBothDemoGuards(): void
    {
        foreach ([['0', 'pulso_demo'], ['1', 'pulso']] as [$flag, $database]) {
            $process = proc_open(
                [PHP_BINARY, __DIR__ . '/../bin/seed-demo.php', 'operador-demo'],
                [1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
                $pipes,
                null,
                ['PULSO_DEMO' => $flag, 'DB_NAME' => $database] + getenv()
            );
            self::assertIsResource($process);
            $output = stream_get_contents($pipes[1]);
            $error = stream_get_contents($pipes[2]);
            fclose($pipes[1]);
            fclose($pipes[2]);
            self::assertSame(1, proc_close($process));
            self::assertSame('', $output);
            self::assertStringContainsString('PULSO_DEMO=1', $error);
            self::assertStringContainsString('_demo', $error);
        }
    }

    public function testSeedRollsBackAndPreservesExistingInventoryOnRetry(): void
    {
        $seedDemoInventory = require __DIR__ . '/../bin/seed-demo.php';

        $db = Database::getInstance()->getConnection();
        $schema = 'test_demo_seed_' . bin2hex(random_bytes(6));
        $db->exec('CREATE SCHEMA ' . $schema);
        $db->exec('SET search_path TO ' . $schema);
        try {
            $sql = file_get_contents(__DIR__ . '/../database/schema.sql');
            self::assertIsString($sql);
            $db->exec($sql);
            $users = new StaffUser();
            $users->create('operador-demo', password_hash('Clave de prueba', PASSWORD_DEFAULT));
            $staff = $users->authenticate('operador-demo', 'Clave de prueba');
            self::assertIsInt($staff);
            $products = new Product();
            $existingId = $products->create([
                'sku' => 'PROPIO-1',
                'name' => 'Producto existente',
                'category' => 'Accesorios',
                'price' => '7.25',
                'minimum_stock' => 2,
            ]);
            $existing = $products->find($existingId);

            $db->exec("ALTER TABLE product_movements ADD CONSTRAINT reject_adjustment CHECK (kind <> 'adjustment')");
            try {
                $seedDemoInventory($db, 'operador-demo');
                self::fail('El ajuste debía provocar la reversión de toda la carga.');
            } catch (PDOException $error) {
                self::assertSame('23514', $error->getCode());
            }
            self::assertSame([$existing], $products->search('', '', false));
            self::assertSame(0, $db->query('SELECT count(*) FROM product_movements')->fetchColumn());
            self::assertSame(0, $db->query('SELECT count(*) FROM members')->fetchColumn());
            self::assertSame(0, $db->query('SELECT count(*) FROM access_visits')->fetchColumn());
            $db->exec('ALTER TABLE product_movements DROP CONSTRAINT reject_adjustment');

            self::assertSame(25, $seedDemoInventory($db, 'operador-demo'));
            $counts = [
                'members' => 40,
                'instructors' => 8,
                'classes' => 12,
                'payments' => 80,
                'services' => 10,
                'lockers' => 30,
                'locker_assignments' => 12,
                'exercises' => 35,
                'routines' => 10,
                'routine_items' => 30,
                'routine_members' => 40,
                'diet_plans' => 8,
                'diet_items' => 56,
                'diet_members' => 40,
                'access_visits' => 150,
                'products' => 26,
                'product_movements' => 60,
            ];
            foreach ($counts as $table => $count) {
                self::assertSame($count, $db->query("SELECT count(*) FROM $table")->fetchColumn(), $table);
            }
            self::assertSame($existing, $products->find($existingId));
            self::assertSame(3, $db->query('SELECT count(*) FROM access_visits WHERE exited_at IS NULL')->fetchColumn());
            $currentMemberships = $db->query(
                'SELECT count(DISTINCT p.member_id) FROM payments p
                 JOIN membership_types mt ON mt.id = p.membership_type_id
                 WHERE p.payment_date <= CURRENT_DATE AND p.payment_date + mt.duration_days > CURRENT_DATE'
            );
            self::assertSame(30, $currentMemberships->fetchColumn());
            $bottle = $products->search('demo-botella', '', false)[0];
            $history = $products->history($bottle['id']);
            self::assertSame(['adjustment', 'exit', 'entry'], array_column($history, 'kind'));
            self::assertSame('operador-demo', $history[0]['operator']);
            self::assertSame(0, $history[2]['stock_before']);
            self::assertSame($bottle['stock'], $history[0]['stock_after']);
            self::assertNotEmpty($products->search('demo-', '', true));

            $products->movement($bottle['id'], 'entry', 1, 'Reposición de prueba', $staff);
            $catalog = $products->search('', '', false);
            $history = $products->history($bottle['id']);
            $movementCount = $db->query('SELECT count(*) FROM product_movements')->fetchColumn();
            self::assertSame(0, $seedDemoInventory($db, 'operador-demo'));
            self::assertSame($catalog, $products->search('', '', false));
            self::assertSame($history, $products->history($bottle['id']));
            self::assertSame($movementCount, $db->query('SELECT count(*) FROM product_movements')->fetchColumn());
            unset($counts['product_movements']);
            foreach ($counts as $table => $count) {
                self::assertSame($count, $db->query("SELECT count(*) FROM $table")->fetchColumn(), $table);
            }
        } finally {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            $db->exec('RESET search_path');
            $db->exec('DROP SCHEMA ' . $schema . ' CASCADE');
        }
    }
}
