FROM php:8.2-fpm

# 1. Empêcher les questions interactives
ENV DEBIAN_FRONTEND=noninteractive

# 2. Installer les dépendances système nécessaires
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    git \
    curl \
    && rm -rf /var/lib/apt/lists/*

# 3. INSTALLER COMPOSER (C'est ce qui manquait !)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 4. Définir le répertoire de travail
WORKDIR /var/www

# 5. Copier les fichiers du projet
COPY . /var/www

# 6. Installer les dépendances PHP
# On ajoute --no-interaction pour éviter les blocages dans Jenkins
RUN composer install --no-interaction --optimize-autoloader --no-dev

EXPOSE 9000

CMD ["php-fpm"]