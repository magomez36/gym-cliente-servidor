#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")"
export PGPASSWORD="${DB_PASSWORD:?Configura DB_PASSWORD}"
exec psql -h "${DB_HOST:-127.0.0.1}" -p "${DB_PORT:-5432}" \
    -U "${DB_USER:?Configura DB_USER}" -d "${DB_NAME:-gimnasio_db}" -v ON_ERROR_STOP=1 -f database/schema.sql
