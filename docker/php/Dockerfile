FROM php:8.4-fpm
RUN apt-get update && apt-get install -y \
        unzip \
        curl \
        git \
        libzip-dev \
    && docker-php-ext-install pdo pdo_mysql zip bcmath
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/bin --filename=composer \
 && chmod 755 /usr/bin/composer
WORKDIR /var/www/html
COPY . .
RUN chown -R www-data:www-data /var/www/html
CMD ["php-fpm"]