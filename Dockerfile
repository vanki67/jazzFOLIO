FROM php:8.3-apache

# Las dependencias se instalan dentro de Docker.
RUN apt-get update && apt-get install -y --no-install-recommends \
    libsqlite3-dev libonig-dev unzip git \
    && if ! php -m | grep -qi '^pdo_sqlite$'; then docker-php-ext-install pdo_sqlite; fi \
    && if ! php -m | grep -qi '^mbstring$'; then docker-php-ext-install mbstring; fi \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
RUN mkdir -p bootstrap/cache storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs \
    && composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader \
    && chown -R www-data:www-data storage bootstrap/cache

# El script prepara la base de datos antes de iniciar Apache.
ENTRYPOINT ["sh", "/var/www/html/docker/start.sh"]
CMD ["apache2-foreground"]
