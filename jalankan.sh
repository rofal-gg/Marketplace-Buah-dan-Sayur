#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")"

EXT_FLAGS=(
  -d extension=pdo_mysql
  -d extension=mysqli
  -d extension=bcmath
  -d extension=iconv
  -d extension=intl
)

if [[ -f /usr/lib/php/modules/pdo_sqlite.so ]]; then
  EXT_FLAGS+=(-d extension=pdo_sqlite -d extension=sqlite3)
fi

DB_CONN=$(grep -E '^DB_CONNECTION=' .env | cut -d= -f2 | tr -d '"\r' || echo "mysql")

if [[ "$DB_CONN" == "mysql" ]]; then
  DB_HOST=$(grep -E '^DB_HOST=' .env | cut -d= -f2 | tr -d '"\r' || echo "127.0.0.1")
  DB_PORT=$(grep -E '^DB_PORT=' .env | cut -d= -f2 | tr -d '"\r' || echo "3306")

  if ! php "${EXT_FLAGS[@]}" -r "\$fp = @fsockopen('$DB_HOST', (int)$DB_PORT, \$e, \$s, 1); if (!\$fp) exit(1); fclose(\$fp);" ; then
    echo "============================================================"
    echo "Database MySQL belum berjalan di ${DB_HOST}:${DB_PORT}."
    echo "Silakan pilih salah satu cara berikut terlebih dahulu:"
    echo ""
    echo "1) Pakai Docker (rekomendasi, sudah tersedia di sistem):"
    echo "   sudo systemctl start docker"
    echo "   sudo docker compose up -d"
    echo ""
    echo "2) Atau pakai SQLite (paling ringan):"
    echo "   sudo pacman -S php-sqlite"
    echo "   Lalu ubah .env menjadi DB_CONNECTION=sqlite dan:"
    echo "   touch database/database.sqlite"
    echo "============================================================"
    exit 1
  fi
fi

echo "Menjalankan migrasi database..."
php "${EXT_FLAGS[@]}" artisan migrate --force

JUMLAH_USER=$(php "${EXT_FLAGS[@]}" -r 'require "vendor/autoload.php"; $app = require "bootstrap/app.php"; $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); echo \App\Models\Pengguna::count();' 2>/dev/null || echo "0")
if [[ "${JUMLAH_USER:-0}" == "0" ]]; then
  echo "Mengisi data awal (seeder)..."
  php "${EXT_FLAGS[@]}" artisan db:seed --force
fi

echo "Server berjalan di http://127.0.0.1:8000"
cd public
exec php "${EXT_FLAGS[@]}" -S 127.0.0.1:8000 ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php
