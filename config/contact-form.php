<?php

/*
|--------------------------------------------------------------------------
| ANTARAYA — Contact Form / Consultation Technical Limits
|--------------------------------------------------------------------------
|
| Technical limits only — no credentials, no contact data. Every value
| here is meant to be tunable without touching the controller/request
| classes that read it.
|
*/

// Tidak dipakai sejak versi motor listrik (website tanpa formulir). Kode & tabel sengaja disimpan.
return [
    // Opsi "program" yang sah untuk formulir publik: daftar
    // ['value' => ..., 'label' => ..., 'is_active' => true]. Kosong di
    // Tahap 1 karena belum ada formulir publik — diisi saat formulir
    // Daftar Mitra dibuat (atau dipindah ke CMS).
    'program_options' => [],

    'rate_limit' => [
        'max_attempts' => 5,
        'decay_minutes' => 10,
    ],

    'spam_protection' => [
        'honeypot' => true,
        'minimum_fill_seconds' => 3,
        'maximum_form_age_minutes' => 120,
    ],

    'privacy' => [
        'store_ip_address' => false,
        'store_user_agent' => false,
    ],

    'validation' => [
        'name_max' => 150,
        'whatsapp_max' => 30,
        'email_max' => 255,
        'message_min' => 10,
        'message_max' => 3000,
    ],

    'pagination' => 20,
];
