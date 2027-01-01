FROM php:8.3-cli

# Instalar el script de instalación de extensiones
ADD --chmod=0755 https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/

# Instalar extensiones necesarias
RUN install-php-extensions \
    pdo_mysql \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gmp \
    zip

# Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . /app

RUN cd core && php artisan config:clear && php artisan cache:clear && php artisan route:clear && php artisan view:clear

EXPOSE 8080

CMD ["php", "-S", "0.0.0.0:8080", "-t", "."]
