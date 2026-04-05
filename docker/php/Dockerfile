FROM php:8.2-fpm-alpine

# System deps needed by PHP extensions
RUN apk add --no-cache \
    bash \
    git \
    unzip \
    icu-dev \
    libzip-dev \
    postgresql-dev \
    oniguruma-dev

# PHP extensions required by Symfony 7 + Doctrine
RUN docker-php-ext-install \
    pdo \
    pdo_pgsql \
    intl \
    zip \
    mbstring \
    opcache

# Composer (official image)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# PHP configuration
COPY php.ini /usr/local/etc/php/conf.d/app.ini

WORKDIR /var/www/html

# Run as non-root (www-data is built into the base image)
RUN chown -R www-data:www-data /var/www/html
RUN apk add --no-cache curl

USER www-data
