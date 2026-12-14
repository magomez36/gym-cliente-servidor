# Sistema de diseño Pulso

SPEC 001 · Estilos compartidos para Miembros, Clases y Pagos

## Identidad

Pulso usa ciruela oscura en la cabecera y el pie, un trazo coral como motivo gráfico y superficies cálidas para el trabajo diario. El frambuesa distingue la acción principal de cada pantalla. Los títulos son compactos y de peso alto. La interfaz usa tipografía de sistema y una altura de línea base de 1,5.

Usa español claro en títulos, acciones y mensajes. Empieza las acciones con un verbo cuando ayude a anticipar el resultado, como «Registrar pago» o «Guardar». Expresa los estados con texto legible, por ejemplo «Activo» o «Inactivo». El nombre que imprime el encabezado y los valores de estado vienen de las vistas existentes.

## Patrones de referencia

- Glofox Pro agrupa la operación diaria por tareas como agenda y clientes. En Pulso, Miembros, Clases y Pagos se mantienen a la vista en la navegación, y cada listado sitúa su acción principal antes de la tabla. [Guía de Glofox Pro](https://support.glofox.com/hc/en-us/articles/46421658646292-An-Overview-of-Glofox-Pro)
- Mindbody Business reúne agenda, clientes y cobros en móvil. En Pulso, las acciones de alta y guardado ocupan el ancho disponible en pantallas estrechas, y los campos mantienen su etiqueta encima. [Mindbody Business App](https://www.mindbodyonline.com/business/business-app)

## Tokens

La hoja compartida define los tokens en `:root`. Los ratios corresponden a colores sólidos y se muestran redondeados.

| Uso | Colores o medida | Contraste |
| --- | --- | --- |
| Texto principal sobre fondo cálido | `#291e30` sobre `#f8f5f3` | 14,63:1 |
| Texto secundario sobre panel | `#625467` sobre `#ffffff` | 7,04:1 |
| Texto de navegación sobre ciruela | `#fdf8ff` sobre `#24182e` | 16,10:1 |
| Acción principal | `#ffffff` sobre `#a12e4a` | 6,99:1 |
| Éxito | `#205a45` sobre `#e6f4eb` | 7,09:1 |
| Advertencia | `#704508` sobre `#fff1d5` | 7,39:1 |
| Error o acción destructiva | `#9c2637` sobre `#fce8eb` | 6,51:1 |
| Borde de campo sobre blanco | `#817186` sobre `#ffffff` | 4,53:1 |
| Foco en contenido sobre fondo cálido | `#613682` sobre `#f8f5f3` | 8,20:1 |
| Foco en navegación sobre ciruela | `#ff9f91` sobre `#24182e` | 8,53:1 |

La escala de espacio va de 0,25 a 3 rem. Los controles usan un radio de 0,625 rem y los paneles, de 1 rem. El ancho máximo del contenido es de 76 rem con márgenes laterales fluidos de 1 a 2 rem.

## Componentes

| Clases existentes | Uso |
| --- | --- |
| `.header`, `.logo`, `.nav`, `.nav-link`, `.footer` | Marca, navegación y pie. El trazo de pulso es decorativo. Si una vista declara `aria-current="page"`, el enlace se subraya. |
| `.actions`, `.btn`, `.btn-primary`, `.btn-secondary`, `.btn-danger`, `.btn-sm` | Alta o guardado como acción principal, edición o cancelación como secundaria y eliminación en la variante destructiva. `.btn-sm` mantiene la altura del objetivo táctil. |
| `.table`, `.actions-cell`, `.text-center` | Listados con encabezados y acciones de fila. Los mensajes vacíos quedan alineados al inicio cuando la tabla se puede desplazar, para que se lean desde su posición inicial. |
| `.form`, `.form-group`, `.form-actions`, `.error`, `.error-message` | Etiquetas sobre los campos, validación junto al control y acciones después de los campos. |
| `.badge-success`, `.badge-warning`, `.alert-success`, `.alert-error` | Mensajes y estados identificados por su texto y reforzados por color. |

## Comportamiento adaptable y accesibilidad

- A 375 px la navegación queda debajo de la marca y los botones principales y de formulario ocupan el ancho disponible. Desde 48 rem hacia abajo, los listados desplazan sus columnas dentro de la propia tabla y apilan las acciones de fila. A 320 px, revisa también el reajuste del contenido general. [WCAG 2.2 · Reajuste](https://www.w3.org/WAI/WCAG22/Understanding/reflow.html)
- Los enlaces de navegación, botones y campos tienen una altura mínima de 2,75 rem, equivalente a 44 px con el tamaño base del navegador de 16 px. [WCAG 2.2 · Tamaño mínimo del objetivo](https://www.w3.org/WAI/WCAG22/Understanding/target-size-minimum.html)
- El foco de teclado usa un contorno de 3 px con separación de 3 px. Comprueba con Tab y Mayús+Tab la navegación, las acciones de fila y los formularios. En colores forzados, el contorno usa el color de resaltado del sistema. [WCAG 2.2 · Foco visible](https://www.w3.org/WAI/WCAG22/Understanding/focus-visible.html)
- Para AA, verifica un mínimo de 4,5:1 para texto normal, 3:1 para texto grande y 3:1 para los límites o indicadores visuales necesarios para identificar controles y sus estados. Revisa también los estados al pasar el puntero y al enfocar. [WCAG 2.2 · Contraste mínimo](https://www.w3.org/WAI/WCAG22/Understanding/contrast-minimum.html), [WCAG 2.2 · Contraste no textual](https://www.w3.org/WAI/WCAG22/Understanding/non-text-contrast.html)
- La comprobación de conformidad de las vistas completas incluye la semántica de las tablas desplazables por navegador y lector de pantalla, el nombre accesible de los controles y el anuncio de alertas y errores. Los dos últimos dependen del HTML y del comportamiento existentes.
