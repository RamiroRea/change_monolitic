# =========================================================
#  ETAPA 1: compilar el CSS/JS (Vite) con Node.js
#  Node solo hace falta para compilar; no se queda en la imagen final.
# =========================================================
FROM node:26-alpine AS assets

WORKDIR /app

# Primero solo package*.json para aprovechar la caché de Docker
COPY package.json package-lock.json ./
RUN npm ci

# Después el resto del código (Tailwind necesita leer las vistas)
COPY . .
RUN npm run build
# Resultado: /app/public/build


# =========================================================
#  ETAPA 2: imagen final con PHP 8.3 + Apache
# =========================================================
FROM php:8.3-apache

# Paquetes del sistema y extensiones de PHP que necesita Laravel
#  - pdo_mysql: conectar con MySQL
#  - zip + unzip: que Composer pueda descomprimir paquetes
RUN apt-get update \
    && apt-get install -y --no-install-recommends libzip-dev unzip git \
    && docker-php-ext-install pdo_mysql zip \
    && rm -rf /var/lib/apt/lists/*

# Activar mod_rewrite (Laravel lo necesita para sus URLs)
RUN a2enmod rewrite

# Configuración de Apache: servir desde la carpeta public/ de Laravel
COPY docker/apache/000-default.conf /etc/apache2/sites-available/000-default.conf

# Composer: copiamos solo el ejecutable desde la imagen oficial
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Código de la aplicación
COPY . .

# CSS/JS ya compilados en la etapa 1
COPY --from=assets /app/public/build ./public/build

# Dependencias de PHP (sin las de desarrollo)
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Script de arranque (el sed quita los saltos de línea de Windows si los hubiera)
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh && chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 80

ENTRYPOINT ["entrypoint.sh"]
CMD ["apache2-foreground"]
