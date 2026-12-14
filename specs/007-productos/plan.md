# Plan

El rediseño usa tokens CSS, componentes HTML y JavaScript nativo para temas y navegación. El tablero obtiene series y actividad de PostgreSQL. El seeder se invoca desde CLI en Compose y registra su ejecución de forma transaccional. El PR permanece abierto para revisión visual.

PHP MVC, PDO y PostgreSQL. products conserva catálogo, existencias y umbral. product_movements guarda tipo, stock anterior, stock posterior, operador y fecha. La operación abre una transacción, bloquea el producto, calcula la nueva cantidad, actualiza el producto y escribe su movimiento. Los descuentos o ventas quedan fuera del alcance.

El inicio muestra recuentos de módulos que ya existen mediante consultas reales. Se comprueban validación, stock bajo, historial y atomicidad con PostgreSQL. La aceptación global incluye migración limpia y sobre la instalación anterior, seguridad, flujos originales y nuevos, arranque y verificación de evidencias de dos nodos.
