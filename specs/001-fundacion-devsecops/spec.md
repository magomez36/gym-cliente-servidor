# 001 Fundación técnica y DevSecOps

## Historias principales

1. P1. Como operador, quiero entrar con una cuenta persistente y gestionar miembros, clases, instructores y pagos desde la misma interfaz.
2. P1. Como responsable técnico, quiero reproducir la instalación y verificar en CI cada cambio del sistema.
3. P2. Como responsable del taller, quiero operar la aplicación desde un segundo equipo con una interfaz accesible.

## Criterios de aceptación

- P1 · RF-001 Operación del personal. Dado un operador configurado, puede iniciar y cerrar sesión. Una solicitud anónima redirige a login. Una mutación por GET devuelve 405 y un POST sin CSRF devuelve 403. Una ruta desconocida devuelve 404.
- P1 · RF-002 Gestión original. El personal puede operar miembros, clases, instructores y pagos. El registro de instructores persiste y las clases existentes conservan sus nombres. Un miembro con pagos conserva su historial.
- P1 · RF-003 Calidad. Un PR ejecuta sintaxis, validación de Composer, PHPCS, PHPStan, PHPUnit con PostgreSQL, auditoría de dependencias, secretos y arranque del paquete.
- P2 · RF-004 Operación por red. Un segundo equipo abre la URL del servidor y completa una operación sin conectarse a PostgreSQL.
- P2 · RNF-001 Interfaz en español con navegación por teclado, foco visible, contraste AA y uso a 375 px.

Casos límite: arreglos en campos escalares, IDs ausentes, fecha inválida, duplicados y fallo de conexión. Entidades: miembro, clase, instructor, tipo de membresía y pago. Éxito: cuatro módulos originales operables con una instalación limpia y todos los controles obligatorios verdes.

## Aclaraciones

La cuenta de operación se aprovisiona en el servidor y persiste con hash en PostgreSQL. Se protege el historial de pagos mediante restricción referencial. La demo utiliza una red privada y PostgreSQL permanece en el nodo servidor.

## Definición de terminado

Aplica la definición de [CONTRIBUTING.md](../../CONTRIBUTING.md). Vincula evidencias con los criterios RF-001 a RF-004 y RNF-001.
