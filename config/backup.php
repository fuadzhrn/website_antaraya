<?php

/*
|--------------------------------------------------------------------------
| Backup harian (php artisan antaraya:backup)
|--------------------------------------------------------------------------
| Isi zip: dump database (mysqldump untuk MySQL/MariaDB, salinan file untuk
| SQLite) + seluruh isi storage/app/public (upload Media Library).
*/

return [

    // Folder penyimpanan zip. Di luar public/, tidak bisa diakses dari web.
    'path' => env('BACKUP_PATH', storage_path('app/backups')),

    // Backup yang lebih lama dari ini dihapus otomatis setiap kali backup dibuat.
    'keep_days' => (int) env('BACKUP_KEEP_DAYS', 14),

    // Lokasi program mysqldump bila tidak ada di PATH server.
    'mysqldump_path' => env('BACKUP_MYSQLDUMP_PATH', 'mysqldump'),

    // Jadwal backup otomatis (scheduler) dalam zona waktu di bawah.
    'schedule_time' => '02:00',
    'schedule_timezone' => 'Asia/Jakarta',

    // File log di storage/logs yang lebih lama dari ini dihapus (antaraya:prune-logs).
    'log_keep_days' => (int) env('LOG_DAILY_DAYS', 14),

];
