
FROM php:8.2-apache

# Installer les extensions PHP nécessaires et utilitaires
RUN apt-get update && apt-get install -y \
    libmariadb-dev \
    libzip-dev \
    git \
    curl \
    unzip \
    zip \
    && docker-php-ext-install pdo_mysql zip

# Installer Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Copier le code
COPY . .

ENV APP_ENV=prod

# Installer les dépendances
RUN composer install --no-dev --optimize-autoloader

# Activer les mods Apache nécessaires
RUN a2enmod rewrite


# Configurer Apache pour Symfony
RUN sed -i 's|DocumentRoot /var/www/html|DocumentRoot /app/public|g' /etc/apache2/sites-available/000-default.conf

# Créer le dossier var/data pour SQLite et donner les droits à www-data sur tout /app/var
RUN mkdir -p /app/var/data \
    && chown -R www-data:www-data /app/var

# Autoriser l'accès à /app/public
RUN echo "<Directory /app/public>\n    AllowOverride All\n    Require all granted\n</Directory>" > /etc/apache2/conf-available/public.conf \
    && a2enconf public
    
# Créer le schéma SQLite (base) au build et appliquer les migrations
RUN php bin/console doctrine:schema:create --no-interaction || true \
    && php bin/console doctrine:migrations:migrate --no-interaction || true

CMD ["apache2-foreground"]
