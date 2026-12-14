<?php

namespace App;

use DomainException;
use PDOException;

use function abortRequest;
use function redirectTo;
use function validId;

final class RoutineController
{
    private const NAME_LIMIT = 120;
    private const TEXT_LIMIT = 1000;
    private const DAYS = [
        1 => 'Lunes',
        2 => 'Martes',
        3 => 'Miércoles',
        4 => 'Jueves',
        5 => 'Viernes',
        6 => 'Sábado',
        7 => 'Domingo',
    ];
    private const ITEM_NUMBERS = [
        'sets' => ['Series', 1, 100],
        'reps' => ['Repeticiones', 1, 1000],
        'rest_seconds' => ['Descanso en segundos', 0, 3600],
    ];

    private Routine $routines;
    private Exercise $exercises;
    private Member $members;

    public function __construct()
    {
        $this->routines = new Routine();
        $this->exercises = new Exercise();
        $this->members = new Member();
    }

    public function index(): void
    {
        $this->showIndex();
    }

    public function show(): void
    {
        $this->showRoutine($this->routineId($_GET['id'] ?? null));
    }

    public function assigned(): void
    {
        $value = $_GET['member_id'] ?? '';
        $member = null;
        $assignedRoutines = [];
        if ($value !== '') {
            if (!is_string($value) || !validId($value)) {
                abortRequest(422, 'Selecciona un miembro válido.');
            }

            $member = $this->members->getById((int) $value);
            if ($member === false) {
                abortRequest(404, 'El miembro no existe.');
            }

            $assignedRoutines = $this->routines->assigned((int) $value);
            foreach ($assignedRoutines as &$routine) {
                $routine['week'] = $this->week((int) $routine['id']);
            }
            unset($routine);
        }

        $days = self::DAYS;
        $members = $this->members->getAll();
        require __DIR__ . '/../views/routines/assigned.php';
    }

    public function store(): void
    {
        $values = $this->posted(['name', 'notes']);
        $error = $this->textError($values['name'], $values['notes'], 'las notas');
        if ($error !== '') {
            $this->showIndex('routine', $values, $error, 422);
            return;
        }

        try {
            $id = $this->routines->create($values['name'], $values['notes']);
        } catch (PDOException $error) {
            if ($error->getCode() !== '23505') {
                throw $error;
            }
            $this->showIndex('routine', $values, 'Ya existe una rutina con ese nombre.', 409);
            return;
        }

        $this->redirectToRoutine($id, 'created');
    }

    public function update(): void
    {
        $id = $this->routineId($_POST['id'] ?? null);
        $values = $this->posted(['name', 'notes']);
        $error = $this->textError($values['name'], $values['notes'], 'las notas');
        if ($error !== '') {
            $this->showRoutine($id, 'routine', $values, $error, 422);
            return;
        }

        try {
            $updated = $this->routines->update($id, $values['name'], $values['notes']);
        } catch (PDOException $error) {
            if ($error->getCode() !== '23505') {
                throw $error;
            }
            $this->showRoutine($id, 'routine', $values, 'Ya existe una rutina con ese nombre.', 409);
            return;
        }
        if (!$updated) {
            abortRequest(404, 'La rutina no existe.');
        }

        $this->redirectToRoutine($id, 'updated');
    }

    public function saveExercise(): void
    {
        $values = $this->posted(['exercise_id', 'name', 'instructions']);
        if ($values['exercise_id'] !== '' && !validId($values['exercise_id'])) {
            abortRequest(422, 'El identificador del ejercicio no es válido.');
        }
        $exerciseId = $values['exercise_id'] === '' ? null : (int) $values['exercise_id'];
        $error = $this->textError($values['name'], $values['instructions'], 'las indicaciones');
        if ($error !== '') {
            $this->showIndex('exercise', $values, $error, 422);
            return;
        }

        try {
            if ($exerciseId === null) {
                $this->exercises->create($values['name'], $values['instructions']);
            } elseif (!$this->exercises->update($exerciseId, $values['name'], $values['instructions'])) {
                abortRequest(404, 'El ejercicio no existe.');
            }
        } catch (PDOException $error) {
            if ($error->getCode() !== '23505') {
                throw $error;
            }
            $this->showIndex('exercise', $values, 'Ya existe un ejercicio con ese nombre.', 409);
            return;
        }

        $result = $exerciseId === null ? 'created' : 'updated';
        redirectTo('controller=routine&success=' . $result . '#exercise-catalog');
    }

    public function saveItem(): void
    {
        $id = $this->routineId($_POST['id'] ?? null);
        $fields = ['item_id', 'exercise_id', 'day_of_week', 'sets', 'reps', 'rest_seconds', 'notes'];
        $values = $this->posted($fields);
        if ($values['item_id'] !== '' && !validId($values['item_id'])) {
            abortRequest(422, 'El identificador de la fila no es válido.');
        }
        $itemId = $values['item_id'] === '' ? null : (int) $values['item_id'];
        $error = $this->itemError($values);
        if ($error !== '') {
            $this->showRoutine($id, 'item', $values, $error, 422);
            return;
        }

        $data = ['notes' => $values['notes']];
        foreach (['exercise_id', 'day_of_week', 'sets', 'reps', 'rest_seconds'] as $field) {
            $data[$field] = (int) $values[$field];
        }

        try {
            $saved = $this->routines->saveItem($id, $itemId, $data);
        } catch (PDOException $error) {
            if ($error->getCode() !== '23503') {
                throw $error;
            }
            $this->showRoutine($id, 'item', $values, 'Selecciona un ejercicio del catálogo.', 422);
            return;
        }
        if (!$saved) {
            $this->showRoutine($id, 'item', $values, 'No se encontró el ejercicio o la fila de esta rutina.', 404);
            return;
        }

        $this->redirectToRoutine($id, $itemId === null ? 'created' : 'updated');
    }

    public function deleteItem(): void
    {
        $id = $this->routineId($_POST['id'] ?? null);
        $itemId = $_POST['item_id'] ?? null;
        if (!is_string($itemId) || !validId($itemId)) {
            abortRequest(422, 'El identificador de la fila no es válido.');
        }
        if (!$this->routines->deleteItem($id, (int) $itemId)) {
            $this->showRoutine($id, 'delete', [], 'No se encontró esa fila en la rutina.', 404);
            return;
        }

        $this->redirectToRoutine($id, 'deleted');
    }

    public function assignRoutine(): void
    {
        $id = $this->routineId($_POST['id'] ?? null);
        $values = $this->posted(['member_id']);
        $memberId = $values['member_id'];
        if (!validId($memberId) || $this->members->getById((int) $memberId) === false) {
            $this->showRoutine($id, 'assign', $values, 'Selecciona un miembro registrado.', 422);
            return;
        }

        $message = 'Para asignar la rutina, añade un ejercicio y selecciona un miembro que aún no la tenga.';
        try {
            if ($this->routines->assign($id, (int) $memberId)) {
                redirectTo('controller=routine&action=assigned&member_id=' . (int) $memberId . '&success=created');
            }
        } catch (DomainException $error) {
            $message = $error->getMessage() ?: $message;
        } catch (PDOException $error) {
            if (!in_array($error->getCode(), ['23503', '23505'], true)) {
                throw $error;
            }
            $message = $error->getCode() === '23503'
                ? 'Selecciona un miembro registrado.' : 'El miembro ya tiene esta rutina.';
        }

        $this->showRoutine($id, 'assign', $values, $message, 409);
    }

    private function routineId(mixed $value): int
    {
        if (!is_string($value) || !validId($value)) {
            abortRequest(404, 'La rutina no existe.');
        }

        return (int) $value;
    }

    /** @param list<string> $fields
     * @return array<string, string>
     */
    private function posted(array $fields): array
    {
        $values = [];
        foreach ($fields as $field) {
            $value = $_POST[$field] ?? '';
            if (!is_string($value)) {
                abortRequest(422, 'El formulario contiene un valor inválido.');
            }
            $values[$field] = trim($value, " \t\n\r\v\f");
        }

        return $values;
    }

    private function textError(string $name, string $text, string $label): string
    {
        if (preg_match('/\A[^\x00]{1,' . self::NAME_LIMIT . '}\z/u', $name) !== 1) {
            return 'Ingresa un nombre de hasta ' . self::NAME_LIMIT . ' caracteres.';
        }
        if (preg_match('/\A[^\x00]{0,' . self::TEXT_LIMIT . '}\z/u', $text) !== 1) {
            return 'Revisa ' . $label . ': se permiten hasta ' . self::TEXT_LIMIT . ' caracteres.';
        }

        return '';
    }

    /** @param array<string, string> $values */
    private function itemError(array $values): string
    {
        if (!validId($values['exercise_id'])) {
            return 'Selecciona un ejercicio del catálogo.';
        }
        if (preg_match('/\A[1-7]\z/', $values['day_of_week']) !== 1) {
            return 'Selecciona un día de lunes a domingo.';
        }
        foreach (self::ITEM_NUMBERS as $field => [$label, $min, $max]) {
            $value = filter_var($values[$field], FILTER_VALIDATE_INT);
            if ($value === false || $value < $min || $value > $max) {
                return $label . ': ingresa un entero entre ' . $min . ' y ' . $max . '.';
            }
        }
        if (preg_match('/\A[^\x00]{0,' . self::TEXT_LIMIT . '}\z/u', $values['notes']) !== 1) {
            return 'Ingresa notas de hasta ' . self::TEXT_LIMIT . ' caracteres.';
        }

        return '';
    }

    /** @return array<int, list<array<string, mixed>>> */
    private function week(int $id): array
    {
        $week = array_fill_keys(array_keys(self::DAYS), []);
        foreach ($this->routines->items($id) as $item) {
            $week[$item['day_of_week']][] = $item;
        }

        return $week;
    }

    /** @param array<string, string> $values */
    private function showIndex(string $form = '', array $values = [], string $message = '', int $response = 200): void
    {
        $routines = $this->routines->all();
        $exercises = $this->exercises->all();
        $nameLimit = self::NAME_LIMIT;
        $textLimit = self::TEXT_LIMIT;
        http_response_code($response);
        require __DIR__ . '/../views/routines/index.php';
    }

    /** @param array<string, string> $values */
    private function showRoutine(
        int $id,
        string $form = '',
        array $values = [],
        string $message = '',
        int $response = 200
    ): void {
        $routine = $this->routines->find($id);
        if ($routine === false) {
            abortRequest(404, 'La rutina no existe.');
        }

        $week = $this->week($id);
        $exercises = $this->exercises->all();
        $members = $this->members->getAll();
        $days = self::DAYS;
        $nameLimit = self::NAME_LIMIT;
        $textLimit = self::TEXT_LIMIT;
        $itemNumbers = self::ITEM_NUMBERS;
        http_response_code($response);
        require __DIR__ . '/../views/routines/show.php';
    }

    private function redirectToRoutine(int $id, string $result): never
    {
        redirectTo('controller=routine&action=show&id=' . $id . '&success=' . $result);
    }
}
