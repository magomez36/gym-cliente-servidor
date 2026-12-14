# Plan técnico

PHP MVC con PDO, PostgreSQL, Composer y vistas existentes. El nuevo controlador valida datos y delega persistencia y búsqueda al modelo. Se reutilizan sesión, escape, CSRF, navegación y estilos de la fundación.

La tabla services usa un índice único sobre el nombre en minúsculas. El estado activo es obligatorio. La categoría es texto corto editable. Las restricciones de precio y duración complementan la validación. El GET de ficha usa ID entero y devuelve 404 si no existe. El cambio de estado es una actualización explícita por POST.

Relaciones: un servicio complementario es independiente de clases y membresías. Las pruebas usan datos transaccionales y comprueban alta, edición, filtro y desactivación.
