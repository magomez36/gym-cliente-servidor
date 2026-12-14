# 005 · Alimentación y dietas semanales

## Historias

1. Como operador, preparo y edito un plan de lunes a domingo, con alimentos, cantidades, unidades e indicaciones por comida.
2. Como operador, asigno planes a miembros y consulto su semana alimenticia.

## Criterios

- RF-005-01. Crear y editar planes con nombre y observaciones.
- RF-005-02. Cada fila registra día, desayuno, almuerzo, cena o refrigerio, alimento, cantidad positiva, unidad y observaciones. Se puede editar o retirar una fila y consultar la semana ordenada.
- RF-005-03. Un plan con alimentos se puede asociar a un miembro una sola vez. La consulta muestra el plan vigente con sus alimentos.
- RNF-005-01. Validar cantidades, fechas de la semana, relaciones y entradas. Aplicar español, sesión, POST, CSRF y estilos Pulso.

Los planes guardan lo ingresado por el personal. No generan recomendaciones médicas. Una plantilla se conserva si se elimina el miembro. Aplica la definición de terminado de CONTRIBUTING.md.
