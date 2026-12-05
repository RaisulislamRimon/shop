FROM php:8.4-apache

# System packages and PHP extensions used by Laravel, PostgreSQL, DomPDF and image handling.
RUN apt-get update && apt-get install -y --no-install-recommends \
        git \
        unzip \
        libpq-dev \
        libicu-dev \
        libpng-dev \
        libjpeg62-turbo-dev \
        libfreetype6-dev \
        libzip-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" pdo_pgsql bcmath gd intl opcache zip \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Sensible PHP defaults for a small Laravel container.
RUN { \
        echo 'opcache.enable=1'; \
        echo 'opcache.enable_cli=1'; \
        echo 'opcache.memory_consumption=128'; \
        echo 'opcache.interned_strings_buffer=16'; \
        echo 'opcache.max_accelerated_files=20000'; \
        echo 'opcache.validate_timestamps=0'; \
        echo 'opcache.save_comments=1'; \
        echo 'memory_limit=256M'; \
        echo 'upload_max_filesize=8M'; \
        echo 'post_max_size=10M'; \
    } > /usr/local/etc/php/conf.d/laravel.ini

# Keep Apache's worker count within the 512 MB free instance.
RUN printf '%s\n' \
        '<IfModule mpm_prefork_module>' \
        '    StartServers 2' \
        '    MinSpareServers 2' \
        '    MaxSpareServers 5' \
        '    MaxRequestWorkers 15' \
        '    MaxConnectionsPerChild 500' \
        '</IfModule>' \
        > /etc/apache2/conf-available/mpm-tuning.conf \
    && a2enconf mpm-tuning

# Serve Laravel's public/ directory and allow .htaccess rewrites.
RUN sed -ri 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/*.conf \
    && sed -ri 's!<Directory /var/www/>!<Directory /var/www/html/public/>!g' /etc/apache2/apache2.conf \
    && sed -ri '/<Directory \/var\/www\/html\/public\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Install PHP dependencies first so Docker can cache this layer.
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-scripts --no-autoloader

# Copy the application.
COPY . .

RUN mkdir -p \
        bootstrap/cache \
        storage/app/public \
        storage/fonts \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
    && composer dump-autoload --no-dev --optimize --no-interaction \
    && chown -R www-data:www-data storage bootstrap/cache

COPY docker/entrypoint.sh /usr/local/bin/entrypoint
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint \
    && chmod +x /usr/local/bin/entrypoint

EXPOSE 80

ENTRYPOINT ["entrypoint"]
CMD ["apache2-foreground"]
