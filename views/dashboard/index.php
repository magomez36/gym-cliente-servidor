<?php require __DIR__ . '/../layouts/header.php'; ?>
<link rel="stylesheet" href="/assets/css/dashboard.css">
<div class="pulso-dashboard">
    <div class="dashboard-heading">
        <h1>Resumen del gimnasio</h1>
        <a class="btn btn-primary" href="<?= e($url('payment&action=create')) ?>">Registrar pago</a>
    </div>

    <ul class="dashboard-kpis" aria-label="Indicadores principales">
        <?php foreach ($primaryMetrics as [$label, $value, $destination]) : ?>
            <li>
                <a class="dashboard-card" href="<?= e($url($destination)) ?>">
                    <span><?= e($label) ?></span>
                    <strong><?= e($value) ?></strong>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

    <section aria-labelledby="dashboard-trends">
        <h2 id="dashboard-trends">Últimos 7 días</h2>
        <p class="dashboard-muted">Incluye hoy · Fechas en UTC</p>
        <div class="dashboard-trends">
            <?php foreach ($charts as [$key, $title, $format]) : ?>
                <?php $scale = (float) max(array_column($series, $key)) ?: 1; ?>
                <section class="dashboard-panel">
                    <h3><?= e($title) ?></h3>
                    <dl class="dashboard-chart dashboard-chart-<?= e($key) ?>">
                        <?php foreach ($series as $day) : ?>
                            <?php $width = (int) round(100 * (float) $day[$key] / $scale); ?>
                            <div>
                                <dt>
                                    <time datetime="<?= e($day['day']) ?>">
                                        <?= e(substr($day['day'], 8, 2) . '/' . substr($day['day'], 5, 2)) ?>
                                    </time>
                                </dt>
                                <dd>
                                    <span class="dashboard-track" aria-hidden="true">
                                        <span style="--bar-width: <?= e($width) ?>%"></span>
                                    </span>
                                    <span><?= e($format($day[$key])) ?></span>
                                </dd>
                            </div>
                        <?php endforeach; ?>
                    </dl>
                </section>
            <?php endforeach; ?>
        </div>
    </section>

    <div class="dashboard-workspace">
        <section class="dashboard-panel" aria-labelledby="dashboard-activity">
            <h2 id="dashboard-activity">Actividad reciente</h2>
            <?php if ($activity === []) : ?>
                <p class="dashboard-muted">Aún no hay pagos, entradas ni movimientos de inventario registrados.</p>
            <?php else : ?>
                <ul class="dashboard-activity">
                    <?php foreach ($activity as $event) : ?>
                        <?php
                        $kind = $event['kind'];
                        $label = $kind === 'stock' ? $stockLabels[$event['detail']] : $activityLabels[$kind];
                        $timestamp = new DateTimeImmutable($event['occurred_at'], new DateTimeZone('UTC'));
                        ?>
                        <li>
                            <div>
                                <strong><?= e($label) ?></strong>
                                <span><?= e($event['subject']) ?></span>
                            </div>
                            <div>
                                <?php if ($kind === 'payment') : ?>
                                    <strong><?= e($money($event['detail'])) ?></strong>
                                <?php endif; ?>
                                <time datetime="<?= e($timestamp->format(DATE_ATOM)) ?>">
                                    <?= e($timestamp->format('d/m/Y H:i')) ?> UTC
                                </time>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <nav class="dashboard-panel" aria-labelledby="dashboard-shortcuts">
            <h2 id="dashboard-shortcuts">Accesos rápidos</h2>
            <ul class="dashboard-shortcuts">
                <?php foreach ($shortcuts as [$label, $destination]) : ?>
                    <li>
                        <a class="btn btn-secondary" href="<?= e($url($destination)) ?>">
                            <?= e($label) ?><span aria-hidden="true">→</span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </div>

    <section aria-labelledby="dashboard-operation">
        <h2 id="dashboard-operation">Indicadores de operación</h2>
        <ul class="dashboard-kpis dashboard-kpis-secondary">
            <?php foreach ($metrics as [$key, $label, $destination]) : ?>
                <li>
                    <a class="dashboard-card" href="<?= e($url($destination)) ?>">
                        <span><?= e($label) ?></span>
                        <strong><?= e($integer((int) $summary[$key])) ?></strong>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
