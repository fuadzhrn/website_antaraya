/*
 * ANTARAYA — penyalin aset statis (npm run assets:copy)
 *
 * npm hanya dipakai sebagai pengunduh aset. Script ini menyalin file yang
 * benar-benar dipakai dari node_modules ke public/assets/, lalu hasilnya
 * di-commit. node_modules tidak dibutuhkan di server.
 *
 * - Font  : @fontsource/* (subset latin, .woff2)  -> public/assets/fonts/{family}/
 * - Ikon  : lucide-static (daftar ICONS)          -> public/assets/icons/lucide/{nama}.svg
 * - Merek : simple-icons (daftar BRAND_ICONS)     -> public/assets/icons/brands/{nama}.svg
 *
 * Folder tujuan dibersihkan dulu (hanya file .woff2/.svg), jadi isi folder
 * selalu sama persis dengan daftar di bawah. Gagal dengan pesan jelas bila
 * ada file sumber yang tidak ditemukan. Tanpa dependency tambahan.
 */

import { copyFileSync, existsSync, mkdirSync, readdirSync, rmSync } from 'node:fs';
import { dirname, join, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const NODE_MODULES = join(ROOT, 'node_modules');
const PUBLIC_ASSETS = join(ROOT, 'public', 'assets');

/* -------------------------------------------------------------------------
   FONT — hanya subset latin dan ketebalan yang dipakai (CLAUDE.md bagian 4)
   ------------------------------------------------------------------------- */
const FONTS = [
    { pkg: '@fontsource/montserrat', family: 'montserrat', weights: [700, 800] },
    { pkg: '@fontsource/plus-jakarta-sans', family: 'plus-jakarta-sans', weights: [400, 500, 600] },
];

/* -------------------------------------------------------------------------
   IKON LUCIDE — (1) semua nama yang dipakai di view publik & admin
   (termasuk nama dinamis di array PHP / default prop komponen), lalu
   (2) ikon yang disiapkan untuk halaman ANTARAYA. Urut abjad.
   ------------------------------------------------------------------------- */
const ICONS = [
    // (1) Dipakai di view saat ini
    'arrow-down',
    'arrow-left',
    'arrow-right',
    'arrow-up',
    'chevron-right',
    'circle',
    'circle-alert',
    'circle-check',
    'circle-user-round',
    'clock',
    'external-link',
    'eye',
    'eye-off',
    'history',
    'image',
    'image-off',
    'images',
    'inbox',
    'info',
    'layout-dashboard',
    'log-in',
    'log-out',
    'mail',
    'map-pin',
    'menu',
    'message-circle',
    'panel-left',
    'panels-top-left',
    'pencil',
    'phone',
    'repeat',
    'rotate-ccw',
    'save',
    'search',
    'search-check',
    'settings',
    'shield-check',
    'trash-2',
    'triangle-alert',
    'undo-2',
    'upload',
    'upload-cloud',
    'x',

    // (2) Halaman ANTARAYA + pilihan ikon admin (config/cms.php -> icons)
    'badge-check',
    'battery-charging',
    'bike',
    'calculator',
    'calendar-days',
    'file-text',
    'fuel',
    'hand-coins',
    'handshake',
    'package',
    'package-check',
    'percent',
    'plus',
    'route',
    'smartphone',
    'truck',
    'user-round-check',
    'users',
    'utensils',
    'wallet',
    'wrench',
    'zap',
];

/* -------------------------------------------------------------------------
   IKON MEREK — Simple Icons (CC0). Nama tujuan = slug Simple Icons.
   ------------------------------------------------------------------------- */
const BRAND_ICONS = ['whatsapp', 'instagram', 'facebook', 'youtube'];

/* ------------------------------------------------------------------------- */

const errors = [];
let copied = 0;

function prepareDir(dir, extension) {
    mkdirSync(dir, { recursive: true });

    for (const name of readdirSync(dir)) {
        if (name.endsWith(extension)) {
            rmSync(join(dir, name));
        }
    }
}

function copy(source, target, label) {
    if (!existsSync(source)) {
        errors.push(`${label}: file sumber tidak ditemukan -> ${source}`);

        return;
    }

    copyFileSync(source, target);
    copied += 1;
}

function requirePackage(pkg) {
    const dir = join(NODE_MODULES, ...pkg.split('/'));

    if (!existsSync(dir)) {
        console.error(`\n[assets:copy] Paket "${pkg}" belum terpasang. Jalankan "npm install" dulu.\n`);
        process.exit(1);
    }

    return dir;
}

// Font
for (const font of FONTS) {
    const pkgDir = requirePackage(font.pkg);
    const targetDir = join(PUBLIC_ASSETS, 'fonts', font.family);

    prepareDir(targetDir, '.woff2');

    for (const weight of font.weights) {
        const fileName = `${font.family}-latin-${weight}-normal.woff2`;
        copy(join(pkgDir, 'files', fileName), join(targetDir, fileName), `Font ${font.family} ${weight}`);
    }

    // Lisensi SIL OFL ikut disalin di samping file font.
    copy(join(pkgDir, 'LICENSE'), join(targetDir, 'LICENSE.txt'), `Lisensi ${font.family}`);
}

// Ikon Lucide
{
    const pkgDir = requirePackage('lucide-static');
    const targetDir = join(PUBLIC_ASSETS, 'icons', 'lucide');

    prepareDir(targetDir, '.svg');

    for (const name of ICONS) {
        copy(join(pkgDir, 'icons', `${name}.svg`), join(targetDir, `${name}.svg`), `Ikon Lucide "${name}"`);
    }
}

// Ikon merek
{
    const pkgDir = requirePackage('simple-icons');
    const targetDir = join(PUBLIC_ASSETS, 'icons', 'brands');

    prepareDir(targetDir, '.svg');

    for (const name of BRAND_ICONS) {
        copy(join(pkgDir, 'icons', `${name}.svg`), join(targetDir, `${name}.svg`), `Ikon merek "${name}"`);
    }
}

if (errors.length > 0) {
    console.error('\n[assets:copy] GAGAL — aset berikut tidak ditemukan:');

    for (const message of errors) {
        console.error(`  - ${message}`);
    }

    console.error('\nPeriksa nama ikon/font di scripts/copy-assets.mjs atau versi paket di package-lock.json.\n');
    process.exit(1);
}

console.log(`[assets:copy] Selesai: ${copied} file disalin (${ICONS.length} ikon Lucide, ${BRAND_ICONS.length} ikon merek, ${FONTS.reduce((n, f) => n + f.weights.length, 0)} file font).`);
