<?php

use App\Database;
use App\Exercise;
use App\Member;
use App\Routine;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class RoutineTest extends TestCase
{
    public function testWeeklyRoutineCanBeEditedAndAssigned(): void
    {
        $db = Database::getInstance()->getConnection();
        $db->beginTransaction();
        try {
            $tag = bin2hex(random_bytes(6));
            $moves = new Exercise();
            $exercise = $moves->create('Sentadilla ' . $tag, 'Mantén una postura estable');
            $plans = new Routine();
            $routine = $plans->create('Fuerza semanal ' . $tag, 'Trabajo progresivo');
            $member = (new Member())->create([
                'name' => 'Miembro de prueba',
                'email' => $tag . '@example.test',
                'registration_date' => '2026-01-05',
            ]);
            $item = [
                'exercise_id' => $exercise,
                'day_of_week' => 1,
                'sets' => 3,
                'reps' => 10,
                'rest_seconds' => 60,
                'notes' => 'Serie controlada',
            ];
            self::assertTrue($plans->saveItem($routine, null, $item));
            $day = $plans->items($routine)[0];
            self::assertSame(1, $day['day_of_week']);
            self::assertSame(60, $day['rest_seconds']);
            self::assertTrue($plans->saveItem($routine, $day['id'], ['day_of_week' => 7, 'reps' => 12] + $item));
            self::assertTrue($plans->update($routine, 'Fuerza actualizada ' . $tag, 'Notas editadas'));
            self::assertSame(7, $plans->items($routine)[0]['day_of_week']);
            self::assertSame(12, $plans->items($routine)[0]['reps']);
            self::assertTrue($plans->saveItem($routine, null, ['day_of_week' => 7, 'reps' => 4] + $item));
            self::assertSame([12, 4], array_column($plans->items($routine), 'reps'));
            $empty = $plans->create('Rutina vacía ' . $tag, '');
            self::assertFalse($plans->assign($empty, $member));
            self::assertFalse($plans->saveItem($empty, $day['id'], $item));
            self::assertFalse($plans->deleteItem($empty, $day['id']));
            self::assertTrue($plans->assign($routine, $member));
            self::assertFalse($plans->assign($routine, $member));
            self::assertSame($routine, $plans->assigned($member)[0]['id']);
            self::assertTrue($moves->update($exercise, 'Sentadilla asistida ' . $tag, 'Baja de forma controlada'));
            self::assertSame('Sentadilla asistida ' . $tag, $plans->items($routine)[0]['exercise_name']);
            self::assertTrue((new Member())->delete($member));
            self::assertSame([], $plans->assigned($member));
            self::assertCount(2, $plans->items($routine));
        } finally {
            $db->rollBack();
        }
    }

    #[DataProvider('invalidSessionValues')]
    public function testDatabaseRejectsInvalidSessionValues(string $field, int $value): void
    {
        $db = Database::getInstance()->getConnection();
        $db->beginTransaction();
        try {
            $tag = bin2hex(random_bytes(6));
            $exercise = (new Exercise())->create('Paso lateral ' . $tag, '');
            $plans = new Routine();
            $routine = $plans->create('Movilidad ' . $tag, '');
            $this->expectExceptionCode('23514');
            $plans->saveItem($routine, null, [$field => $value] + [
                'exercise_id' => $exercise,
                'day_of_week' => 1,
                'sets' => 3,
                'reps' => 10,
                'rest_seconds' => 0,
                'notes' => '',
            ]);
        } finally {
            $db->rollBack();
        }
    }

    public static function invalidSessionValues(): array
    {
        return [
            'día fuera de rango' => ['day_of_week', 8],
            'cero series' => ['sets', 0],
            'cero repeticiones' => ['reps', 0],
            'descanso negativo' => ['rest_seconds', -1],
        ];
    }
}
