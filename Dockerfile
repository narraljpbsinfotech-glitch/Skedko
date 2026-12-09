FROM php:8.3-apache

# Enable Apache mod_rewrite para gumana ang Laravel routes
RUN a2enmod rewrite

# Set DocumentRoot sa Laravel public folder
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Install system dependencies, Node.js (para sa Vite), at PHP extensions
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    nodejs \
    npm \
    && docker-php-ext-install pdo pdo_mysql zip \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy project files at install PHP dependencies
COPY . .
RUN composer install --no-dev --optimize-autoloader

# Build frontend assets (tanggalin ang dalawang linyang ito kung wala kang package.json / Vite)
RUN npm ci && npm run build

# Set permissions para sa Laravel storage at cache
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

EXPOSE 80