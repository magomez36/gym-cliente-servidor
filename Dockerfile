FROM composer:2@sha256:7300b1d7254fa3d1db0d6b30f006f7898fc768f28db6720607cb66e59566032f AS composer

FROM php:8.2-cli-bookworm@sha256:97edc14a3ba82f8c310f0f7cc48f877e519f628c3e743cc65ef7c833e882312d

RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev unzip \
    && docker-php-ext-install pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer /usr/bin/composer /usr/local/bin/composer
WORKDIR /app

ARG COMPOSER_NO_DEV=0
ENV COMPOSER_NO_DEV=${COMPOSER_NO_DEV}

COPY composer.json composer.lock ./
RUN composer install --no-interaction --prefer-dist --no-progress --no-scripts --no-autoloader

COPY . .
RUN composer dump-autoload --no-interaction --no-scripts --optimize \
    && composer check-platform-reqs

EXPOSE 8080
CMD ["php", "-S", "0.0.0.0:8080", "-t", "public"]
