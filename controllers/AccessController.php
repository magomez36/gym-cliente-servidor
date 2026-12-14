<?php

namespace App;

use DomainException;

final class AccessController
{
    private AccessVisit $visits;

    public function __construct()
    {
        $this->visits = new AccessVisit();
    }

    public function index(): void
    {
        $this->showPage();
    }

    public function checkIn(): void
    {
        $id = $_POST['member_id'] ?? null;
        if (!validId($id)) {
            abortRequest(422, 'Selecciona un miembro válido.');
        }

        try {
            $this->visits->open((int) $id, (int) $_SESSION['staff']);
        } catch (DomainException $error) {
            $this->showPage($error->getMessage(), 409);
            return;
        }
        redirectTo('controller=access&member_id=' . (int) $id . '&success=checkin');
    }

    public function checkOut(): void
    {
        $id = $_POST['visit_id'] ?? null;
        if (!validId($id)) {
            abortRequest(422, 'Selecciona una visita válida.');
        }

        if (!$this->visits->close((int) $id, (int) $_SESSION['staff'])) {
            $this->showPage('La visita indicada ya no está abierta.', 409);
            return;
        }
        redirectTo('controller=access&success=checkout');
    }

    private function showPage(string $error = '', int $status = 200): void
    {
        $q = $_GET['q'] ?? '';
        $from = $_GET['from'] ?? '';
        $to = $_GET['to'] ?? '';
        $member = $_GET['member_id'] ?? '';

        if (
            !is_string($q) || preg_match('/\A[^\x00]{0,120}\z/u', $q) !== 1
            || !is_string($from) || ($from !== '' && !validDate($from))
            || !is_string($to) || ($to !== '' && !validDate($to))
            || ($from !== '' && $to !== '' && $from > $to)
            || !is_string($member) || ($member !== '' && !validId($member))
        ) {
            abortRequest(422, 'Revisa la búsqueda, el miembro y el rango de fechas.');
        }

        $q = trim($q);
        $memberId = $member === '' ? null : (int) $member;
        $members = (new Member())->getAll();
        $results = $this->visits->searchMembers($q);
        $history = $this->visits->history($memberId, $from, $to);
        http_response_code($status);
        require __DIR__ . '/../views/access/index.php';
    }
}
