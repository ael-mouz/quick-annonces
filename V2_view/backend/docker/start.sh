#!/usr/bin/env bash
set -e

# Render's generated secrets are plain base64: Laravel expects the "base64:" prefix.
if [ -n "$APP_KEY" ] && [[ "$APP_KEY" != base64:* ]]; then
    export APP_KEY="base64:$APP_KEY"
fi

php artisan package:discover --ansi
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Both apps can share one database: migrations and seeding are idempotent.
if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    php artisan migrate --force
    php artisan db:seed --force
fi

exec apache2-foreground
