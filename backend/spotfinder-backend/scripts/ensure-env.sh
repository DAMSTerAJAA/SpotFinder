#!/usr/bin/env bash
# Memastikan .env backend ada dan siap dipakai (tanpa .env, Laravel jatuh ke SQLite
# dan semua request API balas HTTP 500 — aplikasi Android lalu menampilkan
# "Tidak dapat terhubung ke server").
#
# Pemakaian:
#   ./scripts/ensure-env.sh              # pakai port default 3307 (MySQL 8 proyek ini)
#   ./scripts/ensure-env.sh 3306         # bila memakai MariaDB XAMPP
#
# Aman dijalankan berulang: .env yang sudah ada tidak ditimpa.
set -u

HERE=$(cd "$(dirname "$0")/.." && pwd)
ENV_FILE="$HERE/.env"
PORT=${1:-3307}
PHP=${PHP_BIN:-"C:/xampp/php/php.exe"}

[ -x "$PHP" ] || PHP=php

if [ -f "$ENV_FILE" ]; then
  echo "OK: .env sudah ada ($ENV_FILE)"
else
  [ -f "$HERE/.env.example" ] || { echo "FAIL: .env.example tidak ada"; exit 1; }
  cp "$HERE/.env.example" "$ENV_FILE"
  echo "Dibuat: .env dari .env.example"

  # set DB_PORT tanpa sed -i (portabilitas MSYS/Windows)
  TMP="$ENV_FILE.tmp"
  awk -v port="$PORT" 'BEGIN{done=0}
    /^DB_PORT=/ {print "DB_PORT=" port; done=1; next}
    {print}
    END{if(!done) print "DB_PORT=" port}' "$ENV_FILE" > "$TMP" && mv "$TMP" "$ENV_FILE"
  echo "DB_PORT=$PORT"
fi

KEY=$(grep -E '^APP_KEY=' "$ENV_FILE" | tail -1 | cut -d= -f2- | tr -d '"' | tr -d '\r')
if [ -z "$KEY" ]; then
  ( cd "$HERE" && "$PHP" artisan key:generate --force >/dev/null ) && echo "APP_KEY dibuat"
else
  echo "OK: APP_KEY sudah terisi"
fi

cd "$HERE" && "$PHP" artisan config:clear >/dev/null 2>&1
echo "Selesai. Jalankan: php artisan serve --host=0.0.0.0 --port=8000"
