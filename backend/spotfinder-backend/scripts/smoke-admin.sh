#!/usr/bin/env bash
# Smoke test dashboard admin: login session + render setiap halaman.
# Catatan: curl adalah binary Windows, jadi path file harus path Windows (cygpath -m),
# bukan /tmp gaya MSYS.
set -u
BASE="http://127.0.0.1:8000"
JAR=$(cygpath -m "$(mktemp -u)") || JAR="C:/Users/Public/sf_cookies.txt"
rm -f "$JAR" 2>/dev/null

TOKEN=$(curl -s -c "$JAR" "$BASE/admin/login" | grep -o 'name="_token" value="[^"]*"' | head -1 | sed 's/.*value="//;s/"//')
if [ -z "$TOKEN" ]; then echo "FAIL: tidak menemukan CSRF token"; exit 1; fi
echo "csrf ok"

CODE=$(curl -s -b "$JAR" -c "$JAR" -o /dev/null -w "%{http_code}" -X POST "$BASE/admin/login" \
  -d "_token=$TOKEN" -d "email=admin@spotfinder.test" -d "password=admin12345")
echo "login: $CODE"
[ "$CODE" = "302" ] || { echo "FAIL: login tidak berhasil"; exit 1; }

check() {
  local path="$1" expect="$2"
  local body code
  body=$(curl -s -b "$JAR" -w "\n__CODE__%{http_code}" "$BASE$path")
  code=$(echo "$body" | tail -1 | sed 's/__CODE__//')
  if [ "$code" != "200" ]; then echo "FAIL $path -> $code"; return 1; fi
  if echo "$body" | grep -q "$expect"; then
    echo "OK   $path -> 200 (mengandung: $expect)"
  else
    echo "FAIL $path -> 200 tetapi tidak mengandung '$expect'"; return 1
  fi
}

fail=0
check "/admin" "Ringkasan" || fail=1
check "/admin/places" "Tempat" || fail=1
check "/admin/reviews" "Moderasi Review" || fail=1
check "/admin/reviews/1" "Detail Review" || fail=1
check "/admin/reports" "Laporan Konten" || fail=1
check "/admin/users" "Pengguna" || fail=1
check "/admin/categories" "Kategori" || fail=1
check "/admin/facilities" "Fasilitas" || fail=1
check "/admin/places/create" "Tambah Tempat" || fail=1

ANON=$(curl -s -o /dev/null -w "%{http_code}" "$BASE/admin/places")
echo "anon /admin/places -> $ANON (harus 302)"
[ "$ANON" = "302" ] || fail=1

rm -f "$JAR" 2>/dev/null
exit $fail
