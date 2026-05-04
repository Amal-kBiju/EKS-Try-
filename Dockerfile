# 1. Use the Apache variant of PHP 8.3
FROM php:8.3-apache

# 2. Install system dependencies
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    zip \
    unzip \
    git \
    curl \
    libonig-dev \
    libxml2-dev

# 3. Install PHP extensions
RUN docker-php-ext-install pdo_mysql gd mbstring bcmath

# 4. Enable Apache mod_rewrite
RUN a2enmod rewrite

# 5. Correctly Configure Apache Document Root
# We point Apache to Laravel's public folder so it serves index.php
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/conf-available/*.conf

# 6. Set working directory
WORKDIR /var/www/html

# 7. Copy Application Code
COPY . .

# 8. Install Composer & Dependencies
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
RUN composer install --no-dev --optimize-autoloader

# 9. Industry Standard Permissions
# The web server (www-data) must own the storage/cache folders
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# 10. Final Cleanup for Production
RUN php artisan config:cache && php artisan route:cache

# 11. Port and Start Command
EXPOSE 80

# CRITICAL: We force Apache to run in the foreground (Standard for K8s)
CMD ["apache2-foreground"]
