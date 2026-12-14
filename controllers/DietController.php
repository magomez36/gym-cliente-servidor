<?php

namespace App;

use PDOException;

final class DietController
{
    private const DAYS = [1 => 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];
    private const MEALS = [
        'breakfast' => 'Desayuno',
        'lunch' => 'Almuerzo',
        'snack' => 'Refrigerio',
        'dinner' => 'Cena',
    ];

    private Diet $diet;
    private Member $members;

    public function __construct()
    {
        $this->diet = new Diet();
        $this->members = new Member();
    }

    public function index(): void
    {
        $this->showIndex();
    }

    public function show(): void
    {
        $this->showPlan((int) $_GET['id']);
    }

    public function store(): void
    {
        $this->savePlan();
    }

    public function update(): void
    {
        $this->savePlan((int) $_POST['id']);
    }

    public function saveDietItem(): void
    {
        $id = (int) $_POST['id'];
        $values = $this->input(['item_id', 'day_of_week', 'meal', 'food', 'quantity', 'unit', 'notes']);
        if ($values['item_id'] !== '' && !validId($values['item_id'])) {
            abortRequest(422, 'Selecciona una fila válida.');
        }
        $item = $values['item_id'] === '' ? null : (int) $values['item_id'];
        $amount = str_replace(',', '.', $values['quantity']);
        if (
            !isset(self::MEALS[$values['meal']])
            || preg_match('/\A[1-7]\z/', $values['day_of_week']) !== 1
            || !$this->textValid($values['food'], 1, 120)
            || !$this->textValid($values['unit'], 1, 30)
            || !$this->textValid($values['notes'], 0, 1000)
            || preg_match('/\A\d{1,6}(?:\.\d{1,2})?\z/', $amount) !== 1
            || (float) $amount <= 0
        ) {
            $error = 'Revisa día, comida, alimento, unidad y observaciones. '
                . 'La cantidad debe ser positiva, con hasta dos decimales.';
            $this->showPlan($id, 'item', $values, $error, 422);
            return;
        }

        $this->plan($id);
        $saved = $this->diet->saveItem($id, $item, [
            'day_of_week' => (int) $values['day_of_week'],
            'meal' => $values['meal'],
            'food' => $values['food'],
            'quantity' => $amount,
            'unit' => $values['unit'],
            'notes' => $values['notes'],
        ]);
        if (!$saved) {
            abortRequest(404, 'El alimento no pertenece a este plan.');
        }
        $this->backToPlan($id, $item === null ? 'created' : 'updated');
    }

    public function deleteDietItem(): void
    {
        $item = $_POST['item_id'] ?? null;
        if (!validId($item)) {
            abortRequest(422, 'Selecciona una fila válida.');
        }
        $id = (int) $_POST['id'];
        if (!$this->diet->deleteItem($id, (int) $item)) {
            abortRequest(404, 'El alimento no pertenece a este plan.');
        }
        $this->backToPlan($id, 'deleted');
    }

    public function assignDiet(): void
    {
        $id = (int) $_POST['id'];
        $values = $this->input(['member_id']);
        $member = $values['member_id'];
        if (!validId($member) || $this->members->getById((int) $member) === false) {
            $this->showPlan($id, 'assign', $values, 'Selecciona un miembro registrado.', 422);
            return;
        }

        if (!$this->diet->assign($id, (int) $member)) {
            $message = 'Añade un alimento al plan o selecciona un miembro al que aún no se le haya asignado.';
            $this->showPlan($id, 'assign', $values, $message, 409);
            return;
        }
        redirectTo('controller=diet&action=assigned&member_id=' . (int) $member . '&success=created');
    }

    public function assigned(): void
    {
        $id = $_GET['member_id'] ?? '';
        $member = null;
        $plans = [];
        if ($id !== '') {
            if (!is_string($id) || !validId($id)) {
                abortRequest(422, 'Selecciona un miembro válido.');
            }
            $member = $this->members->getById((int) $id);
            if ($member === false) {
                abortRequest(404, 'El miembro no existe.');
            }

            foreach ($this->diet->assigned((int) $id) as $plan) {
                $plans[] = $plan + ['week' => $this->week($plan['id'])];
            }
        }
        $members = $this->members->getAll();
        $days = self::DAYS;
        $meals = self::MEALS;
        require __DIR__ . '/../views/diets/assigned.php';
    }

    private function savePlan(?int $id = null): void
    {
        $values = $this->input(['name', 'notes']);
        $error = !$this->textValid($values['name'], 1, 120) || !$this->textValid($values['notes'], 0, 1000)
            ? 'Ingresa un nombre de hasta 120 caracteres y observaciones de hasta 1000 caracteres.'
            : '';
        $status = 422;

        if ($error === '') {
            try {
                if ($id === null) {
                    $newId = $this->diet->create($values['name'], $values['notes']);
                    $this->backToPlan($newId, 'created');
                }
                if (!$this->diet->update($id, $values['name'], $values['notes'])) {
                    abortRequest(404, 'El plan no existe.');
                }
                $this->backToPlan($id, 'updated');
            } catch (PDOException $exception) {
                if ($exception->getCode() !== '23505') {
                    throw $exception;
                }
                $error = 'Ya existe un plan con ese nombre.';
                $status = 409;
            }
        }

        if ($id === null) {
            $this->showIndex($values, $error, $status);
            return;
        }
        $this->showPlan($id, 'plan', $values, $error, $status);
    }

    /** @param list<string> $fields
     * @return array<string, string>
     */
    private function input(array $fields): array
    {
        $values = [];
        foreach ($fields as $field) {
            $value = $_POST[$field] ?? '';
            if (!is_string($value)) {
                abortRequest(422, 'El formulario contiene un valor inválido.');
            }
            $values[$field] = trim($value, " \t\r\n\v\f");
        }
        return $values;
    }

    private function textValid(string $value, int $min, int $max): bool
    {
        return preg_match('/\A[^\x00]{' . $min . ',' . $max . '}\z/u', $value) === 1;
    }

    /** @return array{id: int, name: string, notes: string} */
    private function plan(int $id): array
    {
        $plan = $this->diet->find($id);
        if ($plan === false) {
            abortRequest(404, 'El plan no existe.');
        }
        return $plan;
    }

    /** @return array<int, list<array<string, mixed>>> */
    private function week(int $id): array
    {
        $week = array_fill_keys(array_keys(self::DAYS), []);
        foreach ($this->diet->items($id) as $item) {
            $week[$item['day_of_week']][] = $item;
        }
        return $week;
    }

    /** @param array<string, string> $formData */
    private function showIndex(array $formData = [], string $error = '', int $status = 200): void
    {
        $plans = $this->diet->all();
        http_response_code($status);
        require __DIR__ . '/../views/diets/index.php';
    }

    /** @param array<string, string> $values */
    private function showPlan(
        int $id,
        string $form = '',
        array $values = [],
        string $error = '',
        int $status = 200
    ): void {
        $plan = $this->plan($id);
        $week = $this->week($id);
        $days = self::DAYS;
        $meals = self::MEALS;
        $members = $this->members->getAll();
        http_response_code($status);
        require __DIR__ . '/../views/diets/show.php';
    }

    private function backToPlan(int $id, string $result): never
    {
        redirectTo('controller=diet&action=show&id=' . $id . '&success=' . $result);
    }
}
