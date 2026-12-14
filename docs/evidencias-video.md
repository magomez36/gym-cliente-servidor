# Evidencias para la demostración de cinco minutos

## Qué se explica

DevSecOps integra seguridad, calidad y operación en el ciclo de desarrollo. En Pulso, cada Pull Request ejecuta controles automáticos. La regla de `main` exige que **Verificaciones obligatorias** pase antes de permitir la fusión, también para administradores.

| Etapa | Qué ejecuta | Evidencia visual |
|---|---|---|
| Construcción | Docker Compose construye PHP con PDO PostgreSQL. Composer instala desde el lockfile y comprueba requisitos de plataforma | Paso de build y validación de Composer |
| Calidad | Sintaxis PHP, PHP_CodeSniffer con PSR-12 y PHPStan nivel 5 | Resultados de lint y análisis estático |
| Pruebas | Arranque del login, PostgreSQL con el esquema, PHPUnit y flujo HTTP de sesión, rutas, métodos y CSRF | Log de PHPUnit y estados 200, 303, 403, 404 y 405 |
| Seguridad | Composer Audit examina el lockfile, Gitleaks busca secretos con salida redactada y Semgrep revisa código PHP, flujos a SQL y a salidas HTML | Trabajo de seguridad y paso de auditoría de dependencias |
| Entrega | Crea y extrae el TAR, instala dependencias de producción y comprueba el login desde el paquete extraído | Trabajo de empaquetado y paso de arranque |
| Integración | El check obligatorio agrega los resultados de aplicación, seguridad y paquete | Checks verdes del PR y regla de protección de `main` |

## Resultados verificables

| Spec | PR y commit integrado | Evidencia del último PR |
|---|---|---|
| 001 · Fundación | [PR #1](https://github.com/magomez36/gym-cliente-servidor/pull/1) · `5f7eb58` | [DevSecOps](https://github.com/magomez36/gym-cliente-servidor/actions/runs/49222472099): PHP/PostgreSQL/login, código y secretos, paquete y check obligatorio verdes. Ejecución local equivalente: 6 pruebas, 20 aserciones |
| 002 · Servicios | [PR #2](https://github.com/magomez36/gym-cliente-servidor/pull/2) · `5ba84b3` | [DevSecOps](https://github.com/magomez36/gym-cliente-servidor/actions/runs/49224861029): PHP/PostgreSQL/login, código y secretos, paquete y check obligatorio verdes. Ejecución local equivalente: 8 pruebas, 31 aserciones |
| 003 · Casilleros | [PR #3](https://github.com/magomez36/gym-cliente-servidor/pull/3) · `086f945` | [DevSecOps](https://github.com/magomez36/gym-cliente-servidor/actions/runs/49226938946): controles obligatorios verdes. Ejecución local equivalente: 9 pruebas, 48 aserciones, incluida la regresión de devolución obsoleta |
| 004 · Rutinas | [PR #4](https://github.com/magomez36/gym-cliente-servidor/pull/4) · `e799f52` | [DevSecOps](https://github.com/magomez36/gym-cliente-servidor/actions/runs/49318462516): controles obligatorios verdes. Ejecución local equivalente: 14 pruebas, 72 aserciones y consulta semanal por HTTP |
| 005 · Alimentación | [PR #5](https://github.com/magomez36/gym-cliente-servidor/pull/5) · `9525640` | [DevSecOps](https://github.com/magomez36/gym-cliente-servidor/actions/runs/49322433452): controles obligatorios verdes. Ejecución local equivalente: 20 pruebas, 95 aserciones y consulta alimenticia por HTTP |
| 006 · Accesos | [PR #6](https://github.com/magomez36/gym-cliente-servidor/pull/6) · `e7f3c75` | [DevSecOps](https://github.com/magomez36/gym-cliente-servidor/actions/runs/49324416560): controles obligatorios verdes. Ejecución local equivalente: 21 pruebas y 117 aserciones, incluida la competencia entre dos conexiones PostgreSQL |
| 007 · Productos y rediseño | [PR #7](https://github.com/magomez36/gym-cliente-servidor/pull/7) · abierto, pendiente de aceptación visual | DevSecOps del último commit enlazado en el PR. Ejecución local equivalente: 25 pruebas, 216 aserciones, 4 pruebas de temas, 19 controles HTTP de rutas públicas y protegidas, Gitleaks y Semgrep sin hallazgos y arranque desde el paquete |

**Skipped** significa que la condición del trabajo o paso no se cumplió para ese evento. La auditoría programada completa está reservada a la ejecución diaria, por lo que figura como omitida en los PR. Composer Audit sí se ejecuta en el trabajo principal de cada PR. El archivo de entrega se comprueba en cada PR y el paso de publicación del artefacto se reserva a las ejecuciones sobre `main`. En una ejecución anterior del PR #1 el empaquetado entero estaba reservado a `main`. La revisión lo convirtió en un control de PR obligatorio y añadió el arranque desde el contenido extraído. El artefacto generado en `main` es descargable y la demostración usa un entorno local.

## Guion y capturas

Capturas de la aplicación real con datos sintéticos de SPEC 007 en [docs/capturas-spec-007](capturas-spec-007/). Incluyen la presentación pública, el login y el tablero en claro y en oscuro, el tablero móvil y pantallas operativas (casilleros, semana de rutina, productos y accesos). El [PR 7](https://github.com/magomez36/gym-cliente-servidor/pull/7) conserva los checks y la revisión.

| Tiempo | Mostrar | Explicar |
|---|---|---|
| 0:00–0:35 | Roadmap, rama de una spec y PR fusionado | SDD enlaza requisitos, tareas, cambios y pruebas. Las ramas se conservan como evidencia |
| 0:35–1:40 | Pestaña Checks del PR #1 y después del PR #2 | Qué es DevSecOps, qué comprueba cada trabajo y cómo la protección de `main` exige el check agregado |
| 1:40–2:25 | Logs de Composer Audit, Gitleaks, Semgrep, PHPUnit y arranque del paquete | Qué riesgo cubre cada herramienta y por qué el trabajo diario y la publicación del artefacto pueden aparecer como Skipped |
| 2:25–3:15 | Los dos equipos, sus IP observadas, puerto HTTP y pestaña Red | El cliente navega al nodo servidor. PHP procesa la petición y accede mediante PDO a PostgreSQL en el nodo servidor |
| 3:15–4:35 | Presentación pública, ingreso, tablero y una operación real (por ejemplo, registrar un acceso o desactivar un servicio). Comprobar el cambio tras recargar | La interfaz, la validación de servidor y la persistencia se observan con un registro creado durante la demostración. Los seis módulos del taller están en la navegación: Servicios, Casilleros, Rutinas, Alimentación, Accesos y Productos |
| 4:35–5:00 | Resultado de conectividad al puerto HTTP, puerto 5432 inaccesible desde el cliente y checks verdes | Cierra con las evidencias de separación de red e integración del software |

Previo a grabar, aplica [la guía de dos nodos](despliegue-dos-nodos.md). Usa las IP observadas, un operador de prueba y datos creados para la demostración. Oculta contraseñas, cookies, tokens y datos personales. Graba la demostración física cuando estén disponibles ambos equipos.

Limitaciones reales: un pipeline en verde no equivale a seguridad absoluta. Las comprobaciones de accesibilidad son automáticas (axe) y de teclado, y queda pendiente la revisión con lector de pantalla. Las fechas se muestran en UTC, identificado de forma explícita. La conversión a America/Guayaquil queda fuera de este incremento para no cambiar la semántica de los filtros.
