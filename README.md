# Pulso · Gestión de gimnasio

Aplicación PHP MVC para operar miembros, clases, instructores, pagos, servicios, casilleros, rutinas, alimentación, accesos e inventario. El navegador envía solicitudes HTTP al servidor PHP. El servidor accede a PostgreSQL mediante PDO.

La raíz muestra a los visitantes una presentación pública de Pulso con acceso al login del personal. Con sesión iniciada, la raíz abre el tablero. Fuentes, iconos y fotografías se sirven desde el propio servidor, por lo que funciona en una LAN sin Internet. Consulta el [sistema de diseño](docs/sistema-de-diseno.md) y los [recursos y licencias](docs/recursos-visuales.md).

## Arranque con Docker Compose

1. Instala Docker con Compose y copia `.env.example` a `.env`.
2. Asigna una contraseña PostgreSQL a `DB_PASSWORD`.
3. Para una prueba por HTTP en red privada, configura `APP_SECURE_COOKIE=0`. En servicio con HTTPS usa `1`.
4. Ejecuta `docker compose up --build -d`. Crea la cuenta inicial según la sección siguiente y abre `http://localhost:8080`. PostgreSQL se comunica con PHP por la red interna de Compose.

## Crear la cuenta inicial

En una terminal local genera un hash con `php -r "echo password_hash(rtrim(fgets(STDIN), chr(13).chr(10)), PASSWORD_DEFAULT), PHP_EOL;"`, introduciendo una contraseña de 12 a 72 bytes. Ejecuta `docker compose exec -T app php bin/create-staff.php recepcion` o, con PHP nativo, `php bin/create-staff.php recepcion`. Pega el hash como una línea y usa la contraseña que elegiste en la pantalla de ingreso. La cuenta queda en PostgreSQL.

## Demostración con datos sintéticos

En el entorno local, configura `DB_NAME=pulso_demo`, `APP_PORT=18097` y `APP_SECURE_COOKIE=0`. Usa el proyecto Compose dedicado `pulso-spec007-demo` y una contraseña PostgreSQL local. Arranca con `docker compose -p pulso-spec007-demo up --build --wait`. Crea un operador demo con el comando de la sección anterior, añadiendo `-p pulso-spec007-demo` antes de `exec`.

Carga los datos con `docker compose -p pulso-spec007-demo exec -T -e PULSO_DEMO=1 app php bin/seed-demo.php recepcion`, reemplazando `recepcion` por el operador que creaste. Abre `http://127.0.0.1:18097`. El seeder requiere la autorización explícita y una base con sufijo `_demo`. Es idempotente: una segunda ejecución informa `Productos demo creados: 0.` y no duplica datos.

Para obtener un acceso de prueba sin conocer contraseñas previas, crea otro operador con un nombre nuevo (por ejemplo `revision`) siguiendo la sección anterior. `create-staff.php` no sobrescribe cuentas existentes. Guarda la contraseña fuera del repositorio. Tras cambiar el código, reconstruye solo la aplicación conservando la base: `docker compose -p pulso-spec007-demo up --build --wait --no-deps app` (con las mismas variables `DB_*` y `APP_*`). No uses `down --volumes` sobre la demo.

## Arranque con PHP nativo

Instala PHP con PDO PostgreSQL, Composer y PostgreSQL. Crea un usuario local con contraseña y una base de su propiedad. Ejecuta `composer install`, exporta las variables de `.env.example` en la sesión del servidor y ejecuta `psql -h 127.0.0.1 -U gimnasio -d gimnasio_db -v ON_ERROR_STOP=1 -f database/schema.sql`. Para una demostración local ejecuta `php -S 127.0.0.1:8080 -t public`. En servicio usa un servidor web con raíz en `public/` y HTTPS.

Para HTTP local exporta `APP_SECURE_COOKIE=0` antes de arrancar PHP. Para una base existente, realiza una copia de seguridad y vuelve a aplicar `database/schema.sql` con `ON_ERROR_STOP=1`. En Compose ejecuta `docker compose exec db sh -c 'psql -U "$POSTGRES_USER" -d "$POSTGRES_DB" -v ON_ERROR_STOP=1 -f /docker-entrypoint-initdb.d/001-schema.sql'`. El archivo declara cambios transaccionales y preserva los registros existentes.

Consulta [dos nodos](docs/despliegue-dos-nodos.md), [DevSecOps](DEVSECOPS.md), [evidencias para el video](docs/evidencias-video.md) y [roadmap](plan.md).
