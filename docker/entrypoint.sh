#!/bin/sh
set -eu

cd /var/www/html

# Render sets PORT; Apache must listen on it.
PORT="${PORT:-80}"
sed -ri "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Render provides the public URL. Use it when APP_URL is not set explicitly.
if [ -z "${APP_URL:-}" ] && [ -n "${RENDER_EXTERNAL_URL:-}" ]; then
    export APP_URL="$RENDER_EXTERNAL_URL"
fi

# Derive a stable Laravel key from the value Render generates for APP_KEY_SEED.
if [ -z "${APP_KEY:-}" ] && [ -n "${APP_KEY_SEED:-}" ]; then
    APP_KEY="base64:$(php -r 'echo base64_encode(hash("sha256", getenv("APP_KEY_SEED"), true));')"
    export APP_KEY
fi

if [ -z "${APP_KEY:-}" ]; then
    echo "APP_KEY (or APP_KEY_SEED) is not set." >&2
    exit 1
fi

mkdir -p \
    storage/app/public \
    storage/fonts \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache || true

# Clear any cached config from a previous boot before reading the current env.
php artisan config:clear || true
php artisan route:clear || true
php artisan view:clear || true

php artisan storage:link || true

# Neon can be asleep when the container starts, so retry the migrations.
attempt=1
until php artisan migrate --force; do
    if [ "$attempt" -ge 10 ]; then
        echo "Database migrations failed after $attempt attempts." >&2
        exit 1
    fi

    echo "Database not ready (attempt $attempt); retrying in 5 seconds..." >&2
    attempt=$((attempt + 1))
    sleep 5
done

# Seed the demo catalogue once. This never creates the demo user accounts.
if [ "${SEED_DEMO_CATALOG:-true}" = "true" ]; then
    php artisan shop:seed-catalog
fi

# Optional: create or promote an admin from Render environment variables.
if [ -n "${ADMIN_EMAIL:-}" ] && [ -n "${ADMIN_PASSWORD:-}" ]; then
    php artisan shop:create-admin "$ADMIN_EMAIL" \
        --name="${ADMIN_NAME:-Store Admin}" \
        --password="$ADMIN_PASSWORD"
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

chown -R www-data:www-data storage bootstrap/cache || true

exec apache2-foreground
