# ============================
# 1) Imagen base PHP
# ============================
FROM php:8.2-fpm

# Instalar dependencias del sistema
RUN apt-get update && apt-get install -y \
    git \
    curl \
    zip \
    unzip \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    nano \
    supervisor \
    && docker-php-ext-install pdo_mysql mbstring zip exif pcntl bcmath

# ============================
# 2) Instalar Composer
# ============================
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# ============================
# 3) Crear directorio del proyecto
# ============================
WORKDIR /var/www/html

# Copiar todos los archivos del proyecto
COPY . .

# Instalar dependencias Laravel
RUN composer install --no-interaction --prefer-dist

# Ajustar permisos
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 775 storage bootstrap/cache

# ============================
# 4) Copiar configuración de Nginx y Supervisor
# ============================
COPY docker/nginx.conf /etc/nginx/nginx.conf
COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf

# ============================
# 5) Exponer puertos
# ============================
EXPOSE 80

# ============================
# 6) Ejecutar supervisor (nginx + php-fpm)
# ============================
CMD ["/usr/bin/supervisord", "-n"]
