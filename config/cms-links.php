<?php

/*
|--------------------------------------------------------------------------
| ANTARAYA CMS — CTA Link Whitelist
|--------------------------------------------------------------------------
|
| Whitelist route internal dan anchor yang benar-benar ada pada front-end.
| CmsLinkService menolak CTA admin yang menunjuk ke route/anchor di luar
| daftar ini. Tambahkan route & anchor baru setiap kali halaman dibuat.
|
*/

return [
    'routes' => [
        'home',
    ],

    'anchors' => [
        'home' => [],
    ],
];
