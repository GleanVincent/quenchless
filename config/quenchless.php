<?php

return [
    'name' => 'Quenchless Music',
    'wordmark' => 'QUENCHLESS',
    'subtitle' => 'MUSIC GROUP',
    'established_year' => 2013,
    'profile_year' => 2026,

    'whatsapp' => [
        // Nomor WhatsApp dalam format internasional tanpa '+' untuk tautan wa.me
        'number' => env('QUENCHLESS_WHATSAPP_NUMBER', '628983747078'),
        'display' => '+62 898-3747-078',
        'default_message' => 'Halo Quenchless Music, saya ingin berkonsultasi mengenai koleksi instrumen Anda.',
    ],

    'showroom' => [
        'name' => 'Quenchless Musik Palembang',
        'address' => 'Jl. Plamboyan 1, Sako Baru, Kec. Sako, Kota Palembang, Sumatera Selatan 30961',
        'hours' => 'Senin – Minggu, 08.00 – 22.00 WIB',
        'email' => 'halo@quenchlessmusic.id',
        'maps_url' => 'https://www.google.com/maps/place/Quenchless+Musik+Palembang/@-2.9292271,104.7767189,17z/data=!3m1!4b1!4m6!3m5!1s0x2e3b76c645ad577f:0xc8016bfdea14c166!8m2!3d-2.9292271!4d104.7792938!16s%2Fg%2F11df0xcj07',
        'maps_embed_url' => 'https://maps.google.com/maps?q=Quenchless+Musik+Palembang&ll=-2.9292271,104.7792938&z=16&hl=id&output=embed',
    ],

    'social' => [
        'facebook' => env('QUENCHLESS_FACEBOOK_URL', 'https://www.facebook.com/quenchlessmusik/?locale=id_ID'),
        'instagram' => env('QUENCHLESS_INSTAGRAM_URL', 'https://www.instagram.com/quenchless_musik/'),
    ],
];
