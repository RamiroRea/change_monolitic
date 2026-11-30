#!/bin/bash
# Se ejecuta cada vez que arranca el contenedor "app"
set -e

cd /var/www/html

# Carpetas que Laravel necesita poder escribir
mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views \
         storage/logs bootstrap/cache public/peticiones
chown -R www-data:www-data storage bootstrap/cache public/peticiones

# Crear/actualizar las tablas (si ya existen, no hace nada)
php artisan migrate --force

# Arrancar Apache (el CMD del Dockerfile)
exec "$@"
