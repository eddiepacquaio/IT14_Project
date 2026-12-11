#!/bin/sh
set -e

cd /var/www/html

rm -f bootstrap/cache/packages.php bootstrap/cache/services.php bootstrap/cache/config.php bootstrap/cache/events.php bootstrap/cache/routes-v7.php

if [ ! -f .env ]; then
    cp .env.example .env
fi

touch database/database.sqlite

APP_KEY_VALUE=$(grep '^APP_KEY=' .env | cut -d= -f2-)
if [ -z "$APP_KEY_VALUE" ]; then
    php artisan key:generate --force --ansi
fi

php artisan config:clear --ansi
php artisan migrate --force --ansi
php artisan storage:link --ansi >/dev/null 2>&1 || true

chown -R www-data:www-data storage bootstrap/cache database/database.sqlite

exec "$@"
