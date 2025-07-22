# Utilisez une image PHP officielle avec Alpine pour une taille réduite
FROM php:8.2-fpm-alpine

# Installer les dépendances système nécessaires pour Laravel et quelques extensions PHP
RUN apk update && apk add --no-cache \
    nginx \
    curl \
    libpng-dev \
    libjpeg-turbo-dev \
    libwebp-dev \
    freetype-dev \
    icu-dev \
    git \
    zip \
    unzip \
    nodejs \
    npm

# Installer les extensions PHP
RUN docker-php-ext-install pdo_mysql exif pcntl bcmath gd intl opcache
RUN docker-php-ext-configure gd --with-jpeg --with-webp --with-freetype \
    && docker-php-ext-install -j$(nproc) gd

# Installer Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Définir le répertoire de travail
WORKDIR /var/www/html

# Copier les fichiers de l'application Laravel
COPY . .

# Installer les dépendances Composer
RUN composer install --no-dev --optimize-autoloader

# Générer la clé d'application Laravel (si non générée dans .env)
# RUN php artisan key:generate

# Définir les permissions pour les dossiers de stockage et de cache
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
RUN chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Exposer le port pour PHP-FPM
EXPOSE 9000

# Commande par défaut pour démarrer PHP-FPM
CMD ["php-fpm"]