# Roadmap maestro

La integración es secuencial. Cada fila empieza desde main actualizado tras la fusión de su predecesora.

La rama de cada fila se conserva localmente y en origin después del squash como evidencia de su historial y su Pull Request.

| Spec | Rama | Dependencia de integración | Alcance | Estado |
|---|---|---|---|---|
| 001 | feature/spec-001-fundacion-devsecops | — | MVC, seguridad, instructores, diseño, CI y dos nodos | Integrada en 5f7eb58 · PR #1 |
| 002 | feature/spec-002-servicios | 001 | Catálogo de servicios | Integrada en 5ba84b3 · PR #2 |
| 003 | feature/spec-003-casilleros | 002 | Casilleros e historial de asignación | Integrada en 086f945 · PR #3 |
| 004 | feature/spec-004-rutinas | 003 | Ejercicios, rutinas y asignación | Integrada en e799f52 · PR #4 |
| 005 | feature/spec-005-dietas-semanales | 004 | Planes semanales y asignación | Integrada en 9525640 · PR #5 |
| 006 | feature/spec-006-accesos | 005 | Entradas y salidas físicas | Integrada en e7f3c75 · PR #6 |
| 007 | feature/spec-007-productos | 006 | Inventario, tablero, rediseño transversal y datos de demostración | [PR #7](https://github.com/magomez36/gym-cliente-servidor/pull/7) · Revisión visual pendiente |
