# Plan

PHP MVC y PDO sobre PostgreSQL. diet_plans guarda la plantilla; diet_items conserva alimentos por día y comida; diet_members relaciona el plan con un miembro. La base impone rangos, cantidad positiva y claves foráneas. Una asignación operativa se retira al eliminar al miembro. Se ordena por día, comida y alta. Las ediciones actualizan el plan que consultan los miembros asignados.

Reutilizar navegación y formularios Pulso. Comprobar edición, límites y duplicados en PostgreSQL, y la consulta semanal por HTTP.
