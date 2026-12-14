# Trazabilidad

| Requisito | Tarea | Evidencia requerida |
|---|---|---|
| RF-001 | T001, T002 | check-auth.sh y FoundationTest.php. [DevSecOps](https://github.com/magomez36/gym-cliente-servidor/actions/runs/49221557566) |
| RF-002 | T003 | FoundationTest.php y recorrido independiente de cuatro módulos con PostgreSQL 18 |
| RF-003 | T005 | [DevSecOps](https://github.com/magomez36/gym-cliente-servidor/actions/runs/49221557566) |
| RF-004 | T006 | Guía reproducible en despliegue-dos-nodos.md. Petición física desde un segundo equipo pendiente |
| RNF-001 | T004, T006 | Chromium a 375 px, recorrido de teclado y contraste medido en controles principales |
| RF-002-01 | T001–T004 | ServiceTest.php verifica persistencia, edición y duplicados. Recorrido HTTP verifica alta, ficha y edición |
| RF-002-02 | T001–T004 | ServiceTest.php y recorrido HTTP verifican desactivación y reactivación |
| RF-002-03 | T001–T004 | ServiceTest.php verifica búsqueda literal. Recorrido HTTP combina nombre, categoría y estado |
| RNF-002-01 | T004–T006 | Revisión de POST, sesión, CSRF, escape y validación. Chrome a 320, 375 y 1280 px, teclado y foco a 375 px. Contraste mínimo medido de 6,51:1 en la muestra |
| RF-003-01 | T001–T005 | Migración sobre la base de prueba existente, catálogo y búsqueda HTTP. LockerTest.php comprueba filtro de mantenimiento |
| RF-003-02 | T002–T005 | LockerTest.php comprueba asignación, conflictos de miembro y casillero y rechazo en mantenimiento. Alta y asignación HTTP |
| RF-003-03 | T003–T005 | LockerTest.php comprueba liberación, historial y rechazo de una devolución obsoleta tras reasignar. Recorrido HTTP conserva el miembro al liberar |
| RNF-003-01 | T002–T006 | Índices parciales, bloqueos de fila, transacciones, control de sesión y CSRF |
| RNF-001 en Casilleros | T005–T006 | Listado e historial sin desbordamiento a 375 px. Teclado, foco y tabla desplazable verificados en Chrome sobre Compose |
| RF-004-01 | T001–T005 | RoutineTest.php comprueba el catálogo y sus cambios reflejados en la sesión. Alta de ejercicio por HTTP |
| RF-004-02 | T001–T005 | RoutineTest.php comprueba edición semanal, descarte de día inválido y aislamiento de filas. Alta dominical por HTTP |
| RF-004-03 | T001–T005 | RoutineTest.php comprueba asignación, duplicado y rechazo de rutina vacía. Consulta de la semana asignada por HTTP |
| RNF-004-01 | T004–T006 | Validación de servidor y revisión de sesión, POST, CSRF y escape. PHPUnit, recorrido HTTP y Chrome a 375 px en listado, ficha y consulta |
| RF-005-01 | T001–T005 | DietTest.php comprueba persistencia y actualización de la plantilla. Alta por HTTP |
| RF-005-02 | T001–T005 | DietTest.php cubre edición y restricciones de día, comida y cantidad. HTTP comprueba un alimento dominical con cantidad decimal |
| RF-005-03 | T001–T005 | DietTest.php cubre asignación, duplicado, plan vacío y conservación de plantilla. HTTP comprueba la consulta asignada |
| RNF-005-01 | T004–T006 | Validación de servidor, POST, sesión, CSRF, escape y rechazo de precisión superior a dos decimales. Chrome a 375 px con teclado, foco y contraste |
| RF-006-01 | T001–T005 | AccessTest.php comprueba búsqueda, miembro inactivo y vigencia con fecha futura, vigente y caducada |
| RF-006-02 | T001–T005 | AccessTest.php cubre entrada duplicada, salida, reingreso y rechazo del cierre obsoleto |
| RF-006-03 | T001–T005 | AccessTest.php comprueba filtros UTC, consulta de tiempos y usuario de entrada y salida |
| RNF-006-01 | T002–T006 | Dos conexiones verifican contención y unicidad. Sesión, POST y CSRF. HTTP comprueba filtros conservados y Chrome los recorre por teclado a 375 px |
| RF-007-01 a RF-007-03 | T001 | ProductTest.php verifica catálogo, transacciones, reversión e historial. HTTP cubre SKU duplicado, stock insuficiente y ajuste obsoleto |
| RF-007-04 | T003 | ProductTest.php verifica métricas y series. Capturas del tablero sobre PostgreSQL sembrado |
| RNF-007-02 | T002, T004, T006 | 104 comprobaciones de Chrome y axe a 375 y 1440 px. Sin incidencias automatizadas reportadas. Dos pruebas de persistencia y fallback |
| RF-007-06 | T008, T011 | check-auth.sh verifica la presentación para invitados sin datos internos, el 405 al hacer POST, las redirecciones protegidas, la raíz autenticada y el login con sesión. Capturas de la home y del login en ambos temas |
| RNF-007-03 | T007, T011 | docs/recursos-visuales.md y CREDITOS.txt. El recorrido de Chromium no registra peticiones a otros orígenes ni recursos 404. El paquete sirve las fuentes, las imágenes y las licencias |
| RNF-007-02 (refinamiento) | T007, T009–T011 | tests/theme.test.cjs (4 pruebas). 78 comprobaciones de axe y de interacción en Chromium a 375 y 1440 px en ambos temas, sin infracciones automatizadas |
| RF-007-05 | T005–T006 | DemoSeederTest.php y dos ejecuciones en Compose. 25 productos creados la primera vez y cero en la segunda, con 60 movimientos conservados |
