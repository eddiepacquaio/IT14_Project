#!/bin/sh
set -eu

if [ "${RENDER:-}" = true ]; then
    export APP_ENV=production APP_DEBUG=false APP_URL="${RENDER_EXTERNAL_URL:?}"
    export SESSION_DRIVER=file SESSION_SECURE_COOKIE=true CACHE_STORE=file QUEUE_CONNECTION=sync LOG_CHANNEL=stderr
    export DB_CONNECTION=sqlite DB_DATABASE=/var/www/html/storage/demo.sqlite
    # Derive a fixed-size Laravel key from the Render secret, or use an ephemeral key.
    export APP_KEY="$(php -r 'echo "base64:".base64_encode(hash("sha256", getenv("APP_KEY") ?: random_bytes(32), true));')"
    mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs public/private
    if [ ! -s "$DB_DATABASE" ]; then
        php -r '$db = new PDO("sqlite:" . getenv("DB_DATABASE") . ".tmp"); $db->exec(file_get_contents("docker/schema.sql"));'
        mv "$DB_DATABASE.tmp" "$DB_DATABASE"
    fi
    chown -R www-data:www-data storage bootstrap/cache public/private
    sed -i "s/^Listen 80$/Listen ${PORT:-10000}/" /etc/apache2/ports.conf
    sed -i "s/\*:80>/*:${PORT:-10000}>/" /etc/apache2/sites-available/000-default.conf
    printf '%s\n' 'SetEnv HTTPS on' '<Directory "/var/www/html/public/private">' 'Require all denied' '</Directory>' > /etc/apache2/conf-enabled/render.conf
fi

exec apache2-foreground
