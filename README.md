# ANTARAYA — Website Company Profile

Website company profile ANTARAYA (PT Jalur Arah Nusantara): program kemitraan
armada motor listrik. Tanpa formulir; semua tombol aksi mengarah ke WhatsApp.
Dibangun di atas Laravel 13 dengan CMS custom (draft → preview → publish,
riwayat revisi, Media Library, SEO per halaman, Pengaturan Website).

Status: **Tahap 3 (fondasi motor listrik)** — Beranda masih berupa placeholder.

## Kebutuhan

- PHP 8.3+ (disarankan 8.4) dengan ekstensi `pdo_sqlite` atau `pdo_mysql` (disarankan juga `intl`)
- Composer 2
- Node.js 20+ dan npm — **hanya** untuk memperbarui aset (font & ikon), tidak dibutuhkan di server

## Instalasi

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Isi akun admin pertama di `.env`:

```dotenv
ADMIN_NAME="Admin ANTARAYA"
ADMIN_USERNAME=admin
ADMIN_EMAIL=admin@example.com
ADMIN_PASSWORD=ganti-dengan-password-kuat
```

Siapkan database (default SQLite):

```bash
touch database/database.sqlite        # hanya untuk SQLite
php artisan migrate --seed
php artisan storage:link
```

Semua CSS, JS, font, dan ikon sudah ada di `public/assets/` (ikut di-commit, tanpa build).
Untuk menambah ikon atau memperbarui versi font/ikon:

```bash
npm install
npm run assets:copy     # salin font & ikon dari node_modules ke public/assets/
```

Daftar ikon ada di `scripts/copy-assets.mjs`. Styleguide lokal: http://127.0.0.1:8000/_styleguide

## Menjalankan

```bash
composer run dev        # server, queue, dan log sekaligus
# atau
php artisan serve
```

- Website publik: http://127.0.0.1:8000
- Panel admin: http://127.0.0.1:8000/admin (login dengan email atau username dari `.env`)

## Perintah berguna

```bash
php artisan optimize:clear          # WAJIB sebelum test bila config pernah di-cache
php artisan test                    # menjalankan test PHP
npm run test:js                     # rumus kalkulator versi JavaScript (fixture sama dengan PHP)
php artisan migrate:fresh --seed    # reset database (menghapus semua data!)
```

## Struktur singkat

- `config/cms.php` — daftar halaman & section yang dikelola CMS
- `config/site-settings.php` — whitelist Pengaturan Website
- `public/assets/css/base/variables.css` — token desain (warna, font, spacing)
- `routes/web.php` (publik), `routes/admin.php` (panel admin)
