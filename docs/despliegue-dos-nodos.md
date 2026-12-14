# Demostración cliente-servidor con dos equipos

Identifica las IP de los dos equipos en la misma LAN privada. En Windows usa `ipconfig`. En Linux usa `ip -br address`. Se puede reservar una IP para cada equipo en DHCP. Las direcciones de ejemplo son servidor 192.168.1.20 y cliente 192.168.1.21. Sustituye ambas por las direcciones observadas.

En el servidor sigue [la instalación](../README.md). Con Compose, configura `APP_BIND_IP=192.168.1.20` antes de publicar HTTP en el puerto 8080. Con PHP nativo de demostración ejecuta `php -S 192.168.1.20:8080 -t public` y deja PostgreSQL escuchando en loopback. En Compose conserva PostgreSQL en la red interna.

Permite TCP 8080 desde el cliente. En Windows, desde PowerShell administrador, ejecuta `New-NetFirewallRule -DisplayName "Pulso LAN" -Direction Inbound -Action Allow -Protocol TCP -LocalPort 8080 -RemoteAddress 192.168.1.21 -Profile Private`. En Linux con UFW usa `sudo ufw allow from 192.168.1.21 to any port 8080 proto tcp`. Limita la demo HTTP a una red privada y credenciales de prueba.

Para HTTP nativo lanza PHP desde la misma terminal en que configuraste `$env:APP_SECURE_COOKIE='0'` en Windows o `export APP_SECURE_COOKIE=0` en Linux.

En el cliente ejecuta `Test-NetConnection 192.168.1.20 -Port 8080` en Windows o `curl -fsSL -o /dev/null http://192.168.1.20:8080/` en Linux. Confirma en el navegador que el login abre y registra un instructor de prueba. Recarga y verifica que sigue visible. Comprueba que el puerto 5432 no acepte conexiones desde ese equipo.

Graba las dos IP, la URL, el resultado de conectividad, la petición HTTP en la pestaña Red, la operación persistida y los registros HTTP del servidor. Oculta credenciales, cookies y cualquier dato personal. Para un servicio real configura HTTPS y activa las cookies seguras.
