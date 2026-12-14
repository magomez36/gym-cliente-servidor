# 006 · Gestión de accesos

## Historias

1. Como operador, busco a un miembro y registro su entrada cuando su membresía está vigente y su estado es activo.
2. Como operador, registro la salida de una visita abierta y consulto el historial por miembro y fechas.

## Criterios

- RF-006-01. Buscar por nombre o correo y distinguir si el miembro puede entrar. La fecha del pago es el primer día de vigencia y el día que resulta de sumar la duración es el primer día fuera de vigencia.
- RF-006-02. Registrar una sola entrada abierta por miembro. Una salida cierra exactamente la visita seleccionada y permite otra entrada si el miembro sigue habilitado.
- RF-006-03. Ver entrada, salida y operadores con filtro por miembro y fechas de entrada en UTC.
- RNF-006-01. Registrar hora en PostgreSQL y operador a partir de la sesión. Validar POST y CSRF. Mantener historial y rechazar conflictos sin alterar la visita.

La aplicación registra asistencia física. No acciona cerraduras o hardware. Aplica la definición de terminado de CONTRIBUTING.md.

Las fechas de cobertura y los filtros se interpretan en UTC, al igual que los tiempos mostrados. Cada pago acredita el período de su tipo de membresía a partir de la fecha registrada. El historial de accesos impide borrar al miembro u operador relacionado.
