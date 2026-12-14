# Plan

Refinamiento de aceptación visual (bloques A–F): dirección de arte grafito y metal con acento mineral; tokens centralizados en style.css; Inter Variable local; símbolo SVG original; fotos de Pexels optimizadas a WebP en public/assets/images; selector de tema de tres botones; home y login en public.css con un controlador estático y rutas públicas explícitas (ADR 0003); shell con barra superior; tablero con columnas, alertas y acciones reales; y componentes compartidos aplicados a los once módulos. Las consultas nuevas son la búsqueda y el recuento de miembros y la reutilización de Product::search y Locker::search para las alertas.

El rediseño usa tokens CSS, componentes HTML y JavaScript nativo para temas y navegación. El tablero obtiene series y actividad de PostgreSQL. El seeder se invoca desde CLI en Compose y registra su ejecución de forma transaccional. El PR permanece abierto para revisión visual.

PHP MVC, PDO y PostgreSQL. products conserva catálogo, existencias y umbral. product_movements guarda tipo, stock anterior, stock posterior, operador y fecha. La operación abre una transacción, bloquea el producto, calcula la nueva cantidad, actualiza el producto y escribe su movimiento. Los descuentos o ventas quedan fuera del alcance.

El inicio muestra recuentos de módulos que ya existen mediante consultas reales. Se comprueban validación, stock bajo, historial y atomicidad con PostgreSQL. La aceptación global incluye migración limpia y sobre la instalación anterior, seguridad, flujos originales y nuevos, arranque y verificación de evidencias de dos nodos.
