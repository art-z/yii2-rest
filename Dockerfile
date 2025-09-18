FROM php:8.2-fpm-alpine

# System deps
RUN apk add --no-cache \
    git zip unzip bash \
    icu-dev libpq-dev oniguruma-dev \
    libpng-dev libjpeg-turbo-dev freetype-dev \
    libzip-dev

# PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
 && docker-php-ext-install -j$(nproc) \
    intl pdo pdo_pgsql mbstring gd zip opcache

# Composer inside the image
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
ENV COMPOSER_ALLOW_SUPERUSER=1 COMPOSER_HOME=/tmp/composer

WORKDIR /var/www/html
