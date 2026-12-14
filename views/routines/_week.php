<?php foreach ($days as $dayNumber => $dayName) : ?>
    <h4><?= e($dayName) ?></h4>
    <?php if ($week[$dayNumber] === []) : ?>
        <p>Día sin ejercicios.</p>
    <?php else : ?>
        <ul>
            <?php foreach ($week[$dayNumber] as $item) : ?>
                <li>
                    <strong><?= e($item['exercise_name']) ?></strong>
                    <p>
                        Series <?= e($item['sets']) ?> · Repeticiones <?= e($item['reps']) ?>
                        · <?= e($item['rest_seconds']) ?> s de descanso
                    </p>
                    <?php if ($item['exercise_instructions'] !== '') : ?>
                        <p><strong>Indicaciones del ejercicio</strong><br>
                            <?= nl2br(e($item['exercise_instructions'])) ?></p>
                    <?php endif; ?>
                    <?php if ($item['notes'] !== '') : ?>
                        <p><strong>Indicaciones de la sesión</strong><br><?= nl2br(e($item['notes'])) ?></p>
                    <?php endif; ?>
                    <?php if ($editableWeek) : ?>
                        <?php
                        $itemId = (int) $item['id'];
                        $editingItem = $itemId === $failedItemId;
                        $formData = $editingItem ? $values : $item;
                        $formError = $editingItem ? $message : '';
                        ?>
                        <details <?= $editingItem ? 'open' : '' ?>>
                            <summary class="btn btn-secondary"
                                     aria-label="Editar sesión de <?= e($item['exercise_name']) ?>">
                                Editar sesión
                            </summary>
                            <?php require __DIR__ . '/_item-form.php'; ?>
                            <form method="post" class="actions"
                                  action="/index.php?controller=routine&amp;action=deleteItem"
                                  data-confirm="¿Quitar este ejercicio de la rutina?">
                                <?= csrfField() ?>
                                <input type="hidden" name="id" value="<?= e($id) ?>">
                                <input type="hidden" name="item_id" value="<?= e($itemId) ?>">
                                <button type="submit" class="btn btn-danger"
                                        aria-label="Quitar <?= e($item['exercise_name']) ?> de <?= e($dayName) ?>">
                                    Quitar ejercicio
                                </button>
                            </form>
                        </details>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
<?php endforeach; ?>
