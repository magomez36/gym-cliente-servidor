<?php
require __DIR__ . '/../layouts/header.php';
$methodLabels = ['cash' => 'Efectivo', 'card' => 'Tarjeta', 'transfer' => 'Transferencia'];
$money = static fn (string|float $value): string => '$' . number_format((float) $value, 2, ',', '.');
// Suma exacta en centavos enteros para no acumular errores de coma flotante.
$total = static fn (array $rows): float => array_sum(array_map(
    static fn (array $row): int => (int) round(100 * (float) $row['amount']),
    $rows,
)) / 100;
$currentMonth = date('Y-m');
$monthPayments = array_filter(
    $payments,
    static fn (array $payment): bool => str_starts_with((string) $payment['payment_date'], $currentMonth),
);
?>

<div class="page-header">
    <div>
        <h2 class="page-title" id="payments-heading">Pagos</h2>
        <p>Historial de pagos registrados de membresías, en dólares estadounidenses.</p>
    </div>
    <div class="actions">
        <a href="/index.php?controller=payment&amp;action=create" class="btn btn-primary">
            <?= icon('plus') ?>Registrar pago
        </a>
    </div>
</div>

<ul class="summary-strip" aria-label="Resumen de pagos registrados">
    <li><span>Pagos registrados</span><strong><?= e(count($payments)) ?></strong></li>
    <li><span>Total histórico</span><strong><?= e($money($total($payments))) ?></strong></li>
    <li><span>Pagos de este mes (UTC)</span><strong><?= e(count($monthPayments)) ?></strong></li>
    <li>
        <span>Cobrado este mes</span>
        <strong><?= e($money($total($monthPayments))) ?></strong>
    </li>
</ul>

<table class="table" tabindex="0" aria-labelledby="payments-heading">
    <thead>
        <tr>
            <th scope="col">Miembro</th>
            <th scope="col">Membresía</th>
            <th scope="col" class="num">Monto</th>
            <th scope="col">Fecha de pago</th>
            <th scope="col">Método</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($payments === []) : ?>
            <tr>
                <td colspan="5" class="text-center">No hay pagos registrados.</td>
            </tr>
        <?php endif; ?>
        <?php foreach ($payments as $payment) : ?>
            <tr>
                <td>
                    <span class="cell-main"><?= e($payment['member_name']) ?></span>
                    <span class="cell-sub"><?= e($payment['member_email']) ?> · Pago #<?= e($payment['id']) ?></span>
                </td>
                <td><?= e($payment['membership_type_name']) ?></td>
                <td class="num"><strong><?= e($money($payment['amount'])) ?></strong></td>
                <td>
                    <time datetime="<?= e($payment['payment_date']) ?>">
                        <?= e(date('d/m/Y', strtotime($payment['payment_date']))) ?>
                    </time>
                </td>
                <td>
                    <span class="badge badge-neutral">
                        <?= e($methodLabels[$payment['payment_method'] ?? ''] ?? 'Sin especificar') ?>
                    </span>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
