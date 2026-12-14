<?php

declare(strict_types=1);

use App\Database;

$seedDemoInventory = static function (PDO $db, string $username): int {
    $db->beginTransaction();
    try {
        $staff = $db->prepare('SELECT id FROM staff_users WHERE username = ?');
        $staff->execute([$username]);
        $staffId = $staff->fetchColumn();
        if ($staffId === false) {
            throw new DomainException('El usuario de personal indicado no existe.');
        }

        // Serializa la primera carga, incluso si la tabla de control todavía no existe.
        $db->exec("SELECT pg_advisory_xact_lock(hashtext('pulso.seed-demo'))");
        $db->exec('CREATE TABLE IF NOT EXISTS pulso_demo_seeds (version TEXT PRIMARY KEY)');
        $claimed = $db->exec(
            "INSERT INTO pulso_demo_seeds (version) VALUES ('spec007-full-v1') ON CONFLICT DO NOTHING"
        );
        if ($claimed === 0) {
            $db->commit();
            return 0;
        }

        $db->exec(<<<'SQL'
            CREATE TEMP TABLE demo_members (n INTEGER PRIMARY KEY, id INTEGER NOT NULL) ON COMMIT DROP;
            WITH inserted AS (
                INSERT INTO members (name, email, registration_date, status)
                SELECT (ARRAY['Ana', 'Diego', 'Lucía', 'Mateo', 'Valeria', 'Gabriel', 'Sofía', 'Elena'])[
                           (n - 1) % 8 + 1]
                           || ' Demo ' || n,
                       'pulso.socio.' || n || '@example.invalid', CURRENT_DATE - (100 + n),
                       CASE WHEN n > 38 THEN 'inactive' WHEN n = 38 THEN 'suspended' ELSE 'active' END
                FROM generate_series(1, 40) AS g(n)
                RETURNING id, email
            )
            INSERT INTO demo_members
            SELECT split_part(split_part(email, '@', 1), '.', 3)::integer, id FROM inserted;

            CREATE TEMP TABLE demo_instructors (n INTEGER PRIMARY KEY, id INTEGER NOT NULL) ON COMMIT DROP;
            WITH inserted AS (
                INSERT INTO instructors (name, email, specialization, hire_date)
                SELECT (ARRAY['Daniela', 'Rafael', 'Camila', 'Martín', 'Nora', 'Pablo', 'Irene', 'Hugo'])[n]
                           || ' Demo',
                       'pulso.instructor.' || n || '@example.invalid',
                       (ARRAY['Yoga', 'Fuerza', 'Ciclismo', 'Movilidad'])[1 + (n - 1) % 4],
                       CURRENT_DATE - (200 + n * 7)
                FROM generate_series(1, 8) AS g(n)
                RETURNING id, email
            )
            INSERT INTO demo_instructors
            SELECT split_part(split_part(email, '@', 1), '.', 3)::integer, id FROM inserted;

            INSERT INTO classes (name, instructor_id, schedule_time, schedule_days, capacity, description)
            SELECT 'Demo · ' || (ARRAY['Yoga', 'Fuerza', 'Ciclismo', 'Movilidad'])[1 + (g.n - 1) % 4]
                       || ' ' || (ARRAY['inicial', 'intermedio', 'avanzado'])[1 + (g.n - 1) / 4],
                   i.id, TIME '07:00' + g.n * INTERVAL '45 minutes',
                   (ARRAY['Lunes y miércoles', 'Martes y jueves', 'Viernes y sábado'])[1 + (g.n - 1) % 3],
                   12 + g.n, 'Clase grupal de demostración'
            FROM generate_series(1, 12) AS g(n)
            JOIN demo_instructors i ON i.n = 1 + (g.n - 1) % 8;

            INSERT INTO payments (member_id, membership_type_id, amount, payment_date, payment_method, notes)
            SELECT m.id, (SELECT id FROM membership_types WHERE name = 'Mensual'),
                   (SELECT price FROM membership_types WHERE name = 'Mensual'),
                   CURRENT_DATE - (CASE WHEN m.n <= 30 THEN m.n % 7 ELSE 32 + m.n % 4 END + period * 30),
                   (ARRAY['cash', 'card', 'transfer'])[1 + (m.n + period) % 3], 'Pago de demostración'
            FROM demo_members m CROSS JOIN generate_series(0, 1) AS p(period);

            INSERT INTO services (name, category, description, price, duration_minutes, is_active)
            SELECT 'Demo · ' || name, category, 'Servicio de demostración', 8 + n * 2.5, 20 + n * 5, n <= 8
            FROM unnest(
                ARRAY['Evaluación física', 'Plan de fuerza', 'Sesión de movilidad', 'Recuperación muscular',
                      'Consulta nutricional', 'Ciclismo individual', 'Técnica de carrera', 'Yoga guiado',
                      'Entrenamiento funcional', 'Evaluación postural'],
                ARRAY['Evaluación', 'Entrenamiento', 'Bienestar', 'Bienestar', 'Nutrición',
                      'Entrenamiento', 'Entrenamiento', 'Bienestar', 'Entrenamiento', 'Evaluación']
            ) WITH ORDINALITY AS s(name, category, n);

            WITH inserted AS (
                INSERT INTO lockers (code, is_maintenance)
                SELECT 'DEMO-L-' || n, n >= 28 FROM generate_series(1, 30) AS g(n)
                RETURNING id, code
            )
            INSERT INTO locker_assignments (locker_id, member_id, assigned_at, released_at)
            SELECT l.id, m.id, CURRENT_TIMESTAMP - m.n * INTERVAL '1 day',
                   CASE WHEN m.n > 6 THEN CURRENT_TIMESTAMP - (m.n - 2) * INTERVAL '1 day' END
            FROM inserted l
            JOIN demo_members m ON m.n = split_part(l.code, '-', 3)::integer
            WHERE m.n <= 12;

            CREATE TEMP TABLE demo_exercises (n INTEGER PRIMARY KEY, id INTEGER NOT NULL) ON COMMIT DROP;
            WITH inserted AS (
                INSERT INTO exercises (name, instructions)
                SELECT 'Demo · ' || (ARRAY['Sentadilla', 'Remo', 'Plancha', 'Zancada', 'Puente de glúteos',
                                            'Press de hombros', 'Elevación de talones'])[1 + (n - 1) % 7]
                           || ' · ' || (ARRAY['inicio', 'técnica', 'control', 'resistencia', 'progresión'])[
                               1 + (n - 1) / 7] || ' #' || n,
                       'Mantén un ritmo controlado durante la serie.'
                FROM generate_series(1, 35) AS g(n)
                RETURNING id, name
            )
            INSERT INTO demo_exercises SELECT split_part(name, '#', 2)::integer, id FROM inserted;

            CREATE TEMP TABLE demo_routines (n INTEGER PRIMARY KEY, id INTEGER NOT NULL) ON COMMIT DROP;
            WITH inserted AS (
                INSERT INTO routines (name, notes)
                SELECT 'Demo · Rutina ' || n, 'Entrenamiento semanal de demostración'
                FROM generate_series(1, 10) AS g(n)
                RETURNING id, name
            )
            INSERT INTO demo_routines SELECT split_part(name, ' ', 4)::integer, id FROM inserted;

            INSERT INTO routine_items (routine_id, exercise_id, day_of_week, sets, reps, rest_seconds)
            SELECT r.id, e.id, day * 2 - 1, 3, 8 + day * 2, 45 + r.n * 5
            FROM demo_routines r CROSS JOIN generate_series(1, 3) AS d(day)
            JOIN demo_exercises e ON e.n = 1 + (r.n - 1) * 3 + day;

            INSERT INTO routine_members (routine_id, member_id)
            SELECT r.id, m.id FROM demo_members m JOIN demo_routines r ON r.n = 1 + (m.n - 1) % 10;

            CREATE TEMP TABLE demo_diets (n INTEGER PRIMARY KEY, id INTEGER NOT NULL) ON COMMIT DROP;
            WITH inserted AS (
                INSERT INTO diet_plans (name, notes)
                SELECT 'Demo · Menú semanal ' || n, 'Ejemplo sintético para mostrar la planificación'
                FROM generate_series(1, 8) AS g(n)
                RETURNING id, name
            )
            INSERT INTO demo_diets SELECT split_part(name, ' ', 5)::integer, id FROM inserted;

            INSERT INTO diet_items (plan_id, day_of_week, meal, food, quantity, unit)
            SELECT p.id, day, (ARRAY['breakfast', 'lunch', 'snack', 'dinner'])[1 + (day - 1) % 4],
                   (ARRAY['Avena', 'Ensalada de quinoa', 'Fruta', 'Sopa de verduras',
                          'Yogur', 'Arroz con lentejas', 'Pera'])[day], 100 + p.n * 10, 'g'
            FROM demo_diets p CROSS JOIN generate_series(1, 7) AS d(day);

            INSERT INTO diet_members (plan_id, member_id)
            SELECT p.id, m.id FROM demo_members m JOIN demo_diets p ON p.n = 1 + (m.n - 1) % 8;
            SQL);

        $visits = $db->prepare(<<<'SQL'
            WITH staff AS (SELECT CAST(? AS integer) AS id),
            schedule AS (
                SELECT m.id, g.n <= 3 AS open,
                       CURRENT_TIMESTAMP - CASE
                           WHEN g.n <= 3 THEN g.n * INTERVAL '12 minutes'
                           WHEN m.n > 30 THEN (36 + (g.n - 1) / 40 * 4) * INTERVAL '1 day'
                           ELSE (1 + (g.n - 1) / 40) * INTERVAL '1 day' + m.n * INTERVAL '11 minutes'
                       END AS entered_at
                FROM generate_series(1, 150) AS g(n)
                JOIN demo_members m ON m.n = 1 + (g.n - 1) % 40
            )
            INSERT INTO access_visits (member_id, entered_at, entered_by, exited_at, exited_by)
            SELECT schedule.id, entered_at, staff.id,
                   CASE WHEN NOT open THEN entered_at + INTERVAL '50 minutes' END,
                   CASE WHEN NOT open THEN staff.id END
            FROM schedule CROSS JOIN staff
            SQL);
        $visits->execute([$staffId]);

        $db->exec(<<<'SQL'
            CREATE TEMP TABLE demo_products (
                n INTEGER PRIMARY KEY, id INTEGER NOT NULL, initial_stock INTEGER NOT NULL,
                exit_stock INTEGER NOT NULL, final_stock INTEGER NOT NULL
            ) ON COMMIT DROP
            SQL);
        $created = $db->exec(<<<'SQL'
            WITH catalog AS (
                SELECT n,
                       COALESCE((ARRAY['DEMO-BOTELLA', 'DEMO-TOALLA', 'DEMO-BANDA',
                                       'DEMO-AGUA', 'DEMO-BEBIDA', 'DEMO-BARRA'])[n], 'DEMO-P-' || n) AS sku,
                       (ARRAY['Botella deportiva', 'Toalla de entrenamiento', 'Banda elástica', 'Agua sin gas',
                              'Bebida isotónica', 'Barra de avena', 'Guantes de entrenamiento', 'Cuerda para saltar',
                              'Banda de resistencia', 'Esterilla', 'Rodillo de espuma', 'Muñequera', 'Balón medicinal',
                              'Cinturón de entrenamiento', 'Disco de equilibrio', 'Agua con gas', 'Bebida de limón',
                              'Bebida de frutos rojos', 'Té frío', 'Agua de coco', 'Barra de cacao',
                              'Mezcla de frutos secos', 'Galleta de avena', 'Chips de plátano', 'Barra de semillas'])[n]
                           AS name,
                       CASE WHEN n IN (4, 5) OR n BETWEEN 16 AND 20 THEN 'Bebidas'
                            WHEN n = 6 OR n >= 21 THEN 'Snacks' ELSE 'Accesorios' END AS category,
                       CASE WHEN n <= 5 THEN n - 1 ELSE n + 4 END AS final_stock
                FROM generate_series(1, 25) AS g(n)
            ), inserted AS (
                INSERT INTO products (sku, name, category, price, minimum_stock)
                SELECT sku, name, category, 1.25 + n * 0.75, 4 FROM catalog ORDER BY n
                ON CONFLICT (lower(btrim(sku))) DO NOTHING
                RETURNING id, sku
            )
            INSERT INTO demo_products (n, id, initial_stock, exit_stock, final_stock)
            SELECT c.n, i.id, c.n + 12, c.final_stock + CASE WHEN c.n <= 10 THEN 1 ELSE 0 END, c.final_stock
            FROM inserted i JOIN catalog c USING (sku)
            SQL);

        // Solo los SKU insertados en esta carga reciben historial y actualización de existencias.
        $movements = $db->prepare(<<<'SQL'
            INSERT INTO product_movements (product_id, kind, stock_before, stock_after, reason, staff_id, created_at)
            SELECT p.id, m.kind, m.before_stock, m.after_stock, m.reason, ?,
                   CURRENT_TIMESTAMP - m.age
            FROM demo_products p
            CROSS JOIN LATERAL (VALUES
                ('entry', 0, p.initial_stock, 'Carga inicial demo', INTERVAL '14 days'),
                ('exit', p.initial_stock, p.exit_stock, 'Salida demo', INTERVAL '7 days'),
                ('adjustment', p.exit_stock, p.final_stock, 'Conteo de inventario demo', INTERVAL '1 day')
            ) AS m(kind, before_stock, after_stock, reason, age)
            WHERE m.before_stock <> m.after_stock
            SQL);
        $movements->execute([$staffId]);
        $db->exec('UPDATE products p SET stock = d.final_stock FROM demo_products d WHERE p.id = d.id');
        $db->commit();
        return (int) $created;
    } catch (Throwable $error) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        throw $error;
    }
};

if (PHP_SAPI !== 'cli' || realpath($_SERVER['SCRIPT_FILENAME'] ?? '') !== __FILE__) {
    return $seedDemoInventory;
}

$database = getenv('DB_NAME');
if (getenv('PULSO_DEMO') !== '1' || !is_string($database) || !str_ends_with($database, '_demo')) {
    fwrite(STDERR, "La carga requiere PULSO_DEMO=1 y un DB_NAME terminado en _demo.\n");
    exit(1);
}

$arguments = $_SERVER['argv'] ?? [];
$username = $arguments[1] ?? '';
if (count($arguments) !== 2 || preg_match('/\A[A-Za-z0-9._-]{3,80}\z/', $username) !== 1) {
    fwrite(STDERR, "Uso: php bin/seed-demo.php <usuario-existente>\n");
    exit(1);
}

try {
    require dirname(__DIR__) . '/vendor/autoload.php';
    $db = Database::getInstance()->getConnection();
    $connectedDatabase = $db->query('SELECT current_database()')->fetchColumn();
    if ($connectedDatabase !== $database) {
        throw new DomainException('La base conectada no coincide con el DB_NAME de demostración.');
    }
    $created = $seedDemoInventory($db, $username);
    fwrite(STDOUT, "Productos demo creados: $created.\n");
} catch (DomainException $error) {
    fwrite(STDERR, $error->getMessage() . "\n");
    exit(1);
} catch (Throwable) {
    fwrite(STDERR, "Error en la carga demo. Verifica la conexión y el esquema de PostgreSQL.\n");
    exit(1);
}
