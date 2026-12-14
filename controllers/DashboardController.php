<?php

namespace App;

final class DashboardController
{
    public function index(): void
    {
        $dashboard = new Dashboard();
        $summary = $dashboard->summary();
        $series = $dashboard->dailySeries();
        $activity = $dashboard->recentActivity();
        $url = static fn (string $query): string => '/index.php?controller=' . $query;
        $money = static fn (string|int $value): string => '$' . number_format((float) $value, 2, ',', '.');
        $integer = static fn (int $value): string => number_format($value, 0, ',', '.');
        $primaryMetrics = [
            ['Ingresos del mes', $money($summary['monthly_income']), 'payment'],
            ['Miembros activos', $integer((int) $summary['active_members']), 'member'],
            ['Visitas abiertas', $integer((int) $summary['open_visits']), 'access'],
            ['Productos en stock bajo', $integer((int) $summary['low_stock']), 'product&low=1'],
        ];
        $shortcuts = [
            ['Buscar miembro para un acceso', 'access'],
            ['Nuevo miembro', 'member&action=create'],
            ['Gestionar inventario', 'product'],
        ];
        $charts = [
            ['income', 'Ingresos por día', $money],
            ['visits', 'Visitas por día', $integer],
        ];
        $activityLabels = ['payment' => 'Pago registrado', 'visit' => 'Entrada registrada', 'stock' => 'Inventario'];
        $stockLabels = ['entry' => 'Entrada de stock', 'exit' => 'Salida de stock', 'adjustment' => 'Ajuste de stock'];
        $metrics = [
            ['scheduled_classes', 'Clases registradas', 'class'],
            ['active_instructors', 'Instructores activos', 'instructor'],
            ['monthly_payments', 'Pagos del mes', 'payment'],
            ['active_services', 'Servicios activos', 'service'],
            ['available_lockers', 'Casilleros disponibles', 'locker'],
            ['routines', 'Rutinas registradas', 'routine'],
            ['diet_plans', 'Planes de alimentación', 'diet'],
            ['products', 'Productos registrados', 'product'],
        ];
        require __DIR__ . '/../views/dashboard/index.php';
    }
}
