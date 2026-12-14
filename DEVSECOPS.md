# DevSecOps de SPEC 001

## Entorno reproducible

Docker Compose construye la aplicación con PHP 8.2 y PDO PostgreSQL. El build instala las dependencias de `composer.lock` y genera el autoload. Composer carga las clases de `config/`, `models/` y `controllers/`, además de las funciones de `config/http.php`. Ese archivo también se carga desde CLI y PHPUnit, por lo que debe poder incluirse sin despachar solicitudes.

Define `DB_PASSWORD` en el entorno o en el archivo `.env` local. Compose conecta la aplicación al servicio `db` por el puerto interno 5432. `DB_NAME` y `DB_USER` permiten configurar la base y el usuario.

```sh
docker compose up --build --wait
curl --fail 'http://127.0.0.1:8080/?controller=auth&action=login'
docker compose exec -T app composer test
docker compose down
```

La aplicación escucha en `127.0.0.1:8080` por defecto. Usa `APP_BIND_IP` para publicar en una interfaz de la LAN y `APP_PORT` para elegir el puerto. `APP_SECURE_COOKIE` vale `1` por defecto para HTTPS. En una demo por HTTP, configura `APP_SECURE_COOKIE=0` para que el navegador envíe la cookie de sesión.

El acceso del personal se guarda en PostgreSQL. Para crear una cuenta, envía el hash generado con `password_hash` a la entrada estándar del comando `docker compose exec -T app php bin/create-staff.php usuario`.

PostgreSQL aplica `database/schema.sql` al inicializar un volumen vacío. `docker compose down` conserva los datos. Para repetir la inicialización en un entorno desechable, `docker compose down --volumes` elimina la base local del proyecto.

## CI bloqueante

`DevSecOps` se ejecuta en pull requests y pushes a `main`, en la cola de merge y bajo demanda. El resultado **Verificaciones obligatorias** exige que pasen las pruebas de aplicación, seguridad y empaquetado.

- Composer valida el manifiesto y el lockfile, comprueba los requisitos de plataforma y audita dependencias. La sintaxis PHP, PSR-12 con PHPCS y PHPStan nivel 5 son obligatorios.
- CI inicia PHP sin PostgreSQL y exige HTTP 200 del GET de login, los dos campos de credenciales y el campo CSRF. Luego inicia PostgreSQL desde el esquema, comprueba las tablas y registra una cuenta efímera por CLI. Con esa cuenta prueba login, logout, redirección anónima 303, GET de mutación 405, POST autenticado sin CSRF 403 y ruta inexistente 404. También ejecuta la suite de `phpunit.xml` contra la base.
- Gitleaks busca secretos en el árbol de trabajo con resultados redactados. Semgrep revisa llamadas de ejecución peligrosa y el flujo de entradas HTTP hacia SQL y salidas HTML. El workflow de seguridad también ejecuta estas verificaciones y la auditoría de dependencias cada día.
- Cada ejecución crea y extrae el paquete, instala dependencias de producción desde su lockfile y exige que el login responda desde los archivos extraídos. Las ejecuciones sobre `main` publican `deploy-package` para descarga. En el destino, instala las dependencias de ejecución con `composer install --no-dev --no-interaction` y usa `public/` como raíz web.

El check **Verificaciones obligatorias** del workflow **DevSecOps** es el control requerido para fusionar a `main`. [Reglas de GitHub para verificaciones obligatorias](https://docs.github.com/en/repositories/configuring-branches-and-merges-in-your-repository/managing-rulesets/available-rules-for-rulesets#require-status-checks-to-pass-before-merging)
