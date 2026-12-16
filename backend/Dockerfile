FROM php:8.4-cli
RUN apt-get update && apt-get install -y --no-install-recommends libpq-dev unzip \
    && docker-php-ext-install pdo_pgsql && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
WORKDIR /srv/api
COPY composer.* ./
RUN composer install --no-interaction --prefer-dist --no-progress
COPY . .
RUN mkdir -p bootstrap/cache storage/framework/views storage/logs && composer dump-autoload -o
CMD ["sh", "start.sh"]
