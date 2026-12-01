#!/usr/bin/env bash
set -euo pipefail

cd /var/www

if [ ! -f .env ]; then
    cp .env.example .env
    echo "[entrypoint] .env dibuat dari .env.example"
fi

if ! grep -Eq '^APP_KEY=.+' .env; then
    php artisan key:generate --force
    echo "[entrypoint] APP_KEY berhasil dibuat"
fi

if [ ! -f vendor/autoload.php ]; then
    echo "[entrypoint] vendor belum ada, menjalankan composer install..."
    composer install --no-interaction --prefer-dist --optimize-autoloader
    echo "[entrypoint] composer install selesai"
fi

echo "[entrypoint] Menjalankan migrasi & seeder..."
php artisan migrate --force
php artisan db:seed --force

if [ -e public/storage ] || [ -L public/storage ] || php artisan storage:link --force; then
    echo "[entrypoint] storage:link siap"
else
    echo "[entrypoint] PERINGATAN: storage:link gagal. Foto produk yang di-upload mungkin tidak tampil."
fi

php artisan config:clear
php artisan view:clear

echo "[entrypoint] Aplikasi siap, menjalankan: $*"
exec "$@"
