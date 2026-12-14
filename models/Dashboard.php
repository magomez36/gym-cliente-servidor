<?php

namespace App;

use RuntimeException;

final class Dashboard
{
    /** @return array<string, int> */
    public function counts(): array
    {
        $summary = $this->summary();
        unset($summary['monthly_income']);
        return array_map(static fn ($value): int => (int) $value, $summary);
    }

    /** @return array<string, int|string> */
    public function summary(): array
    {
        $sql = <<<'SQL'
            WITH month_payments AS (
                SELECT amount FROM payments
                WHERE payment_date >= date_trunc('month', CURRENT_TIMESTAMP AT TIME ZONE 'UTC')::date
                  AND payment_date <= (CURRENT_TIMESTAMP AT TIME ZONE 'UTC')::date
            )
            SELECT
                (SELECT count(*) FROM members WHERE status = 'active') AS active_members,
                (SELECT count(*) FROM classes) AS scheduled_classes,
                (SELECT count(*) FROM instructors WHERE status = 'active') AS active_instructors,
                (SELECT count(*) FROM month_payments) AS monthly_payments,
                (SELECT coalesce(sum(amount), 0)::text FROM month_payments) AS monthly_income,
                (SELECT count(*) FROM services WHERE is_active) AS active_services,
                (SELECT count(*) FROM lockers l WHERE NOT l.is_maintenance
                    AND NOT EXISTS (
                        SELECT 1 FROM locker_assignments a WHERE a.locker_id = l.id AND a.released_at IS NULL
                    )) AS available_lockers,
                (SELECT count(*) FROM routines) AS routines,
                (SELECT count(*) FROM diet_plans) AS diet_plans,
                (SELECT count(*) FROM access_visits WHERE exited_at IS NULL) AS open_visits,
                (SELECT count(*) FROM products) AS products,
                (SELECT count(*) FROM products WHERE stock <= minimum_stock) AS low_stock
            SQL;
        $counts = Database::getInstance()->getConnection()->query($sql)->fetch();
        if ($counts === false) {
            throw new RuntimeException('No fue posible consultar los indicadores de operación.');
        }
        return $counts;
    }

    /** @return list<array{day: string, income: string, visits: int}> */
    public function dailySeries(): array
    {
        $sql = <<<'SQL'
            WITH period AS (
                SELECT (CURRENT_TIMESTAMP AT TIME ZONE 'UTC')::date AS today
            ), daily_payments AS (
                SELECT payment_date AS day, sum(amount) AS income
                FROM payments, period
                WHERE payment_date BETWEEN today - 6 AND today
                GROUP BY payment_date
            ), daily_visits AS (
                SELECT (entered_at AT TIME ZONE 'UTC')::date AS day, count(*) AS visits
                FROM access_visits, period
                WHERE entered_at >= ((today - 6)::timestamp AT TIME ZONE 'UTC')
                  AND entered_at < ((today + 1)::timestamp AT TIME ZONE 'UTC')
                GROUP BY 1
            )
            SELECT today - 6 + calendar.days AS day, coalesce(p.income, 0)::text AS income,
                coalesce(v.visits, 0) AS visits
            FROM period CROSS JOIN generate_series(0, 6) AS calendar(days)
            LEFT JOIN daily_payments p ON p.day = today - 6 + calendar.days
            LEFT JOIN daily_visits v ON v.day = today - 6 + calendar.days
            ORDER BY day
            SQL;

        return Database::getInstance()->getConnection()->query($sql)->fetchAll();
    }

    /** @return list<array{kind: string, subject: string, occurred_at: string, detail: string}> */
    public function recentActivity(): array
    {
        $sql = <<<'SQL'
            WITH activity AS (
                SELECT 'payment' AS kind, m.name AS subject, p.id,
                    coalesce(
                        p.created_at AT TIME ZONE current_setting('TimeZone') AT TIME ZONE 'UTC',
                        p.payment_date::timestamp
                    ) AS occurred_at,
                    p.amount::text AS detail
                FROM payments p JOIN members m ON m.id = p.member_id
                UNION ALL
                SELECT 'visit', m.name, v.id, v.entered_at AT TIME ZONE 'UTC', ''
                FROM access_visits v JOIN members m ON m.id = v.member_id
                UNION ALL
                SELECT 'stock', p.name, movement.id, movement.created_at AT TIME ZONE 'UTC', movement.kind
                FROM product_movements movement JOIN products p ON p.id = movement.product_id
            )
            SELECT kind, subject, occurred_at, detail
            FROM activity
            ORDER BY occurred_at DESC, kind, id DESC
            LIMIT 6
            SQL;

        return Database::getInstance()->getConnection()->query($sql)->fetchAll();
    }
}
