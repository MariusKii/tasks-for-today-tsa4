#!/bin/sh
set -eu
: "${APP_KEY:?Set a persistent APP_KEY in the hosting environment before starting.}"
: "${APP_URL:?Set APP_URL to the public HTTPS URL.}"
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    echo 'Deployment requires an external PostgreSQL database; free hosting has no persistent SQLite disk.' >&2
    exit 1
fi
if [ -n "${RENDER_EXTERNAL_URL:-}" ]; then
    export APP_URL="$RENDER_EXTERNAL_URL"
fi
# Render's generated values are base64-encoded 32-byte secrets.
case "$APP_KEY" in base64:*) ;; *) export APP_KEY="base64:$APP_KEY" ;; esac
PORT="${PORT:-10000}"
case "$PORT" in ''|*[!0-9]*) echo 'PORT must be numeric.' >&2; exit 1;; esac
sed -ri "s/^Listen [0-9]+/Listen $PORT/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:$PORT>/" /etc/apache2/sites-available/000-default.conf
mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
php artisan config:clear
php artisan migrate --force
if [ "${SEED_DEMO_DATA:-false}" = "true" ]; then
    php artisan db:seed --class=DeploymentSeeder --force
fi
php artisan config:cache
php artisan route:cache
php artisan view:cache
exec apache2-foreground
