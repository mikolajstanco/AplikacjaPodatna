# UWAGA: obraz na potrzeby lokalnego laboratorium bezpieczeństwa.
# Aplikacja jest CELOWO podatna. Nie wystawiaj tego do internetu.
FROM php:8.2-apache

RUN docker-php-ext-install mysqli

# Katalog na uploady musi być zapisywalny przez serwer (www-data).
RUN mkdir -p /var/www/html/uploads \
    && chown -R www-data:www-data /var/www/html/uploads \
    && chmod -R 777 /var/www/html/uploads

EXPOSE 80
