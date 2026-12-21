<?php

namespace App\Support;

/**
 * Normalisasi nomor WhatsApp Indonesia ke format wa.me: 62xxxxxxxxxx.
 * Menerima 08…, 8…, 62…, +62…, 0062…, dengan spasi, strip, titik, kurung.
 */
class WhatsAppNumber
{
    /** @return string|null null bila kosong atau bukan nomor ponsel Indonesia yang wajar */
    public static function normalize(?string $number): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $number) ?? '';
        $digits = preg_replace('/^00/', '', $digits) ?? '';

        // Sisakan bagian nasional (8xxx…), termasuk salah tulis "+62 0851…".
        $national = preg_replace('/^(62)?0?/', '', $digits) ?? '';

        return preg_match('/^8\d{7,12}$/', $national) === 1 ? '62'.$national : null;
    }
}
