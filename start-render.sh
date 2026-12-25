#!/bin/sh
set -eu

mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache storage/logs bootstrap/cache database
touch database/database.sqlite

export APP_KEY="${APP_KEY:-base64:9MT7LADOf46g8DYuPxtQqJIob5Bn2+mG7nhZmpK1vxE=}"
export DB_CONNECTION="sqlite"
export DB_DATABASE="/var/www/html/database/database.sqlite"

chown -R www-data:www-data storage bootstrap/cache database

php artisan config:clear || true
php artisan migrate --force || true
php artisan config:cache || true

PORT="${PORT:-80}"
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/*.conf

exec apache2-foreground
