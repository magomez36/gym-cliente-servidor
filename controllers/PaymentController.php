<?php

namespace App;

class PaymentController
{
    private Payment $paymentModel;
    private Member $memberModel;

    public function __construct()
    {
        $this->paymentModel = new Payment();
        $this->memberModel = new Member();
    }

    public function index(): void
    {
        $payments = $this->paymentModel->getAll();
        require __DIR__ . '/../views/payments/index.php';
    }

    public function create(): void
    {
        $this->showForm();
    }

    public function store(): void
    {
        $values = array_map(static fn (string $value): string => trim($value, " \t\n\r\v\f"), $_POST);
        $values += ['payment_method' => 'cash'];
        $errors = $this->validate($values);

        if ($errors !== []) {
            http_response_code(422);
            $this->showForm($values, $errors);
            return;
        }

        $values['member_id'] = (int) $values['member_id'];
        $values['membership_type_id'] = (int) $values['membership_type_id'];
        $this->paymentModel->create($values);
        redirectTo('controller=payment&action=index&success=created');
    }

    /**
     * @param array<string, string> $values
     * @param array<string, string> $errors
     */
    private function showForm(array $values = [], array $errors = []): void
    {
        $members = $this->memberModel->getAll();
        $membershipTypes = $this->paymentModel->getMembershipTypes();
        require __DIR__ . '/../views/payments/create.php';
    }

    /**
     * @param array<string, string> $values
     * @return array<string, string>
     */
    private function validate(array $values): array
    {
        $errors = [];

        $memberId = $values['member_id'] ?? null;
        if (!validId($memberId) || $this->memberModel->getById((int) $memberId) === false) {
            $errors['member_id'] = 'Selecciona un miembro registrado.';
        }

        $typeId = $values['membership_type_id'] ?? null;
        if (!validId($typeId) || !$this->paymentModel->membershipTypeExists((int) $typeId)) {
            $errors['membership_type_id'] = 'Selecciona un tipo de membresía disponible.';
        }

        $amount = $values['amount'] ?? '';
        if (preg_match('/\A[0-9]{1,8}(?:\.[0-9]{1,2})?\z/', $amount) !== 1 || (float) $amount <= 0) {
            $errors['amount'] = 'Ingresa un monto positivo de hasta 99999999,99 con un máximo de dos decimales.';
        }

        if (!validDate($values['payment_date'] ?? null)) {
            $errors['payment_date'] = 'Ingresa una fecha de pago válida.';
        }

        if (!in_array($values['payment_method'], ['cash', 'card', 'transfer'], true)) {
            $errors['payment_method'] = 'Selecciona un método de pago válido.';
        }

        if (preg_match('/\A[^\x00]*\z/u', $values['notes'] ?? '') !== 1) {
            $errors['notes'] = 'Ingresa notas válidas.';
        }

        return $errors;
    }
}
