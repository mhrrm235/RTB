#!/usr/bin/env bash
set -e

PORT="${PORT:-8080}"
sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/:80/:${PORT}/g" /etc/apache2/sites-available/*.conf

if [ -z "$APP_KEY" ]; then
    export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
fi

mkdir -p /var/www/html/storage/app/public/produk
if [ -d /var/www/html/public/images/produk ]; then
    cp -n /var/www/html/public/images/produk/*.jpg /var/www/html/storage/app/public/produk/ 2>/dev/null || true
fi
php artisan storage:link --force || true

if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    export DB_DATABASE="/var/www/html/database/database.sqlite"
    mkdir -p /var/www/html/database
    touch /var/www/html/database/database.sqlite
fi

php artisan config:clear
php artisan migrate --force
php artisan db:seed --force

php artisan config:cache
php artisan route:cache
php artisan view:cache

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/database
chmod -R a+rX /var/www/html/public

exec apache2-foreground