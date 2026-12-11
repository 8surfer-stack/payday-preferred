FROM composer:2 AS composer
FROM php:8.3-fpm
RUN apt-get update && apt-get install -y --no-install-recommends unzip git libonig-dev && docker-php-ext-install mbstring pdo_mysql && rm -rf /var/lib/apt/lists/*
COPY --from=composer /usr/bin/composer /usr/local/bin/composer
WORKDIR /app
COPY . .
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader && chown -R www-data:www-data storage bootstrap/cache
COPY docker-entrypoint.sh /usr/local/bin/payday-entrypoint
ENTRYPOINT ["/usr/local/bin/payday-entrypoint"]
CMD ["php-fpm"]
