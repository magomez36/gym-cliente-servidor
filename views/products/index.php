<?php require __DIR__ . '/../layouts/header.php'; ?>

<?php
$bannerTitle = 'Productos e inventario';
$bannerText = 'Existencias, mínimos y movimientos de los productos a la venta en el gimnasio.';
$bannerImage = ['botella-y-mancuerna.webp', 800, 1066];
$bannerFocus = '50% 55%';
require __DIR__ . '/../partials/page-banner.php';
$lowCount = count(array_filter($products, static fn (array $item): bool => $item['stock'] <= $item['minimum_stock']));
?>
<div class="actions">
    <a href="#product-new-heading" class="btn btn-primary"><?= icon('plus') ?>Nuevo producto</a>
    <a href="/index.php?controller=product&amp;low=1" class="btn btn-secondary">Ver stock bajo</a>
</div>

<h3 id="product-filters-heading">Buscar productos</h3>
<form method="get" action="/index.php" class="form" aria-labelledby="product-filters-heading">
    <input type="hidden" name="controller" value="product">
    <div class="form-group">
        <label for="product-query">Nombre o SKU</label>
        <input type="search" id="product-query" name="q" value="<?= e($q) ?>" maxlength="120">
    </div>
    <div class="form-group">
        <label for="product-category">Categoría</label>
        <select id="product-category" name="category">
            <option value="">Todas las categorías</option>
            <?php if ($category !== '' && !in_array($category, $categories, true)) : ?>
                <option value="<?= e($category) ?>" selected><?= e($category) ?></option>
            <?php endif; ?>
            <?php foreach ($categories as $categoryOption) : ?>
                <option value="<?= e($categoryOption) ?>" <?= $category === $categoryOption ? 'selected' : '' ?>>
                    <?= e($categoryOption) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label for="product-low">Nivel de stock</label>
        <select id="product-low" name="low">
            <option value="">Todos los niveles</option>
            <option value="1" <?= $low ? 'selected' : '' ?>>Solo stock bajo</option>
        </select>
    </div>
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Filtrar productos</button>
        <a href="/index.php?controller=product" class="btn btn-secondary">Limpiar filtros</a>
    </div>
</form>

<h3 id="product-list-heading">Inventario</h3>
<?php if ($products === []) : ?>
    <p class="empty-state" role="status">
        <?php if ($q !== '' || $category !== '' || $low) : ?>
            <strong>Sin coincidencias</strong>
            No se encontraron productos con esos filtros.
            <a href="/index.php?controller=product">Limpiar filtros</a>
        <?php else : ?>
            <strong>Inventario vacío</strong>
            Todavía no hay productos registrados. Crea el primero con el formulario de abajo.
        <?php endif; ?>
    </p>
<?php else : ?>
    <ul class="summary-strip" aria-label="Resumen del listado">
        <li><span>Productos en el listado</span><strong><?= e(count($products)) ?></strong></li>
        <li><span>En stock bajo</span><strong><?= e($lowCount) ?></strong></li>
        <li><span>Unidades en existencia</span><strong><?= e(array_sum(array_column($products, 'stock'))) ?></strong></li>
    </ul>
    <table class="table" tabindex="0" aria-labelledby="product-list-heading">
        <thead>
            <tr>
                <th scope="col">Producto</th>
                <th scope="col">Categoría</th>
                <th scope="col" class="num">Precio</th>
                <th scope="col">Stock</th>
                <th scope="col">Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $listedProduct) : ?>
                <tr>
                    <?php
                    $isLow = $listedProduct['stock'] <= $listedProduct['minimum_stock'];
                    $level = min(100, (int) round(100 * $listedProduct['stock']
                        / max(1, 3 * $listedProduct['minimum_stock'])));
                    ?>
                    <td>
                        <span class="cell-main"><?= e($listedProduct['name']) ?></span>
                        <span class="cell-sub">SKU <?= e($listedProduct['sku']) ?></span>
                    </td>
                    <td><span class="badge badge-neutral"><?= e($listedProduct['category']) ?></span></td>
                    <td class="num">$<?= e(number_format((float) $listedProduct['price'], 2, ',', '.')) ?></td>
                    <td>
                        <span class="cell-main"><?= e($listedProduct['stock']) ?> unidades</span>
                        <span class="cell-sub">Mínimo <?= e($listedProduct['minimum_stock']) ?></span>
                        <span class="stock-meter <?= $isLow ? 'is-low' : '' ?>" aria-hidden="true">
                            <span style="--level: <?= e($level) ?>%"></span>
                        </span>
                        <?php if ($isLow) : ?>
                            <span class="badge badge-warning">Stock bajo</span>
                        <?php endif; ?>
                    </td>
                    <td class="actions-cell">
                        <a class="btn btn-sm btn-secondary"
                           href="/index.php?controller=product&amp;action=show&amp;id=<?= e($listedProduct['id']) ?>"
                           aria-label="Ver ficha de <?= e($listedProduct['name']) ?>">Ver ficha</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<h3 id="product-new-heading" tabindex="-1">Nuevo producto</h3>
<p>Los productos nuevos empiezan con stock cero. Registra una entrada para cargar las existencias iniciales.</p>
<?php
$productId = null;
$formData = $values;
$formError = $error;
require __DIR__ . '/_product-form.php';
require __DIR__ . '/../layouts/footer.php';
?>
