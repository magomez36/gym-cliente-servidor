# Estado de ejecución

## SPEC 007 · Refinamiento de aceptación visual

Rama `feature/spec-007-productos`, continuada desde `7414b59` sin reescribir el historial. Checkpoints: `a33de6b` (identidad, home, login, tema y tablero), `146e770` (módulos) y `f9e2924` (documentación). Tareas T007–T011 completas. T012 queda abierta hasta la aceptación visual del propietario.

Verificaciones locales del 14 de diciembre de 2026 en el proyecto Compose desechable `pulso-redesign-ci` (PHP 8.2.36 y PostgreSQL 16), con la misma secuencia que el workflow:

- `composer validate --strict` válido, `composer audit` sin avisos, sintaxis PHP correcta, PHPCS sin incidencias y PHPStan nivel 5 sin errores.
- Login y presentación con 200 antes de iniciar PostgreSQL.
- `check-auth.sh`: 19 controles. Presentación pública 200 sin formularios ni datos internos, POST sobre ella 405, tablero y módulos 303 al login, ruta inexistente 404, login 303 al tablero, raíz autenticada con el tablero, login con sesión 303 al tablero, GET de mutación 405, POST sin CSRF 403, logout 303 y regreso a la presentación.
- PHPUnit con PostgreSQL: 25 pruebas y 216 aserciones, entre ellas la nueva `MemberSearchTest`. `node --test tests/theme.test.cjs`: 4 pruebas.
- Gitleaks 8.30.0 sin fugas y Semgrep 1.170.0 con 0 hallazgos sobre la exportación de `146e770`.
- Paquete: TAR de 1,18 MB, construido con `COMPOSER_NO_DEV=1` y arrancado solo desde el contenido extraído. Login, presentación, fuente, imagen, favicon, `public.css`, `CREDITOS.txt` y la licencia de Inter responden 200.
- Chromium con axe-core sobre la demo 18097: 16 rutas × 2 temas × 2 anchos (375 y 1440), sin infracciones WCAG 2.2 A/AA automatizadas, sin desbordamiento horizontal, sin errores JS, sin recursos 4xx y sin peticiones a otros orígenes. Además, 14 interacciones: tema inicial Sistema, luna y `aria-pressed`, persistencia hacia el login, Sistema siguiendo al SO en ambos sentidos, mostrar y ocultar la contraseña, menú móvil con Escape y retorno del foco, y persistencia tras cerrar sesión y en la presentación.
- Seeder: una segunda ejecución informa `Productos demo creados: 0.` y la ejecución sin `PULSO_DEMO=1` termina con código 1. Recuentos: 40 miembros, 8 instructores, 12 clases, 80 pagos, 10 servicios, 30 casilleros, 35 ejercicios, 10 rutinas, 8 dietas, 150 visitas, 25 productos y 60 movimientos.
- La demo `pulso-spec007-demo` se reconstruyó con `up --build --no-deps app`, conservando su volumen. Se añadió el operador local `revision` para la revisión; su contraseña no está en el repositorio.

DevSecOps de `239bbdb` en verde ([run 49412552252](https://github.com/magomez36/gym-cliente-servidor/actions/runs/49412552252)): PHP, PostgreSQL y login; código y secretos; paquete; y verificaciones obligatorias. La auditoría programada figura como Skipped porque solo se ejecuta por `schedule`. Este registro se añadió en un commit posterior, cuyo pipeline se consulta en el PR.

Pendiente: la aceptación visual del propietario, la revisión con lector de pantalla y la demostración física con dos equipos.

## SPEC 007 · Productos y rediseño

Rama activa `feature/spec-007-productos`, creada desde `e7f3c75`. Checkpoints `7b5eb3f` y `29ed8c1`. Compose en `127.0.0.1:18097` con `pulso_demo`. La suite pasó con 24 pruebas PHP y 209 aserciones, más 2 pruebas de temas. El seeder se ejecutó dos veces y las cantidades permanecieron en 40 miembros, 8 instructores, 12 clases, 80 pagos, 10 servicios, 30 casilleros, 35 ejercicios, 10 rutinas, 8 dietas, 150 visitas, 25 productos y 60 movimientos.

Se corrigieron los avisos de estilo, la compatibilidad de la restricción de pagos en PostgreSQL 18, la pérdida de foco al cambiar el ancho y el filtro de actividad reciente de pagos. La revisión visual usa Chromium en Compose con datos sintéticos. El [PR 7](https://github.com/magomez36/gym-cliente-servidor/pull/7) sigue abierto para revisión visual. El [primer pipeline](https://github.com/magomez36/gym-cliente-servidor/actions/runs/49400049655) pasó. Confirmar el CI del último commit y conservar las siete ramas. Sigue pendiente grabar la demostración con dos equipos físicos.

## SPEC 006 · Accesos

Rama activa `feature/spec-006-accesos` desde `95256409d6481c3ac0898aa121678c3693a1da4d`. Checkpoint en `5ef0d0a`. La revisión cerró los hallazgos de filtros, aviso duplicado y competencia de entradas. Migración, PHPCS, PHPStan y PHPUnit pasaron con PostgreSQL 16 (21 pruebas, 117 aserciones). HTTP verificó búsqueda, entrada, salida, filtros conservados y confirmación única. Chrome comprobó búsqueda, filtros y navegación a 375 px. Siguiente paso: comprobar DevSecOps y fusionar antes de SPEC 007.

## SPEC 005 · Alimentación integrada

[PR 5](https://github.com/magomez36/gym-cliente-servidor/pull/5) fusionado en `9525640`. Se conserva la rama. La revisión comprobó la precisión decimal y el orden de comidas. Pasaron migración, PHPCS, PHPStan, PHPUnit (20 pruebas, 95 aserciones), recorrido HTTP y revisión a 375 px. [DevSecOps del PR 5](https://github.com/magomez36/gym-cliente-servidor/actions/runs/49322433452)

## SPEC 004 · Rutinas integrada

[PR 4](https://github.com/magomez36/gym-cliente-servidor/pull/4) fusionado mediante squash en `e799f52`. Se conserva la rama. La revisión cerró la regresión de eliminación de miembros y verificó orden y límites. Pasaron migración, PHPCS, PHPStan, PHPUnit (14 pruebas y 72 aserciones), recorrido HTTP y teclado, foco y contraste en Chrome a 375 px. [DevSecOps del PR 4](https://github.com/magomez36/gym-cliente-servidor/actions/runs/49318462516)

## SPEC 003 · Casilleros integrada

[PR 3](https://github.com/magomez36/gym-cliente-servidor/pull/3) fusionado en `086f945`. Se conserva `feature/spec-003-casilleros`. La revisión independiente cerró el riesgo de devolución obsoleta con un ID de asignación y una lectura coherente. La migración, PHPCS, PHPStan y PHPUnit pasaron en Compose con PostgreSQL 16 (9 pruebas, 48 aserciones). HTTP comprobó alta, consulta, asignación, liberación e historial. Chrome verificó teclado, foco y fechas a 375 px sobre el entorno real de prueba. [DevSecOps del PR 3](https://github.com/magomez36/gym-cliente-servidor/actions/runs/49226938946)

## SPEC 002 · Servicios integrada

[PR 2](https://github.com/magomez36/gym-cliente-servidor/pull/2) fusionado en `5ba84b3`. La rama `feature/spec-002-servicios` sigue en local y origin en `e68cf41d71135223e8dd04fc76f0e38d4254ece0`. Pasaron PHPCS, PHPStan y PHPUnit (8 pruebas, 31 aserciones) con PostgreSQL 16. El recorrido HTTP comprobó alta, detalle, edición, búsqueda, filtros, desactivación y reactivación. Chrome verificó 320, 375 y 1280 px, navegación por teclado, foco y contraste mínimo de texto de 6,51:1 en la muestra. [DevSecOps del PR 2](https://github.com/magomez36/gym-cliente-servidor/actions/runs/49224861029)

## SPEC 001 · Fundación integrada

[PR 1](https://github.com/magomez36/gym-cliente-servidor/pull/1) fusionado mediante squash. La rama original se restauró y se verificó que la referencia local y la de origin apuntan a `fb94a475ec19717ed216856e34306417abaf850e`. GitHub tiene desactivado el borrado automático y exige PR y el check Verificaciones obligatorias en `main`, también para administradores.

El CI del último commit `fb94a47` pasó sintaxis, PHPCS, PHPStan, PHPUnit, controles HTTP, Gitleaks, Semgrep y arranque desde el paquete extraído. PHPUnit ejecutó 6 pruebas y 20 aserciones en la verificación local equivalente. La revisión del catálogo original cubrió migración en PostgreSQL 18, flujo HTTP y teclado a 375 px. [DevSecOps del PR 1](https://github.com/magomez36/gym-cliente-servidor/actions/runs/49222472099)

Se usaron los equivalentes Bash de Spec Kit 1.4.3 porque la política PowerShell restringe la ejecución de archivos. Se documentó la demostración física con dos IP. Aún falta capturarla desde un segundo equipo.

El [guion de cinco minutos](evidencias-video.md) documenta los controles y resultados reales de ambos PR, los estados omitidos por condición y las capturas que se deben preparar.
