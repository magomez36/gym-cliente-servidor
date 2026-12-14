#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")"
composer validate --strict
composer security
find bin config models controllers public views tests -type f -name '*.php' \
    -exec sh -c 'for file do php -l "$file" || exit 1; done' sh {} +
composer lint
composer analyse
composer test
