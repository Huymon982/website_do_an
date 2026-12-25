#!/bin/sh
set -eu
: "${APP_SECRET:?Missing APP_SECRET}" "${DB_URL:?Missing DB_URL}" "${RENDER_EXTERNAL_URL:?Missing Render URL}"
export APP_KEY="$(php -r 'echo "base64:".base64_encode(hash("sha256",getenv("APP_SECRET"),true));')"
export APP_URL="$RENDER_EXTERNAL_URL"
php artisan migrate --force
php artisan config:cache
chown -R www-data:www-data storage bootstrap/cache
exec apache2-foreground