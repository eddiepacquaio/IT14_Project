# ==========================================
# Track & Tally - Railway (Laravel + Apache)
# Multi-stage: builds Vite assets, then runs
# PHP 8.2 + Apache serving /public.
# ==========================================

# ---------- Frontend build ----------
FROM node:22-alpine AS frontend
WORKDIR /app
COPY package*.json ./
RUN npm config set registry https://registry.npmjs.org/ \
    && npm config set fetch-retries 5 \
    && npm config set fetch-retry-mintimeout 20000 \
    && npm config set fetch-retry-maxtimeout 120000 \
    && if [ -f package-lock.json ]; then npm ci --no-audit --no-fund; else npm install --no-audit --no-fund; fi
COPY . .
RUN npm run build

# ---------- PHP / Apache runtime ----------
FROM php:8.2-apache

# System deps + PHP extensions required by Laravel 12 + this app
# (sqlite + pdo_sqlite for default DB; pdo_mysql/pgsql for managed DBs)
RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    unzip \
    libzip-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libicu-dev \
    libxml2-dev \
    libonig-dev \
    libsqlite3-dev \
    libcurl4-openssl-dev \
    libpq-dev \
    tesseract-ocr \
    tesseract-ocr-eng \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
       bcmath \
       exif \
       pcntl \
       gd \
       zip \
       intl \
       opcache \
       pdo_sqlite \
       pdo_mysql \
       pdo_pgsql \
    && a2dismod mpm_event mpm_worker || true \
    && a2enmod mpm_prefork rewrite headers \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# PHP runtime settings (uploads)
COPY docker-php.ini /usr/local/etc/php/conf.d/zz-local.ini

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Install PHP deps (cached layer)
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader \
    --no-scripts

# Application source
COPY . .

# Built frontend assets
COPY --from=frontend /app/public/build ./public/build

# Apache vhost (DocumentRoot -> /public) + host-specific startup scripts
COPY docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf
COPY docker/railway-start.sh /usr/local/bin/railway-start.sh
COPY docker/container-start.sh /usr/local/bin/container-start.sh

RUN sed -i '1s/^\xEF\xBB\xBF//' /usr/local/bin/railway-start.sh \
    && sed -i '1s/^\xEF\xBB\xBF//' /usr/local/bin/container-start.sh \
    && sed -i 's/\r$//' /usr/local/bin/railway-start.sh \
    && sed -i 's/\r$//' /usr/local/bin/container-start.sh \
    && chmod +x /usr/local/bin/railway-start.sh \
    && chmod +x /usr/local/bin/container-start.sh \
    && mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

# Railway injects PORT at runtime. Default 8080 for non-Railway runs.
ENV PORT=8080
EXPOSE 8080

ENTRYPOINT ["sh", "/usr/local/bin/container-start.sh"]
CMD ["apache2-foreground"]
