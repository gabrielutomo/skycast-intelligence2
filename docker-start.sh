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

# Start Apache
echo "Starting Apache..."
exec apache2-foreground
