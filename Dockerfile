FROM php:8.3-apache

RUN a2enmod rewrite

ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!/var/www/html/public/!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libonig-dev \
<<<<<<< HEAD
    && docker-php-ext-install -j$(nproc) pdo pdo_mysql zip mbstring bcmath \
=======
    curl \
    ca-certificates \
    gnupg \
    && docker-php-ext-install -j$(nproc) pdo pdo_mysql zip mbstring bcmath \
    && rm -rf /var/lib/apt/lists/*

RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
>>>>>>> 33ade4245bd39d3e002fc5983a55fce0341e3c2c
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

RUN if [ ! -f .env ] && [ -f .env.example ]; then cp .env.example .env; fi

<<<<<<< HEAD
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts
=======
RUN composer install --no-dev --optimize-autoloader --no-interaction

RUN npm ci && npm run build
>>>>>>> 33ade4245bd39d3e002fc5983a55fce0341e3c2c

RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

EXPOSE 80
