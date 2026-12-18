#!/bin/sh
set -eu

cd /var/www/html

# Railway provides PORT. Local/docker-compose defaults to 80.
PORT="${PORT:-80}"
export PORT

echo "==> Starting Track&Tally (Laravel) on port ${PORT}"

# --- Runtime directories ---
mkdir -p \
  storage/framework/cache/data \
  storage/framework/sessions \
  storage/framework/views \
  storage/logs \
  bootstrap/cache

# --- Environment file ---
# On Railway, configuration comes from environment variables. We only create a
# minimal .env if none exists so artisan commands have a file to read.
if [ ! -f .env ]; then
  if [ -f .env.example ]; then
    cp .env.example .env
  else
    touch .env
  fi
  echo "==> Created .env (using platform environment variables)"
fi

# --- APP_KEY ---
# Laravel requires an APP_KEY. Set APP_KEY in Railway Variables for stability.
# If it is missing, generate one for this boot (ephemeral on stateless deploys).
if [ -z "${APP_KEY:-}" ]; then
  echo "==> APP_KEY is not set. Generating a temporary key for this boot."
  echo "    Set APP_KEY in Railway Variables to keep sessions stable across deploys."
  php artisan key:generate --force --no-interaction || true
fi

# --- Database ---
DB_CONNECTION="${DB_CONNECTION:-sqlite}"
export DB_CONNECTION

if [ "$DB_CONNECTION" = "sqlite" ]; then
  DB_DATABASE="${DB_DATABASE:-/data/database.sqlite}"
  export DB_DATABASE
  mkdir -p "$(dirname "$DB_DATABASE")"
  if [ ! -f "$DB_DATABASE" ]; then
    touch "$DB_DATABASE"
    echo "==> Created SQLite database at ${DB_DATABASE}"
  fi
fi

# --- Storage link (idempotent) ---
php artisan storage:link --force --no-interaction 2>/dev/null || true

# --- Migrations ---
# Run migrations automatically. Set RUN_MIGRATIONS=false to disable.
RUN_MIGRATIONS="${RUN_MIGRATIONS:-true}"
if [ "$RUN_MIGRATIONS" = "true" ]; then
  echo "==> Running database migrations..."
  php artisan migrate --force --no-interaction
else
  echo "==> Skipping migrations (RUN_MIGRATIONS=${RUN_MIGRATIONS})"
fi

# --- Optimize / clear stale caches ---
# Clear caches to avoid stale config/routes from image build time, then cache
# for production when APP_ENV=production.
php artisan optimize:clear --no-interaction || true
if [ "${APP_ENV:-production}" = "production" ]; then
  php artisan config:cache --no-interaction || true
  php artisan route:cache --no-interaction || true
  php artisan view:cache --no-interaction || true
fi

# --- Permissions ---
chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true
# If DB is sqlite, ensure the web server can write to it.
if [ "$DB_CONNECTION" = "sqlite" ] && [ -n "${DB_DATABASE:-}" ]; then
  chown www-data:www-data "$DB_DATABASE" 2>/dev/null || true
  chown www-data:www-data "$(dirname "$DB_DATABASE")" 2>/dev/null || true
fi

# --- Apache MPM ---
# On Railway the container's mods-enabled/ can contain mpm_event alongside
# mpm_prefork even though the image build disabled it, which makes Apache exit
# with "More than one MPM loaded". Enforce a single MPM at start-up.
a2dismod -f mpm_event mpm_worker >/dev/null 2>&1 || true
a2enmod mpm_prefork >/dev/null 2>&1 || true

# --- Apache port binding (Railway provides PORT) ---
if [ "$PORT" != "80" ]; then
  sed -i "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf 2>/dev/null || true
  sed -i "s/:80>/:${PORT}>/" /etc/apache2/sites-available/000-default.conf 2>/dev/null || true
  # Also ensure the vhost matches the actual PORT.
  cat > /etc/apache2/sites-available/000-default.conf <<APACHE
<VirtualHost *:${PORT}>
    ServerAdmin webmaster@localhost
    DocumentRoot /var/www/html/public

    <Directory /var/www/html/public>
        Options FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog \${APACHE_LOG_DIR}/error.log
    CustomLog \${APACHE_LOG_DIR}/access.log combined
</VirtualHost>
APACHE
fi

echo "==> Track&Tally ready."
exec "$@"