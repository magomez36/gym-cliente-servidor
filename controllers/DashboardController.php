<?php

namespace App;

use DateTimeImmutable;
use DateTimeZone;

final class DashboardController
{
    private const DAYS = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'];
    private const MONTHS = [
        'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio',
        'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre',
    ];

    public function index(): void
    {
        $dashboard = new Dashboard();
        $summary = $dashboard->summary();
        $series = $dashboard->dailySeries();
        $activity = $dashboard->recentActivity();
        $lowStock = (new Product())->search('', '', true);
        $maintenance = (new Locker())->search('', 'maintenance');
        $url = static fn (string $query): string => '/index.php?controller=' . $query;
        $money = static fn (string|int|float $value): string => '$' . number_format((float) $value, 2, ',', '.');
        $integer = static fn (int $value): string => number_format($value, 0, ',', '.');

        $today = new DateTimeImmutable('now', new DateTimeZone('UTC'));
        $todayLabel = ucfirst(self::DAYS[(int) $today->format('w')]) . ', ' . $today->format('j') . ' de '
            . self::MONTHS[(int) $today->format('n') - 1] . ' de ' . $today->format('Y');
        // Suma en centavos enteros: los importes llegan como texto decimal desde PostgreSQL.
        $weekIncome = array_sum(array_map(
            static fn (string $value): int => (int) round(100 * (float) $value),
            array_column($series, 'income'),
        )) / 100;
        $weekVisits = array_sum(array_map('intval', array_column($series, 'visits')));

        $primaryMetrics = [
            [
                'payment', 'Ingresos del mes', $money($summary['monthly_income']),
                $integer((int) $summary['monthly_payments']) . ' pagos registrados', 'payment',
            ],
            [
                'member', 'Miembros activos', $integer((int) $summary['active_members']),
                'Con estado activo', 'member',
            ],
            [
                'access', 'Dentro ahora', $integer((int) $summary['open_visits']),
                'Sin salida registrada', 'access',
            ],
            [
                'locker', 'Casilleros libres', $integer((int) $summary['available_lockers']),
                $integer(count($maintenance)) . ' en mantenimiento', 'locker&status=available',
            ],
            [
                'product', 'Stock bajo', $integer((int) $summary['low_stock']),
                'de ' . $integer((int) $summary['products']) . ' productos', 'product&low=1',
            ],
        ];
        $shortcuts = [
            ['access', 'Registrar acceso', 'access'],
            ['member', 'Nuevo miembro', 'member&action=create'],
            ['payment', 'Registrar pago', 'payment&action=create'],
            ['locker', 'Asignar casillero', 'locker&status=available'],
            ['product', 'Mover inventario', 'product'],
        ];
        $charts = [
            ['income', 'Ingresos por día', $money, 'Total 7 días: ' . $money($weekIncome), 'USD'],
            ['visits', 'Visitas por día', $integer, 'Total 7 días: ' . $integer($weekVisits), 'entradas'],
        ];
        $activityLabels = ['payment' => 'Pago registrado', 'visit' => 'Entrada registrada', 'stock' => 'Inventario'];
        $activityIcons = ['payment' => 'payment', 'visit' => 'access', 'stock' => 'product'];
        $stockLabels = ['entry' => 'Entrada de stock', 'exit' => 'Salida de stock', 'adjustment' => 'Ajuste de stock'];
        $metrics = [
            ['scheduled_classes', 'Clases', 'class'],
            ['active_instructors', 'Instructores activos', 'instructor'],
            ['active_services', 'Servicios activos', 'service'],
            ['routines', 'Rutinas', 'routine'],
            ['diet_plans', 'Planes de alimentación', 'diet'],
            ['products', 'Productos', 'product'],
        ];
        $styles = ['dashboard.css'];
        require __DIR__ . '/../views/dashboard/index.php';
    }
}
