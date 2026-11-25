<?php

/*
|--------------------------------------------------------------------------
| ANTARAYA — Akun Admin Awal
|--------------------------------------------------------------------------
|
| Dibaca HANYA oleh database/seeders/AdminUserSeeder.php. Nilainya diambil
| dari .env lewat config (bukan env() langsung di seeder) agar tetap
| terbaca setelah `php artisan config:cache`.
|
*/

return [
    'initial_user' => [
        'name' => env('ADMIN_NAME'),
        'username' => env('ADMIN_USERNAME'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],
];
