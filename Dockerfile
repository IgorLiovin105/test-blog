FROM php:8.1-fpm

# Install system dependencies
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    zip \
    unzip \
    git \
    curl \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo \
        pdo_mysql \
        mysqli \
        gd \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Set working directory
WORKDIR /var/www/html

# Copy only composer.json first (for better caching)
COPY composer.json ./

# Install dependencies (without dev dependencies for production)
RUN composer install --no-interaction --no-progress --no-scripts --no-dev || \
    composer update --no-interaction --no-progress --no-scripts --no-dev

# Copy the rest of the application
COPY . .

# Create templates_c directory with proper permissions
RUN mkdir -p /var/www/html/templates_c \
    && chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html \
    && chmod -R 777 /var/www/html/templates_c

# Generate autoloader
RUN composer dump-autoload --optimize

CMD ["php-fpm"]