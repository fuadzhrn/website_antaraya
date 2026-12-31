# ANTARAYA — Konteks Project

File ini adalah konteks utama project. Baca seluruhnya sebelum mengerjakan tugas apa pun.
Selalu jawab dan tulis laporan dalam **Bahasa Indonesia**.

> **Versi 3 (Desember 2026): produk berganti dari armada mobil logistik menjadi
> kemitraan armada MOTOR LISTRIK.** Semua isi lama tentang pick up, blind van, mobil box,
> Konsep 1/2, bagi hasil 70:30, dan formulir Daftar Mitra sudah TIDAK berlaku.

---

## 1. Tentang bisnis klien

**ANTARAYA (Jalur Mitra Dapat Armada)** adalah program kemitraan armada **motor listrik baru**
milik **PT Jalur Arah Nusantara**, untuk kebutuhan ojek online, pesan-antar makanan, dan
paket instan.

### Para pihak (istilah di website: "Mitra" dan "Driver")

| Pihak | Istilah di deck klien | Peran |
|---|---|---|
| ANTARAYA | — | Memfasilitasi mitra memulai bisnis armada motor listrik |
| Mitra | Hub Dealer | Membayar biaya kemitraan, lalu mencari & mendaftarkan driver sampai kuota |
| Driver | User | Menjalankan order harian di aplikasi, menyetor setoran harian |
| Penyedia Motor | — | Menerima porsi 35% dari setoran (operasional/unit). Identitas pastinya menunggu klien |

### Skema (satu skema tunggal)

- **Mitra:** biaya kemitraan **Rp18.000.000** (DP **Rp7.500.000**), masa kemitraan **5 tahun**,
  kuota hingga **50 unit motor / 50 driver**.
- **Driver:** mendapat motor listrik baru **tanpa DP**, menyetor **Rp50.000–Rp75.000/hari**
  (tergantung kelas motor) selama tenor ±**18 bulan** (menyesuaikan harga motor & persetujuan
  leasing), lalu motor menjadi milik driver.
- **Baterai sewa terpisah:** driver mencicil motor tanpa baterai; baterai disediakan perusahaan
  sampai cicilan lunas, setelah itu menjadi tanggung jawab driver.
- **Pembagian setoran:** 35% untuk penyedia motor/operasional; sisanya (laba bersih) dibagi
  **50 : 50** antara ANTARAYA dan Mitra (masing-masing ±32,5% dari setoran).
- **Tidak lolos BI Checking (COL-5):** unit diproses atas nama perusahaan di awal, dengan
  biaya tambahan (nominal menyusul).
- **Tiga kelas motor:** SWAP / Komuter (contoh Smoot Zuzu), BaaS / Menengah (contoh VinFast
  Feliz II), MAXI / Flagship (contoh Polytron Fox-350). Tipe & merek bersifat general dan
  opsional, menyesuaikan ketersediaan.
- **Ekosistem order:** Grab, Gojek, Maxim, Lalamove; tiga layanan: antar penumpang,
  pesan-antar makanan, paket instan.

### Tujuan & sifat website

- **Website iklan / company profile.** Tidak ada formulir, tidak ada pendaftaran, tidak ada
  login pengunjung. **Semua tombol aksi mengarah ke WhatsApp** dengan pesan otomatis sesuai
  konteks (lihat bagian 5A "CTA WhatsApp").
- Audiens ada dua: **calon mitra** (utama) dan **calon driver**.

### Gaya bahasa konten

- Bahasa Indonesia yang profesional dan mudah dipahami.
- **Jangan memakai kata "investasi"**; gunakan "biaya kemitraan" / "struktur kemitraan".
  Hindari "pasti untung", "dijamin", "pasif income".
- Setiap angka simulasi atau proyeksi wajib disertai disclaimer bahwa angka tersebut estimasi.
- Logo pihak ketiga (aplikator & merek motor) hanya ditampilkan jika klien sudah
  mengonfirmasi izinnya; section-nya harus bisa dinonaktifkan dari CMS.

---

## 2. Asal project & status saat ini

Project ini adalah **salinan dari website CarAsset** (klien lain), dijadikan fondasi.
Backup CarAsset asli ada di luar folder ini dan **tidak boleh disentuh**.

- **Tahap 1 (bersih-bersih) SELESAI:** semua konten CarAsset dihapus, brand dinetralkan,
  Beranda berupa placeholder, panel admin berjalan normal.
- **Tahap 2 (identitas visual) SELESAI:** token warna & tombol, font dan ikon self-hosted di
  `public/assets/`, `<x-icon>`/`<x-brand-icon>`, logo & favicon, penanda versi aset `asset_v()`,
  Vite/Tailwind dihapus, terjemahan `lang/id`, halaman `/_styleguide` (lokal).
- **Tahap 3 (fondasi motor listrik) SELESAI:**
  - Settings grup `partnership` dengan draft → publish: `PartnershipSettingsService`, draft di
    tabel `site_setting_drafts`, nilai lama/baru di kolom `activity_logs.changes`.
  - Rumus: `PartnershipCalculator` (PHP) dan kembarannya
    `public/assets/js/pages/schemes/partnership-calculator.js`, diuji dengan fixture yang sama
    (`tests/Fixtures/partnership-cases.json`; `php artisan test` dan `npm run test:js`).
  - `partnership_text()`, `whatsapp_url()`, `<x-whatsapp-button>`, CTA CMS bertipe `whatsapp`.
  - Navigasi publik dari `config/cms.php` → `navigation` (hanya halaman yang route-nya ada).
- **Tahap 5+6 (tracking, SEO, performa) SELESAI:**
  - Settings grup `analytics` (`ga4_measurement_id`, `meta_pixel_id`). `partials/analytics`
    memuat `public/assets/js/global/tracking.js` hanya di production, bila ID terisi, bukan
    admin/preview. Event GA4 `whatsapp_click` {source, audience} + Meta `Contact` dari
    `data-wa-source`/`data-wa-audience`; `simulation_used` {kelas, jumlah_driver} sekali per
    page view. Bagian cookie di Kebijakan Privasi tampil otomatis bila ID terisi.
  - Judul "{halaman} | ANTARAYA" (Beranda "ANTARAYA — Kemitraan Armada Motor Listrik");
    deskripsi bawaan = sub-judul bawaan hero/page-header (`PageSeoService::staticFallback`,
    ≤155 karakter); canonical, sitemap, dan robots.txt (route, bukan file) memakai `APP_URL`;
    lastmod sitemap = waktu publish terakhir. JSON-LD (`StructuredDataService`):
    Organization, BreadcrumbList, FAQPage.
  - Halaman 500/503 mandiri (`errors/_standalone`, tanpa query database).
  - `PublicPageCache`: data halaman published di-cache per halaman, dibuang otomatis saat
    Page/PageSection/SiteSetting/Media tersimpan. Request ber-query string dan preview tidak
    di-cache. **Setelah deploy wajib `php artisan cache:clear`.**
  - Preload + `fetchpriority="high"` untuk motor hero; `public/.htaccess` cache 1 tahun untuk
    `/assets/` (padanan Nginx di `docs/deploy/nginx-cache.md`, folder docs tidak di-commit).
- **Tahap 7 (keamanan & QA) SELESAI:**
  - `SetSecurityHeaders` (global, menggantikan `admin.security-headers`): nosniff,
    Referrer-Policy, X-Frame-Options DENY, Permissions-Policy, HSTS (production + HTTPS),
    CSP dengan nonce per request (`csp_nonce()`); domain GA4/Meta hanya bila ID terisi.
    `style-src` memakai `'unsafe-inline'` untuk atribut `style` berisi ukuran dari data.
    **Aturan:** script inline wajib `nonce="{{ csp_nonce() }}"`; dilarang `on*=""`,
    `<style>`, `javascript:`, dan aset dari domain luar.
  - `php artisan antaraya:admin-password {username}` (min. 12 karakter); cookie session secure
    default di production; `.env.example` berisi nilai production.
  - `storage/app/public/.htaccess` (tanpa PHP); `LongText` membuang tag di luar whitelist;
    `{!! !!}` hanya di ikon SVG lokal, JSON-LD, dan deklarasi XML sitemap (dijaga test).
  - Test QA di `tests/Feature/Qa/`; dokumen `docs/qa/checklist-manual.md` dan
    `docs/qa/konten-menunggu-klien.md` (tidak di-commit).
- **Tahap 8A (persiapan production) SELESAI:**
  - Seluruh test juga lulus di MySQL 8.4: `bash scripts/test-mysql.sh` (koneksi dari
    `.env.testing.mysql`, tidak di-commit; contoh di `.env.testing.mysql.example`). Pengaman di
    `tests/TestCase.php` hanya mengizinkan SQLite `:memory:` atau MySQL/MariaDB `*_test`.
  - `db:seed --class=ProductionSeeder` (struktur CMS, settings bawaan, `antaraya:import-media`;
    tanpa admin/data uji). Admin production: `php artisan antaraya:create-admin`.
  - `php artisan antaraya:backup [--list]` → zip (mysqldump / salinan SQLite + storage/app/public)
    di `storage/app/backups`, simpan 14 hari (`config/backup.php`). Scheduler
    (`routes/console.php`) hanya backup 02:00 WIB + `antaraya:prune-logs` 02:30 WIB.
  - Tidak ada job antrean → `QUEUE_CONNECTION=sync`. `.env.example` memakai MySQL.
  - `APP_ENV=staging`: meta robots + header `X-Robots-Tag` `noindex, nofollow`, analytics mati.
  - `scripts/deploy.sh` (deploy berikutnya) dan `docs/deploy/README.md` (isi .env, ekstensi PHP,
    deploy pertama, backup/restore, checklist go-live; tidak di-commit).
- **Tahap 9 (rilis tanpa SSH, production Hostinger Single antaraya.com) SELESAI:**
  - `App\Support\PublicPath`: bila `{base}/public` tidak ada dan `../public_html` ada,
    `usePublicPath()` ke sana (web + cron). Root disk `public` dari `FILESYSTEM_PUBLIC_ROOT`
    (production: `.../public_html/storage`, tanpa symlink).
  - `php artisan antaraya:build-release [--ref=main]` → `dist/antaraya-release-{Ymd}-{commit}.zip`
    (`antaraya-app/` + `public_html/`, vendor --no-dev; tanpa .env*, tests, isi storage,
    bootstrap/cache/*.php, public/storage). `dist/` di-ignore.
  - `.env.production.example`; panduan `docs/deploy/hostinger-single.md` (deploy pertama,
    cron sekali jalan pengganti artisan, update berikutnya). Staging tetap lewat SSH.

**Formulir & Pesan Masuk dinonaktifkan** karena website tanpa formulir: route `POST /konsultasi`
dan semua route admin Pesan Masuk dilepas, menunya disembunyikan, dan angka "pesan baru" di
Dashboard dihapus. Kode, model, migration, dan tabel tetap disimpan (jangan di-drop), ditandai
komentar "Tidak dipakai sejak versi motor listrik".

**Sisa pekerjaan yang sudah diketahui:**
- Tahap 4 (CMS): CTA selain `whatsapp` masih memakai format lama (`destination_type`), komponen
  admin memakai `description` (bukan `subtitle`), anchor admin `#section-{key}`, repeater
  belum bisa tambah/hapus, dan form CTA admin (`cms/cta-fields`) belum punya pilihan WhatsApp.
- `ContentWorkflowController` memanggil route editor yang belum ada, sehingga Publish section
  akan error sampai controller generik Tahap 4 dibuat.
- Media Library belum menerima PDF (dibutuhkan untuk dokumen legalitas), dan pengecekan
  "gambar masih dipakai" belum melihat konten draft.
- Tombol ✕ tertutup panel saat menu mobile terbuka (menu ditutup dengan mengetuk area gelap).
- Pembaruan keamanan paket Composer (`composer audit`, termasuk 1 celah kritis Laravel).
- Teks "Layanan analytics yang dipakai: [ISI OLEH KLIEN]" di Kebijakan Privasi masih menunggu
  klien (tampil hanya bila ID analytics terisi).

---

## 3. Stack & arsitektur

- **Backend:** Laravel 13, PHP 8.3 di lokal (production direncanakan PHP 8.4),
  SQLite di lokal (production direncanakan MySQL/MariaDB). Lingkungan lokal: Laragon di Windows.
- **Frontend:** Blade + CSS manual dengan metodologi BEM (prefix kelas `ca-`) dan vanilla JS.
  **Semua CSS, JS, font, ikon, dan gambar tinggal di `public/assets/`**, dimuat langsung
  dengan `<link>`/`<script>` + `asset_v()`. **Tidak memakai Vite, Tailwind, Livewire, Alpine,
  jQuery, atau Bootstrap.** Prefix `ca-` sengaja dipertahankan.
- **npm** hanya alat pengunduh aset (`@fontsource`, `lucide-static`, `simple-icons`) lewat
  `npm run assets:copy`. Hasil salinan di-commit; `node_modules` tidak dibutuhkan di server.
- **Blade dipecah per section** (lihat bagian 5A): satu section = satu file Blade, plus satu
  file CSS bila perlu, plus satu form admin.
- **Panel admin:** CMS custom (bukan Filament) di `/admin`.

### Mesin CMS (pertahankan, jangan ditulis ulang)

| Bagian | Lokasi |
|---|---|
| Struktur halaman & section | `config/cms.php` (satu-satunya sumber struktur) |
| Konten section (JSON + draft JSON) | tabel `page_sections`, `app/Services/ContentService.php` |
| Draft → Preview (signed URL) → Publish + revisi | `ContentWorkflowService`, `ContentPreviewController`, `ContentRevisionController` |
| Media Library | `MediaService`, `MediaController`, `config/media.php` |
| Site settings (whitelist + cache) | `config/site-settings.php`, `SettingsService` (cache key `antaraya.site_settings`) |
| SEO per halaman + sitemap | `PageSeoService`, `SeoWorkflowService`, `SitemapController` |
| Whitelist link CTA | `config/cms-links.php`, `CmsLinkService` |
| Format Rupiah/hari/persen | `SimulationFormatterService` |
| Activity log | `ActivityLogService` |
| Komponen publik | `resources/views/components/` (x-button, x-icon, x-brand-icon, x-icon-box, x-section-heading, x-faq-item, …) |
| Komponen admin | `resources/views/admin/components/` (termasuk `cms/*`) |
| Design token | `public/assets/css/base/variables.css` |
| Inbox leads (TIDAK dipakai publik) | `ContactMessage`, `ContactMessageService`, `config/contact-form.php` |

### Pola menambah satu halaman

1. Daftarkan halaman + section di `config/cms.php`.
2. Tambah route publik di `routes/web.php` dan whitelist di `config/cms-links.php`.
3. Buat presenter dan view publik `resources/views/pages/{slug}/` beserta section-nya.
4. Buat form admin, Form Request, dan konten fallback.
5. Jalankan `CmsStructureSeeder` agar baris `pages` dan `page_sections` tersinkron.

Rencana perbaikan arsitektur: satu controller admin generik berbasis `{page:slug}/{sectionKey}`
dan presenter per halaman, dikerjakan sebelum halaman-halaman dibangun.

---

## 4. Identitas visual (FINAL, sudah disetujui — sudah diterapkan di Tahap 2)

Jangan memakai warna di luar tabel ini.

### Warna

| Token | Hex | Dipakai untuk |
|---|---|---|
| `navy-900` | `#171F4D` | Warna utama: judul, teks penting, section gelap (pita angka, CTA penutup, footer) |
| `navy-800` | `#2A3470` | Garis/border di atas latar navy |
| `navy-600` | `#4A5080` | Teks isi (body) di latar putih, kontras 7,6:1 |
| `navy-200` | `#D5D8EA` | Teks sekunder di atas latar navy |
| `navy-100` | `#E4E6F1` | Border dan garis pemisah di latar putih |
| `navy-50` | `#F4F5FA` | Latar section alternatif, latar chip ikon informasi |
| `blue-logo` | `#005890` | Link teks dan status informasi |
| `orange-500` | `#F37121` | Warna brand: blok warna, ikon, angka di atas navy, motif jalan. BUKAN untuk teks di latar putih |
| `orange-600` | `#E8620F` | Teks oranye BESAR saja (≥ 24px tebal), mis. sorotan headline |
| `orange-700` | `#C2410C` | Latar tombol utama, teks oranye kecil (label, eyebrow), kontras 5,2:1 |
| `orange-800` | `#9A3412` | Hover tombol utama |
| `orange-100` | `#FFE2CC` | Border chip oranye |
| `orange-50` | `#FFF3EB` | Latar chip ikon keunggulan |
| `success` | `#15803D` | Status sukses (admin) |
| `error` | `#B91C1C` | Status error (admin) |
| `white` | `#FFFFFF` | Latar utama (dominan ±60% halaman) |

**Aturan kontras (wajib):**
- Teks putih TIDAK BOLEH di atas `orange-500` (kontras hanya 2,9:1).
- Teks oranye kecil di latar putih memakai `orange-700`; teks oranye besar memakai `orange-600`.
- Angka/teks `orange-500` boleh di atas `navy-900` (kontras 5,4:1).
- Komposisi halaman: ±60% putih, ±30% navy, ±10% oranye.

### Tombol

| Varian | Latar | Teks | Border | Hover |
|---|---|---|---|---|
| `primary` | `orange-700` | putih | — | latar `orange-800` |
| `secondary` | putih | `navy-900` | 1,5px `navy-900` | latar `navy-50` |
| `secondary-on-dark` | transparan | putih | 1,5px putih | latar putih 10% |
| `link` | — | `blue-logo` | — | garis bawah |

Semua tombol: radius 10px, tinggi minimal 44px, teks Plus Jakarta Sans 600.
Focus ring: outline 3px `navy-900` dengan offset 2px (di latar navy: outline 3px putih).
Tombol yang membuka WhatsApp menampilkan `<x-brand-icon name="whatsapp" />` di kiri label.

### Font

`.woff2` di `public/assets/fonts/{montserrat,plus-jakarta-sans}/`, `@font-face` di
`public/assets/css/base/fonts.css` (`font-display: swap`). Hanya subset `latin`.

| Peran | Font | Ketebalan |
|---|---|---|
| Judul (h1–h3, angka besar) | Montserrat | 700, 800 |
| Teks isi, tombol, UI | Plus Jakarta Sans | 400, 500, 600 |

Fallback stack: `system-ui, -apple-system, "Segoe UI", Roboto, sans-serif`.

### Ikon

- **Lucide** (`lucide-static`), hanya ikon yang dipakai disalin ke
  `public/assets/icons/lucide/{nama}.svg` (daftar di `scripts/copy-assets.mjs`),
  ditampilkan dengan `<x-icon name="..." />`. `stroke-width` 1,75, ukuran 20px / 24px.
  Ikon baru untuk motor listrik kemungkinan dibutuhkan (mis. `bike`, `battery-charging`,
  `zap`, `fuel`, `utensils`, `package`, `users`, `percent`, `calendar-days`, `badge-check`):
  tambahkan ke daftar lalu jalankan `npm run assets:copy`.
- Chip ikon keunggulan: 52px, radius 12px, latar `orange-50`, ikon `orange-700`.
  Chip ikon informasi: latar `navy-50`, ikon `navy-900`.
- **Logo merek** (WhatsApp, Instagram, Facebook, YouTube): Simple Icons di
  `public/assets/icons/brands/`, lewat `<x-brand-icon />`.
- Tidak memakai emoji sebagai ikon.

### Bentuk & lain-lain

- Radius: tombol/input 10px, kartu 16px, chip ikon 12px. Bayangan sangat tipis.
- Lebar & jarak: container maksimal 1280px, padding samping 40px desktop / 20px mobile, jarak
  antar section 96px desktop / 64px mobile. Selalu lewat token `--ca-container-max`,
  `--ca-container-padding`, dan `--ca-section-space` di `variables.css` (nilai mobile di
  `responsive/global-mobile.css`).
- Teks rata kiri (jangan justify), kecuali judul/hero yang rata tengah.
- Desain mobile-first; target sentuh minimal 44px.

### Logo & aset statis

| File | Lokasi | Dipakai untuk | Ukuran file |
|---|---|---|---|
| `logo-horizontal.png` | `public/assets/images/brand/` | Header, tinggi 48px desktop / 40px mobile | 1300×683 |
| `logo-on-dark.png` | `public/assets/images/brand/` | Footer & latar navy (sementara, menunggu file resmi) | 1300×683 |
| `favicon.png`, `apple-touch-icon.png` | `public/assets/images/brand/` | Favicon PNG & ikon layar HP | 512 / 180 |
| `favicon.ico` | `public/` | Favicon tab browser | 16–48 |
| `motor-maxi-polytron.webp` | `public/assets/images/fleet/` | Hero, header Pilihan Armada, katalog kelas MAXI | 618×1039 |
| `motor-swap-zuzu-tukar-baterai.webp` | `public/assets/images/fleet/` | Katalog kelas SWAP | 596×463 |
| `stasiun-tukar-baterai.webp` | `public/assets/images/fleet/` | Tidak dipakai lagi (diganti `home/tukar-baterai.webp`) | 416×575 |
| `driver-penumpang.webp` | `public/assets/images/fleet/` | Hero, layanan antar penumpang | 338×564 |
| `driver-pesan-antar-makanan.webp` | `public/assets/images/fleet/` | Hero, layanan pesan-antar makanan | 362×564 |
| `driver-paket-instan.webp` | `public/assets/images/fleet/` | Layanan paket instan | 341×564 |
| `mitra-diskusi.webp` | `public/assets/images/fleet/` | Tidak dipakai lagi (diganti `about/mitra-driver-hub.webp`) | 371×580 |
| `mitra-driver-hub.webp`, `mitra-driver-hub-800.webp` | `public/assets/images/about/` | Header Tentang Kami (ilustrasi AI) | 1600×1200 / 800×600 |
| `hub-armada.webp`, `hub-armada-600.webp` | `public/assets/images/home/` | Beranda `partnership-summary` (ilustrasi AI) | 1200×900 / 600×450 |
| `tukar-baterai.webp`, `tukar-baterai-600.webp` | `public/assets/images/home/` | Beranda `why-electric`, katalog kelas BaaS; tampil maks. 600px (ilustrasi AI) | 1200×900 / 600×450 |
| `og-default.jpg` | `public/assets/images/og/` | Gambar saat link dibagikan; bisa diganti lewat settings `seo.og_image`. Label "Ilustrasi AI" di gambar wajib dipertahankan | 1200×630 |
| `404-salah-belok.webp` | `public/assets/images/errors/` | Halaman 404 (ilustrasi AI) | 800×800 |

- Gambar di `fleet/` dari PDF klien (WebP transparan); `about/`, `home/`, `og/`, dan `errors/`
  adalah **ilustrasi AI**. **Lebar tampil maksimal ±setengah lebar file** agar tetap tajam di
  layar retina.
- Pakai `<x-illustration>` (foto) atau `<x-fitted-image>` (gambar kartu). Berkas
  `{nama}-{lebar}.webp` di folder yang sama otomatis menjadi `srcset`.
- **Keputusan pemilik (21 Desember 2026):** gambar tidak diberi keterangan "Ilustrasi", dan
  keterangan visual/disclaimer umum tidak tampil di halaman mana pun selain Syarat & Disclaimer.
  Disclaimer estimasi di dekat angka simulasi tetap wajib (bagian 1).
- Gambar bawaan dimasukkan ke Media Library dengan `php artisan antaraya:import-media` (idempoten;
  versi kecil ikut disalin untuk `srcset`) dan dipasang di field gambar yang masih kosong.

### Arah desain

- Latar putih dominan. Navy sebagai blok penjangkar kepercayaan, oranye untuk aksi.
- **Hero Beranda:** teks rata tengah; di bawahnya driver antar penumpang, motor kelas MAXI
  (tengah, paling besar), dan driver pesan-antar makanan, berdiri di atas "jalan" navy bergaris
  putih dengan lengkungan oranye dari logo. Seluruh hero (header + teks + tombol + visual)
  muat di layar pertama tanpa scroll: tinggi `100svh` dikurangi header, min 560px, maks 820px.
  Pita angka navy dimulai tepat di bawah hero. Di mobile hanya driver penumpang + motor.
- Mockup rujukan: canvas desain "ANTARAYA — Hero Beranda".

---

## 5. Peta halaman (target)

**Menu navbar:** Beranda · Tentang Kami · Skema & Simulasi · Pilihan Armada · Cara Kerja ·
FAQ & Legalitas · tombol CTA **"Konsultasi Gratis"** (WhatsApp)

**Di luar menu:** Syarat & Disclaimer · Kebijakan Privasi · 404

**Tidak ada:** halaman Daftar Mitra, formulir, atau pendaftaran driver.

### Section per halaman (ringkas; detail teknis di 5A)

**Beranda** — hero · pita 4 angka penting · 4 kartu keunggulan (solusi mitra, solusi driver,
bagi hasil 50:50, ekosistem multi-aplikasi) · Mengapa motor listrik (perbandingan bensin vs
listrik, 4 aspek) · ringkasan struktur kemitraan (biaya, DP, masa, kuota) · ekosistem
aplikator & merek motor · CTA penutup.

**Tentang Kami** — header · profil program & proposisi nilai · arsitektur kemitraan (peran
ANTARAYA, Mitra, Driver) · visi & 4 pilar · CTA penutup.

**Skema & Simulasi** (halaman terpenting) — header · struktur kemitraan & kuota (biaya, DP,
kuota, skema baterai & tenor) · kalkulator simulasi (satu driver + proyeksi jumlah driver
aktif/BEP mitra) · gambaran penghasilan bersih driver (3 kelas) · disclaimer · skema baterai
terpisah & solusi BI Checking · CTA penutup.

**Pilihan Armada** — header · 3 kelas motor (SWAP, BaaS, MAXI) dengan setoran & contoh merek ·
disclaimer visual · mengapa armada motor listrik ANTARAYA (4 poin) · CTA penutup.

**Cara Kerja** — header · alur 5 langkah kemitraan · cakupan 3 layanan & transparansi setoran ·
CTA penutup.

**FAQ & Legalitas** — header · FAQ (5 pertanyaan awal, bisa ditambah) · dokumen legalitas ·
disclaimer umum.

**Footer (semua halaman):** logo ANTARAYA & PT Jalur Arah Nusantara, tagline "Solusi Mitra
Punya Bisnis Armada & Driver Punya Motor Usaha Tanpa DP", alamat kantor, alamat pool/hub
baterai (menyusul), WhatsApp/telepon, email, website, media sosial (menyusul), tautan
Syarat & Disclaimer dan Kebijakan Privasi. Disclaimer footer kosong secara bawaan.

**Elemen global:** tombol WhatsApp melayang di semua halaman.

---

## 5A. Spesifikasi teknis struktur (WAJIB diikuti)

Acuan baku. Jangan membuat slug, route, section key, atau nama file di luar daftar ini.
Jika perlu menambah atau mengubah, tanyakan dulu, lalu perbarui bagian ini.

### Halaman, slug, dan route

| Urutan menu | Halaman | Slug (`config/cms.php`) | Route name | URL |
|---|---|---|---|---|
| 1 | Beranda | `home` | `home` | `/` |
| 2 | Tentang Kami | `about` | `about` | `/tentang-kami` |
| 3 | Skema & Simulasi | `schemes` | `schemes` | `/skema-simulasi` |
| 4 | Pilihan Armada | `fleet` | `fleet` | `/pilihan-armada` |
| 5 | Cara Kerja | `how-it-works` | `how-it-works` | `/cara-kerja` |
| 6 | FAQ & Legalitas | `faq-legal` | `faq-legal` | `/faq-legalitas` |
| — | Syarat & Disclaimer | `disclaimer` | `disclaimer` | `/syarat-disclaimer` |
| — | Kebijakan Privasi | `privacy` | `privacy` | `/kebijakan-privasi` |

### Section per halaman

Kolom **Sumber data**:
- `CMS`: konten section di `page_sections` (teks, gambar dari Media Library, CTA)
- `SETTINGS`: variabel di site settings (angka kemitraan, kontak)
- `REPEATER`: daftar item di dalam konten section (tambah, hapus, urutkan dari admin)
- `KODE`: dihitung atau dibuat oleh kode, tidak diedit admin

| Halaman | `section_key` (urutan) | Isi | Sumber data |
|---|---|---|---|
| home | `hero` | eyebrow, headline, sub-headline, 2 CTA (Hitung Simulasi → `/skema-simulasi#calculator`, WhatsApp), visual | CMS |
| home | `key-figures` | 4 angka: kuota unit, DP kemitraan, bagi hasil 50:50, motor tanpa DP | SETTINGS + CMS (label) |
| home | `advantages` | 4 kartu keunggulan | REPEATER (teks boleh menyisipkan variabel, lihat "Teks dengan variabel") |
| home | `why-electric` | tabel perbandingan bensin vs listrik: biaya energi, perawatan, prioritas order, pendapatan driver; gambar di samping tabel | REPEATER (baris aspek) + CMS (gambar) |
| home | `partnership-summary` | biaya kemitraan, DP, masa kemitraan, kuota unit; gambar di samping kartu | SETTINGS + CMS (label, gambar) |
| home | `ecosystem` | logo aplikator (Grab, Gojek, Maxim, Lalamove) & merek motor (Polytron, VinFast, Smoot) | REPEATER (Media), bisa dinonaktifkan |
| home | `closing-cta` | kalimat penutup + tombol WhatsApp "Konsultasi Gratis" | CMS + SETTINGS |
| about | `page-header` | "split foto": judul, sub-judul di kiri, foto di kanan | CMS |
| about | `program-profile` | profil program & proposisi nilai | CMS |
| about | `ecosystem-roles` | peran ANTARAYA → Mitra → Driver (diagram alur) | REPEATER |
| about | `vision-pillars` | visi ekosistem + 4 pilar utama | CMS + REPEATER |
| about | `closing-cta` | CTA penutup | CMS |
| schemes | `page-header` | "angka di depan" (navy): judul, sub-judul, 4 angka (biaya, DP, kuota, masa), gambar opsional | CMS + SETTINGS; label angka dari `partnership-structure` |
| schemes | `calculator` | kalkulator interaktif (lihat bagian 6); kartunya menindih tepi bawah header | SETTINGS + KODE |
| schemes | `partnership-structure` | skema baterai & tenor, diagram pembagian setoran, label 4 angka header | SETTINGS + CMS |
| schemes | `driver-earnings` | tabel gambaran penghasilan bersih driver per kelas | REPEATER (baris kelas) + SETTINGS (setoran) |
| schemes | `disclaimer` | disclaimer simulasi | CMS |
| schemes | `battery-bi-checking` | skema baterai terpisah + solusi BI Checking | CMS + SETTINGS (biaya tambahan) |
| schemes | `closing-cta` | CTA penutup | CMS |
| fleet | `page-header` | "showroom": judul di tengah, chip kelas (anchor `#kelas-{kelas}`), motor di atas jalan | CMS + KODE (chip) |
| fleet | `classes` | 3 kelas motor: nama kelas, contoh merek, setoran, deskripsi, galeri | REPEATER (Media) + SETTINGS (setoran) |
| fleet | `visual-disclaimer` | keterangan tipe & merek general/opsional (nonaktif) | CMS |
| fleet | `why-electric-fleet` | 4 keunggulan armada motor listrik | REPEATER |
| fleet | `closing-cta` | CTA penutup | CMS |
| how-it-works | `page-header` | minimalis: angka besar jumlah langkah, judul, sub-judul, gambar opsional | CMS + KODE (angka) |
| how-it-works | `partnership-steps` | alur 5 langkah | REPEATER |
| how-it-works | `service-coverage` | 3 layanan + transparansi akumulasi setoran | REPEATER |
| how-it-works | `closing-cta` | CTA penutup | CMS |
| faq-legal | `page-header` | "pusat bantuan": judul di kiri, sub-judul di kanan | CMS |
| faq-legal | `faq` | pertanyaan & jawaban | REPEATER |
| faq-legal | `legal-documents` | dokumen legalitas (gambar/PDF) | REPEATER (Media) |
| faq-legal | `general-disclaimer` | disclaimer umum (nonaktif) | CMS |
| disclaimer | `content` | isi syarat & disclaimer | CMS (teks panjang) |
| privacy | `content` | isi kebijakan privasi | CMS (teks panjang) |

### Teks dengan variabel

Teks CMS boleh berisi placeholder variabel, mis.
`Biaya kemitraan {biaya_kemitraan} dengan DP {dp_kemitraan} untuk {kuota_unit} unit.`
Placeholder diganti saat render dengan nilai settings yang sudah diformat (Rupiah, "unit",
"tahun", "%"). Placeholder yang tidak dikenal dibiarkan apa adanya dan dicatat di log.
Daftar nama placeholder = kolom "Key" di tabel bagian 6. Ini memastikan angka di teks selalu
sama dengan angka di kalkulator.

### CTA WhatsApp

- Nomor dari settings `contact.whatsapp`. Link: `https://wa.me/{nomor62}?text={pesan URL-encoded}`,
  dibuka di tab baru dengan `rel="noopener"`.
- CTA CMS bertipe `whatsapp` memiliki field `audience` (`mitra` | `driver` | `umum`) dan
  `message` opsional. Jika `message` kosong, pakai pesan default dari settings:
  - `whatsapp.message_mitra`: "Halo ANTARAYA, saya tertarik menjadi Mitra armada motor listrik.
    Mohon informasi lebih lanjut."
  - `whatsapp.message_driver`: "Halo ANTARAYA, saya tertarik menjadi Driver motor listrik tanpa
    DP. Mohon informasi lebih lanjut."
  - `whatsapp.message_umum`: "Halo ANTARAYA, saya ingin konsultasi mengenai kemitraan motor
    listrik."
- Tombol WhatsApp di kalkulator menyertakan ringkasan simulasi yang sedang dipilih
  (kelas motor, jumlah driver aktif, estimasi bagian mitra).
- Setiap klik WhatsApp diberi atribut `data-wa-source="{slug}.{section-key}"` untuk tracking
  (dipakai di Tahap 5).

### Section yang dipakai berulang

`page-header`, `closing-cta`, dan blok disclaimer punya **struktur field yang sama di semua
halaman**: satu komponen Blade (`resources/views/components/sections/`) dan satu partial form
admin yang dipakai ulang. Kontennya tetap tersimpan per halaman.

Pengecualian `page-header`: field dan form adminnya sama, tetapi Tentang Kami, Skema & Simulasi,
Pilihan Armada, Cara Kerja, dan FAQ & Legalitas punya markup sendiri di
`pages/{slug}/sections/page-header.blade.php`. `x-sections.page-header` hanya untuk
Syarat & Disclaimer dan Kebijakan Privasi.

`closing-cta` selalu section terakhir: kartunya menindih tepi atas footer
(`--ca-closing-overlap`). Tombol kedua "Hitung simulasi" (→ `/skema-simulasi#calculator`) dibuat
kode dan tidak tampil di halaman Skema & Simulasi.

### Field standar setiap section

- `is_active`: tampil atau tidak (semua section)
- `eyebrow`, `title`, `subtitle`: untuk section yang punya judul (nama field selalu sama)
- CTA: `{label, type: route|anchor|whatsapp|url, target, audience?, message?}`, divalidasi lewat
  `CmsLinkService`
- Gambar: ID Media Library + teks alt, tidak pernah path manual

### Konvensi nama file

| Jenis | Lokasi & nama |
|---|---|
| View halaman | `resources/views/pages/{slug}/index.blade.php` |
| View section | `resources/views/pages/{slug}/sections/{section-key}.blade.php` |
| Komponen section berulang | `resources/views/components/sections/{nama}.blade.php` |
| Form admin section | `resources/views/admin/pages/{slug}/sections/{section-key}-form.blade.php` |
| Konten fallback | `config/content/{slug}.php` |
| Presenter halaman | `app/Presenters/Pages/{Slug}Presenter.php` (StudlyCase, mis. `HowItWorksPresenter`) |
| Validasi section | `app/Http/Requests/Admin/Pages/Update{Slug}SectionRequest.php` |
| CSS global publik | `public/assets/css/{base,layouts,components,responsive}/*.css` |
| CSS halaman | `public/assets/css/pages/{slug}/{slug}.css` (bila perlu) |
| CSS section | `public/assets/css/pages/{slug}/{section-key}.css`, dimuat lewat `@push('styles')` |
| CSS admin | `public/assets/admin/css/*.css` |
| JS global | `public/assets/js/global/*.js` |
| JS halaman | `public/assets/js/pages/{slug}/{fitur}.js`, dimuat lewat `@push('scripts')` |
| Font | `public/assets/fonts/{family}/*.woff2` + `public/assets/css/base/fonts.css` |
| Ikon Lucide | `public/assets/icons/lucide/{nama}.svg` → `<x-icon>` |
| Ikon merek | `public/assets/icons/brands/{nama}.svg` → `<x-brand-icon>` |
| Penanda versi aset | `asset_v('assets/...')`; wajib untuk semua `<link>`/`<script>` aset lokal |
| Anchor | `#{section-key}` (mis. `/skema-simulasi#calculator`) |

**Prinsip "satu section, satu file":**

```
resources/views/pages/schemes/
├── index.blade.php              ← hanya @extends, @push CSS/JS, dan @include section berurutan
└── sections/
    ├── page-header.blade.php
    ├── calculator.blade.php
    ├── partnership-structure.blade.php
    ├── driver-earnings.blade.php
    ├── battery-bi-checking.blade.php
    └── …                        ← disclaimer, closing-cta memakai komponen berulang

public/assets/css/pages/schemes/
├── partnership-structure.css
├── calculator.css
└── driver-earnings.css          ← hanya section yang butuh gaya sendiri

public/assets/js/pages/schemes/
└── calculator.js
```

- `index.blade.php` tidak berisi markup section; isinya hanya susunan `@include`.
- Setiap section dibungkus `@if ($data['is_active'])` dan diberi `id="{section-key}"`.
- Satu file Blade section idealnya < 150 baris. Bagian berulang di dalamnya (mis. satu kartu)
  dipecah menjadi komponen di `resources/views/components/`.
- Header, footer, navigasi, tombol WhatsApp melayang di `resources/views/partials/`.

---

## 6. Variabel kemitraan & rumus simulasi

Semua angka di bawah ini **wajib diambil dari site settings (CMS)**, tidak boleh di-hardcode
di view, JS, atau konten. Grup settings: `partnership`.

| Key | Label admin | Tipe | Nilai awal |
|---|---|---|---|
| `masa_kemitraan` | Masa kemitraan | tahun | 5 |
| `biaya_kemitraan` | Biaya kemitraan | Rupiah | 18.000.000 |
| `dp_kemitraan` | DP biaya kemitraan | Rupiah | 7.500.000 |
| `kuota_unit` | Kuota unit/driver per kemitraan | unit | 50 |
| `hari_operasional` | Hari operasional driver per bulan | hari | 26 |
| `tenor_bulan` | Tenor cicilan motor driver (acuan) | bulan | 18 |
| `persen_penyedia_motor` | Porsi penyedia motor/operasional | % dari setoran | 35 |
| `persen_mitra` | Bagi hasil mitra | % dari laba bersih | 50 |
| (dihitung) | Bagi hasil ANTARAYA | % dari laba bersih | 100 − `persen_mitra` |
| `setoran_swap_min` / `_max` / `_acuan` | Setoran kelas Komuter/SWAP | Rupiah/hari | 50.000 / 55.000 / 50.000 |
| `setoran_baas_min` / `_max` / `_acuan` | Setoran kelas BaaS/Menengah | Rupiah/hari | 60.000 / 65.000 / 60.000 |
| `setoran_maxi_min` / `_max` / `_acuan` | Setoran kelas MAXI/Flagship | Rupiah/hari | 65.000* / 75.000 / 70.000 |
| `driver_aktif_default` | Jumlah driver aktif default di kalkulator | driver | 3 |
| `biaya_bi_checking` | Biaya tambahan atas nama perusahaan (COL-5) | Rupiah atau kosong | kosong → tampil "menyesuaikan ketentuan" |

\* Menunggu konfirmasi klien (dokumen menulis 70.000, deck menulis 65.000).

Gambaran penghasilan bersih driver per kelas (asumsi pendapatan kotor, estimasi bersih)
disimpan sebagai REPEATER di section `schemes.driver-earnings`, bukan settings, karena angkanya
masih berbeda antara dokumen dan deck klien.

### Rumus (per satu driver, per bulan)

```
laba_kotor        = setoran_harian × hari_operasional
porsi_penyedia    = laba_kotor × persen_penyedia_motor / 100
laba_bersih       = laba_kotor − porsi_penyedia
bagian_mitra      = laba_bersih × persen_mitra / 100
bagian_antaraya   = laba_bersih − bagian_mitra
```

Ekuivalen per hari = nilai bulanan ÷ hari_operasional. **Jangan memakai angka harian dari
brosur** (Rp17.000 / Rp16.500), karena tidak konsisten dengan persentasenya.

### Proyeksi mitra (banyak driver)

```
pendapatan_mitra_bulanan = bagian_mitra × jumlah_driver_aktif
estimasi_bep_bulan       = ceil(biaya_kemitraan ÷ pendapatan_mitra_bulanan)
total_selama_tenor       = pendapatan_mitra_bulanan × tenor_bulan
```

- `jumlah_driver_aktif`: slider 1 sampai `kuota_unit`, default `driver_aktif_default`.
- Pilihan kelas motor menentukan `setoran_harian` (nilai `_acuan` kelas itu); pengguna boleh
  menggeser setoran di antara `_min` dan `_max` kelas tersebut.
- Proyeksi dibatasi pada `tenor_bulan` sampai klien menjawab apa yang terjadi setelah motor
  driver lunas (lihat bagian 7).

### Contoh wajib lolos unit test

Setoran 50.000, 26 hari, 35%, 50%:
laba kotor 1.300.000 → porsi penyedia 455.000 → laba bersih 845.000 → mitra 422.500,
ANTARAYA 422.500. Dengan 3 driver aktif: pendapatan mitra 1.267.500/bulan →
estimasi BEP 15 bulan (18.000.000 ÷ 1.267.500 = 14,2 → dibulatkan ke atas).

### Aturan implementasi

- Rumus hanya ada di satu service PHP (mis. `App\Services\PartnershipCalculator`) dengan unit
  test. Kalkulator browser (`public/assets/js/pages/schemes/calculator.js`) menerima nilai via
  `@json` dan hasilnya harus identik dengan PHP. Pembulatan: ke Rupiah terdekat di akhir
  perhitungan, bukan di tiap langkah.
- Draft → publish hanya berlaku untuk grup settings `partnership`; grup settings lain langsung
  tersimpan. Publish mencatat nilai lama dan nilai baru setiap key di activity log.
- Jika estimasi BEP > `tenor_bulan`, tampilkan "Belum tercapai dalam masa tenor {tenor_bulan}
  bulan" dan "Minimal {n} driver aktif untuk BEP dalam masa tenor", dengan
  n = ceil(`biaya_kemitraan` ÷ (`bagian_mitra` × `tenor_bulan`)). Contoh setoran 50.000: n = 3.

---

## 7. Pertanyaan yang masih menunggu jawaban klien

Jangan mengarang jawaban. Buat agar bisa diatur lewat CMS, atau tanyakan dulu.

1. Angka harian brosur (Rp17.000 / Rp16.500) tidak cocok dengan 35% / 32,5% dari Rp50.000
   (seharusnya Rp17.500 / Rp16.250). Website memakai hasil hitungan; klien perlu tahu.
2. Setoran kelas MAXI: mulai Rp65.000 atau Rp70.000?
3. Estimasi penghasilan bersih driver: angka dokumen atau angka deck (ketiga kelas berbeda)?
4. Setelah motor driver lunas (±18 bulan), apakah setoran berhenti? Dari mana pendapatan mitra
   di bulan 19–60? Apakah kuota diisi driver baru?
5. Sisa biaya kemitraan (Rp10.500.000 setelah DP) dibayar kapan dan bagaimana? Apakah biaya
   kemitraan tetap Rp18 juta atau "menyesuaikan permintaan dan skema" seperti di disclaimer deck?
6. "Sinergi 3 pihak" atau "4 pihak"? Siapa "Penyedia Motor" penerima porsi 35%?
7. Email resmi: `infomitra@antaraya.com` atau `infokemitraan@antaraya.com`?
8. Nominal biaya tambahan BI Checking (COL-5).
9. Izin logo Grab, Gojek, Maxim, Lalamove, Polytron, VinFast, Smoot, dan dasar klaim
   "prioritas order & program EV Grab/Gojek".
10. Foto motor (kemungkinan foto resmi pabrikan) dan jaket driver yang mirip seragam
    aplikator: aman dipakai? Ada foto asli armada ANTARAYA? Foto VinFast Feliz II?
11. Legalitas penawaran kemitraan ke publik (dokumen perusahaan, perlu/tidaknya izin
    atau pengawasan OJK). Dokumen legalitas untuk halaman FAQ & Legalitas.
12. Alamat pool/hub baterai dan akun media sosial.

### Data yang sudah pasti

- Alamat kantor: Gajah Mada Tower Lt. 19-03, Jl. Gajah Mada No. 19, Jakarta Pusat
- WhatsApp/telepon: 0851-1377-6262
- Website/domain: antaraya.com
- Website tanpa formulir; semua CTA ke WhatsApp.
- Font Nexa tidak dipakai (diganti Montserrat + Plus Jakarta Sans).

Data kontak diisi lewat Pengaturan Website di admin, bukan di-hardcode.

---

## 8. Rencana tahapan

1. ~~Bersih-bersih salinan CarAsset~~ (selesai)
2. ~~Identitas visual~~ (selesai)
3. ~~Fondasi motor listrik: variabel kemitraan di settings (bagian 6) + `PartnershipCalculator` +
   unit test + audit log; settings pesan WhatsApp; helper link WhatsApp + placeholder teks
   variabel; nonaktifkan formulir publik & menu Pesan Masuk; ganti aset gambar mobil~~ (selesai).
4. ~~Refactor kerangka CMS (controller generik + presenter per halaman + komponen section
   berulang), lalu bangun halaman berurutan: Beranda → Skema & Simulasi → Pilihan Armada →
   Cara Kerja → Tentang Kami → FAQ & Legalitas → Syarat & Disclaimer → Kebijakan Privasi~~
   (selesai, 4A–4E).
5. ~~Tracking: event klik WhatsApp ke GA4/Meta Pixel (ID dari settings), berdasarkan
   `data-wa-source`~~ (selesai).
6. ~~SEO & performa: Open Graph, JSON-LD, `Sitemap:` di robots.txt, halaman error 404/500/503,
   preload gambar hero, cache konten, cache aset~~ (selesai).
7. ~~Keamanan & QA: header keamanan global, reset password admin, test~~ (selesai); uji
   responsif & Lighthouse manual oleh pemilik project (`docs/qa/checklist-manual.md`).
8. Deploy: ~~8A persiapan production (uji MySQL, ProductionSeeder, create-admin, backup +
   scheduler, staging noindex, `scripts/deploy.sh`, `docs/deploy/README.md`)~~ (selesai);
   8B staging Hostinger Business lewat SSH (selesai); production antaraya.com di Hostinger
   Single tanpa SSH: paket rilis Tahap 9, ikuti `docs/deploy/hostinger-single.md`.

---

## 9. Aturan kerja

- **Satu branch per tahap** (mis. `tahap-3-fondasi-motor-listrik`). Commit setiap langkah
  selesai dengan pesan Bahasa Indonesia. Claude yang membuat branch dan commit; pemilik project
  yang memeriksa dan merge ke `main`. Jangan merge ke `main` atau push tanpa izin.
- **Jangan menghapus atau mengubah apa pun di luar cakupan tugas** tanpa bertanya dulu.
- Untuk mengedit file, **gunakan tool Edit**. Jangan menulis ulang file lewat regex atau
  `php -r` / `sed` yang rumit. Python tidak berjalan dengan benar di folder project ini.
- Jangan pernah meng-commit `.env`, kredensial, atau isi `storage/`.
- Jangan hardcode angka kemitraan, kontak, atau teks brand di view. Ambil dari settings atau
  konten CMS (boleh lewat placeholder teks variabel).
- Gunakan komponen yang sudah ada sebelum membuat komponen baru.
- Semua slug, route, section key, field, dan nama file **wajib mengikuti bagian 5A**.
  Jika butuh sesuatu di luar 5A, berhenti dan tanyakan dulu.
- Untuk aturan bisnis yang ambigu (lihat bagian 7), **tanyakan dulu**, jangan menebak.
- **Setelah setiap tahap, verifikasi lengkap satu kali** dengan urutan di "Mode hemat token" di
  bawah. **Jangan pernah menjalankan test saat config ter-cache** (jalankan
  `php artisan optimize:clear` dulu bila ter-cache): pengaturan database `:memory:` di
  `phpunit.xml` diabaikan, sehingga test mengosongkan database lokal yang asli.
- `php artisan migrate` dan `db:seed` boleh dijalankan di database lokal. `migrate:fresh` atau
  apa pun yang menghapus data (admin, konten, media) harus minta izin dulu.
- Jalankan `npm run assets:copy` hanya jika daftar ikon/font berubah.
- **Akhiri setiap tugas dengan laporan singkat** sesuai "Mode hemat token".

### Mode hemat token (berlaku untuk semua tahap)

- CLAUDE.md sudah dimuat otomatis: jangan membacanya ulang. Baca file kode hanya bagian yang
  perlu diubah, dan jangan membaca ulang file setelah diedit.
- Selama mengerjakan: jalankan HANYA test yang terkait (`php artisan test --filter=...`).
- Verifikasi lengkap SEKALI di akhir tahap: `php artisan test` (tampilkan ringkasan dan
  kegagalan saja), `php artisan route:list` (jumlah route saja), `php artisan view:cache`, lalu
  `php artisan optimize:clear`. `npm run test:js` hanya jika file JS kalkulator berubah.
- JANGAN menjalankan server lokal, curl, atau skrip login admin. Pengecekan tampilan dan
  klik di browser dilakukan oleh pemilik project.
- grep: pakai `-l` atau `-c` (nama file / jumlah), bukan menampilkan seluruh baris.
- Output perintah panjang dipotong (mis. `| tail -n 20`).
- Laporan akhir maksimal ±25 baris: ringkasan per langkah (1-2 baris), hasil test (1 baris),
  hal yang butuh keputusan pemilik project, daftar commit. Tanpa daftar semua file dan tanpa
  diff stat.
- Jika ragu, tanya singkat dulu daripada mengeksplorasi banyak file.
