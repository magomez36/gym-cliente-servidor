# 004 · Rutinas de ejercicios

## Historias

1. P1. Como instructor, quiero registrar ejercicios y crear o editar rutinas semanales, con sesiones organizadas por día.
2. P1. Como personal, quiero asignar rutinas a miembros y consultar lo que cada miembro tiene asignado.

## Requisitos y aceptación

- RF-004-01. El catálogo persiste nombre de ejercicio e indicaciones. El instructor puede crear y editar sus registros.
- RF-004-02. Una rutina persistente contiene días de lunes a domingo y ejercicios ordenados por día. Cada fila permite editar series, repeticiones, descanso en segundos e indicaciones.
- RF-004-03. Una asignación enlaza rutina y miembro con claves foráneas. La consulta presenta la semana de las rutinas asignadas y evita duplicados.
- RNF-004-01. Formularios en español con validación del servidor, sesión y CSRF.

## Casos límite

Día inválido, cero series o repeticiones, descanso negativo, identificador inexistente y asignación repetida. Una rutina sin ejercicios se muestra como vacía y puede completarse antes de asignar.

## Aclaraciones

Las asignaciones consultan la rutina vigente y reflejan sus ediciones. Los nombres son únicos en cada catálogo sin distinguir mayúsculas. Cada ejercicio de una sesión admite de 1 a 100 series, de 1 a 1000 repeticiones y de 0 a 3600 segundos de descanso. Se ordena por día y por alta dentro del día.

## Éxito y terminado

Los cambios semanales y asignaciones permanecen al recargar. Aplica la definición de terminado de CONTRIBUTING.md.
