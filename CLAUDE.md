# ANTARAYA — Konteks Project

File ini adalah konteks utama project. Baca seluruhnya sebelum mengerjakan tugas apa pun.
Selalu jawab dan tulis laporan dalam **Bahasa Indonesia**.

---

## 1. Tentang bisnis klien

**ANTARAYA (Jalur Mitra Dapat Armada)** adalah program kemitraan kepemilikan & pengelolaan
kendaraan logistik milik **PT Jalur Arah Nusantara**.

- Mitra memiliki kendaraan niaga merek Jepang (Pick Up, Blind Van, Mobil Box).
- Perusahaan mengelola seluruh operasional: driver, order dari aplikasi logistik
  (Lalamove, Deliveree, Qmove, dll.), dan perawatan unit.
- Driver menyetor setoran harian tetap. Setoran dipakai untuk cicilan kendaraan + biaya
  operasional, sisanya (laba bersih) dibagi **70% mitra : 30% perusahaan**.
- **Konsep 1 — Armada Baru:** biaya kemitraan mulai Rp25 juta, unit atas nama mitra,
  menjadi milik penuh mitra setelah cicilan lunas (±5 tahun).
- **Konsep 2 — Kendaraan Milik Sendiri:** usia kendaraan maks. 2 tahun, biaya kemitraan
  Rp7,5 juta, tanpa cicilan melalui perusahaan.
- **Tidak lolos BI Checking (Col 5):** kendaraan atas nama PT, tambahan biaya Rp10 juta,
  dibalik nama ke mitra setelah lunas.

**Tujuan website:** company profile yang berfokus mendapatkan calon mitra (lead generation).

**Gaya bahasa konten:** Bahasa Indonesia yang profesional dan mudah dipahami. Hindari klaim
"investasi", "pasti untung", atau "penghasilan dijamin". Setiap angka simulasi wajib disertai
disclaimer bahwa angka tersebut estimasi.

---

## 2. Asal project & status saat ini

Project ini adalah **salinan dari website CarAsset** (klien lain dengan model bisnis serupa),
yang dijadikan fondasi. Backup CarAsset asli ada di luar folder ini dan **tidak boleh disentuh**.

**Tahap 1 (bersih-bersih) SUDAH SELESAI:**
- Semua halaman, konten, gambar, dan data CarAsset sudah dihapus.
- Brand sudah dinetralkan menjadi placeholder ANTARAYA.
- Hanya ada halaman Beranda berupa placeholder "Website sedang dibangun".
- Panel admin berjalan normal: Dashboard, Konten, Media Library, SEO, Pesan Masuk,
  Pengaturan Website, Profil, Preview.
- `route:list`, `view:cache`, `config:cache`, `php artisan test`, dan `npm run build` lulus.

**Sisa pekerjaan yang sudah diketahui:**
- ~~Belum ada file terjemahan `lang/id` → pesan validasi tampil sebagai key mentah
  (mis. `validation.email`). Akan diperbaiki dengan paket `laravel-lang`.~~
  **Selesai (Tahap 2):** `laravel-lang/common` (dev) + `lang/id`.
- ~~Vite + Tailwind masih terpasang (sisa template Laravel) tetapi tidak dipakai. Diputuskan
  untuk DIHAPUS di Tahap 2; aset tetap di `public/assets/`.~~ **Selesai (Tahap 2).**
- ~~Ikon Lucide dimuat dari `unpkg.com/lucide@latest` tanpa versi dan tanpa SRI.~~
  **Selesai (Tahap 2):** ikon disalin dari `lucide-static` ke `public/assets/icons/`,
  ditampilkan dengan `<x-icon>` / `<x-brand-icon>` tanpa JavaScript.
- Pesan validasi Pengaturan Website sudah berbahasa Indonesia, tetapi nama atributnya masih
  mentah (mis. "Settings.contact.email harus berupa alamat surel yang valid"). Perlu
  `attributes()` di `UpdateSiteSettingsRequest` yang membaca label dari `config/site-settings.php`.
- Script pratinjau untuk komponen admin `cms/numeric-field` ikut terhapus bersama
  `admin-simulation-editor.js`, sehingga perlu dipasang ulang saat variabel kemitraan dibuat.
- Endpoint `POST /konsultasi` masih ada, tetapi `config/contact-form.php` →
  `program_options` kosong, sehingga semua kiriman ditolak. Akan diganti dengan
  formulir Daftar Mitra.
- Belum ada halaman error 404/500 custom, Open Graph, JSON-LD, notifikasi lead,
  atau export CSV.

---

## 3. Stack & arsitektur

- **Backend:** Laravel 13, PHP 8.3 di lokal (production direncanakan PHP 8.4),
  SQLite di lokal (production direncanakan MySQL/MariaDB).
- **Lingkungan lokal:** Laragon di Windows.
- **Frontend:** Blade + CSS manual dengan metodologi BEM (prefix kelas `ca-`) dan vanilla JS.
  **Semua CSS, JS, font, ikon, dan gambar tinggal di `public/assets/`**, dimuat langsung
  dengan `<link>`/`<script>` + penanda versi `?v=`. **Tidak memakai Vite, Tailwind, Livewire,
  Alpine, jQuery, atau Bootstrap.** Prefix `ca-` sengaja dipertahankan.
- **npm** hanya dipakai sebagai alat pengunduh aset (font dari `@fontsource`, ikon dari
  `lucide-static` dan `simple-icons`) lewat `npm run assets:copy`, yang menyalin file yang
  dibutuhkan ke `public/assets/`. Hasil salinan ikut di-commit; `node_modules` tidak dibutuhkan
  di server.
- **Blade dipecah per section** (lihat bagian 5A): satu section = satu file Blade, plus satu
  file CSS bila section itu butuh gaya sendiri, plus satu form admin. Tujuannya agar mudah
  diedit dan rapi.
- **Panel admin:** CMS custom (bukan Filament) di `/admin`.

### Mesin CMS (pertahankan, jangan ditulis ulang)

| Bagian | Lokasi |
|---|---|
| Struktur halaman & section | `config/cms.php` (satu-satunya sumber struktur) |
| Konten section (JSON + draft JSON) | tabel `page_sections`, `app/Services/ContentService.php` |
| Draft → Preview (signed URL) → Publish + revisi | `ContentWorkflowService`, `ContentPreviewController`, `ContentRevisionController` |
| Media Library | `MediaService`, `MediaController`, `config/media.php` |
| Site settings (whitelist + cache) | `config/site-settings.php`, `SettingsService` (cache key `antaraya.site_settings`) |
| Inbox leads + anti-spam | `ContactMessage`, `ContactMessageService`, `ConsultationFormTokenService`, `config/contact-form.php` |
| SEO per halaman + sitemap | `PageSeoService`, `SeoWorkflowService`, `SitemapController` |
| Whitelist link CTA | `config/cms-links.php`, `CmsLinkService` |
| Format Rupiah/hari/persen | `SimulationFormatterService` |
| Activity log | `ActivityLogService` |
| Komponen publik | `resources/views/components/` (x-button, x-form-field, x-faq-item, x-section-heading, x-icon-box) |
| Komponen admin | `resources/views/admin/components/` (termasuk `cms/*`) |
| Design token | `public/assets/css/base/variables.css` |

### Pola menambah satu halaman (arsitektur saat ini)

1. Daftarkan halaman + section di `config/cms.php`.
2. Tambah route publik di `routes/web.php` dan whitelist di `config/cms-links.php`.
3. Buat presenter dan view publik `resources/views/pages/{halaman}/` beserta section-nya.
4. Buat form admin, Form Request, dan konten fallback.
5. Jalankan `CmsStructureSeeder` agar baris `pages` dan `page_sections` tersinkron.

Rencana perbaikan arsitektur: satu controller admin generik berbasis `{page:slug}/{sectionKey}`
dan presenter per halaman (bukan satu `PageController` besar), dikerjakan sebelum halaman-halaman
baru dibangun.

---

## 4. Identitas visual (FINAL, sudah disetujui)

Palet lama CarAsset (navy `#0F172A`, hijau `#16A34A`, emas `#D4AF37`) harus hilang seluruhnya.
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
| `success` | `#15803D` | Pesan sukses formulir |
| `error` | `#B91C1C` | Pesan error formulir |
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

### Font

Font Google Fonts, diambil lewat paket npm `@fontsource` lalu file `.woff2`-nya disalin ke
`public/assets/fonts/{montserrat,plus-jakarta-sans}/` dan dideklarasikan dengan `@font-face`
di `public/assets/css/base/fonts.css` (`font-display: swap`). Tidak dimuat dari server Google.
Hanya subset `latin` dan ketebalan di bawah ini.

| Peran | Font | Ketebalan |
|---|---|---|
| Judul (h1–h3, angka besar) | Montserrat | 700, 800 |
| Teks isi, tombol, form, UI | Plus Jakarta Sans | 400, 500, 600 |

Fallback stack: `system-ui, -apple-system, "Segoe UI", Roboto, sans-serif`.
Nexa tidak dipakai kecuali klien kelak memberikan lisensi webfont.

### Ikon

- **Lucide** dari paket npm `lucide-static` (versi dikunci di `package-lock.json`). Hanya ikon
  yang dipakai yang disalin ke `public/assets/icons/lucide/{nama}.svg` (daftarnya di
  `scripts/copy-assets.mjs`). Ditampilkan dengan komponen Blade `<x-icon name="truck" />`
  yang menyisipkan SVG inline, tanpa JavaScript. `stroke-width` 1,75, ukuran 20px (inline)
  atau 24px (chip).
- Chip ikon keunggulan: kotak 52px, radius 12px, latar `orange-50`, ikon `orange-700`.
  Chip ikon informasi: latar `navy-50`, ikon `navy-900`.
- **Logo merek** (WhatsApp, Instagram, Facebook, YouTube): SVG dari **Simple Icons** (CC0),
  disalin ke `public/assets/icons/brands/{nama}.svg`, ditampilkan dengan
  `<x-brand-icon name="whatsapp" />`. Tidak dimuat dari CDN.
- Tidak memakai emoji sebagai ikon.

### Bentuk & lain-lain

- Radius: tombol/input 10px, kartu 16px, chip ikon 12px.
- Bayangan sangat tipis, hanya untuk kartu yang perlu terangkat.
- Teks rata kiri (jangan justify), kecuali judul/hero yang memang rata tengah.
- Desain mobile-first; target sentuh minimal 44px.

### Logo & aset statis

| File | Lokasi | Dipakai untuk |
|---|---|---|
| `logo-horizontal.png` | `public/assets/images/brand/` | Header (latar putih), tinggi 48px desktop / 40px mobile |
| `logo-on-dark.png` | `public/assets/images/brand/` | Footer & latar navy (versi sementara, menunggu file resmi) |
| `favicon.png` (512px) | `public/assets/images/brand/` | Favicon PNG |
| `apple-touch-icon.png` | `public/assets/images/brand/` | Ikon saat disimpan di layar HP |
| `favicon.ico` | `public/` | Favicon tab browser |
| `pickup.webp`, `blind-van.webp`, `mobil-box.webp`, `driver-bongkar-muat.webp` | `public/assets/images/fleet/` | Armada (sementara, nanti lewat Media Library) |

Gambar armada wajib disertai keterangan "Visual armada merupakan ilustrasi" dan ditampilkan
selebar maksimal ±400px (resolusi sumber terbatas).

### Arah desain

- Latar putih dominan. Navy sebagai blok penjangkar kepercayaan, oranye untuk aksi.
- **Hero Beranda:** teks rata tengah, tiga armada (pick up, blind van, mobil box) berjajar di
  atas "jalan" navy bergaris putih dengan lengkungan oranye dari logo di belakangnya. Seluruh
  hero (header + teks + tombol + armada) harus muat di layar pertama tanpa scroll:
  tinggi `100svh` dikurangi header, minimum 560px, maksimum 820px. Pita angka navy dimulai
  tepat di bawah hero.
- Mockup rujukan: canvas desain "ANTARAYA — Hero Beranda".

---

## 5. Peta halaman (target)

**Menu navbar:** Beranda · Tentang Kami · Skema & Simulasi · Pilihan Armada · Cara Kerja ·
FAQ & Legalitas · tombol CTA oranye **"Daftar Mitra"**

**Di luar menu:** Daftar Mitra (formulir) · Kebijakan Privasi · Syarat & Disclaimer · 404

### Section per halaman

**Beranda**
1. Hero: headline "ANTARAYA - Jalur Mitra Dapat Armada", sub-headline, 2 tombol
   (Hitung Simulasi + Konsultasi via WhatsApp), foto armada
2. Baris angka penting (dari variabel CMS)
3. 4 kartu keunggulan
4. Mengapa bisnis logistik: perbandingan angkutan barang vs penumpang
5. Ringkasan 2 skema kemitraan
6. Logo mitra aplikator
7. CTA penutup

**Tentang Kami**
1. Header halaman
2. Profil PT Jalur Arah Nusantara
3. Filosofi nama (ANTAR + RAYA)
4. Visi & Misi (4 misi)
5. CTA penutup

**Skema & Simulasi** (halaman terpenting)
1. Header halaman
2. Detail 2 konsep kemitraan
3. Tabel biaya: kendaraan baru, kendaraan sendiri, tambahan BI Checking
4. Kalkulator simulasi interaktif (tab Konsep 1 / Konsep 2)
5. Disclaimer simulasi
6. Solusi BI Checking (Col 5)
7. CTA penutup

**Pilihan Armada**
1. Header halaman
2. Katalog 3 tipe kendaraan (Pick Up, Blind Van, Mobil Box) dengan galeri dan peruntukannya
3. Disclaimer visual
4. Mengapa mobil Jepang (4 poin)
5. CTA penutup

**Cara Kerja**
1. Header halaman
2. Alur pendaftaran 5 langkah
3. Alokasi setoran harian (setoran → cicilan → operasional → bagi hasil → sisa untuk driver)
4. Manajemen driver & mitigasi risiko
5. Transparansi pelaporan bulanan
6. CTA penutup

**FAQ & Legalitas**
1. Header halaman
2. FAQ accordion (bisa ditambah lewat CMS)
3. Dokumen legalitas perusahaan (NIB, akta, SK Kemenkumham, NPWP)
4. Disclaimer umum

**Daftar Mitra**
1. Header halaman + penjelasan alur setelah mendaftar
2. Formulir: nama, WhatsApp, email, domisili, skema yang diminati, sudah punya kendaraan,
   sumber info, persetujuan privasi → tersimpan di Inbox admin
3. Kontak alternatif (WhatsApp, telepon, alamat)

**Footer (semua halaman):** logo, tagline, alamat kantor, alamat pool (menyusul),
WhatsApp, email, media sosial (menyusul), dan disclaimer singkat.

---

## 5A. Spesifikasi teknis struktur (WAJIB diikuti)

Bagian ini adalah acuan baku. Jangan membuat slug, route, section key, atau nama file di luar
daftar ini. Jika perlu menambah atau mengubah, tanyakan dulu, lalu perbarui bagian ini.

### Halaman, slug, dan route

Slug dan route memakai bahasa Inggris (kebab-case). URL publik memakai bahasa Indonesia.

| Urutan menu | Halaman | Slug (`config/cms.php`) | Route name | URL |
|---|---|---|---|---|
| 1 | Beranda | `home` | `home` | `/` |
| 2 | Tentang Kami | `about` | `about` | `/tentang-kami` |
| 3 | Skema & Simulasi | `schemes` | `schemes` | `/skema-simulasi` |
| 4 | Pilihan Armada | `fleet` | `fleet` | `/pilihan-armada` |
| 5 | Cara Kerja | `how-it-works` | `how-it-works` | `/cara-kerja` |
| 6 | FAQ & Legalitas | `faq-legal` | `faq-legal` | `/faq-legalitas` |
| CTA | Daftar Mitra | `register` | `register` | `/daftar-mitra` |
| — | Kebijakan Privasi | `privacy` | `privacy` | `/kebijakan-privasi` |
| — | Syarat & Disclaimer | `disclaimer` | `disclaimer` | `/syarat-disclaimer` |

Formulir Daftar Mitra dikirim ke `POST /daftar-mitra` dengan route name `register.store`.

### Section per halaman

Kolom **Sumber data**:
- `CMS`: konten section di `page_sections` (teks, gambar dari Media Library, CTA)
- `SETTINGS`: variabel di site settings (angka kemitraan, kontak)
- `REPEATER`: daftar item di dalam konten section (bisa tambah, hapus, dan urutkan dari admin)
- `KODE`: dihitung atau dibuat oleh kode, tidak diedit admin

| Halaman | `section_key` (urutan) | Isi | Sumber data |
|---|---|---|---|
| home | `hero` | headline, sub-headline, 2 CTA, foto armada | CMS |
| home | `key-figures` | 4 angka penting | SETTINGS + CMS (label) |
| home | `advantages` | 4 kartu keunggulan | REPEATER |
| home | `why-logistics` | perbandingan barang vs penumpang | REPEATER (baris kriteria) |
| home | `schemes-summary` | ringkasan Konsep 1 & 2 | CMS + SETTINGS (biaya) |
| home | `partners` | logo mitra aplikator | REPEATER (Media) |
| home | `closing-cta` | CTA penutup | CMS |
| about | `page-header` | judul, sub-judul, gambar opsional | CMS |
| about | `company-profile` | profil PT | CMS |
| about | `philosophy` | makna ANTAR + RAYA | CMS |
| about | `vision-mission` | visi + daftar misi | CMS + REPEATER |
| about | `closing-cta` | CTA penutup | CMS |
| schemes | `page-header` | judul, sub-judul | CMS |
| schemes | `concepts` | detail Konsep 1 & 2 | CMS + SETTINGS |
| schemes | `fee-table` | biaya 3 pilihan | SETTINGS + CMS (keterangan) |
| schemes | `calculator` | kalkulator interaktif (tab Konsep 1/2) | SETTINGS + KODE |
| schemes | `disclaimer` | disclaimer simulasi | CMS |
| schemes | `bi-checking` | solusi Col 5 | CMS + SETTINGS |
| schemes | `closing-cta` | CTA penutup | CMS |
| fleet | `page-header` | judul, sub-judul | CMS |
| fleet | `catalog` | tipe armada + galeri + peruntukan | REPEATER (Media), menunggu keputusan jumlah tipe |
| fleet | `visual-disclaimer` | keterangan ilustrasi | CMS |
| fleet | `why-japanese` | 4 keunggulan mobil Jepang | REPEATER |
| fleet | `closing-cta` | CTA penutup | CMS |
| how-it-works | `page-header` | judul, sub-judul | CMS |
| how-it-works | `registration-steps` | alur 5 langkah | REPEATER |
| how-it-works | `deposit-allocation` | diagram alokasi setoran harian | SETTINGS + CMS (label) |
| how-it-works | `driver-management` | manajemen driver & mitigasi risiko | REPEATER |
| how-it-works | `reporting` | transparansi pelaporan | CMS |
| how-it-works | `closing-cta` | CTA penutup | CMS |
| faq-legal | `page-header` | judul, sub-judul | CMS |
| faq-legal | `faq` | pertanyaan & jawaban | REPEATER |
| faq-legal | `legal-documents` | dokumen legalitas (gambar/PDF) | REPEATER (Media) |
| faq-legal | `general-disclaimer` | disclaimer umum | CMS |
| register | `page-header` | judul + alur setelah mendaftar | CMS + REPEATER |
| register | `form` | label, opsi skema, teks persetujuan | CMS + KODE (validasi) |
| register | `contact-alternatives` | WhatsApp, telepon, alamat | SETTINGS |
| privacy | `content` | isi kebijakan privasi | CMS (teks panjang) |
| disclaimer | `content` | isi syarat & disclaimer | CMS (teks panjang) |

### Section yang dipakai berulang

`page-header`, `closing-cta`, dan blok disclaimer punya **struktur field yang sama di semua
halaman**. Buat masing-masing sebagai satu komponen Blade dan satu partial form admin yang
dipakai ulang, bukan disalin per halaman. Kontennya tetap tersimpan per halaman.

### Field standar setiap section

- `is_active`: tampil atau tidak (semua section)
- `eyebrow`, `title`, `subtitle`: untuk section yang punya judul (nama field selalu sama)
- CTA selalu berbentuk `{label, type: route|anchor|whatsapp|url, target}` dan divalidasi
  lewat `CmsLinkService`
- Gambar selalu berupa ID Media Library + teks alt, tidak pernah berupa path manual

### Konvensi nama file

| Jenis | Lokasi & nama |
|---|---|
| View halaman | `resources/views/pages/{slug}/index.blade.php` |
| View section | `resources/views/pages/{slug}/sections/{section-key}.blade.php` |
| Komponen section berulang | `resources/views/components/sections/{nama}.blade.php` |
| Form admin section | `resources/views/admin/pages/{slug}/sections/{section-key}-form.blade.php` |
| Konten fallback | `config/content/{slug}.php` |
| Presenter halaman | `app/Presenters/Pages/{Slug}Presenter.php` (StudlyCase, mis. `HowItWorksPresenter`) |
| Validasi section | satu class per halaman: `app/Http/Requests/Admin/Pages/Update{Slug}SectionRequest.php` |
| CSS global publik | `public/assets/css/{base,layouts,components,responsive}/*.css`, dimuat di `layouts/app.blade.php` |
| CSS halaman | `public/assets/css/pages/{slug}/{slug}.css` (gaya umum halaman, bila perlu) |
| CSS section | `public/assets/css/pages/{slug}/{section-key}.css`, dimuat lewat `@push('styles')` di view halaman, hanya untuk section yang butuh gaya sendiri |
| CSS admin | `public/assets/admin/css/*.css` |
| JS global | `public/assets/js/global/*.js` |
| JS halaman | `public/assets/js/pages/{slug}/{fitur}.js` (mis. `public/assets/js/pages/schemes/calculator.js`), dimuat lewat `@push('scripts')` |
| Font | `public/assets/fonts/{family}/*.woff2` + `public/assets/css/base/fonts.css` |
| Ikon Lucide | `public/assets/icons/lucide/{nama}.svg` → `<x-icon>` |
| Ikon merek | `public/assets/icons/brands/{nama}.svg` → `<x-brand-icon>` |
| Penanda versi aset | helper `asset_v('assets/css/...')` = `asset()` + `?v={filemtime}`; semua `<link>`/`<script>` aset lokal wajib memakainya |

**Prinsip "satu section, satu file":**

```
resources/views/pages/schemes/
├── index.blade.php                ← hanya @extends, @push CSS/JS, dan @include section berurutan
└── sections/
    ├── page-header.blade.php      ← (atau komponen berulang x-sections.page-header)
    ├── concepts.blade.php
    ├── fee-table.blade.php
    ├── calculator.blade.php
    ├── disclaimer.blade.php
    ├── bi-checking.blade.php
    └── closing-cta.blade.php

public/assets/css/pages/schemes/
├── concepts.css
├── fee-table.css
└── calculator.css                 ← hanya section yang butuh gaya sendiri

public/assets/js/pages/schemes/
└── calculator.js
```

- `index.blade.php` tidak berisi markup section; isinya hanya susunan `@include`, sehingga
  urutan section terlihat dalam satu layar.
- Setiap section dibungkus `@if ($data['is_active'])` dan diberi `id="{section-key}"`.
- Satu file Blade section idealnya < 150 baris. Bagian yang berulang di dalam section
  (mis. satu kartu) dipecah menjadi komponen di `resources/views/components/`.
- Header, footer, navigasi, tombol WhatsApp melayang tetap di `resources/views/partials/`.
| Anchor | `#{section-key}` (mis. `/skema-simulasi#calculator`) |

---

## 6. Variabel kemitraan & rumus simulasi

Semua angka di bawah ini **wajib diambil dari site settings (CMS)**, tidak boleh di-hardcode
di view, JS, atau konten. Angka yang sama dipakai di banyak halaman dan di kalkulator.

| Variabel | Nilai awal |
|---|---|
| Masa kemitraan | 5 tahun |
| Biaya kemitraan Konsep 1 | Rp25.000.000 |
| DP biaya kemitraan Konsep 1 | Rp7.500.000 |
| Tenor cicilan biaya kemitraan | 24 bulan (menunggu konfirmasi klien) |
| Biaya kemitraan Konsep 2 | Rp7.500.000 |
| Usia maksimal kendaraan Konsep 2 | 2 tahun |
| Setoran harian driver | Rp250.000 |
| Hari operasional per bulan | 27 hari |
| Cicilan kendaraan per bulan | Rp4.000.000 |
| Biaya operasional per bulan | Rp500.000 |
| Persentase bagi hasil mitra | 70% |
| Persentase bagi hasil perusahaan | dihitung otomatis: 100 − persentase mitra |
| Tambahan biaya BI Checking | Rp10.000.000 |

**Rumus:**
- Laba kotor = setoran harian × hari operasional
- Konsep 1: laba bersih = laba kotor − cicilan kendaraan − biaya operasional
- Konsep 2: laba bersih = laba kotor − biaya operasional
- Bagian mitra = laba bersih × % mitra; bagian perusahaan = laba bersih − bagian mitra

Contoh: Konsep 1 → Rp6.750.000 − Rp4.000.000 − Rp500.000 = Rp2.250.000 →
mitra Rp1.575.000, perusahaan Rp675.000.

**Aturan implementasi:**
- Rumus hanya ada di satu service PHP yang memiliki unit test. Kalkulator di browser memakai
  nilai yang dikirim lewat `@json`, dan hasilnya harus identik dengan perhitungan PHP.
- Perubahan angka kemitraan wajib tercatat di activity log (nilai lama dan nilai baru), dan
  sebaiknya melalui draft → publish.

---

## 7. Pertanyaan yang masih menunggu jawaban klien

Jangan mengarang jawaban untuk hal-hal berikut. Buat agar bisa diatur lewat CMS, atau tanyakan dulu.

1. Biaya Konsep 1: dibayar sekali di awal, atau DP Rp7,5 juta lalu dicicil 24 bulan?
2. Hak bagi hasil mulai berlaku sejak bulan pertama, atau setelah biaya kemitraan lunas?
3. Jumlah tipe armada tetap 3, atau bisa bertambah?
4. Lisensi font Nexa untuk web.
5. Domain yang dipakai: antaraya.id atau antaraya.com.
6. Izin memakai logo Lalamove, Deliveree, dan Qmove.
7. Alamat pool, akun media sosial, dan dokumen legalitas.
8. Apakah ANTARAYA dan CarAsset berada di bawah grup yang sama.

Data yang sudah ada:
- Alamat kantor: Gajah Mada Tower Lantai 19-01, Jl. Gajah Mada No. 19-26, Petojo Utara,
  Gambir, Jakarta Pusat 10130
- WhatsApp/Telepon: +62 851-1377-6262
- Email: infomitra@antaraya.com

Data kontak diisi lewat Pengaturan Website di admin, bukan di-hardcode.

---

## 8. Rencana tahapan

1. ~~Bersih-bersih salinan CarAsset~~ (selesai)
2. Identitas visual: token warna, font & ikon self-hosted di `public/assets/`, komponen tombol
   & ikon, logo & favicon, warna admin, penanda versi aset, hapus Vite/Tailwind, terjemahan
   `lang/id`, halaman `/_styleguide` (lokal)
3. Variabel kemitraan di site settings + service rumus + unit test + audit log
4. Refactor kerangka CMS (controller generik + presenter per halaman), lalu bangun halaman
   berurutan: Beranda → Skema & Simulasi → Daftar Mitra → Pilihan Armada → Cara Kerja →
   Tentang Kami → FAQ & Legalitas → Privasi & Disclaimer
5. Lead pipeline: notifikasi email, export CSV, event konversi GA4/Meta Pixel (ID dari settings)
6. SEO & performa: Open Graph, JSON-LD, `Sitemap:` di robots.txt, halaman error, optimasi
   gambar (WebP), cache konten
7. Keamanan & QA: header keamanan global, reset password admin, test, uji responsif, Lighthouse
8. Deploy: PHP 8.4, MySQL, config/route/view cache, storage:link, queue worker, backup

---

## 9. Aturan kerja

- **Satu branch per tahap** (mis. `tahap-2-identitas-visual`). Commit setiap langkah selesai
  dengan pesan yang jelas dalam Bahasa Indonesia. Jangan merge ke `main` atau push tanpa izin.
- **Jangan menghapus atau mengubah apa pun di luar cakupan tugas** tanpa bertanya dulu.
- Untuk mengedit file, **gunakan tool Edit**. Jangan menulis ulang file lewat regex atau
  `php -r` / `sed` yang rumit, karena pernah membuat satu file terhapus isinya.
  Python tidak berjalan dengan benar di folder project ini.
- Jangan pernah meng-commit `.env`, kredensial, atau isi `storage/`.
- Jangan hardcode angka kemitraan, kontak, atau teks brand di view. Ambil dari site settings
  atau konten CMS.
- Gunakan komponen yang sudah ada sebelum membuat komponen baru.
- Semua slug, route, section key, field, dan nama file **wajib mengikuti bagian 5A**.
  Jika sebuah tugas membutuhkan sesuatu di luar bagian 5A, berhenti dan tanyakan dulu.
- Untuk aturan bisnis yang ambigu, **tanyakan dulu**, jangan menebak.
- **Setelah setiap tahap, verifikasi:**
  `php artisan route:list`, `php artisan view:cache`, `php artisan config:cache`,
  `php artisan test`, `npm run build`, lalu `php artisan optimize:clear`.
  Pastikan admin bisa login dan halaman yang terdampak terbuka tanpa error.
- **Akhiri setiap tugas dengan laporan singkat:** file yang dihapus atau diubah, hasil
  verifikasi, hal yang butuh keputusan saya, dan daftar commit.