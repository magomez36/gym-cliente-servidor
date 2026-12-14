<?php

use App\Database;
use App\Diet;
use App\Member;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class DietTest extends TestCase
{
    public function testWeeklyPlanCanBeEditedAndAssigned(): void
    {
        $db = Database::getInstance()->getConnection();
        $db->beginTransaction();
        try {
            $tag = bin2hex(random_bytes(5));
            $model = new Diet();
            $plan = $model->create('Alimentación ' . $tag, 'Plan semanal');
            $members = new Member();
            $member = $members->create([
                'name' => 'Miembro de prueba',
                'email' => $tag . '@example.test',
                'registration_date' => '2026-01-05',
            ]);
            $row = [
                'day_of_week' => 7,
                'meal' => 'dinner',
                'food' => 'Arroz',
                'quantity' => '80.50',
                'unit' => 'g',
                'notes' => 'Cocido',
            ];
            self::assertFalse($model->assign($plan, $member));
            self::assertTrue($model->saveItem($plan, null, $row));
            $item = $model->items($plan)[0];
            self::assertSame('80.50', $item['quantity']);
            self::assertTrue($model->saveItem($plan, $item['id'], ['day_of_week' => 1, 'meal' => 'lunch'] + $row));
            self::assertSame('lunch', $model->items($plan)[0]['meal']);
            self::assertSame(1, $model->items($plan)[0]['day_of_week']);
            self::assertTrue($model->saveItem($plan, null, ['meal' => 'dinner', 'day_of_week' => 1] + $row));
            self::assertTrue($model->saveItem($plan, null, ['meal' => 'breakfast', 'day_of_week' => 1] + $row));
            self::assertTrue($model->saveItem($plan, null, ['meal' => 'lunch', 'day_of_week' => 1, 'food' => 'Pera'] + $row));
            self::assertSame(['breakfast', 'lunch', 'lunch', 'dinner'], array_column($model->items($plan), 'meal'));
            self::assertSame(['Arroz', 'Arroz', 'Pera', 'Arroz'], array_column($model->items($plan), 'food'));
            self::assertTrue($model->update($plan, 'Plan actualizado ' . $tag, 'Ajuste'));
            self::assertTrue($model->assign($plan, $member));
            self::assertFalse($model->assign($plan, $member));
            self::assertSame($plan, $model->assigned($member)[0]['id']);
            self::assertTrue($members->delete($member));
            self::assertSame([], $model->assigned($member));
            self::assertTrue($model->deleteItem($plan, $item['id']));
        } finally {
            $db->rollBack();
        }
    }

    #[DataProvider('invalidFoodRows')]
    public function testPersistenceRejectsInvalidFoodRows(string $field, string|int $value): void
    {
        $db = Database::getInstance()->getConnection();
        $db->beginTransaction();
        try {
            $model = new Diet();
            $plan = $model->create('Plan límites ' . bin2hex(random_bytes(6)), '');
            if ($field === 'quantity') {
                $this->expectException(InvalidArgumentException::class);
            } else {
                $this->expectExceptionCode('23514');
            }
            $model->saveItem($plan, null, [$field => $value] + [
                'day_of_week' => 1, 'meal' => 'breakfast', 'food' => 'Avena', 'quantity' => '30', 'unit' => 'g',
                'notes' => '',
            ]);
        } finally {
            $db->rollBack();
        }
    }

    public static function invalidFoodRows(): array
    {
        return [
            'cantidad cero' => ['quantity', '0'],
            'cantidad no numérica especial' => ['quantity', 'NaN'],
            'precisión excesiva' => ['quantity', '1.235'],
            'día fuera de rango' => ['day_of_week', 8],
            'comida desconocida' => ['meal', 'other'],
        ];
    }
}
