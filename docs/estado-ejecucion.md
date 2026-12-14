# Estado de ejecución

## SPEC 007 · Productos y rediseño

Rama activa `feature/spec-007-productos`, creada desde `e7f3c75` tras fusionar el PR 6. Primer checkpoint publicado en `7b5eb3f`. Compose arrancó en `127.0.0.1:18097` con la base `pulso_demo`. ProductTest pasó con 29 aserciones. La corrida preliminar completa detectó el seeder aún ausente en la imagen; se debe reconstruir al terminar sus archivos y repetir la suite. Sigue completar la integración de las vistas, los temas y el tablero, cargar datos demo e inspeccionar capturas. El PR quedará abierto para revisión visual.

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
