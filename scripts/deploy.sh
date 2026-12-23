#!/usr/bin/env bash
# ---------------------------------------------------------------------------
# Deploy ANTARAYA (generik, tidak bergantung hosting).
# Jalankan di server dari folder project:  bash scripts/deploy.sh
# Deploy PERTAMA (database kosong, admin, .env) ikuti docs/deploy/README.md.
#
# Bila PHP/Composer di server memakai nama lain, set lewat variabel, mis.:
#   PHP=php8.4 COMPOSER_BIN="php8.4 /usr/local/bin/composer" bash scripts/deploy.sh
# ---------------------------------------------------------------------------

# Berhenti di perintah pertama yang gagal (-e), variabel kosong dianggap error (-u),
# dan kegagalan di tengah pipe ikut terdeteksi (pipefail).
set -euo pipefail

# Program PHP dan Composer yang dipakai (bisa diganti lewat variabel lingkungan).
PHP="${PHP:-php}"
COMPOSER_BIN="${COMPOSER_BIN:-composer}"

# Pindah ke folder project (satu tingkat di atas folder scripts/), dari mana pun script dipanggil.
cd "$(dirname "$0")/.."

# Bila ada langkah yang gagal: website SENGAJA tetap dalam mode maintenance
# agar pengunjung tidak melihat versi setengah jadi. Perbaiki, lalu jalankan ulang
# script ini, atau kembalikan website dengan: php artisan up
trap 'echo ""; echo "DEPLOY GAGAL di baris $LINENO. Website masih mode maintenance (503)."; echo "Perbaiki masalahnya lalu jalankan ulang script ini, atau: $PHP artisan up"' ERR

# 1. Mode maintenance: pengunjung melihat halaman 503 mandiri (tanpa query database).
$PHP artisan down --render="errors::503"

# 2. Ambil kode terbaru. --ff-only: gagal (bukan merge diam-diam) bila riwayat server berbeda.
git pull --ff-only

# 3. Pasang paket PHP production saja, autoloader dioptimalkan, tanpa pertanyaan interaktif.
$COMPOSER_BIN install --no-dev --optimize-autoloader --no-interaction

# 4. Jalankan migration baru. --force wajib karena APP_ENV=production.
$PHP artisan migrate --force

# 5. Buat link public/storage -> storage/app/public bila belum ada (untuk gambar Media Library).
if [ ! -e public/storage ]; then $PHP artisan storage:link; fi

# 6. Cache config, route, view, dan event untuk performa production.
$PHP artisan optimize

# 7. Hapus cache konten halaman & settings (PublicPageCache) agar perubahan kode langsung tampil.
$PHP artisan cache:clear

# 8. Keluar dari mode maintenance: website kembali bisa diakses.
$PHP artisan up

# Selesai.
echo "Deploy selesai."
