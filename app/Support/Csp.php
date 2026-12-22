<?php

namespace App\Support;

/**
 * Nonce Content-Security-Policy, satu per request. Disimpan di atribut
 * request agar middleware SetSecurityHeaders dan view (csp_nonce()) memakai
 * nilai yang sama, dan setiap request (termasuk di test) mendapat nonce baru.
 */
class Csp
{
    private const ATTRIBUTE = 'csp_nonce';

    public static function nonce(): string
    {
        $request = request();
        $nonce = $request->attributes->get(self::ATTRIBUTE);

        if (! is_string($nonce) || $nonce === '') {
            $nonce = base64_encode(random_bytes(18));
            $request->attributes->set(self::ATTRIBUTE, $nonce);
        }

        return $nonce;
    }
}
