<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2>Productos e inventario</h2>
<div class="actions">
    <a href="#product-new-heading" class="btn btn-primary">Nuevo producto</a>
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
    <p>
        <?= $q !== '' || $category !== '' || $low
            ? 'No se encontraron productos con esos filtros.'
            : 'Todavía no hay productos registrados.' ?>
    </p>
<?php else : ?>
    <table class="table" tabindex="0" aria-labelledby="product-list-heading">
        <thead>
            <tr>
                <th scope="col">Producto</th>
                <th scope="col">Categoría</th>
                <th scope="col">Precio</th>
                <th scope="col">Stock</th>
                <th scope="col">Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $listedProduct) : ?>
                <tr>
                    <td><strong><?= e($listedProduct['name']) ?></strong><br>SKU <?= e($listedProduct['sku']) ?></td>
                    <td><?= e($listedProduct['category']) ?></td>
                    <td><?= e(str_replace('.', ',', (string) $listedProduct['price'])) ?></td>
                    <td>
                        <?= e($listedProduct['stock']) ?> unidades<br>
                        Mínimo <?= e($listedProduct['minimum_stock']) ?>
                        <?php if ($listedProduct['stock'] <= $listedProduct['minimum_stock']) : ?>
                            <br><span class="badge badge-warning">Stock bajo</span>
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
