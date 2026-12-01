FROM php:8.6.0-cli-alpine

LABEL maintainer="alu@byteberry.net"

WORKDIR /var/www/html

COPY --from=composer:2.11.3 /usr/bin/composer /usr/bin/composer
COPY --from=ghcr.io/php/pie:bin /pie /usr/bin/pie
COPY composer.* .

RUN apk add --no-cache --virtual deps gnupg libzip libzip-dev linux-headers libtool $PHPIZE_DEPS && \
    pie install xdebug/xdebug:3.6.0alpha1 && \
    apk del deps && \
    docker-php-ext-enable xdebug && \
    rm composer.* && \
    apk add make

ENTRYPOINT ["php"]
CMD ["-a"]
