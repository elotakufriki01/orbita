# syntax=docker/dockerfile:1.7

# ---------------------------------------------------------------------------
# 1) Assets (Vite + Tailwind)
# ---------------------------------------------------------------------------
FROM docker.io/library/node:22-alpine AS assets

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund

COPY vite.config.js ./
COPY resources ./resources
COPY public ./public

RUN npm run build

# ---------------------------------------------------------------------------
# 2) Dependencias de Composer (sin dev)
# ---------------------------------------------------------------------------
FROM docker.io/library/composer:2 AS vendor

WORKDIR /app

COPY composer.json composer.lock ./
RUN composer install \
        --no-dev \
        --no-interaction \
        --no-scripts \
        --prefer-dist \
        --optimize-autoloader

# ---------------------------------------------------------------------------
# 3) Imagen final: PHP + Apache
# ---------------------------------------------------------------------------
FROM docker.io/library/php:8.4-apache AS app

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libpq-dev \
        libicu-dev \
        libzip-dev \
        unzip \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_pgsql \
        intl \
        zip \
        bcmath \
        opcache \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

# Apache escuchará en el puerto que Render inyecta (PORT).
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php.ini /usr/local/etc/php/conf.d/zz-orbita.ini
COPY docker/entrypoint.sh /usr/local/bin/orbita-entrypoint
RUN chmod +x /usr/local/bin/orbita-entrypoint \
    && sed -ri 's/^([[:space:]]*StartServers[[:space:]]+)[0-9]+/\1 2/' /etc/apache2/mods-available/mpm_prefork.conf \
    && sed -ri 's/^([[:space:]]*MinSpareServers[[:space:]]+)[0-9]+/\1 2/' /etc/apache2/mods-available/mpm_prefork.conf \
    && sed -ri 's/^([[:space:]]*MaxSpareServers[[:space:]]+)[0-9]+/\1 4/' /etc/apache2/mods-available/mpm_prefork.conf \
    && sed -ri 's/^([[:space:]]*MaxRequestWorkers[[:space:]]+)[0-9]+/\1 8/' /etc/apache2/mods-available/mpm_prefork.conf \
    && sed -ri 's/^([[:space:]]*MaxConnectionsPerChild[[:space:]]+)[0-9]+/\1 500/' /etc/apache2/mods-available/mpm_prefork.conf

WORKDIR /var/www/html

COPY --from=vendor /app/vendor ./vendor
COPY . .
COPY --from=assets /app/public/build ./public/build

RUN php artisan package:discover --ansi \
    && mkdir -p \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R ug+rwX storage bootstrap/cache

EXPOSE 8080

CMD ["orbita-entrypoint"]
