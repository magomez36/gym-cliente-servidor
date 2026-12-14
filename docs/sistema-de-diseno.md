# Sistema de diseño Pulso

SPEC007 · Rediseño transversal

## Identidad y temas

Pulso usa superficies y texto monocromáticos, tipografía de sistema y una altura de línea base de 1,5. Los títulos mantienen una jerarquía compacta. Las acciones empiezan con un verbo cuando ayuda a anticipar el resultado, como «Registrar pago» o «Guardar». Los estados se expresan en español con texto como «Activo», «Inactivo» o «Stock bajo».

| Token compartido | Claro | Oscuro |
| --- | --- | --- |
| Fondo `--color-page` | `#FAFAFA` | `#09090B` |
| Superficie `--color-surface` | `#FFFFFF` | `#111113` |
| Superficie elevada `--color-elevated` | `#FFFFFF` | `#18181B` |
| Texto `--color-ink` | `#18181B` | `#FAFAFA` |
| Texto secundario `--color-muted` | `#52525B` | `#A1A1AA` |
| Separador `--color-line` | `#E4E4E7` | `#27272A` |
| Borde de control `--color-control` | `#737373` | `#929292` |
| Superficie secundaria `--color-secondary` | `#EDEDED` | `#242424` |
| Superficie secundaria al pasar el puntero `--color-secondary-hover` | `#E0E0E0` | `#303030` |
| Fondo primario al pasar el puntero `--color-primary-hover` | `#303030` | `#D9D9D9` |
| Texto sobre acción primaria `--color-on-primary` | `#FFFFFF` | `#18181B` |

`--color-primary` y `--color-focus` heredan `--color-ink`. Los estados usan los tokens `--color-success`, `--color-warning` y `--color-danger` para texto y sus variantes `-bg` para fondos. El texto visible, la variedad de borde y los roles de alertas distinguen los estados.

El selector `#pulso-theme` ofrece Sistema, Claro y Oscuro. `theme.js` lee la clave `pulso-theme` de `localStorage` antes de aplicar la hoja de estilos. Sistema sigue los cambios de preferencia del dispositivo mediante CSS. Si el navegador bloquea el almacenamiento, la selección funciona durante la visita actual.

## Estructura y componentes

- La barra lateral ocupa 15 rem y el contenido tiene un ancho máximo de 76 rem con márgenes fluidos de 1 a 2 rem. La escala de espaciado va de 0,25 a 3 rem. Los controles usan un radio de 0,625 rem y los paneles de 1 rem.
- La navegación agrupa los módulos en Operación, Entrenamiento y Administración. El módulo actual lleva `aria-current="page"`. A 56 rem o menos, Menú abre la navegación en el flujo de la página. Escape lo cierra y devuelve el foco al botón. Sin JavaScript, la navegación permanece visible.
- La zona de cuenta muestra el nombre de sesión y la acción Cerrar sesión. El acceso muestra el formulario centrado y el selector de tema en la cabecera. Los iconos Lucide de los controles son decorativos y acompañan texto visible.

| Clases | Uso |
| --- | --- |
| `.dashboard-grid`, `.dashboard-metric`, `.dashboard-value` | Cuadrícula compartida de métricas con columnas que se ajustan al espacio. `dashboard.css` puede usar los tokens de superficie, texto, espaciado, radio y sombra de `style.css`. |
| `.actions`, `.btn`, `.btn-primary`, `.btn-secondary`, `.btn-danger`, `.btn-sm` | Alta o guardado como acción principal, edición o cancelación como secundaria y eliminación como destructiva. Las variantes mantienen objetivos de 44 px de alto. |
| `.table`, `.actions-cell`, `.text-center` | Encabezados, listados y acciones de fila. Hasta 72 rem, las columnas pueden desplazarse dentro de la tabla y las acciones de fila se apilan. Las tablas desplazables llevan nombre accesible y `tabindex="0"` en la vista. |
| `.form`, `.form-group`, `.form-actions`, `.error`, `.error-message` | Campos con etiqueta visible, mensajes de error junto al control y acciones al final. Usa `aria-invalid="true"` y asocia el error al campo cuando corresponda. |
| `.badge-success`, `.badge-warning`, `.alert-success`, `.alert-error` | Estados con texto. Usa `role="status"` para confirmaciones y `role="alert"` para errores que deban anunciarse. |

## Verificación

- A 375 y 1440 px, abre el acceso, Inicio y Productos. Comprueba el ancho del documento, el área desplazable de las tablas, la marca del módulo actual y las acciones principales.
- Usa Tab, Mayús+Tab, Intro y Escape para comprobar el salto al contenido, el menú móvil, el selector, los formularios y la navegación. El foco tiene un contorno de 3 px con separación de 3 px y usa el color de resaltado del sistema en colores forzados.
- Selecciona Oscuro, recarga y navega a otro módulo para comprobar la persistencia. Selecciona Sistema y alterna la preferencia del dispositivo.
- El texto principal sobre el fondo alcanza 16,97:1 en claro y 19,06:1 en oscuro. Sobre el fondo secundario de interacción, el texto secundario alcanza 5,86:1 y 5,15:1 y los bordes de control 3,59:1 y 4,24:1. Revisa los nombres accesibles y el anuncio de errores con lector de pantalla. [WCAG 2.2 · Contraste mínimo](https://www.w3.org/WAI/WCAG22/Understanding/contrast-minimum.html) · [WCAG 2.2 · Contraste no textual](https://www.w3.org/WAI/WCAG22/Understanding/non-text-contrast.html)

La revisión local del 14 de diciembre de 2026 usó Chromium y PostgreSQL 18 con datos de prueba. Confirmó las 11 rutas a 375 y 1440 px, el tema en recargas y cambios del sistema, el menú por teclado, el salto al contenido, el desplazamiento de la tabla de inventario y la navegación con JavaScript desactivado. Queda pendiente la verificación con lector de pantalla.
