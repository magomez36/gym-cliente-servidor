# Estado de ejecución

## SPEC 002 · Servicios

Rama activa `feature/spec-002-servicios`, creada desde `main` en `5f7eb58100d9ceee4c20b82ccf8842fde9de3865`. Commit de funcionalidad: `a4f2fb2`. Pasaron PHPCS, PHPStan y PHPUnit (8 pruebas, 31 aserciones) en Docker Compose con PostgreSQL 16. El recorrido HTTP comprobó alta, detalle, edición, búsqueda, filtros, desactivación y reactivación. Se corrigieron los hallazgos de PHPCS y finales de línea. La revisión independiente en Chrome verificó 320, 375 y 1280 px, foco, teclado y contraste de texto de 6,51:1 en la muestra. Quedan pendientes otros navegadores y lectores de pantalla. Siguiente paso: publicar, verificar CI y fusionar conservando la rama.

## SPEC 001 · Fundación integrada

[PR 1](https://github.com/magomez36/gym-cliente-servidor/pull/1) fusionado mediante squash. La rama original se restauró y se verificó que la referencia local y la de origin apuntan a `fb94a475ec19717ed216856e34306417abaf850e`. GitHub tiene desactivado el borrado automático y exige PR y el check Verificaciones obligatorias en `main`, también para administradores.

El CI del último commit `fb94a47` pasó sintaxis, PHPCS, PHPStan, PHPUnit, controles HTTP, Gitleaks, Semgrep y arranque desde el paquete extraído. PHPUnit ejecutó 6 pruebas y 20 aserciones en la verificación local equivalente. La revisión del catálogo original cubrió migración en PostgreSQL 18, flujo HTTP y teclado a 375 px. [DevSecOps del PR 1](https://github.com/magomez36/gym-cliente-servidor/actions/runs/49222472099)

Se usaron los equivalentes Bash de Spec Kit 1.4.3 porque la política PowerShell restringe la ejecución de archivos. Se documentó la demostración física con dos IP. Aún falta capturarla desde un segundo equipo.
