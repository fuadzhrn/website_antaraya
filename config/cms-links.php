<?php

/*
|--------------------------------------------------------------------------
| ANTARAYA CMS — CTA Link Whitelist
|--------------------------------------------------------------------------
|
| Route dan anchor yang boleh dituju CTA admin, diturunkan langsung dari
| config/cms.php agar tidak ada daftar kedua yang bisa ketinggalan:
| anchor = section_key. CmsLinkService menolak tujuan di luar daftar ini
| dan menyembunyikan CTA ke halaman yang route-nya belum terdaftar.
|
*/

$pages = (require __DIR__.'/cms.php')['pages'];

return [
    'routes' => array_column($pages, 'route_name'),
    'anchors' => array_combine(
        array_column($pages, 'route_name'),
        array_map(fn (array $page) => array_keys($page['sections']), array_values($pages)),
    ),
];
