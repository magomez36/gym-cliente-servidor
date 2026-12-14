#!/usr/bin/env bash
set -euo pipefail
server=${1:?Indica la IP del nodo servidor}
port=${2:-8080}
curl -fsSL --max-time 10 --output /dev/null "http://${server}:${port}/"
printf 'Abre en el navegador: http://%s:%s/\n' "$server" "$port"
