# Modelo de datos

- members identifica al miembro por ID y correo único. El estado controla su actividad.
- instructors conserva correo único, contacto, especialidad, fecha de alta y estado.
- classes registra horario, días, capacidad e instructor. Se conserva el texto de clases anteriores.
- membership_types ofrece duración y precio. payments enlaza tipo y miembro mediante claves foráneas y registra fecha, método e importe.
- El historial de pagos impide eliminar el miembro relacionado.
- staff_users conserva el identificador del operador, el usuario único y el hash de contraseña.
- services conserva la oferta complementaria, la categoría, precio y duración opcionales, y el estado de actividad. La unicidad del nombre se comprueba sin distinguir mayúsculas.
- lockers guarda el código y si la unidad está en mantenimiento. locker_assignments enlaza el casillero con el miembro y conserva los momentos de asignación y devolución. Dos índices parciales garantizan una asignación abierta por casillero y por miembro. La existencia de una asignación abierta determina la ocupación.
- exercises guarda el catálogo de ejercicios. routines contiene el nombre y las notas. routine_items vincula cada rutina con sus ejercicios por día de lunes a domingo y guarda series, repeticiones, descanso e indicaciones. routine_members vincula cada miembro y rutina mediante una clave compuesta. Al eliminar un miembro, PostgreSQL retira su vínculo operativo de la rutina y conserva la plantilla.
- diet_plans guarda las plantillas de alimentación. diet_items conserva alimentos, tipo de comida, día, cantidad decimal positiva, unidad y observaciones. diet_members evita repetir la asignación y retira el vínculo si se elimina el miembro, conservando la plantilla.
- access_visits registra entrada, salida y las referencias a los dos operadores. Un índice parcial permite una sola visita abierta por miembro. El historial conserva sus referencias y los filtros usan el día UTC de la entrada.
- products conserva SKU, categoría, precio, stock y mínimo. product_movements registra el stock anterior y posterior, motivo, tipo, operador y hora. El cambio de stock y su auditoría se confirman en la misma transacción. El ajuste exige el saldo observado para evitar sobrescribir un movimiento concurrente.
