FROM php:8.2-apache

RUN docker-php-ext-install pdo_mysql \
    && sed -i 's/^Listen 80$/Listen 10000/' /etc/apache2/ports.conf \
    && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:10000>/' /etc/apache2/sites-available/000-default.conf

COPY . /var/www/html

RUN cp /var/www/html/app/config/config.example.php /var/www/html/app/config/config.php \
    && chown -R www-data:www-data /var/www/html

ENV PORT=10000
EXPOSE 10000
