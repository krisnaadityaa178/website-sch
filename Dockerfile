FROM php:8.2-fpm

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    zip \
    libicu-dev \
    libzip-dev

RUN docker-php-ext-install intl zip pdo_mysql

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

# 🔒 Jangan jalankan artisan saat build
RUN composer install \
    --optimize-autoloader \
    --no-interaction \
    --no-dev \
    --no-scripts

CMD ["php-fpm"]
