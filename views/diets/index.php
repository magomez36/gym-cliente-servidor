<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2>Dietas semanales</h2>
<div class="actions">
    <a href="#nuevo-plan" class="btn btn-primary">Nuevo plan</a>
    <a href="/index.php?controller=diet&amp;action=assigned" class="btn btn-secondary">Consultar asignaciones</a>
</div>

<?php if ($plans === []) : ?>
    <p>Todavía no hay planes de alimentación registrados.</p>
<?php else : ?>
    <table class="table" tabindex="0" aria-label="Planes de alimentación registrados">
        <thead>
            <tr>
                <th scope="col">Plan</th>
                <th scope="col">Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($plans as $listedPlan) : ?>
                <tr>
                    <td><?= e($listedPlan['name']) ?></td>
                    <td class="actions-cell">
                        <a href="/index.php?controller=diet&amp;action=show&amp;id=<?= e($listedPlan['id']) ?>"
                           class="btn btn-secondary btn-sm" aria-label="Ver plan <?= e($listedPlan['name']) ?>">
                            Ver plan
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<h3 id="nuevo-plan">Nuevo plan de alimentación</h3>
<?php
$planId = null;
$formId = 'diet-new';
$formError = $error;
require __DIR__ . '/_plan-form.php';
require __DIR__ . '/../layouts/footer.php';
?>
