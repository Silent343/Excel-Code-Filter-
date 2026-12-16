FROM node:24-alpine AS web
WORKDIR /web
COPY frontend/package*.json ./
RUN npm ci
COPY frontend/ ./
RUN npm run build

FROM php:8.4-apache
RUN apt-get update && apt-get install -y --no-install-recommends libpq-dev unzip \
    && docker-php-ext-install pdo_pgsql && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
WORKDIR /var/www/html
COPY backend/composer.* ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-autoloader
COPY backend/ ./
COPY --from=web /web/dist/ public/
COPY deploy/site.conf /etc/apache2/sites-available/000-default.conf
RUN mkdir -p bootstrap/cache storage/framework/views storage/logs \
    && composer dump-autoload --no-dev -o \
    && chown -R www-data:www-data storage bootstrap/cache
COPY deploy/start.sh /usr/local/bin/start-demo
CMD ["sh", "/usr/local/bin/start-demo"]
