#!/usr/bin/env bash
# Menjalankan seluruh test terhadap MySQL/MariaDB (padanan database production).
# Koneksi dibaca dari .env.testing.mysql (salin dari .env.testing.mysql.example).
# Nama database WAJIB berakhiran _test karena isinya dikosongkan setiap test.
# Contoh: bash scripts/test-mysql.sh --filter=SecurityTest
set -euo pipefail

cd "$(dirname "$0")/.."

if [ ! -f .env.testing.mysql ]; then
    echo "File .env.testing.mysql belum ada. Salin dari .env.testing.mysql.example." >&2
    exit 1
fi

# Variabel lingkungan yang sudah ada tidak ditimpa oleh <env> di phpunit.xml,
# sehingga koneksi MySQL di bawah ini menggantikan SQLite :memory:.
set -a
. ./.env.testing.mysql
set +a

php artisan test "$@"
