FROM php:8.5-apache
RUN apt-get update && apt-get install -y --no-install-recommends \
    ca-certificates curl git unzip libonig-dev libpq-dev libsqlite3-dev \
    && docker-php-ext-install -j$(nproc) mbstring pdo_pgsql pdo_sqlite bcmath \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
WORKDIR /var/www/html
COPY . .
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod +x deploy/start.sh \
    && sed -ri 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf
ENV APP_ENV=production APP_DEBUG=false LOG_CHANNEL=stderr SESSION_DRIVER=cookie CACHE_STORE=file QUEUE_CONNECTION=sync
EXPOSE 10000
CMD ["sh", "deploy/start.sh"]
