#!/usr/bin/env sh
set -eu
cd /app
if [ ! -f .env ]; then cp .env.example .env; fi
if grep -q '^APP_KEY=$' .env; then php artisan key:generate --force; fi
php artisan migrate --force
exec docker-php-entrypoint "$@"
