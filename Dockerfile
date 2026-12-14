FROM node:22-slim AS assets
WORKDIR /app
COPY . .
RUN if [ -f package.json ]; then npm install && npm run build; fi

FROM php:8.4-apache

RUN apt-get update \
    && apt-get install -y git unzip libzip-dev \
    && docker-php-ext-install zip bcmath \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

RUN sed -ri 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf \
    && printf '<Directory /var/www/html/public>\n    AllowOverride All\n    Require all granted\n</Directory>\n' > /etc/apache2/conf-available/laravel.conf \
    && a2enconf laravel

RUN apt-get update && apt-get install -y libicu-dev && docker-php-ext-install intl

RUN apt-get update && apt-get install -y tesseract-ocr

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .
COPY --from=assets /app/public ./public

RUN mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && COMPOSER_MAX_PARALLEL_HTTP=4 composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader \
    && chown -R www-data:www-data storage bootstrap/cache

EXPOSE 80

CMD ["sh", "-c", "touch database/trackandtally.sqlite && php artisan migrate --force && chown -R www-data:www-data database storage bootstrap/cache && exec apache2-foreground"]
