<?php

namespace App;

use PDOException;

use function abortRequest;
use function redirectTo;
use function validId;

final class ServiceController
{
    private const TEXT_LIMITS = ['name' => 120, 'category' => 80, 'description' => 1000];
    private const QUERY_LIMIT = 120;
    private const STATUSES = ['' => 'Todos los estados', 'active' => 'Activo', 'inactive' => 'Inactivo'];

    private GymService $model;

    public function __construct()
    {
        $this->model = new GymService();
    }

    public function index(): void
    {
        $q = $_GET['q'] ?? '';
        $category = $_GET['category'] ?? '';
        $status = $_GET['status'] ?? '';
        $statuses = self::STATUSES;
        $queryLimit = self::QUERY_LIMIT;
        if (
            !is_string($q) || preg_match('/\A[^\x00]{0,' . $queryLimit . '}\z/u', $q) !== 1
            || !is_string($category) || preg_match('/\A[^\x00]{0,80}\z/u', $category) !== 1
            || !is_string($status) || !isset($statuses[$status])
        ) {
            abortRequest(422, 'Los filtros contienen un valor inválido.');
        }

        $services = $this->model->search($q, $category, $status);
        $categories = $this->model->categories();
        if ($category !== '' && !in_array($category, $categories, true)) {
            $categories[] = $category;
        }

        require __DIR__ . '/../views/services/index.php';
    }

    public function show(): void
    {
        $id = (int) $_GET['id'];
        $service = $this->find($id);
        require __DIR__ . '/../views/services/show.php';
    }

    public function create(): void
    {
        $this->showForm();
    }

    public function store(): void
    {
        $this->save();
    }

    public function edit(): void
    {
        $id = (int) $_GET['id'];
        $this->showForm($id, $this->find($id));
    }

    public function update(): void
    {
        $id = (int) $_POST['id'];
        $this->find($id);
        $this->save($id);
    }

    public function toggle(): void
    {
        $id = (int) $_POST['id'];
        $state = $_POST['is_active'] ?? null;
        if ($state !== '1' && $state !== '0') {
            abortRequest(422, 'Selecciona un estado válido para el servicio.');
        }

        $active = $state === '1';
        if (!$this->model->setActive($id, $active)) {
            abortRequest(404, 'El servicio no existe.');
        }

        redirectTo('controller=service&success=' . ($active ? 'activated' : 'deactivated'));
    }

    /** @return array<string, mixed> */
    private function find(int $id): array
    {
        $service = $this->model->find($id);
        if ($service === false) {
            abortRequest(404, 'El servicio no existe.');
        }

        return $service;
    }

    private function save(?int $id = null): void
    {
        $values = [];
        foreach (['name', 'category', 'description', 'price', 'duration_minutes'] as $field) {
            $value = $_POST[$field] ?? '';
            if (!is_string($value)) {
                abortRequest(422, 'El formulario contiene un valor inválido.');
            }

            $values[$field] = $value;
        }
        $data = array_map(static fn (string $value): string => trim($value, " \t\n\r\v\f"), $values);
        $errors = $this->validate($data);
        if ($errors !== []) {
            $this->showForm($id, $values, $errors);
            return;
        }

        $data['description'] = $data['description'] === '' ? null : $data['description'];
        $data['price'] = $data['price'] === '' ? null : str_replace(',', '.', $data['price']);
        $data['duration_minutes'] = $data['duration_minutes'] === '' ? null : (int) $data['duration_minutes'];

        try {
            if ($id === null) {
                $id = $this->model->create($data);
                $result = 'created';
            } else {
                if (!$this->model->update($id, $data)) {
                    abortRequest(404, 'El servicio no existe.');
                }
                $result = 'updated';
            }
        } catch (PDOException $error) {
            if ($error->getCode() !== '23505') {
                throw $error;
            }

            $this->showForm($id, $values, ['name' => 'Ya existe un servicio con ese nombre.']);
            return;
        }

        redirectTo('controller=service&action=show&id=' . $id . '&success=' . $result);
    }

    /**
     * @param array<string, string> $values
     * @return array<string, string>
     */
    private function validate(array $values): array
    {
        $errors = [];
        $textErrors = [
            'name' => 'Ingresa un nombre de hasta 120 caracteres.',
            'category' => 'Ingresa una categoría de hasta 80 caracteres.',
            'description' => 'Ingresa una descripción válida de hasta 1000 caracteres.',
        ];
        foreach (self::TEXT_LIMITS as $field => $max) {
            $min = $field === 'description' ? 0 : 1;
            if (preg_match('/\A[^\x00]{' . $min . ',' . $max . '}\z/u', $values[$field]) !== 1) {
                $errors[$field] = $textErrors[$field];
            }
        }

        $price = $values['price'];
        if ($price !== '' && preg_match('/\A0*[0-9]{1,8}(?:[.,][0-9]{1,2})?\z/', $price) !== 1) {
            $errors['price'] = 'Ingresa un precio entre 0 y 99 999 999,99 con hasta dos decimales.';
        }

        $duration = $values['duration_minutes'];
        if ($duration !== '' && !validId($duration)) {
            $errors['duration_minutes'] = 'Ingresa una duración entera entre 1 y 2147483647 minutos.';
        }

        return $errors;
    }

    /**
     * @param array<string, mixed> $values
     * @param array<string, string> $errors
     */
    private function showForm(?int $id = null, array $values = [], array $errors = []): void
    {
        if ($errors !== []) {
            http_response_code(422);
        }

        $limits = self::TEXT_LIMITS;
        require __DIR__ . '/../views/services/form.php';
    }
}
