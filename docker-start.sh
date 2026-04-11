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

# Clear config cache so fresh env vars are used
echo "Clearing Laravel cache..."
php artisan optimize:clear || true

# Run Database Migrations (non-fatal - Apache will still start)
echo "Running Database Migrations..."
php artisan migrate --force || echo "WARNING: Migration failed - check DB connection and env vars in Railway dashboard"

# Run Database Seeders (non-fatal - seeder is idempotent, skips if data exists)
echo "Running Database Seeders..."
php artisan db:seed --force || echo "WARNING: Seeder failed or already ran"

# Cache config for performance
echo "Caching Laravel configuration..."
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

echo "Fixing permissions..."
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Start Apache
echo "Starting Apache..."
exec apache2-foreground
