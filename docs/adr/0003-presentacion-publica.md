# ADR 0003 · Presentación pública y rutas sin sesión

Estado: aceptado para SPEC 007.

## Contexto

Hasta SPEC 007 cualquier ruta, salvo el login, redirigía a los invitados al formulario de acceso. El rediseño incorpora una página pública de presentación sin abrir datos administrativos.

## Decisión

- `public/index.php` declara una lista explícita y mínima `$publicRoutes`: `home/index`, `auth/login` y `auth/authenticate`. Todas las demás rutas, incluido `auth/logout`, exigen sesión.
- La raíz (`/` sin `controller`) muestra la presentación a los invitados y el tablero al personal autenticado. `?controller=dashboard` sigue siendo la ruta explícita del tablero y `?controller=home` la de la presentación, accesible también con sesión desde «Sitio público».
- La caducidad de la sesión se evalúa antes de elegir el módulo por defecto, de modo que una sesión expirada en `/` lleva a la presentación.
- `HomeController` solo renderiza contenido estático: no consulta PostgreSQL ni muestra miembros, pagos, inventario o métricas. La presentación no incluye formularios ni tokens CSRF.
- Con sesión activa, `auth/login` redirige al tablero. El logout sigue siendo un POST con CSRF.

## Consecuencias

`check-auth.sh` verifica la presentación para invitados (200, enlace de acceso y ausencia de formularios o datos internos), el 405 al hacer POST sobre ella, la redirección del tablero y los módulos hacia el login, la raíz autenticada (tablero), el login con sesión (303 al tablero) y el regreso a la presentación tras cerrar sesión.
