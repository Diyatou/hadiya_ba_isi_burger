FROM php:8.2-fpm

# Installation des dépendances système
RUN apt-get update && apt-get install -y libpng-dev libonig-dev libxml2-dev zip unzip git

# Répertoire de travail
WORKDIR /var/www

# Copie du projet
COPY . /var/www

# Installation des dépendances PHP
RUN composer install

EXPOSE 9000
CMD ["php-fpm"]