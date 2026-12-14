#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")"
exec php -S "${2:-127.0.0.1}:${1:-8080}" -t public
