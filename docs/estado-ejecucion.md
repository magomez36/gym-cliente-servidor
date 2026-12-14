# Estado de ejecución

## SPEC 004 · Rutinas

Rama activa `feature/spec-004-rutinas`, creada desde `main` en `086f945765abc710d2dabd773927a314c9e96538`. El avance recuperado quedó respaldado en `dd87635` y las vistas en `20bd738`. La revisión detectó una regresión de eliminación de miembros. Se corrigió con una clave foránea en cascada para el vínculo operativo y una prueba que comprueba que la plantilla se conserva. La migración sobre PostgreSQL 16, PHPCS, PHPStan y PHPUnit pasaron (14 pruebas, 72 aserciones). HTTP verificó catálogo, alta, sesión dominical, asignación y consulta. Pendiente: comprobación móvil y DevSecOps del PR antes de integrar.

## SPEC 003 · Casilleros integrada

[PR 3](https://github.com/magomez36/gym-cliente-servidor/pull/3) fusionado en `086f945`. Se conserva `feature/spec-003-casilleros`. La revisión independiente cerró el riesgo de devolución obsoleta con un ID de asignación y una lectura coherente. La migración, PHPCS, PHPStan y PHPUnit pasaron en Compose con PostgreSQL 16 (9 pruebas, 48 aserciones). HTTP comprobó alta, consulta, asignación, liberación e historial. Chrome verificó teclado, foco y fechas a 375 px sobre el entorno real de prueba. [DevSecOps del PR 3](https://github.com/magomez36/gym-cliente-servidor/actions/runs/49226938946)

## SPEC 002 · Servicios integrada

[PR 2](https://github.com/magomez36/gym-cliente-servidor/pull/2) fusionado en `5ba84b3`. La rama `feature/spec-002-servicios` sigue en local y origin en `e68cf41d71135223e8dd04fc76f0e38d4254ece0`. Pasaron PHPCS, PHPStan y PHPUnit (8 pruebas, 31 aserciones) con PostgreSQL 16. El recorrido HTTP comprobó alta, detalle, edición, búsqueda, filtros, desactivación y reactivación. Chrome verificó 320, 375 y 1280 px, navegación por teclado, foco y contraste mínimo de texto de 6,51:1 en la muestra. [DevSecOps del PR 2](https://github.com/magomez36/gym-cliente-servidor/actions/runs/49224861029)

## SPEC 001 · Fundación integrada

[PR 1](https://github.com/magomez36/gym-cliente-servidor/pull/1) fusionado mediante squash. La rama original se restauró y se verificó que la referencia local y la de origin apuntan a `fb94a475ec19717ed216856e34306417abaf850e`. GitHub tiene desactivado el borrado automático y exige PR y el check Verificaciones obligatorias en `main`, también para administradores.

El CI del último commit `fb94a47` pasó sintaxis, PHPCS, PHPStan, PHPUnit, controles HTTP, Gitleaks, Semgrep y arranque desde el paquete extraído. PHPUnit ejecutó 6 pruebas y 20 aserciones en la verificación local equivalente. La revisión del catálogo original cubrió migración en PostgreSQL 18, flujo HTTP y teclado a 375 px. [DevSecOps del PR 1](https://github.com/magomez36/gym-cliente-servidor/actions/runs/49222472099)

Se usaron los equivalentes Bash de Spec Kit 1.4.3 porque la política PowerShell restringe la ejecución de archivos. Se documentó la demostración física con dos IP. Aún falta capturarla desde un segundo equipo.

El [guion de cinco minutos](evidencias-video.md) documenta los controles y resultados reales de ambos PR, los estados omitidos por condición y las capturas que se deben preparar.
