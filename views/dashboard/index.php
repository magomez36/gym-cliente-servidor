<?php require __DIR__ . '/../layouts/header.php'; ?>
<div class="pulso-dashboard">
    <section class="dashboard-hero" aria-labelledby="dashboard-title">
        <img src="/assets/images/kettlebells-entrenamiento-funcional-800.webp" alt="" width="800" height="1200">
        <div class="dashboard-hero-copy">
            <p class="dashboard-date"><?= e($todayLabel) ?> · UTC</p>
            <h1 id="dashboard-title">Resumen del gimnasio</h1>
            <p>Hola, <?= e($operator) ?>. Esto es lo que registra Pulso ahora mismo.</p>
        </div>
        <div class="dashboard-hero-actions">
            <a class="btn btn-light" href="<?= e($url('access')) ?>"><?= icon('access') ?>Registrar acceso</a>
            <a class="btn btn-outline-light" href="<?= e($url('payment&action=create')) ?>">
                <?= icon('payment') ?>Registrar pago
            </a>
        </div>
    </section>

    <ul class="dashboard-kpis" aria-label="Indicadores principales">
        <?php foreach ($primaryMetrics as [$iconName, $label, $value, $context, $destination]) : ?>
            <li>
                <a class="dashboard-card" href="<?= e($url($destination)) ?>">
                    <span class="dashboard-card-head">
                        <span><?= e($label) ?></span>
                        <span class="dashboard-card-icon"><?= icon($iconName) ?></span>
                    </span>
                    <strong><?= e($value) ?></strong>
                    <span class="dashboard-card-context"><?= e($context) ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

    <section aria-labelledby="dashboard-trends">
        <div class="dashboard-section-head">
            <h2 id="dashboard-trends">Últimos 7 días</h2>
            <p class="dashboard-muted">Incluye hoy · Fechas en UTC</p>
        </div>
        <div class="dashboard-trends">
            <?php foreach ($charts as [$key, $title, $format, $total, $unit]) : ?>
                <?php $scale = (float) max(array_column($series, $key)) ?: 1; ?>
                <figure class="dashboard-panel dashboard-chart-panel" aria-labelledby="chart-<?= e($key) ?>">
                    <figcaption class="dashboard-panel-head">
                        <span>
                            <span class="dashboard-panel-title" id="chart-<?= e($key) ?>"><?= e($title) ?></span>
                            <span class="dashboard-muted"><?= e($total) ?></span>
                        </span>
                        <span class="dashboard-unit"><?= e($unit) ?></span>
                    </figcaption>
                    <div class="chart chart-<?= e($key) ?>">
                        <div class="chart-axis" aria-hidden="true">
                            <span><?= e($format($key === 'income' ? $scale : (int) $scale)) ?></span>
                            <span><?= e($format($key === 'income' ? $scale / 2 : (int) round($scale / 2))) ?></span>
                            <span><?= e($format(0)) ?></span>
                        </div>
                        <ol class="chart-bars">
                            <?php foreach ($series as $day) : ?>
                                <?php
                                $height = round(100 * (float) $day[$key] / $scale, 1);
                                $dayLabel = substr($day['day'], 8, 2) . '/' . substr($day['day'], 5, 2);
                                ?>
                                <li style="--bar: <?= e($height) ?>%">
                                    <span class="chart-value"><?= e($format($day[$key])) ?></span>
                                    <span class="chart-bar" aria-hidden="true"></span>
                                    <time class="chart-day" datetime="<?= e($day['day']) ?>"><?= e($dayLabel) ?></time>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    </div>
                </figure>
            <?php endforeach; ?>
        </div>
    </section>

    <div class="dashboard-workspace">
        <section class="dashboard-panel" aria-labelledby="dashboard-activity">
            <div class="dashboard-panel-head">
                <h2 class="dashboard-panel-title" id="dashboard-activity">Actividad reciente</h2>
                <span class="dashboard-unit">Hora UTC</span>
            </div>
            <?php if ($activity === []) : ?>
                <p class="empty-state">
                    <strong>Sin actividad todavía</strong>
                    Los pagos, entradas y movimientos de inventario aparecerán aquí al registrarse.
                </p>
            <?php else : ?>
                <ul class="dashboard-activity">
                    <?php foreach ($activity as $event) : ?>
                        <?php
                        $kind = $event['kind'];
                        $label = $kind === 'stock' ? $stockLabels[$event['detail']] : $activityLabels[$kind];
                        $timestamp = new DateTimeImmutable($event['occurred_at'], new DateTimeZone('UTC'));
                        ?>
                        <li>
                            <span class="activity-icon activity-<?= e($kind) ?>"><?= icon($activityIcons[$kind]) ?></span>
                            <span class="activity-text">
                                <strong><?= e($label) ?></strong>
                                <span><?= e($event['subject']) ?></span>
                            </span>
                            <span class="activity-meta">
                                <?php if ($kind === 'payment') : ?>
                                    <strong><?= e($money($event['detail'])) ?></strong>
                                <?php endif; ?>
                                <time datetime="<?= e($timestamp->format(DATE_ATOM)) ?>">
                                    <?= e($timestamp->format('d/m/Y H:i')) ?> UTC
                                </time>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <div class="dashboard-side">
            <nav class="dashboard-panel" aria-labelledby="dashboard-shortcuts">
                <h2 class="dashboard-panel-title" id="dashboard-shortcuts">Acciones rápidas</h2>
                <ul class="dashboard-shortcuts">
                    <?php foreach ($shortcuts as [$iconName, $label, $destination]) : ?>
                        <li>
                            <a href="<?= e($url($destination)) ?>">
                                <?= icon($iconName) ?>
                                <span><?= e($label) ?></span>
                                <?= icon('arrow-right', 'icon chevron') ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>

            <section class="dashboard-panel" aria-labelledby="dashboard-alerts">
                <h2 class="dashboard-panel-title" id="dashboard-alerts">Alertas operativas</h2>
                <?php if ($lowStock === [] && $maintenance === []) : ?>
                    <p class="dashboard-muted">Sin productos en stock bajo ni casilleros en mantenimiento.</p>
                <?php else : ?>
                    <ul class="dashboard-alerts">
                        <?php foreach (array_slice($lowStock, 0, 4) as $item) : ?>
                            <li>
                                <?= icon('alert') ?>
                                <a href="<?= e($url('product&action=show&id=' . $item['id'])) ?>">
                                    <?= e($item['name']) ?>
                                </a>
                                <span class="badge badge-warning">
                                    <?= e($item['stock']) ?> / mín. <?= e($item['minimum_stock']) ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                        <?php if (count($lowStock) > 4) : ?>
                            <li class="dashboard-alerts-more">
                                <a href="<?= e($url('product&low=1')) ?>">
                                    Ver los <?= e(count($lowStock)) ?> productos en stock bajo
                                </a>
                            </li>
                        <?php endif; ?>
                        <?php if ($maintenance !== []) : ?>
                            <li>
                                <?= icon('wrench') ?>
                                <a href="<?= e($url('locker&status=maintenance')) ?>">Casilleros en mantenimiento</a>
                                <span class="badge badge-neutral"><?= e(count($maintenance)) ?></span>
                            </li>
                        <?php endif; ?>
                    </ul>
                <?php endif; ?>
            </section>
        </div>
    </div>

    <section aria-labelledby="dashboard-operation">
        <h2 class="dashboard-section-title" id="dashboard-operation">Catálogo y entrenamiento</h2>
        <ul class="dashboard-mini">
            <?php foreach ($metrics as [$key, $label, $destination]) : ?>
                <li>
                    <a href="<?= e($url($destination)) ?>">
                        <?= icon($destination) ?>
                        <span><?= e($label) ?></span>
                        <strong><?= e($integer((int) $summary[$key])) ?></strong>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
