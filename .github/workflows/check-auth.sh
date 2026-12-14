#!/usr/bin/env bash
set -euo pipefail

base_url="http://127.0.0.1:${APP_PORT:-8080}/index.php"
login_route='?controller=auth&action=login'
members_route='?controller=member'
mutating_route='?controller=member&action=store'

work_dir=$(mktemp -d)
trap 'rm -f "$work_dir/cookies" "$work_dir/headers" "$work_dir/body"; rmdir "$work_dir"' EXIT
touch "$work_dir/cookies"

expect_status() {
  local expected=$1 route=$2 status
  shift 2
  status=$(curl --silent --show-error --max-time 10 --cookie "$work_dir/cookies" \
    --cookie-jar "$work_dir/cookies" --dump-header "$work_dir/headers" \
    --output "$work_dir/body" --write-out '%{http_code}' "$@" "$base_url$route")
  printf '%s → %s\n' "$route" "$status"
  if [[ $status != "$expected" ]]; then
    printf 'Se esperaba HTTP %s\n' "$expected" >&2
    return 1
  fi
}

expect_header() {
  tr -d '\r' < "$work_dir/headers" | grep -iFx -- "$1" > /dev/null
}

csrf_token() {
  sed -n 's/.*name="_csrf" value="\([0-9a-f]\{64\}\)".*/\1/p' "$work_dir/body" | sed -n '1p'
}

password=$(openssl rand -hex 24)
printf '%s' "$password" |
  docker compose exec -T app php -r 'echo password_hash(stream_get_contents(STDIN), PASSWORD_DEFAULT), PHP_EOL;' |
  docker compose exec -T app php bin/create-staff.php recepcion

# Rutas públicas mínimas: la presentación y el acceso. El resto exige sesión.
expect_status 200 ''
grep -Fq 'controller=auth&amp;action=login' "$work_dir/body"
if grep -Eq 'name="_csrf"|@example|Resumen del gimnasio' "$work_dir/body"; then
  echo 'La presentación pública expone formularios o datos internos' >&2
  exit 1
fi
expect_status 200 '?controller=home'
expect_status 405 '?controller=home' --data ''
expect_status 303 '?controller=dashboard'
expect_header "Location: /index.php$login_route"
expect_status 303 "$members_route"
expect_header "Location: /index.php$login_route"
expect_status 404 '?controller=member&action=inexistente'
expect_status 404 '?controller=../config'

expect_status 200 "$login_route"
token=$(csrf_token)
test -n "$token"
printf 'username=recepcion&password=%s&_csrf=%s' "$password" "$token" |
  expect_status 303 '?controller=auth&action=authenticate' --data-binary @-
expect_header 'Location: /index.php?controller=dashboard'
unset password

expect_status 200 '?controller=dashboard'
grep -Fq 'Resumen del gimnasio' "$work_dir/body"
expect_status 200 ''
grep -Fq 'Resumen del gimnasio' "$work_dir/body"
expect_status 303 "$login_route"
expect_header 'Location: /index.php?controller=dashboard'

expect_status 200 "$members_route"
token=$(csrf_token)
test -n "$token"
expect_status 405 "$mutating_route"
expect_header 'Allow: POST'
expect_status 403 "$mutating_route" --data ''

expect_status 303 '?controller=auth&action=logout' --data-urlencode "_csrf=$token"
expect_header "Location: /index.php$login_route"
expect_status 303 "$members_route"
expect_header "Location: /index.php$login_route"
expect_status 200 ''
grep -Fq 'Iniciar sesión' "$work_dir/body"
