FROM php:8.2-cli

# Instalar extensiones necesarias para Laravel/PHP
RUN apt-get update && apt-get install -y \
    libpng-dev libonig-dev libxml2-dev libzip-dev zip unzip git curl \
    libgmp-dev libbcmath-dev \
    && docker-php-ext-install pdo pdo_mysql mbstring exif pcntl bcmath gmp zip

# Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . /app

EXPOSE 8080

# Servir el index.php de la raíz
CMD ["php", "-S", "0.0.0.0:8080", "-t", "."]
