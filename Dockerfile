FROM php:8.4-cli-alpine

RUN apk add --no-cache git unzip

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY . .

RUN composer update --no-interaction --no-progress --prefer-dist

CMD ["vendor/bin/phpunit"]
