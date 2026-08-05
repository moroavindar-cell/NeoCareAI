FROM dunglas/frankenphp:php8.4

RUN install-php-extensions \
    pdo_mysql \
    pdo_pgsql \
    pgsql

WORKDIR /app

COPY . /app

COPY Caddyfile /etc/frankenphp/Caddyfile

EXPOSE 80

CMD ["frankenphp","run","--config","/etc/frankenphp/Caddyfile"]