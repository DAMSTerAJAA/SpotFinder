#!/usr/bin/env bash
# Melihat isi database SpotFinder (MySQL 8 di port 3307) saat memakai aplikasi.
#
# Pemakaian:
#   ./scripts/db-peek.sh                 # ringkasan: jumlah baris + review terbaru
#   ./scripts/db-peek.sh --watch         # pantau perubahan tiap 5 detik (Ctrl+C berhenti)
#   ./scripts/db-peek.sh --watch 2       # pantau tiap 2 detik
#   ./scripts/db-peek.sh --sql "SELECT id,email,role FROM users"
#
# Kredensial dibaca dari .env supaya port/host tidak perlu diubah manual.
set -u

HERE=$(cd "$(dirname "$0")/.." && pwd)
ENV_FILE="$HERE/.env"
MYSQL=${MYSQL_BIN:-"C:/Users/ezeki/mysql8/mysql-8.4.6-winx64/bin/mysql.exe"}

[ -x "$MYSQL" ] || { echo "FAIL: mysql.exe tidak ditemukan di $MYSQL (set MYSQL_BIN)"; exit 1; }
[ -f "$ENV_FILE" ] || { echo "FAIL: $ENV_FILE tidak ada — buat dari .env.example lalu set DB_PORT"; exit 1; }

get() { grep -E "^$1=" "$ENV_FILE" | tail -1 | cut -d= -f2- | tr -d '"' | tr -d '\r'; }

DB_HOST=$(get DB_HOST); DB_HOST=${DB_HOST:-127.0.0.1}
DB_PORT=$(get DB_PORT); DB_PORT=${DB_PORT:-3306}
DB_DATABASE=$(get DB_DATABASE); DB_DATABASE=${DB_DATABASE:-spotfinder}
DB_USERNAME=$(get DB_USERNAME); DB_USERNAME=${DB_USERNAME:-root}
DB_PASSWORD=$(get DB_PASSWORD)

SQL() {
  "$MYSQL" -h "$DB_HOST" -P "$DB_PORT" -u "$DB_USERNAME" ${DB_PASSWORD:+-p"$DB_PASSWORD"} \
    --table "$DB_DATABASE" -e "$1" 2>&1 | grep -v "Using a password on the command line"
}

SUMMARY="
SELECT 'places'      AS tabel, COUNT(*) AS baris FROM places
UNION ALL SELECT 'users',        COUNT(*) FROM users
UNION ALL SELECT 'reviews',      COUNT(*) FROM reviews
UNION ALL SELECT 'review_ratings', COUNT(*) FROM review_ratings
UNION ALL SELECT 'favorites',    COUNT(*) FROM favorites
UNION ALL SELECT 'reports',      COUNT(*) FROM reports;"

LATEST="
SELECT r.id, p.name AS tempat, u.name AS penulis, r.comment, r.status, r.created_at
FROM reviews r JOIN places p ON p.id = r.place_id JOIN users u ON u.id = r.user_id
ORDER BY r.id DESC LIMIT 5;"

case "${1:-}" in
  --sql) shift; [ $# -ge 1 ] || { echo "FAIL: butuh query SQL"; exit 1; }; SQL "$*"; exit 0 ;;
  --watch)
    INTERVAL=${2:-5}
    echo "Memantau $DB_DATABASE setiap ${INTERVAL}s — Ctrl+C untuk berhenti."
    while true; do
      clear 2>/dev/null || true
      echo "=== $(date +%H:%M:%S) ==="
      SQL "$SUMMARY"
      SQL "$LATEST"
      sleep "$INTERVAL"
    done
    ;;
  *)
    echo "== Database: $DB_DATABASE @ $DB_HOST:$DB_PORT =="
    SQL "$SUMMARY"
    echo
    echo "== 5 review terbaru =="
    SQL "$LATEST"
    ;;
esac
