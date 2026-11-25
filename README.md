# ANTARAYA — Website Company Profile

Website company profile ANTARAYA (PT Jalur Arah Nusantara): program kemitraan
kepemilikan & pengelolaan kendaraan logistik dengan bagi hasil bulanan.
Dibangun di atas Laravel 13 dengan CMS custom (draft → preview → publish,
riwayat revisi, Media Library, SEO per halaman, Pengaturan Website, Pesan Masuk).

Status: **Tahap 1 (bersih-bersih)** — Beranda masih berupa placeholder.

## Kebutuhan

- PHP 8.3+ (disarankan 8.4) dengan ekstensi `pdo_sqlite` atau `pdo_mysql` (disarankan juga `intl`)
- Composer 2
- Node.js 20+ dan npm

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

Siapkan database (default SQLite) dan aset:

```bash
touch database/database.sqlite        # hanya untuk SQLite
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
```

## Menjalankan

```bash
composer run dev        # server, queue, log, dan Vite sekaligus
# atau
php artisan serve
```

- Website publik: http://127.0.0.1:8000
- Panel admin: http://127.0.0.1:8000/admin (login dengan email atau username dari `.env`)

## Perintah berguna

```bash
php artisan test                    # menjalankan test
php artisan migrate:fresh --seed    # reset database (menghapus semua data!)
```

## Struktur singkat

- `config/cms.php` — daftar halaman & section yang dikelola CMS
- `config/site-settings.php` — whitelist Pengaturan Website
- `public/assets/css/base/variables.css` — token desain (warna, font, spacing)
- `routes/web.php` (publik), `routes/admin.php` (panel admin)
