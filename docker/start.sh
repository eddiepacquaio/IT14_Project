#!/bin/sh
set -e
cd /var/www/html

DB="${DB_DATABASE:-/var/www/html/database/trackandtally.sqlite}"
mkdir -p "$(dirname "$DB")"
[ -f "$DB" ] || touch "$DB"
chown -R www-data:www-data "$(dirname "$DB")" storage bootstrap/cache

mkdir -p storage/app/public/receipts public/private/profiles public/private/ids
chown -R www-data:www-data storage public/private
php artisan storage:link --force || true

php artisan config:clear
php artisan migrate --force
php artisan db:seed --class=OwnerSeeder --force

exec apache2-foreground
