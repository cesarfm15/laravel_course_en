FROM php:8.2-apache

# Instalar extensiones necesarias para Laravel
RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libpng-dev libonig-dev libxml2-dev zip curl \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

# Habilitar mod_rewrite en Apache
RUN a2enmod rewrite

# Configuración de Apache para Laravel
COPY vhost.conf /etc/apache2/sites-available/000-default.conf

# Instalar Composer 2.5.1
RUN curl -sS https://getcomposer.org/download/2.5.1/composer.phar -o /usr/local/bin/composer \
    && chmod +x /usr/local/bin/composer

WORKDIR /var/www/html
