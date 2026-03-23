FROM php:8.4-apache
# Dependències necessàries
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    zip \
    libzip-dev \
    libonig-dev \
    libicu-dev \
    nano \
    && docker-php-ext-install pdo pdo_mysql mysqli intl zip \
    && apt-get clean && rm -rf /var/lib/apt/lists/*
# Habilitar mod_rewrite
RUN a2enmod rewrite
# Configurar DocumentRoot correctament (serveix directament src/public)
RUN sed -i 's#DocumentRoot /var/www/html#DocumentRoot /var/www/html/public#g' /etc/apache2/sites-available/000-default.conf
# Permetre .htaccess
RUN sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf
# Instal·lar Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
# Permisos Laravel
RUN mkdir -p /var/www/html/storage /var/www/html/bootstrap/cache \
    && chown -R www-data:www-data /var/www/html \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache
