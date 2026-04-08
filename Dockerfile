    # Use official PHP image
    FROM php:8.2-apache

    # Set working directory
    WORKDIR /var/www/html

    # Install system dependencies
    RUN apt-get update && apt-get install -y \
        git \
        curl \
        zip \
        unzip \
        libpq-dev \
        libgd-dev \
        ca-certificates \
        && docker-php-ext-configure gd \
        && docker-php-ext-install -j$(nproc) gd pdo pdo_mysql \
        && apt-get clean \
        && rm -rf /var/lib/apt/lists/*

    # Enable Apache mod_rewrite and fix MPM conflict by forcing symlink removal
    RUN a2enmod rewrite && \
        rm -f /etc/apache2/mods-enabled/mpm_event.load && \
        rm -f /etc/apache2/mods-enabled/mpm_worker.load && \
        a2enmod mpm_prefork

    # Install Composer
    COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

    # Copy project files
    COPY . .

    # Install PHP dependencies
    RUN composer install --optimize-autoloader --ignore-platform-reqs

    # Set permissions
    RUN chown -R www-data:www-data /var/www/html

    # Configure Apache for Laravel
    RUN echo '<Directory /var/www/html/public>\n\
        Options Indexes FollowSymLinks\n\
        AllowOverride All\n\
        Require all granted\n\
    </Directory>' > /etc/apache2/conf-available/laravel.conf && \
        a2enconf laravel

    # Set document root
    ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
    RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
    RUN sed -ri -e 's!80!8080!g' /etc/apache2/sites-available/*.conf
    RUN sed -ri -e 's!80!8080!g' /etc/apache2/ports.conf

    # Copy startup script
    COPY docker-start.sh /usr/local/bin/
    RUN chmod +x /usr/local/bin/docker-start.sh

    # Expose port
    EXPOSE 8080

    # Start Apache using our custom script
    CMD ["/usr/local/bin/docker-start.sh"]
