<div class="week-grid">
<?php foreach ($days as $dayNumber => $dayName) : ?>
    <section class="week-day <?= ($week[$dayNumber] ?? []) === [] ? 'is-empty' : '' ?>">
    <h4><?= e($dayName) ?></h4>
    <?php
    $itemsByMeal = [];
    foreach ($week[$dayNumber] ?? [] as $dietItem) {
        $itemsByMeal[$dietItem['meal']][] = $dietItem;
    }
    ?>
    <?php if ($itemsByMeal === []) : ?>
        <p>Día sin alimentos registrados.</p>
    <?php endif; ?>
    <?php foreach ($meals as $mealCode => $mealName) : ?>
        <?php if (!isset($itemsByMeal[$mealCode])) : ?>
            <?php continue; ?>
        <?php endif; ?>
        <h5><?= e($mealName) ?></h5>
        <ul>
            <?php foreach ($itemsByMeal[$mealCode] as $dietItem) : ?>
                <li>
                    <strong><?= e($dietItem['food']) ?></strong>
                    <p class="metric-chips"><span><?= e($dietItem['quantity']) ?> <?= e($dietItem['unit']) ?></span></p>
                    <?php if ($dietItem['notes'] !== '') : ?>
                        <p><?= nl2br(e($dietItem['notes'])) ?></p>
                    <?php endif; ?>
                    <?php if ($editableWeek) : ?>
                        <?php
                        $itemId = (int) $dietItem['id'];
                        $editingItem = $itemId === $failedItemId;
                        $formData = $editingItem ? $values : $dietItem;
                        $formError = $editingItem ? $error : '';
                        ?>
                        <details <?= $editingItem ? 'open' : '' ?>>
                            <summary class="btn btn-secondary"
                                     aria-label="Editar alimento <?= e($dietItem['food']) ?>">
                                Editar alimento
                            </summary>
                            <?php require __DIR__ . '/_item-form.php'; ?>
                            <form method="post" action="/index.php?controller=diet&amp;action=deleteDietItem"
                                  class="actions" data-confirm="¿Retirar este alimento del plan?">
                                <?= csrfField() ?>
                                <input type="hidden" name="id" value="<?= e($planId) ?>">
                                <input type="hidden" name="item_id" value="<?= e($itemId) ?>">
                                <button type="submit" class="btn btn-danger"
                                        aria-label="Retirar alimento <?= e($dietItem['food']) ?>">
                                    Retirar alimento
                                </button>
                            </form>
                        </details>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endforeach; ?>
    </section>
<?php endforeach; ?>
</div>
