# ADR 0001 · PHP MVC en un nodo servidor

Estado: aceptado para SPEC 001.

La aplicación existente renderiza vistas PHP. Se conserva el flujo HTTP del navegador al servidor y PDO del servidor a PostgreSQL. Composer administra la carga de clases. La frontera de red queda en HTTP y permite demostrar dos IP con el cliente en un equipo distinto. PostgreSQL puede operar en loopback o en la red interna de Compose.
