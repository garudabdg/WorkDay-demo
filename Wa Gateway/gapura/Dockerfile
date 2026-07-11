FROM php:8.1-fpm

# Install system dependencies & Node.js
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libzip-dev \
    && curl -fsSL https://deb.nodesource.com/setup_18.x | bash - \
    && apt-get install -y nodejs \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

# Get latest Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app

# We don't copy the app here yet if we rely on volumes, but it's good practice
COPY . /app

# Fix permissions
RUN chown -R www-data:www-data /app

EXPOSE 8001 3100

CMD sh -c "composer install && npm install && php artisan serve --host=0.0.0.0 --port=8001 & node server.js"
