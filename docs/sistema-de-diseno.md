# Sistema de diseño Pulso

SPEC 007 · Identidad, temas y componentes. Fuente de verdad para cualquier pantalla nueva o modificada.

## Concepto

Pulso es un espacio deportivo contemporáneo: grafito, metal, luz y precisión. La marca es neutra (negro, blanco, grafito y grises) con un único acento azul mineral reservado para foco, enlaces, estados de navegación y detalles de gráficos. Hay dos contextos:

- **Público** (home y login): fotografía real, composición editorial y titulares grandes.
- **Administrativo** (tablero y módulos): densidad, claridad y eficiencia. Las fotos se limitan al encabezado del tablero y a los módulos de entrenamiento y catálogo. Accesos, Pagos y Miembros no llevan fotografía.

## Marca

- Símbolo: una «P» en negativo sobre una placa de esquinas redondeadas, con un trazo inclinado de impulso. Es un único trazado SVG con `fill-rule="evenodd"` y `currentColor`, por lo que se adapta a ambos temas y es legible a 16 px. Archivos: `public/assets/brand/pulso-simbolo.svg`, `pulso-horizontal.svg` y `favicon.svg` (este último cambia de color con `prefers-color-scheme`).
- Wordmark: «Pulso» en Inter 680, con un tracking de −0,035 em, junto al símbolo (parcial `views/partials/brand.php`).
- Uso: sobre fondos de la paleta en su color de texto primario. Sobre fotografía, solo en blanco con overlay. No se deforma, ni se rota, ni se rellena con degradados o con el acento. Debe quedar un margen libre igual a la mitad del alto del símbolo.

## Paleta

Los tokens viven en `public/assets/css/style.css` (`:root`) con `light-dark()`. No se definen colores fuera de los tokens, salvo los blancos y grafitos fijos de las superficies fotográficas (hero, login y encabezados con imagen), que son oscuras en ambos temas.

| Rol | Token | Claro | Oscuro |
| --- | --- | --- | --- |
| Fondo general | `--color-page` | `#F5F5F4` | `#101113` |
| Superficie principal | `--color-surface` | `#FFFFFF` | `#181A1D` |
| Superficie secundaria (filtros, encabezados de tabla) | `--color-secondary` | `#EDEDEC` | `#222529` |
| Superficie elevada / hover | `--color-elevated` | `#E5E7EB` | `#30343A` |
| Borde suave | `--color-line` | `#D6D9DE` | `#353A41` |
| Borde de control | `--color-control` | `#737982` | `#858B95` |
| Texto primario | `--color-ink` | `#16181B` | `#F5F6F7` |
| Texto secundario | `--color-muted` | `#50565F` | `#B2B7BF` |
| Acción primaria | `--color-primary` | `#20242A` | `#F0F1F3` |
| Texto sobre acción primaria | `--color-on-primary` | `#FFFFFF` | `#16181B` |
| Acento azul mineral (foco, enlace, activo) | `--color-accent` | `#315D76` | `#91B5CA` |
| Fondo de acento | `--color-accent-bg` | `#E6EFF3` | `#20323D` |
| Éxito | `--color-success` / `-bg` | `#166534` / `#E3F4E8` | `#86EFAC` / `#17291E` |
| Advertencia | `--color-warning` / `-bg` | `#92400E` / `#FBF0DA` | `#FCD34D` / `#2E2814` |
| Error | `--color-danger` / `-bg` | `#B91C1C` / `#FBE7E7` | `#FCA5A5` / `#331C1E` |
| Información | `--color-info` / `-bg` | acento | acento |
| Gráfico de ingresos / visitas | `--chart-income` / `--chart-visits` | acento / `#4B5563` | acento / `#C9CDD3` |

Reglas:

- Los botones principales son grafito sobre claro y blanco sobre oscuro. El acento no se usa como relleno de botones.
- Un estado nunca depende solo del color: los badges llevan texto y punto, la advertencia usa además un borde discontinuo y las alertas usan `role="status"` o `role="alert"`.
- Si un borde suave es la única señal de un control, se usa `--color-control`.

### Contraste medido (WCAG 2.x)

| Pareja | Claro | Oscuro |
| --- | --- | --- |
| Texto primario / fondo | 16,31:1 | 17,46:1 |
| Texto secundario / superficie | 7,40:1 | 8,65:1 |
| Texto secundario / superficie elevada | 5,98:1 | 6,21:1 |
| Texto sobre acción primaria | 15,59:1 | 15,74:1 |
| Acento / superficie | 7,10:1 | 8,03:1 |
| Acento / fondo de acento | 6,09:1 | 6,10:1 |
| Borde de control / superficie (no textual, ≥ 3:1) | 4,39:1 | 5,09:1 |
| Borde de control / superficie secundaria | 3,75:1 | 4,49:1 |
| Éxito / fondo de éxito | 6,24:1 | 10,90:1 |
| Advertencia / fondo de advertencia | 6,27:1 | 10,19:1 |
| Error / fondo de error | 5,45:1 | 8,35:1 |

Sobre fotografía, el texto blanco se apoya en un overlay grafito del 70–92 % y supera 11:1 en la zona de lectura.

## Tipografía

Inter Variable 4.1, local (`public/assets/fonts/InterVariable.woff2`, OFL), con `font-display: swap` y precarga. Respaldo: `system-ui, "Segoe UI", Roboto, sans-serif`. Una sola familia.

| Uso | Tamaño | Peso |
| --- | --- | --- |
| Texto de interfaz | 15–16 px, interlineado 1,55 | 400–500 |
| Etiquetas, metadatos y encabezados de tabla | 12–14 px | 500–600 |
| Título de página (`.page-title`) | 26–32 px (`clamp`) | 640 |
| Secciones | 18–22 px | 620 |
| KPI | 28–34 px, `tabular-nums` | 640 |
| Hero público | 36–64 px, interlineado 1,04 | 680 |

Las cifras de tablas, KPI y gráficos usan `font-variant-numeric: tabular-nums`. Las mayúsculas se reservan para las etiquetas de grupo de la navegación.

## Espacio, forma y movimiento

- Escala de 4, 8, 12, 16, 24, 32 y 48 px (`--space-1` a `--space-7`). Márgenes laterales fluidos de 16 a 32 px.
- Radios: 8 px en controles, 14 px en paneles y totalmente redondeados en badges y en el selector de tema.
- Sombras: `--shadow-panel` (sutil) y `--shadow-raised` (hover de tarjetas públicas), más intensas en oscuro.
- Movimiento: 120–160 ms en hover y foco y 420 ms en la entrada de las barras del gráfico. `prefers-reduced-motion` las anula. No hay animaciones infinitas ni parallax.

## Temas

`views/partials/theme-switch.php` muestra tres botones con icono SVG: sol (Tema claro), luna (Tema oscuro) y monitor (Tema del sistema). Es un `role="group"` con `aria-pressed`, `title` y texto oculto accesible. Aparece en la home, el login, el encabezado de invitado y la barra superior autenticada.

`public/assets/js/theme.js` se carga de forma síncrona en `<head>` antes de la hoja de estilos y fija `data-theme` en `<html>` para evitar el destello. Valida el valor de `localStorage['pulso-theme']` (`system`, `light`, `dark`). Sin preferencia guardada usa Sistema, que sigue `prefers-color-scheme` mediante `light-dark()` y responde en vivo a los cambios del sistema operativo. Si el almacenamiento está bloqueado, la elección vale para la página actual. Sin JavaScript, el selector permanece oculto y se aplica el tema del sistema.

## Estructura

- **Shell autenticado** (`views/layouts/header.php`): barra lateral de 240 px con marca, navegación agrupada (Operación, Entrenamiento y Administración), operador con iniciales y Cerrar sesión (POST con CSRF). El módulo actual tiene `aria-current="page"`, fondo secundario, icono y barra de acento. Barra superior con la ruta de navegación, «Sitio público» y el selector de tema. A 56 rem o menos, la barra lateral se convierte en cabecera con un botón Menú (`aria-expanded`). Escape cierra el menú y devuelve el foco. Sin JavaScript, la navegación queda visible.
- **Público** (`views/home/index.php`, `public.css`): cabecera fija con marca, secciones, tema y CTA; hero con foto; propuesta; funciones; arquitectura cliente–servidor; cierre; y pie.
- **Acceso** (`views/auth/login.php`): dos paneles en escritorio (foto y formulario). En móvil va primero el formulario. Incluye «Volver a la página de inicio», selector de tema y un botón real para mostrar u ocultar la contraseña (`aria-pressed`).

## Componentes

| Clases | Uso |
| --- | --- |
| `.page-header`, `.page-title` | Título, descripción y acciones de la página. |
| `.page-banner` (parcial `page-banner.php`) | Título sobre una foto contextual con overlay grafito. Se usa solo en Rutinas, Alimentación, Servicios, Clases, Instructores, Casilleros y Productos. |
| `.summary-strip` | Recuentos reales calculados a partir de los datos de la vista o del modelo. |
| `.btn` + `-primary`, `-secondary`, `-ghost`, `-danger`, `-light`, `-outline-light`, `-sm`, `-lg`, `-block` | Acción principal, secundaria, terciaria, destructiva y variantes sobre foto. Alto mínimo de 44 px (36 px en `-sm` dentro de tablas). |
| `.table`, `.cell-main`, `.cell-sub`, `.identity`, `.avatar`, `.num`, `.actions-cell` | Listados con identidad por iniciales (nunca fotos de stock para personas), importes alineados a la derecha y acciones de fila. Hasta 72 rem la tabla se desplaza dentro de su contenedor (`tabindex="0"`). |
| `.badge-success`, `-warning`, `-danger`, `-neutral`, `-info` | Estados con texto y punto. |
| `.alert-success`, `.alert-error`, `.empty-state` | Confirmaciones, errores y estados vacíos que distinguen «sin registros» de «sin coincidencias». |
| `.form`, `.form-group`, `.form-actions`, `.error`, `.error-message` | Formularios POST con etiqueta visible y error asociado. Con cuatro grupos o más pasan a dos columnas desde 48 rem; los textos largos ocupan el ancho completo. |
| `.form[method="get"]` | Filtros como barra horizontal compacta sobre la superficie secundaria. |
| `.week-grid`, `.week-day`, `.metric-chips` | Semanas de rutinas y alimentación por día. Los días vacíos usan borde discontinuo. |
| `.locker-grid`, `.locker-tile` | Cuadrícula de casilleros con borde de estado: verde para disponible, azul mineral para ocupado y ámbar discontinuo para mantenimiento. |
| `.stock-meter` | Nivel de stock relativo al triple del mínimo, siempre acompañado de cifras y del badge «Stock bajo». |
| `.card-grid`, `.card` | Catálogo de ejercicios. |
| `.chart`, `.chart-bars` | Columnas del tablero con eje, rejilla y valor visible en cada barra, que también sirve de alternativa textual. |

Los iconos se obtienen con `icon('nombre')` (`config/http.php`): trazos lineales de 24 px, decorativos y siempre junto a un texto.

## Verificación

- Revisa a 375, 768 y 1440 px que no haya desplazamiento horizontal del documento.
- Navega con el teclado: salto al contenido, menú móvil (Escape), selector de tema, formularios y foco visible (contorno de 3 px con el acento).
- Prueba Claro, Oscuro y Sistema, recarga, navega, cierra sesión y vuelve a la home. Alterna también la preferencia del sistema operativo.
- `node --test tests/theme.test.cjs` comprueba la lógica del selector. El recorrido de axe y de interacción en Chromium se describe en `docs/estado-ejecucion.md`.
- Queda pendiente una revisión con lector de pantalla.
