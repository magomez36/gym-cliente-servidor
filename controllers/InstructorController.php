<?php

namespace App;

class InstructorController
{
    private Instructor $model;

    public function __construct()
    {
        $this->model = new Instructor();
    }

    public function index(): void
    {
        $instructors = $this->model->getAll();
        require __DIR__ . '/../views/instructors/index.php';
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

        $this->model->create($values);
        redirectTo('controller=instructor&success=created');
    }

    public function edit(): void
    {
        $this->showForm((int) $_GET['id']);
    }

    public function update(): void
    {
        $id = (int) $_POST['id'];
        $values = array_map(static fn (string $value): string => trim($value, " \t\n\r\v\f"), $_POST);
        $errors = $this->validate($values, $id);

        if ($errors !== []) {
            $this->showForm($id, $values, $errors);
            return;
        }

        if (!$this->model->update($id, $values)) {
            abortRequest(404, 'El instructor no existe.');
        }

        redirectTo('controller=instructor&success=updated');
    }

    public function delete(): void
    {
        if (!$this->model->delete((int) $_POST['id'])) {
            abortRequest(404, 'El instructor no existe.');
        }

        redirectTo('controller=instructor&success=deleted');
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
                abortRequest(404, 'El instructor no existe.');
            }
        }

        if ($errors !== []) {
            http_response_code(422);
        }

        $values += $record;
        if ($id === null) {
            require __DIR__ . '/../views/instructors/create.php';
        } else {
            require __DIR__ . '/../views/instructors/edit.php';
        }
    }

    /**
     * @param array<string, string> $values
     * @return array<string, string>
     */
    private function validate(array $values, ?int $id = null): array
    {
        $errors = [];

        if (preg_match('/\A[^\x00]{1,100}\z/u', $values['name'] ?? '') !== 1) {
            $errors['name'] = 'Ingresa un nombre de hasta 100 caracteres.';
        }

        $email = $values['email'] ?? '';
        if (strlen($email) > 100 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] = 'Ingresa un correo electrónico válido de hasta 100 caracteres.';
        } elseif ($this->model->emailExists($email, $id)) {
            $errors['email'] = 'Este correo electrónico ya está registrado.';
        }

        if (preg_match('/\A[^\x00]{0,20}\z/u', $values['phone'] ?? '') !== 1) {
            $errors['phone'] = 'Ingresa un teléfono de hasta 20 caracteres.';
        }

        if (preg_match('/\A[^\x00]{0,100}\z/u', $values['specialization'] ?? '') !== 1) {
            $errors['specialization'] = 'Ingresa una especialidad de hasta 100 caracteres.';
        }

        if (!validDate($values['hire_date'] ?? null)) {
            $errors['hire_date'] = 'Ingresa una fecha de contratación válida.';
        }

        if ($id !== null && !in_array($values['status'] ?? '', ['active', 'inactive', 'suspended'], true)) {
            $errors['status'] = 'Selecciona un estado válido.';
        }

        return $errors;
    }
}
