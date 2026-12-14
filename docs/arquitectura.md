# Arquitectura

Navegador cliente → HTTP → public/index.php → controlador → modelo o servicio → PDO → PostgreSQL. El controlador devuelve una vista PHP o una redirección. HTML, CSS y JavaScript llegan desde el mismo servidor.

| Capa | Ubicación |
|---|---|
| Despacho, sesión, validación compartida | public/index.php, config/http.php |
| Gestión de peticiones | controllers/ |
| Persistencia | models/ |
| Presentación | views/, public/assets/ |
| Conexión PDO | config/database.php |
| Restricciones y estructura | database/schema.sql |

Rutas sin sesión: solo `home/index` (presentación estática), `auth/login` y `auth/authenticate`. La raíz muestra la presentación a los invitados y el tablero al personal ([ADR 0003](adr/0003-presentacion-publica.md)). Fuentes, iconos e imágenes se sirven desde `public/assets/`, por lo que la aplicación funciona en una LAN sin Internet.

Mantén consultas en modelos y crea servicios cuando una regla coordine modelos o transacciones. La raíz pública es public/.
