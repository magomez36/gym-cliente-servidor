# Plan técnico

PHP y Composer cargan el MVC existente. public/index.php aplica una tabla de rutas, métodos y sesión. config/http.php centraliza respuestas, escape y validación compartida. config/database.php obtiene las credenciales del entorno y crea PDO con preparaciones nativas. Las vistas comparten navegación y estilos.

El esquema añade instructores y restringe el borrado de miembros con pagos. Conserva el nombre de instructor de clases preexistentes hasta que el operador lo vincule. Las relaciones de pago con miembro y membresía se validan con claves foráneas.

Se verifican sesión, CSRF y validadores sin base de datos y persistencia con PostgreSQL aislado. CI comprueba sintaxis, dependencias, estándares y arranque. La demo se reproduce con el navegador en un segundo nodo.
