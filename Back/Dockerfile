# Usamos PHP 8.2 FPM como base
FROM php:8.2-fpm

# Instalar dependencias del sistema y extensiones para Postgre
RUN apt-get update && apt-get install -y \
    git zip unzip libpq-dev libonig-dev libxml2-dev curl ca-certificates \
    && docker-php-ext-install pdo pdo_pgsql mbstring tokenizer xml

# Instalar Composer (traemos el binario desde la imagen oficial de composer)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Crear directorio de trabajo
WORKDIR /app

# Copiar archivos de composer primero para aprovechar cacheo de capas
COPY composer.json composer.lock ./

# Instalar dependencias (sin dev en producción)
RUN composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist

# Copiar el resto del código
COPY . .

# Dar permisos a storage y cache (ajustar según tu proyecto)
RUN chown -R www-data:www-data /app/storage /app/bootstrap/cache || true
RUN chmod -R 775 /app/storage /app/bootstrap/cache || true

# Copiar script de arranque (opcional, lo definimos más abajo)
COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

# Exponer puerto (Railway espera que el servicio escuche en este puerto)
EXPOSE 8080

# ENTRYPOINT: script que puede ejecutar migraciones, artisan key, etc. y luego lanza el servidor
ENTRYPOINT ["docker-entrypoint.sh"]

# CMD final: lanzar servidor en el puerto 8080 (o si prefieres php-fpm + nginx, ver sección avanzada)
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8080"]
