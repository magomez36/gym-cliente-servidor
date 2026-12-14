# Recursos visuales y licencias

Todos los recursos se sirven localmente desde el nodo servidor (`public/assets/`). La aplicación no carga fuentes, iconos ni imágenes remotas en tiempo de ejecución y funciona en una LAN sin Internet.

## Fotografías

Fuente: [Pexels](https://www.pexels.com/). Licencia: [Pexels License](https://www.pexels.com/license/). Permite el uso gratuito, comercial y no comercial, con modificaciones y sin atribución obligatoria. No se pueden vender copias sin modificar, presentar a las personas fotografiadas como respaldo del producto ni usarlas de forma ofensiva. Pulso acredita igualmente a cada autor.

Se consultaron el 14 de diciembre de 2026. En cada página individual figuraban la etiqueta «Free», el autor y las dimensiones originales. Las imágenes se descargaron desde el enlace público de Pexels, se redimensionaron y se convirtieron a WebP (calidad 70–72). Solo se usan como contexto: ninguna representa a miembros, instructores ni personal reales de Pulso, y ninguna se asocia a un registro de datos.

| Archivo local | Uso | Autor | Página de origen | Tamaño |
| --- | --- | --- | --- | --- |
| `images/gimnasio-sala-principal-1920.webp`, `-960.webp` | Hero de la home (decorativa) | Max Vakhtbovych | [7031706](https://www.pexels.com/photo/various-fitness-machines-in-modern-spacious-gym-7031706/) | 218 KB / 75 KB |
| `images/entrenadora-cuerdas-de-batalla.webp` | Panel visual del login (decorativa) | Julia Larson | [6455771](https://www.pexels.com/photo/ethnic-woman-exercising-with-battling-ropes-near-male-trainer-6455771/) | 75 KB |
| `images/entrenador-sesion-personal-1200.webp`, `-800.webp` | Home (propuesta), Instructores y Clases | Vitaly Gariev | [39219677](https://www.pexels.com/photo/personal-trainer-coaching-man-doing-push-ups-39219677/) | 36 KB / 21 KB |
| `images/clase-grupal-yoga-1200.webp`, `-800.webp` | Home (servicios y clases), Servicios | Vitaly Gariev | [39190415](https://www.pexels.com/photo/group-yoga-class-in-minimalist-studio-setting-39190415/) | 22 KB / 14 KB |
| `images/mancuernas-en-rack.webp` | Home (rutinas), Rutinas | Ivan S | [4164763](https://www.pexels.com/photo/silver-dumbbells-on-rack-4164763/) | 67 KB |
| `images/comidas-preparadas-semana.webp` | Home (alimentación), Alimentación | Justin Doherty | [4929677](https://www.pexels.com/photo/top-view-of-dishes-on-table-4929677/) | 117 KB |
| `images/vestuario-casilleros.webp` | Home (casilleros), Casilleros | Ivan S | [4162587](https://www.pexels.com/photo/locker-room-with-benches-4162587/) | 18 KB |
| `images/kettlebells-entrenamiento-funcional-800.webp` | Encabezado del tablero (decorativa) | cottonbro studio | [7671465](https://www.pexels.com/photo/close-up-view-of-kettlebells-7671465/) | 31 KB |
| `images/botella-y-mancuerna.webp` | Productos (categoría genérica) | Arun kachhwaha | [29495729](https://www.pexels.com/photo/dumbbell-and-water-bottle-on-gym-bench-29495729/) | 35 KB |

Se descartaron dos candidatas verificadas porque mostraban una marca comercial o rótulos visibles: una bicicleta de ciclismo indoor (35567443) y una sala con señalética (29526371). La búsqueda en Wikimedia Commons no dio material adecuado.

Todas las fotos se marcan como decorativas (`alt=""`) porque el texto adyacente transmite la información. Ninguna contiene texto imprescindible.

## Tipografía

[Inter 4.1](https://github.com/rsms/inter/releases/tag/v4.1), de Rasmus Andersson y los autores del proyecto Inter. Archivo local `fonts/InterVariable.woff2` (344 KB, pesos 100–900). Licencia: [SIL Open Font License 1.1](https://openfontlicense.org/), copiada en `public/assets/fonts/Inter-LICENSE.txt`. Se descargó desde la versión oficial de GitHub.

## Iconos

Trazos lineales de 24 px de estilo [Lucide](https://lucide.dev/) (licencia ISC), reescritos como figuras SVG simplificadas en la función `icon()` de `config/http.php`. Son decorativos (`aria-hidden="true"`) y siempre acompañan a un texto visible o a un nombre accesible.

## Marca

El símbolo y el wordmark de Pulso son originales de este proyecto (`public/assets/brand/`). Ver las reglas de uso en el [sistema de diseño](sistema-de-diseno.md#marca).
