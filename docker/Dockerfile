FROM php:8.2-fpm-alpine

# Instalacja zależności systemowych
RUN apk add --no-cache \
    git \
    curl \
    libpng-dev \
    libxml2-dev \
    zip \
    unzip \
    oniguruma-dev \
    icu-dev

# Instalacja rozszerzeń PHP
RUN docker-php-ext-install \
    pdo_mysql \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd \
    intl \
    curl

# Instalacja Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Ustawienie katalogu roboczego
WORKDIR /var/www/html

# Kopiowanie plików aplikacji
COPY . .

# Instalacja zależności PHP
RUN composer install --no-dev --optimize-autoloader

# Ustawienie uprawnień
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html/writable

# Ekspozycja portu
EXPOSE 9000

# Uruchomienie PHP-FPM
CMD ["php-fpm"] 