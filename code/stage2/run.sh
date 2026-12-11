#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")"
if [[ ! -f .env ]]; then cp .env.example .env; fi
if [[ ! -f vendor/autoload.php ]]; then composer install --no-interaction --prefer-dist --no-dev; fi
if [[ -z "${APP_KEY:-}" ]] && grep -q '^APP_KEY=$' .env; then php artisan key:generate --force; fi
# Migrate forward only. Normal startup never drops saved data.
php artisan migrate --force
exec php artisan serve --no-reload --host=127.0.0.1 --port="${PORT:-8081}"
