#!/bin/bash
set -e

# Fix MPM conflict by forcefully removing event and worker modules
echo "Cleaning up Apache MPM configuration..."
rm -f /etc/apache2/mods-enabled/mpm_event.load
rm -f /etc/apache2/mods-enabled/mpm_event.conf
rm -f /etc/apache2/mods-enabled/mpm_worker.load
rm -f /etc/apache2/mods-enabled/mpm_worker.conf

# Ensure mpm_prefork is enabled
a2enmod mpm_prefork || true

# Run Database Migrations (Automated)
echo "Running Database Migrations..."
php artisan migrate --force

# Seed database if empty (idempotent - seeder checks for existing data)
echo "Checking database seeding..."
php artisan db:seed --force || echo "Seeding skipped or failed (non-critical)"

# Clear cache and fix permissions (Crucial for 500 errors)
echo "Clearing cache and fixing permissions..."
php artisan config:cache
php artisan route:cache
php artisan view:cache
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Start Apache
echo "Starting Apache..."
exec apache2-foreground
