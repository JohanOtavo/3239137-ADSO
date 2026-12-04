#!/bin/sh
# Antes de servir, el contenedor debe ejecutar las migraciones.
php artisan migrate --force
