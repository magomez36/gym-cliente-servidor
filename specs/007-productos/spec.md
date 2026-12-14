# 007 · Productos e inventario

## Historias

1. Como operador, registro y edito productos con SKU, categoría, precio y mínimo de stock; busco y filtro para localizar productos bajos.
2. Como operador, registro entradas, salidas y ajustes y consulto el historial con responsables. Como responsable, observo indicadores reales en el tablero.

## Criterios

- RF-007-04. Tablero con KPI, ingresos y accesos por fecha, actividad y acciones, con datos reales de PostgreSQL.
- RNF-007-02. Identidad grafito con acento azul mineral, marca propia (símbolo y wordmark), Inter local, temas claro, oscuro y sistema persistentes mediante un selector de sol, luna y monitor, navegación accesible y pantallas verificadas a 375 y 1440 px en ambos temas.
- RF-007-06. Presentación pública en la raíz para invitados, con propuesta, funciones y arquitectura reales, y acceso al login. No expone datos internos ni inventa cifras, precios o testimonios. Las rutas públicas se limitan a la presentación y al acceso. El login se presenta en dos paneles con retorno a la presentación, control de tema y opción de mostrar la contraseña.
- RNF-007-03. Fotografías reales con licencia verificada, servidas localmente, optimizadas y registradas con autor, origen y licencia. Nunca representan a miembros ni al personal. La aplicación no realiza peticiones a otros orígenes.
- RF-007-05. Seeder explícito, idempotente y aislado para poblar una demostración con datos sintéticos relacionados.

- RF-007-01. SKU único sin distinción de mayúsculas, precio decimal no negativo, mínimos enteros y ficha editable. Las existencias se modifican mediante movimientos.
- RF-007-02. Entrada suma, salida resta y ajuste fija la cantidad contada. Todo movimiento registra cantidades anterior y final, motivo, operador y hora. Nunca se confirma stock negativo.
- RF-007-03. Listado y filtro de stock bajo incluyen cantidades iguales al mínimo. El tablero consulta PostgreSQL para mostrar los indicadores operativos disponibles.
- RNF-007-01. Cambios transaccionales, sesión, validación, CSRF, vista móvil y verificación global de módulos.

Los productos nuevos empiezan con cero existencias y la carga inicial se registra como entrada. Un ajuste debe cambiar el stock. No se eliminan productos con historial. Aplica la definición de terminado de CONTRIBUTING.md.
