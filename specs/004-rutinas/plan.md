# Plan técnico

Reutilizar MVC del proyecto. PostgreSQL normaliza exercises, routines, routine_items y routine_members. El día se guarda entre 1 y 7. El listado ordena por día y secuencia de alta. Las ediciones se realizan en cada elemento de la sesión. Se conserva el catálogo compartido por referencia, sin copiar nombres.

Los modelos parametrizan operaciones y la base verifica rangos, claves foráneas y ausencia de pares de asignación duplicados. El controlador distingue edición de rutina, manipulación de una fila y asignación, todas por POST autenticado y con CSRF. Las pruebas cubren persistencia semanal, integridad, edición y asignación.

La asignación es un vínculo operativo. Al eliminar un miembro, su vínculo se elimina en cascada y la plantilla permanece disponible. Los módulos con historial conservan sus restricciones existentes.
