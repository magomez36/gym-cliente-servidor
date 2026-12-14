<?php
require __DIR__ . '/../layouts/header.php';
$methodLabels = ['cash' => 'Efectivo', 'card' => 'Tarjeta', 'transfer' => 'Transferencia'];
?>

<h2 id="payments-heading">Pagos</h2>

<div class="actions">
    <a href="/index.php?controller=payment&amp;action=create" class="btn btn-primary">Registrar pago</a>
</div>

<table class="table" tabindex="0" aria-labelledby="payments-heading">
    <thead>
        <tr>
            <th scope="col">ID</th>
            <th scope="col">Miembro</th>
            <th scope="col">Correo electrónico</th>
            <th scope="col">Tipo de membresía</th>
            <th scope="col">Monto</th>
            <th scope="col">Fecha de pago</th>
            <th scope="col">Método</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($payments === []) : ?>
            <tr>
                <td colspan="7" class="text-center">No hay pagos registrados.</td>
            </tr>
        <?php endif; ?>
        <?php foreach ($payments as $payment) : ?>
            <tr>
                <td><?= e($payment['id']) ?></td>
                <td><?= e($payment['member_name']) ?></td>
                <td><?= e($payment['member_email']) ?></td>
                <td><?= e($payment['membership_type_name']) ?></td>
                <td><?= e('$' . number_format((float) $payment['amount'], 2)) ?></td>
                <td><?= e($payment['payment_date']) ?></td>
                <td><?= e($methodLabels[$payment['payment_method'] ?? ''] ?? 'Sin especificar') ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
