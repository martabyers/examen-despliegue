
FROM php:8.2-apache

# Instalamos la extensión mysqli para conectar con MariaDB
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# El código se montará vía bind-mount, pero definimos el directorio de trabajo
WORKDIR /var/www/html/
