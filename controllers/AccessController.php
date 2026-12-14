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
        $filters = $this->filters();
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
        $this->redirectWithFilters('checkin', $filters + ['member_id' => (string) $id]);
    }

    public function checkOut(): void
    {
        $filters = $this->filters();
        $id = $_POST['visit_id'] ?? null;
        if (!validId($id)) {
            abortRequest(422, 'Selecciona una visita válida.');
        }

        if (!$this->visits->close((int) $id, (int) $_SESSION['staff'])) {
            $this->showPage('La visita indicada ya no está abierta.', 409);
            return;
        }
        $this->redirectWithFilters('checkout', $filters);
    }

    private function showPage(string $error = '', int $status = 200): void
    {
        $filters = $this->filters();
        $q = $filters['q'] ?? '';
        $from = $filters['from'] ?? '';
        $to = $filters['to'] ?? '';
        $memberId = isset($filters['member_id']) ? (int) $filters['member_id'] : null;
        $members = (new Member())->getAll();
        $results = $this->visits->searchMembers($q);
        $history = $this->visits->history($memberId, $from, $to);
        http_response_code($status);
        require __DIR__ . '/../views/access/index.php';
    }

    /** @return array<string, string> */
    private function filters(): array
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

        return array_filter(
            ['q' => trim($q), 'member_id' => $member, 'from' => $from, 'to' => $to],
            static fn (string $value): bool => $value !== ''
        );
    }

    /** @param array<string, string> $filters */
    private function redirectWithFilters(string $result, array $filters): never
    {
        $params = ['controller' => 'access', 'success' => $result] + $filters;
        redirectTo(http_build_query($params, '', '&', PHP_QUERY_RFC3986));
    }
}
