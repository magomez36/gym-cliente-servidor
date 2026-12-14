<?php
$utc = new DateTimeZone('UTC');
$inUtc = static fn (string $value): DateTimeImmutable => (new DateTimeImmutable($value, $utc))->setTimezone($utc);
$blockedReasons = [
    'active' => 'Sin membresía vigente',
    'inactive' => 'Miembro inactivo',
    'suspended' => 'Miembro suspendido',
];
$searchFilter = $q === '' ? [] : ['q' => $q];
$historyFilters = array_filter(
    ['member_id' => $memberId, 'from' => $from, 'to' => $to],
    static fn (string|int|null $value): bool => $value !== '' && $value !== null,
);
$accessUrl = static fn (array $parameters = []): string =>
    '/index.php?' . http_build_query(['controller' => 'access'] + $parameters, '', '&', PHP_QUERY_RFC3986);
$checkInUrl = $accessUrl(['action' => 'checkIn'] + $searchFilter + $historyFilters);
$checkOutUrl = $accessUrl(['action' => 'checkOut'] + $searchFilter + $historyFilters);
$feedbackText = match ($_GET['success'] ?? '') {
    'checkin' => 'Entrada registrada.',
    'checkout' => 'Salida registrada.',
    default => '',
};
require __DIR__ . '/../layouts/header.php';
?>

<h2>Accesos</h2>
<?php if ($error !== '') : ?>
    <p class="alert alert-error" role="alert" tabindex="-1" autofocus><?= e($error) ?></p>
<?php elseif ($feedbackText !== '') : ?>
    <p class="alert alert-success" role="status"><?= e($feedbackText) ?></p>
<?php endif; ?>

<h3 id="access-search-heading">Buscar miembros</h3>
<form method="get" action="/index.php" class="form" aria-labelledby="access-search-heading">
    <input type="hidden" name="controller" value="access">
    <?php foreach ($historyFilters as $field => $value) : ?>
        <input type="hidden" name="<?= e($field) ?>" value="<?= e($value) ?>">
    <?php endforeach; ?>
    <div class="form-group">
        <label for="access-query">Nombre o correo electrónico</label>
        <input type="search" id="access-query" name="q" maxlength="120" value="<?= e($q) ?>">
    </div>
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Buscar miembros</button>
    </div>
</form>

<?php if ($results === []) : ?>
    <p><?= $q === '' ? 'Ingresa un nombre o correo para buscar.' : 'No se encontraron miembros con esa búsqueda.' ?></p>
<?php else : ?>
    <h4 id="access-results-heading">Resultados de búsqueda</h4>
    <table class="table" tabindex="0" aria-labelledby="access-results-heading">
        <thead>
            <tr>
                <th scope="col">Miembro</th>
                <th scope="col">Acceso</th>
                <th scope="col">Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($results as $result) : ?>
                <?php $inside = $result['open_visit_id'] !== null; ?>
                <tr>
                    <td>
                        <strong><?= e($result['name']) ?></strong><br>
                        <?= e($result['email']) ?>
                    </td>
                    <td>
                        <?php if ($inside) : ?>
                            <span class="badge badge-warning">Ya está dentro</span>
                        <?php elseif ($result['eligible']) : ?>
                            <span class="badge badge-success">Puede entrar</span>
                        <?php endif; ?>
                        <?php if (!$result['eligible']) : ?>
                            <span class="badge badge-warning">Entrada no habilitada</span><br>
                            <?= e($blockedReasons[$result['status']] ?? 'Estado del miembro sin especificar') ?>
                        <?php endif; ?>
                    </td>
                    <td class="actions-cell">
                        <?php if ($inside) : ?>
                            <form method="post" action="<?= e($checkOutUrl) ?>">
                                <?= csrfField() ?>
                                <input type="hidden" name="visit_id" value="<?= e($result['open_visit_id']) ?>">
                                <button type="submit" class="btn btn-secondary btn-sm"
                                        aria-label="Registrar salida de <?= e($result['name']) ?>">
                                    Registrar salida
                                </button>
                            </form>
                        <?php elseif ($result['eligible']) : ?>
                            <form method="post" action="<?= e($checkInUrl) ?>">
                                <?= csrfField() ?>
                                <input type="hidden" name="member_id" value="<?= e($result['id']) ?>">
                                <button type="submit" class="btn btn-primary btn-sm"
                                        aria-label="Registrar entrada de <?= e($result['name']) ?>">
                                    Registrar entrada
                                </button>
                            </form>
                        <?php else : ?>
                            —
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<h3 id="access-history-heading">Historial de accesos</h3>
<form method="get" action="/index.php" class="form" aria-labelledby="access-history-heading">
    <input type="hidden" name="controller" value="access">
    <?php if ($q !== '') : ?>
        <input type="hidden" name="q" value="<?= e($q) ?>">
    <?php endif; ?>
    <div class="form-group">
        <label for="access-member">Miembro</label>
        <select id="access-member" name="member_id">
            <option value="">Todos los miembros</option>
            <?php foreach ($members as $member) : ?>
                <option value="<?= e($member['id']) ?>" <?= $memberId === (int) $member['id'] ? 'selected' : '' ?>>
                    <?= e($member['name'] . ' (' . $member['email'] . ')') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label for="access-from">Fecha de entrada desde (UTC)</label>
        <input type="date" id="access-from" name="from" value="<?= e($from) ?>">
    </div>
    <div class="form-group">
        <label for="access-to">Fecha de entrada hasta (UTC)</label>
        <input type="date" id="access-to" name="to" value="<?= e($to) ?>">
    </div>
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Filtrar historial</button>
        <?php if ($historyFilters !== []) : ?>
            <a href="<?= e($accessUrl($searchFilter)) ?>" class="btn btn-secondary">
                Limpiar filtros
            </a>
        <?php endif; ?>
    </div>
</form>

<?php if ($history === []) : ?>
    <p>No hay visitas para el periodo y los miembros seleccionados.</p>
<?php else : ?>
    <table class="table" tabindex="0" aria-labelledby="access-history-heading">
        <thead>
            <tr>
                <th scope="col">Miembro</th>
                <th scope="col">Entrada (UTC)</th>
                <th scope="col">Salida (UTC)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($history as $visit) : ?>
                <?php $enteredAt = $inUtc($visit['entered_at']); ?>
                <tr>
                    <td><?= e($visit['member_name']) ?></td>
                    <td>
                        <time datetime="<?= e($enteredAt->format(DATE_ATOM)) ?>">
                            <?= e($enteredAt->format('d/m/Y H:i:s')) ?>
                        </time>
                        <br>Operador <?= e($visit['entry_operator']) ?>
                    </td>
                    <td>
                        <?php if ($visit['exited_at'] === null) : ?>
                            <span class="badge badge-warning">Visita abierta</span>
                            <form method="post" action="<?= e($checkOutUrl) ?>">
                                <?= csrfField() ?>
                                <input type="hidden" name="visit_id" value="<?= e($visit['id']) ?>">
                                <button type="submit" class="btn btn-secondary btn-sm"
                                        aria-label="Registrar salida de <?= e($visit['member_name']) ?>">
                                    Registrar salida
                                </button>
                            </form>
                        <?php else : ?>
                            <?php $exitedAt = $inUtc($visit['exited_at']); ?>
                            <time datetime="<?= e($exitedAt->format(DATE_ATOM)) ?>">
                                <?= e($exitedAt->format('d/m/Y H:i:s')) ?>
                            </time>
                            <br>Operador <?= e($visit['exit_operator']) ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
