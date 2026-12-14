# Plan

MVC y PDO. access_visits conserva una apertura y su eventual cierre, con referencias a members y staff_users. Un índice parcial impide dos visitas abiertas. La entrada comprueba membresía mediante pagos con cobertura vigente y estado activo. El cierre referencia el ID de la visita y puede efectuarse aunque la membresía haya caducado después de la entrada. La consulta filtra por fecha de entrada UTC y miembro.

La base de datos guarda tiempos y comprueba coherencia entre salida y operador. La asignación de usuario proviene de la sesión. Las pruebas cubren límites de vigencia, entrada duplicada, cierre, reingreso, historial y filtro.
