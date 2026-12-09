#!/bin/sh
set -e

cd /var/www/html

# Render inyecta el puerto en PORT; Apache escucha en 80 por defecto.
PORT="${PORT:-8080}"
sed -ri "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/:80>/:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# La configuración se cachea en cada arranque para leer las variables de Render.
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Neon puede tardar en despertar; reintentamos unas cuantas veces.
intento=1
until php artisan migrate --force --no-interaction; do
    if [ "$intento" -ge 5 ]; then
        echo "ERROR: no se pudieron ejecutar las migraciones tras ${intento} intentos." >&2
        break
    fi
    echo "Migraciones fallidas. Reintentando en 5s (${intento}/5)..."
    intento=$((intento + 1))
    sleep 5
done

# Administrador inicial: credenciales solo desde variables de entorno.
if [ -n "${ADMIN_EMAIL:-}" ] && [ -n "${ADMIN_PASSWORD:-}" ]; then
    php artisan tinker --execute="\App\Models\User::updateOrCreate(['email' => getenv('ADMIN_EMAIL')], ['name' => 'Admin Orbita', 'phone' => '3000000000', 'password' => \Illuminate\Support\Facades\Hash::make((string) getenv('ADMIN_PASSWORD')), 'is_admin' => true, 'email_verified_at' => now()]);"
fi

exec apache2-foreground
