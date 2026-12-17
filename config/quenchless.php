<?php

return [
    'name' => 'Quenchless Music',
    'wordmark' => 'QUENCHLESS',
    'subtitle' => 'MUSIC GROUP',
    'established_year' => 1996,
    'profile_year' => 2026,

    'whatsapp' => [
        // Nomor WhatsApp dalam format internasional tanpa '+' untuk tautan wa.me
        'number' => env('QUENCHLESS_WHATSAPP_NUMBER', '6281234567890'),
        'display' => '+62 812-3456-7890',
        'default_message' => 'Halo Quenchless Music, saya ingin berkonsultasi mengenai koleksi instrumen Anda.',
    ],

    'showroom' => [
        'address' => 'Jl. Plamboyan 1, Sako Baru, Kec. Sako, Kota Palembang, Sumatera Selatan 30961',
        'hours' => 'Senin – Minggu, 10.00 – 21.00 WIB',
        'email' => 'halo@quenchlessmusic.id',
    ],
];
