# Plan

PHP MVC con PDO y PostgreSQL. La tabla lockers guarda código y marca de mantenimiento. locker_assignments conserva el historial con claves foráneas y fechas. La consulta deriva la ocupación de la asignación activa. Índices únicos parciales impiden dobles asignaciones de casillero y miembro. Las mutaciones serializan cambios del mismo casillero con un bloqueo de fila en una transacción. El controlador valida códigos, IDs y estado objetivo y usa vistas compartidas.

Se prueba el ciclo de asignación, conflicto, liberación y mantenimiento en PostgreSQL, y se comprueba el flujo HTTP y la interfaz móvil.
