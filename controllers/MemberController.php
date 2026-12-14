<?php

namespace App;

use PDOException;

class MemberController
{
    private Member $model;

    public function __construct()
    {
        $this->model = new Member();
    }

    public function index(): void
    {
        $q = $_GET['q'] ?? '';
        $status = $_GET['status'] ?? '';
        $q = is_string($q) ? mb_substr(trim($q), 0, 100) : '';
        $status = is_string($status) && in_array($status, ['active', 'inactive', 'suspended'], true) ? $status : '';
        $members = $this->model->search($q, $status);
        $counts = $this->model->statusCounts();
        require __DIR__ . '/../views/members/index.php';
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
        redirectTo('controller=member&success=created');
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
            abortRequest(404, 'El miembro no existe.');
        }

        redirectTo('controller=member&success=updated');
    }

    public function delete(): void
    {
        try {
            $deleted = $this->model->delete((int) $_POST['id']);
        } catch (PDOException $error) {
            if (in_array($error->getCode(), ['23503', '23001'], true)) {
                abortRequest(
                    409,
                    'El miembro tiene registros asociados. Puedes cambiar su estado para conservar el historial.'
                );
            }

            throw $error;
        }

        if (!$deleted) {
            abortRequest(404, 'El miembro no existe.');
        }

        redirectTo('controller=member&success=deleted');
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
                abortRequest(404, 'El miembro no existe.');
            }
        }

        if ($errors !== []) {
            http_response_code(422);
        }

        $values += $record;
        if ($id === null) {
            require __DIR__ . '/../views/members/create.php';
        } else {
            require __DIR__ . '/../views/members/edit.php';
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

        if (!validDate($values['registration_date'] ?? null)) {
            $errors['registration_date'] = 'Ingresa una fecha de inscripción válida.';
        }

        if ($id !== null && !in_array($values['status'] ?? '', ['active', 'inactive', 'suspended'], true)) {
            $errors['status'] = 'Selecciona un estado válido.';
        }

        return $errors;
    }
}
