# 003 · Casilleros

## Historias

1. P1. Como operador, registro casilleros con código único y los marco en mantenimiento al retirarlos del uso.
2. P1. Como operador, asigno un casillero disponible a un miembro, lo libero cuando se devuelve y consulto su historial.

## Criterios

- RF-003-01. El catálogo registra código único, muestra disponible, ocupado o mantenimiento, y ofrece búsqueda y filtro.
- RF-003-02. Una asignación solo se abre para un casillero disponible y un miembro activo. Cada casillero y cada miembro tienen como máximo una asignación activa.
- RF-003-03. La liberación conserva miembro, casillero, momento de asignación y momento de liberación. Puede consultarse el historial de un casillero.
- RNF-003-01. PostgreSQL garantiza unicidad y operaciones consistentes ante concurrencia. Los formularios requieren sesión, POST y CSRF.

## Casos límite

Código repetido con otra capitalización, casillero ocupado o en mantenimiento, miembro con otra asignación, doble liberación, liberación de un formulario que quedó abierto antes de una reasignación y mantenimiento solicitado mientras está ocupado.

## Éxito y terminado

Los estados visibles coinciden con la base en todo momento. Dos asignaciones incompatibles dejan un único registro activo. Aplica la definición de terminado de CONTRIBUTING.md.
