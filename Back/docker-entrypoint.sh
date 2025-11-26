#!/bin/bash
set -e

# Esperar a la variable de entorno DB si está definida (opcional)
# Puedes descomentar una espera simple si quieres que espere a DB:
# until nc -z -v -w30 $DB_HOST $DB_PORT ; do
#   >&2 echo "Waiting for database at $DB_HOST:$DB_PORT..."
#   sleep 3
# done

# Copiar .env.example si no existe .env (útil en Railway)
if [ ! -f .env ]; then
  cp .env.example .env
fi

# Generar APP_KEY si no existe
php artisan key:generate --force || true

# Opcional: correr migraciones automáticamente (descomentar si querés)
# php artisan migrate --force

# Limpiar y cache (si querés)
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

# Lanzar el CMD (pasado desde Dockerfile)
exec "$@"
