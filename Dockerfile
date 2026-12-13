FROM php:8.6.0-fpm-alpine3.24 AS symfony_php

# persistent / runtime deps
RUN apk add --no-cache \
  acl \
  fcgi \
  file \
  gettext \
  git \
  jq \
  ;

ARG APCU_VERSION=5.1.28
RUN --mount=type=bind,from=ghcr.io/php/pie:bin,source=/pie,target=/usr/local/bin/pie \
  export DEBIAN_FRONTEND="noninteractive"; \
  set -eux; \
  apk add --no-cache --virtual .build-deps \
  $PHPIZE_DEPS \
  icu-dev \
  libzip-dev \
  zlib-dev \
  postgresql-dev \
  unzip \
  ; \
  \
  docker-php-ext-configure zip; \
  docker-php-ext-install -j$(nproc) \
  intl \
  zip \
  pdo \
  pdo_pgsql \
  ; \
  pie install --auto-install-build-tools apcu/apcu:dev-master;

RUN docker-php-ext-enable apcu; \
  runDeps="$( \
  scanelf --needed --nobanner --format '%n#p' --recursive /usr/local/lib/php/extensions \
  | tr ',' '\n' \
  | sort -u \
  | awk 'system("[ -e /usr/local/lib/" $1 " ]") == 0 { next } { print "so:" $1 }' \
  )"; \
  apk add --no-cache --virtual .phpexts-rundeps $runDeps; \
  \
  apk del .build-deps

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN ln -s $PHP_INI_DIR/php.ini-production $PHP_INI_DIR/php.ini
COPY docker/php/conf.d/symfony.prod.ini $PHP_INI_DIR/conf.d/symfony.ini

WORKDIR /app
COPY --chown=www-data:www-data . .

RUN set -eux; \
  mkdir -p var/cache var/log; \
  composer install --prefer-dist --no-dev --no-progress --no-scripts --no-interaction; \
  composer dump-autoload --classmap-authoritative --no-dev; \
  composer symfony:dump-env prod; \
  composer run-script --no-dev post-install-cmd; \
  chmod +x bin/console; sync
VOLUME /app/var

COPY docker/php/docker-entrypoint.sh /usr/local/bin/docker-entrypoint
RUN chmod +x /usr/local/bin/docker-entrypoint

ENTRYPOINT ["docker-entrypoint"]
CMD ["php-fpm"]
