<?php

namespace App;

class ClassController
{
    private ClassModel $model;
    private Instructor $instructorModel;

    public function __construct()
    {
        $this->model = new ClassModel();
        $this->instructorModel = new Instructor();
    }

    public function index(): void
    {
        $classes = $this->model->getAll();
        require __DIR__ . '/../views/classes/index.php';
    }

    public function create(): void
    {
        $this->showForm();
    }

    public function store(): void
    {
        $values = array_map(static fn (string $value): string => trim($value, " \t\n\r\v\f"), $_POST);
        $errors = $this->validate($values);

        if ($errors !== []) {
            $this->showForm(values: $values, errors: $errors);
            return;
        }

        $data = $values;
        unset($data['instructor']);
        $data['instructor_id'] = ($values['instructor_id'] ?? '') === '' ? null : (int) $values['instructor_id'];
        $this->model->create($data);
        redirectTo('controller=class&success=created');
    }

    public function edit(): void
    {
        $this->showForm((int) $_GET['id']);
    }

    public function update(): void
    {
        $id = (int) $_POST['id'];
        $values = array_map(static fn (string $value): string => trim($value, " \t\n\r\v\f"), $_POST);
        $errors = $this->validate($values);

        if ($errors !== []) {
            $this->showForm($id, $values, $errors);
            return;
        }

        $data = $values;
        unset($data['instructor']);
        $data['instructor_id'] = ($values['instructor_id'] ?? '') === '' ? null : (int) $values['instructor_id'];
        if (!$this->model->update($id, $data)) {
            abortRequest(404, 'La clase no existe.');
        }

        redirectTo('controller=class&success=updated');
    }

    public function delete(): void
    {
        if (!$this->model->delete((int) $_POST['id'])) {
            abortRequest(404, 'La clase no existe.');
        }

        redirectTo('controller=class&success=deleted');
    }

    /**
     * @param array<string, string> $values
     * @param array<string, string> $errors
     */
    private function showForm(?int $id = null, array $values = [], array $errors = []): void
    {
        $record = [];
        if ($id !== null) {
            $record = $this->model->getById($id);
            if ($record === false) {
                abortRequest(404, 'La clase no existe.');
            }
        }

        if ($errors !== []) {
            http_response_code(422);
        }

        $instructors = $this->instructorModel->getAll();
        $values += $record;
        if ($id === null) {
            require __DIR__ . '/../views/classes/create.php';
        } else {
            require __DIR__ . '/../views/classes/edit.php';
        }
    }

    /**
     * @param array<string, string> $values
     * @return array<string, string>
     */
    private function validate(array $values): array
    {
        $errors = [];

        if (preg_match('/\A[^\x00]{1,100}\z/u', $values['name'] ?? '') !== 1) {
            $errors['name'] = 'Ingresa un nombre de hasta 100 caracteres.';
        }

        $instructorId = $values['instructor_id'] ?? '';
        if (
            $instructorId !== ''
            && (!validId($instructorId) || $this->instructorModel->getById((int) $instructorId) === false)
        ) {
            $errors['instructor_id'] = 'Selecciona un instructor registrado.';
        }

        if (preg_match('/\A(?:[01][0-9]|2[0-3]):[0-5][0-9](?::[0-5][0-9])?\z/', $values['schedule_time'] ?? '') !== 1) {
            $errors['schedule_time'] = 'Ingresa un horario válido.';
        }

        if (preg_match('/\A[^\x00]{1,50}\z/u', $values['schedule_days'] ?? '') !== 1) {
            $errors['schedule_days'] = 'Ingresa los días de la semana en hasta 50 caracteres.';
        }

        if (!validId($values['capacity'] ?? null)) {
            $errors['capacity'] = 'Ingresa una capacidad entera entre 1 y 2147483647.';
        }

        if (preg_match('/\A[^\x00]*\z/u', $values['description'] ?? '') !== 1) {
            $errors['description'] = 'Ingresa una descripción válida.';
        }

        return $errors;
    }
}
