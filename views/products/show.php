<?php
$movementKinds = ['entry' => 'Entrada', 'exit' => 'Salida', 'adjustment' => 'Ajuste'];
require __DIR__ . '/../layouts/header.php';
?>

<h2><?= e($product['name']) ?></h2>
<div class="actions">
    <a href="/index.php?controller=product" class="btn btn-secondary">Volver a productos</a>
</div>
<dl>
    <dt>SKU</dt>
    <dd><?= e($product['sku']) ?></dd>
    <dt>Existencias actuales</dt>
    <dd>
        <?= e($product['stock']) ?> unidades
        <?php if ($product['stock'] <= $product['minimum_stock']) : ?>
            <span class="badge badge-warning">Stock bajo</span>
        <?php endif; ?>
    </dd>
</dl>

<h3 id="product-edit-heading">Editar producto</h3>
<?php require __DIR__ . '/_product-form.php'; ?>

<h3 id="product-movement-heading">Registrar movimiento</h3>
<?php require __DIR__ . '/_movement-form.php'; ?>

<h3 id="product-history-heading">Historial de movimientos</h3>
<?php if ($history === []) : ?>
    <p>Todavía no hay movimientos registrados.</p>
<?php else : ?>
    <table class="table" tabindex="0" aria-labelledby="product-history-heading">
        <thead>
            <tr>
                <th scope="col">Fecha y hora (UTC)</th>
                <th scope="col">Tipo</th>
                <th scope="col">Stock anterior</th>
                <th scope="col">Stock final</th>
                <th scope="col">Motivo</th>
                <th scope="col">Operador</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($history as $movement) : ?>
                <tr>
                    <?php
                    $movedAt = (new DateTimeImmutable($movement['created_at']))->setTimezone(new DateTimeZone('UTC'));
                    ?>
                    <td>
                        <time datetime="<?= e($movedAt->format(DATE_ATOM)) ?>"><?= e($movedAt->format('d/m/Y H:i')) ?></time>
                    </td>
                    <td><?= e($movementKinds[$movement['kind']]) ?></td>
                    <td><?= e($movement['stock_before']) ?></td>
                    <td><?= e($movement['stock_after']) ?></td>
                    <td><?= e($movement['reason']) ?></td>
                    <td><?= e($movement['operator']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
