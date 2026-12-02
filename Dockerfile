FROM php:8.2-apache

RUN docker-php-ext-install mysqli && a2enmod rewrite

COPY ./src/ /var/www/html/
COPY ca.pem /etc/ssl/certs/aiven-ca.pem

RUN chown -R www-data:www-data /var/www/html/ \
    && chmod -R 755 /var/www/html/ \
    && chmod 644 /etc/ssl/certs/aiven-ca.pem

EXPOSE 80
