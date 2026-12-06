#!/usr/bin/env bash
set -e

php artisan config:clear
php artisan route:clear
php artisan view:clear

# Jalankan migrasi database Neon & tautkan folder storage
php artisan migrate --force
php artisan storage:link || true

# Jalankan Apache di foreground
apache2-foreground