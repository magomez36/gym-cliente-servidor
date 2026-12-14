# Seguridad

La cuenta inicial del personal se crea desde el nodo servidor y persiste con hash en PostgreSQL. Su sesión rota al iniciar y cerrar, expira tras 30 minutos de inactividad y configura la cookie HttpOnly, SameSite Lax y Secure por defecto. Cada mutación exige POST y un token de sesión. Las rutas son explícitas y la aplicación responde con errores genéricos ante fallos internos.

Configura HTTPS, permisos mínimos para el usuario de PostgreSQL y una raíz web en public/. Mantén la base de datos inaccesible por la LAN y protege archivos y copias de respaldo con datos personales. Restringe el servidor de demostración a los equipos autorizados.
