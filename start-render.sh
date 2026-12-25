#!/bin/sh
set -eu

mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache storage/logs bootstrap/cache database
touch database/database.sqlite

export APP_KEY="${APP_KEY:-base64:9MT7LADOf46g8DYuPxtQqJIob5Bn2+mG7nhZmpK1vxE=}"
export DB_CONNECTION="sqlite"
export DB_DATABASE="/var/www/html/database/database.sqlite"

php artisan config:clear || true
php artisan migrate --force || true
php artisan config:cache || true

chown -R www-data:www-data storage bootstrap/cache database
exec apache2-foreground
