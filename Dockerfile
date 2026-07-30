# ==============================================================================
# Stage 1: Frontend Asset Builder (Node.js)
# ==============================================================================
FROM node:20-alpine AS frontend

WORKDIR /app

COPY package*.json ./
RUN npm ci

COPY vite.config.js ./
COPY resources ./resources
COPY public ./public
RUN npm run build

# ==============================================================================
# Stage 2: Composer PHP Dependencies Builder
# ==============================================================================
FROM composer:2 AS vendor

WORKDIR /app

COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader \
    --no-scripts

COPY app ./app
COPY bootstrap ./bootstrap
COPY config ./config
COPY database ./database
COPY routes ./routes

RUN composer dump-autoload --optimize --no-dev --no-scripts

# ==============================================================================
# Stage 3: PHP-FPM Production Runtime
# ==============================================================================
FROM php:8.2-fpm-alpine

COPY --from=mlocati/php-extension-installer /usr/bin/install-php-extensions /usr/local/bin/

RUN install-php-extensions \
    pdo_mysql \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd \
    zip \
    opcache

COPY docker/opcache.ini /usr/local/etc/php/conf.d/opcache.ini

WORKDIR /var/www

COPY --chown=www-data:www-data . /var/www

COPY --chown=www-data:www-data --from=vendor /app/vendor /var/www/vendor

COPY --chown=www-data:www-data --from=frontend /app/public/build /var/www/public/build

RUN if [ ! -f .env ]; then cp .env.example .env; fi && chown www-data:www-data .env

RUN mkdir -p storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache


USER www-data

EXPOSE 9000

CMD ["php-fpm"]