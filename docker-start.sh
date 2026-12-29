#!/bin/bash
set -e

PORT="${PORT:-8080}"

echo "Configuring Apache to listen on port ${PORT}..."
sed -ri -e "s/^Listen [0-9]+/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri -e "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/*.conf

# Fix MPM conflict by forcefully removing event and worker modules
rm -f /etc/apache2/mods-enabled/mpm_event.*
rm -f /etc/apache2/mods-enabled/mpm_worker.*
a2enmod mpm_prefork || true

# Ensure runtime directories exist
mkdir -p /var/www/html/storage/framework/sessions \
         /var/www/html/storage/framework/views \
         /var/www/html/storage/framework/cache/data \
         /var/www/html/storage/logs \
         /var/www/html/bootstrap/cache
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Run Database Migrations (Automated)
echo "Running Database Migrations..."
php artisan migrate --force

# Optimize Laravel caches with runtime env vars
echo "Optimizing Laravel caches..."
php artisan optimize:clear || true
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "Starting Apache on port ${PORT}..."
exec apache2-foreground
