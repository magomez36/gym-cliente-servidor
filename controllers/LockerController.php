<?php

namespace App;

use DomainException;
use PDOException;

use function abortRequest;
use function redirectTo;
use function validId;

final class LockerController
{
    private const CODE_LIMIT = 40;
    private const QUERY_LIMIT = 120;
    private const STATUSES = [
        'available' => 'Disponible',
        'occupied' => 'Ocupado',
        'maintenance' => 'En mantenimiento',
    ];

    private Locker $model;

    public function __construct()
    {
        $this->model = new Locker();
    }

    public function index(): void
    {
        $this->showList();
    }

    public function show(): void
    {
        $this->showLocker($this->requireId($_GET['id'] ?? null));
    }

    public function store(): void
    {
        $code = $_POST['code'] ?? '';
        if (!is_string($code)) {
            abortRequest(422, 'El código del casillero no es válido.');
        }

        $normalizedCode = trim($code, " \t\n\r\v\f");
        if (preg_match('/\A[^\p{C}]{1,' . self::CODE_LIMIT . '}\z/u', $normalizedCode) !== 1) {
            $this->showList($code, 'Ingresa un código de hasta ' . self::CODE_LIMIT . ' caracteres.', 422);
            return;
        }

        try {
            $id = $this->model->create($normalizedCode);
        } catch (PDOException $error) {
            if ($error->getCode() !== '23505') {
                throw $error;
            }

            $this->showList($code, 'Ya existe un casillero con ese código.', 409);
            return;
        }

        redirectTo('controller=locker&action=show&id=' . $id . '&success=created');
    }

    public function assign(): void
    {
        $id = $this->requireId($_POST['id'] ?? null);
        $memberId = $_POST['member_id'] ?? null;
        if (!is_string($memberId) || !validId($memberId)) {
            $this->showLocker($id, 'Selecciona un miembro activo.', 422);
            return;
        }

        $memberId = (int) $memberId;
        $member = (new Member())->getById($memberId);
        if ($member === false || $member['status'] !== 'active') {
            $this->showLocker($id, 'Selecciona un miembro activo.', 422);
            return;
        }

        $this->changeLocker($id, fn () => $this->model->assign($id, $memberId), $memberId);
    }

    public function release(): void
    {
        $id = $this->requireId($_POST['id'] ?? null);
        $assignmentId = $_POST['assignment_id'] ?? null;
        if (!is_string($assignmentId) || !validId($assignmentId)) {
            $this->showLocker($id, 'Selecciona una asignación válida para liberar el casillero.', 422);
            return;
        }

        $assignmentId = (int) $assignmentId;
        $this->changeLocker($id, fn () => $this->model->release($id, $assignmentId));
    }

    public function maintenance(): void
    {
        $id = $this->requireId($_POST['id'] ?? null);
        $maintenance = $_POST['maintenance'] ?? null;
        if ($maintenance !== '1' && $maintenance !== '0') {
            $this->showLocker($id, 'Selecciona un estado de mantenimiento válido.', 422);
            return;
        }

        $this->changeLocker($id, fn () => $this->model->setMaintenance($id, $maintenance === '1'));
    }

    private function requireId(mixed $value): int
    {
        if (!is_string($value) || !validId($value)) {
            abortRequest(404, 'El casillero no existe.');
        }

        return (int) $value;
    }

    private function showList(string $code = '', string $formError = '', int $response = 200): void
    {
        $q = $_GET['q'] ?? '';
        $status = $_GET['status'] ?? '';
        $queryLimit = self::QUERY_LIMIT;
        $codeLimit = self::CODE_LIMIT;
        $statuses = self::STATUSES;
        if (
            !is_string($q) || preg_match('/\A[^\x00]{0,' . $queryLimit . '}\z/u', $q) !== 1
            || !is_string($status) || ($status !== '' && !isset($statuses[$status]))
        ) {
            abortRequest(422, 'Los filtros contienen un valor inválido.');
        }

        $lockers = $this->model->search($q, $status);
        http_response_code($response);
        require __DIR__ . '/../views/lockers/index.php';
    }

    private function showLocker(int $id, string $formError = '', int $response = 200, ?int $memberId = null): void
    {
        $detail = $this->model->detail($id);
        if ($detail === false) {
            abortRequest(404, 'El casillero no existe.');
        }

        ['locker' => $locker, 'history' => $history] = $detail;
        $members = [];
        if ($locker['status'] === 'available') {
            $members = array_filter(
                (new Member())->getAll(),
                static fn (array $member): bool => $member['status'] === 'active'
            );
        }

        $statuses = self::STATUSES;
        http_response_code($response);
        require __DIR__ . '/../views/lockers/show.php';
    }

    /** @param callable(): void $operation */
    private function changeLocker(int $id, callable $operation, ?int $memberId = null): void
    {
        try {
            $operation();
        } catch (DomainException $error) {
            $message = $error->getMessage() ?: 'El estado actual del casillero impide completar la operación.';
            $this->showLocker($id, $message, 409, $memberId);
            return;
        }

        redirectTo('controller=locker&action=show&id=' . $id . '&success=updated');
    }
}
