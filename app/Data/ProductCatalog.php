<?php

namespace App\Data;

use App\Models\StoreProfile;

/**
 * Sumber data produk dan divisi sementara berbasis array PHP.
 * Struktur metode dibuat menyerupai repository agar mudah diganti model Eloquent nantinya.
 */
class ProductCatalog
{
    /**
     * Daftar kategori resmi untuk halaman katalog.
     *
     * @return array<string, string>
     */
    public static function categories(): array
    {
        return [
            'gitar' => 'Gitar',
            'bass' => 'Bass',
            'drum' => 'Drum',
            'keyboard' => 'Keyboard',
            'amplifier' => 'Amplifier',
            'audio' => 'Audio',
        ];
    }

    /**
     * Lima kartu divisi pada halaman Beranda.
     *
     * @return array<int, array<string, string>>
     */
    public static function divisions(): array
    {
        return [
            [
                'title' => 'Divisi Instrumen',
                'subtitle' => 'Gitar Elektrik & Akustik',
                'description' => 'Kurasi instrumen kayu terbaik dunia dengan karakter nada presisi.',
                'image' => 'images/placeholders/division-guitar.jpg',
                'category' => 'gitar',
            ],
            [
                'title' => 'Amplifier & Audio',
                'subtitle' => 'Amplifier Tabung & Audio',
                'description' => 'Karakter suara analog sejati untuk ruang dengar dan panggung.',
                'image' => 'images/placeholders/division-amp.jpg',
                'category' => 'amplifier',
            ],
            [
                'title' => 'Studio & Keyboard',
                'subtitle' => 'Synthesizer & Stage Piano',
                'description' => 'Teknologi penyintesis dan tuts responsif bagi kreasi musikal.',
                'image' => 'images/placeholders/division-keyboard.svg',
                'category' => 'keyboard',
            ],
            [
                'title' => 'Workshop Kustom',
                'subtitle' => 'Luthier & Perakitan Kustom',
                'description' => 'Karya tangan presisi yang dibuat sesuai karakter bermain Anda.',
                'image' => 'images/placeholders/division-workshop.jpg',
                'category' => 'gitar',
            ],
            [
                'title' => 'Servis & Restorasi',
                'subtitle' => 'Restorasi & Kalibrasi Ahli',
                'description' => 'Merawat jiwa dan stabilitas resonansi instrumen Anda.',
                'image' => 'images/placeholders/division-service.jpg',
                'category' => 'audio',
            ],
        ];
    }

    /**
     * Instrument brands featured on the storefront.
     *
     * @return array<int, array{name: string, style: string}>
     */
    public static function brands(): array
    {
        return [
            ['name' => 'Fender', 'style' => 'fender'],
            ['name' => 'Yamaha', 'style' => 'yamaha'],
            ['name' => 'Fena', 'style' => 'fena'],
            ['name' => 'Ibanez', 'style' => 'ibanez'],
            ['name' => 'NUX', 'style' => 'nux'],
            ['name' => 'Roland', 'style' => 'roland'],
            ['name' => 'Marshall', 'style' => 'marshall'],
            ['name' => 'Cort', 'style' => 'cort'],
            ['name' => 'Gibson', 'style' => 'gibson'],
            ['name' => 'BOSS', 'style' => 'boss'],
        ];
    }

    /**
     * Empat pilar keunggulan toko pada halaman Beranda.
     *
     * @return array<int, array<string, string>>
     */
    public static function highlights(): array
    {
        return [
            [
                'icon' => 'shield',
                'title' => 'Distributor Resmi',
                'description' => 'Jaminan keaslian 100% dan inspeksi kualitas menyeluruh',
            ],
            [
                'icon' => 'wrench',
                'title' => 'Workshop Kustom',
                'description' => 'Luthier berpengalaman untuk penyetelan presisi',
            ],
            [
                'icon' => 'award',
                'title' => 'Garansi Seumur Hidup',
                'description' => 'Dukungan purna jual dan kalibrasi berkala',
            ],
            [
                'icon' => 'acoustic',
                'title' => 'Konsultasi Akustik',
                'description' => 'Solusi tata suara ruang rekaman profesional',
            ],
        ];
    }

    /**
     * Seluruh data produk dummy dalam satu array PHP.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function all(): array
    {
        return [
            [
                'id' => 1,
                'slug' => 'quenchless-custom-series-s',
                'name' => 'Quenchless Custom Series S',
                'category' => 'gitar',
                'category_label' => 'Gitar',
                'subtitle' => 'Gitar Elektrik Kustom',
                'price' => 38500000,
                'stock' => 3,
                'featured' => true,
                'image' => 'images/placeholders/product-electric-guitar.jpg',
                'description' => 'Gitar elektrik buatan workshop kustom dengan bodi alder pilihan, neck roasted maple, serta konfigurasi pickup hand-wound untuk dinamika suara jernih hingga warm overdrive.',
                'specs' => [
                    'Bodi' => 'Alder Pilihan Sunburst Satin',
                    'Neck' => 'Roasted Maple Profil C Modern',
                    'Pickup' => 'Triple Single-Coil Hand-Wound',
                    'Fret' => '22 Medium Jumbo Stainless Steel',
                ],
            ],
            [
                'id' => 2,
                'slug' => 'monarch-classic-valve-40',
                'name' => 'Monarch Classic Valve 40',
                'category' => 'amplifier',
                'category_label' => 'Amplifier',
                'subtitle' => 'Amplifier Tabung Klasik',
                'price' => 19200000,
                'stock' => 4,
                'featured' => true,
                'image' => 'images/placeholders/product-tube-amp.svg',
                'description' => 'Amplifier combo 40 watt berarsitektur tabung penuh dengan panel anyaman tweed klasik. Menghasilkan headroom bersih yang luas serta saturasi harmonik alami saat volume dinaikkan.',
                'specs' => [
                    'Daya Output' => '40 Watt Full-Tube Class AB',
                    'Speaker' => '1x12 inci Alnico Vintage Voiced',
                    'Efek Bawaan' => 'Spring Reverb Analog & Tremolo',
                    'Kabinet' => 'Solid Pine Finger-Jointed',
                ],
            ],
            [
                'id' => 3,
                'slug' => 'nocturne-analog-poly-8',
                'name' => 'Nocturne Analog Poly-8',
                'category' => 'keyboard',
                'category_label' => 'Keyboard',
                'subtitle' => 'Synthesizer Analog Polifonik',
                'price' => 24500000,
                'stock' => 2,
                'featured' => true,
                'image' => 'images/placeholders/product-synth.svg',
                'description' => 'Synthesizer analog 8-voice dengan kontrol kenop langsung tanpa menu bertingkat, dilengkapi panel samping kayu kenari dan filter ladder berkarakter hangat untuk produksi studio maupun panggung.',
                'specs' => [
                    'Polifoni' => '8 Voice True Analog Signal Path',
                    'Osilator' => 'Dual VCO per Voice + Sub Oscillator',
                    'Tuts' => '49 Semi-Weighted dengan Aftertouch',
                    'Konektivitas' => 'Stereo Balanced Out, MIDI & USB',
                ],
            ],
            [
                'id' => 4,
                'slug' => 'aether-large-condenser',
                'name' => 'Aether Large Condenser',
                'category' => 'audio',
                'category_label' => 'Audio',
                'subtitle' => 'Mikrofon Rekaman Studio',
                'price' => 9800000,
                'stock' => 7,
                'featured' => true,
                'image' => 'images/placeholders/product-condenser-mic.svg',
                'description' => 'Mikrofon kondensor diafragma besar dengan respons vokal intim dan detail transien instrumen akustik yang natural, lengkap dengan shockmount peredam getaran.',
                'specs' => [
                    'Pola Polar' => 'Cardioid Presisi',
                    'Respons Frekuensi' => '20 Hz – 20 kHz',
                    'SPL Maksimum' => '138 dB SPL',
                    'Kelengkapan' => 'Shockmount Metal & Hardcase',
                ],
            ],
            [
                'id' => 5,
                'slug' => 'heritage-rosewood-dreadnought',
                'name' => 'Heritage Rosewood Dreadnought',
                'category' => 'gitar',
                'category_label' => 'Gitar',
                'subtitle' => 'Gitar Akustik Buatan Tangan',
                'price' => 28000000,
                'stock' => 2,
                'featured' => true,
                'image' => 'images/placeholders/product-acoustic-guitar.svg',
                'description' => 'Gitar akustik dreadnought berkonstruksi solid wood dengan top spruce berumur matang dan back/side rosewood untuk proyeksi bass dalam serta sustain panjang.',
                'specs' => [
                    'Top' => 'Solid Sitka Spruce Pilihan',
                    'Back & Side' => 'Solid Rosewood Berlapis Satin Tipis',
                    'Nut & Saddle' => 'Unbleached Bone',
                    'Finishing' => 'Natural Open-Pore Nitro',
                ],
            ],
            [
                'id' => 6,
                'slug' => 'velvet-4-jazz-bass',
                'name' => 'Velvet 4 Studio Bass',
                'category' => 'bass',
                'category_label' => 'Bass',
                'subtitle' => 'Bass Elektrik 4 Senar',
                'price' => 17500000,
                'stock' => 5,
                'featured' => false,
                'image' => 'images/placeholders/product-bass.svg',
                'description' => 'Bass elektrik 4 senar dengan kontur bodi ergonomis dan preamp aktif-pasif 3-band yang fleksibel untuk rekaman sesi maupun penampilan live.',
                'specs' => [
                    'Konfigurasi' => '4 Senar Scale 34 inci',
                    'Pickup' => 'Dual Alnico V Humbucking',
                    'Elektronik' => 'Switch Aktif / Pasif 18V',
                    'Bridge' => 'High-Mass Brass Saddles',
                ],
            ],
            [
                'id' => 7,
                'slug' => 'cadence-maple-shell-pack',
                'name' => 'Cadence Maple Shell Pack',
                'category' => 'drum',
                'category_label' => 'Drum',
                'subtitle' => 'Set Drum Akustik 5-Piece',
                'price' => 31000000,
                'stock' => 2,
                'featured' => false,
                'image' => 'images/placeholders/product-drum.svg',
                'description' => 'Set drum akustik 5-piece berbahan maple 7-lapis dengan bearing edge 45 derajat untuk attack jernih, resonansi terkontrol, dan tuning stabil di ruang studio.',
                'specs' => [
                    'Material Shell' => '100% North Maple 7-Ply',
                    'Ukuran Kick' => '22 x 18 inci',
                    'Snare' => '14 x 6.5 inci Die-Cast Hoops',
                    'Finishing' => 'Espresso Burst Lacquer',
                ],
            ],
            [
                'id' => 8,
                'slug' => 'solstice-stage-piano-88',
                'name' => 'Solstice Stage Piano 88',
                'category' => 'keyboard',
                'category_label' => 'Keyboard',
                'subtitle' => 'Stage Piano Hammer-Action',
                'price' => 26900000,
                'stock' => 3,
                'featured' => false,
                'image' => 'images/placeholders/product-synth.svg',
                'description' => 'Stage piano 88 tuts graded hammer-action dengan mesin suara grand piano berlapis multisample serta efek preamp elektrik klasik untuk kebutuhan panggung profesional.',
                'specs' => [
                    'Tuts' => '88 Graded Hammer-Action Ivory Touch',
                    'Mesin Suara' => 'Dual Layer Acoustic & Electric Piano',
                    'Polifoni' => '256 Note',
                    'Bobot' => '14.5 kg Rangka Aluminium',
                ],
            ],
            [
                'id' => 9,
                'slug' => 'quenchless-classic-t-electric',
                'name' => 'Quenchless Classic T Electric',
                'category' => 'gitar',
                'category_label' => 'Gitar',
                'subtitle' => 'Gitar Elektrik T-Style',
                'price' => 12800000,
                'stock' => 6,
                'featured' => false,
                'image' => 'images/placeholders/product-electric-guitar.svg',
                'description' => 'Gitar elektrik T-style dengan bodi ringan, neck maple nyaman, dan karakter suara jernih untuk latihan, rekaman, maupun panggung.',
                'specs' => [
                    'Bodi' => 'Poplar dengan Finishing Gloss',
                    'Neck' => 'Maple Profil C',
                    'Pickup' => 'Dua Single-Coil Keramik',
                    'Fret' => '22 Medium Jumbo',
                ],
            ],
            [
                'id' => 10,
                'slug' => 'aurora-parlor-acoustic',
                'name' => 'Aurora Parlor Acoustic',
                'category' => 'gitar',
                'category_label' => 'Gitar',
                'subtitle' => 'Gitar Akustik Parlor',
                'price' => 7450000,
                'stock' => 8,
                'featured' => false,
                'image' => 'images/placeholders/product-acoustic-guitar.svg',
                'description' => 'Gitar akustik berbodi parlor yang ringkas dengan respons mid yang hangat, cocok untuk fingerstyle dan menemani perjalanan.',
                'specs' => [
                    'Top' => 'Solid Spruce',
                    'Back & Side' => 'Mahogany Laminasi',
                    'Neck' => 'Mahogany dengan Skala 24.75 inci',
                    'Elektronik' => 'Piezo Pickup dengan Tuner',
                ],
            ],
            [
                'id' => 11,
                'slug' => 'quenchless-modern-bass-5',
                'name' => 'Quenchless Modern Bass 5',
                'category' => 'bass',
                'category_label' => 'Bass',
                'subtitle' => 'Bass Elektrik 5 Senar',
                'price' => 14900000,
                'stock' => 4,
                'featured' => false,
                'image' => 'images/placeholders/product-bass.svg',
                'description' => 'Bass lima senar dengan neck ramping dan preamp onboard yang memudahkan pemain mendapatkan suara konsisten di berbagai genre.',
                'specs' => [
                    'Skala' => '34 inci',
                    'Bodi' => 'Okoume dengan Top Maple',
                    'Pickup' => 'Dual Soapbar Humbucker',
                    'Preamp' => 'Aktif 3-Band dengan Bypass',
                ],
            ],
            [
                'id' => 12,
                'slug' => 'pulse-electronic-drum-kit',
                'name' => 'Pulse Electronic Drum Kit',
                'category' => 'drum',
                'category_label' => 'Drum',
                'subtitle' => 'Set Drum Elektrik 5-Piece',
                'price' => 8650000,
                'stock' => 5,
                'featured' => false,
                'image' => 'images/placeholders/product-drum.svg',
                'description' => 'Set drum elektrik ringkas dengan pad mesh senyap, pilihan suara bawaan, dan output headphone untuk latihan di rumah.',
                'specs' => [
                    'Pad' => 'Snare Mesh Dual-Zone',
                    'Modul' => '250 Suara Drum dan 20 Kit',
                    'Konektivitas' => 'USB MIDI dan Output Stereo',
                    'Kelengkapan' => 'Rack, Pedal Kick, dan Hi-Hat',
                ],
            ],
            [
                'id' => 13,
                'slug' => 'solstice-compact-synth-61',
                'name' => 'Solstice Compact Synth 61',
                'category' => 'keyboard',
                'category_label' => 'Keyboard',
                'subtitle' => 'Synthesizer Digital 61 Tuts',
                'price' => 11750000,
                'stock' => 4,
                'featured' => false,
                'image' => 'images/placeholders/product-synth.svg',
                'description' => 'Synthesizer digital portabel dengan kontrol performa langsung dan beragam suara untuk latihan band maupun produksi musik.',
                'specs' => [
                    'Tuts' => '61 Tuts Sensitif Sentuhan',
                    'Suara' => '800 Tone dan 200 Style',
                    'Efek' => 'Reverb, Chorus, dan Master EQ',
                    'Konektivitas' => 'USB Audio/MIDI dan Sustain',
                ],
            ],
            [
                'id' => 14,
                'slug' => 'titan-stage-amplifier-100',
                'name' => 'Titan Stage Amplifier 100',
                'category' => 'amplifier',
                'category_label' => 'Amplifier',
                'subtitle' => 'Amplifier Gitar Solid-State',
                'price' => 6900000,
                'stock' => 7,
                'featured' => false,
                'image' => 'images/placeholders/product-tube-amp.svg',
                'description' => 'Amplifier panggung 100 watt dengan dua kanal, kontrol EQ lengkap, dan koneksi line out untuk latihan serta pertunjukan.',
                'specs' => [
                    'Daya Output' => '100 Watt',
                    'Speaker' => '1x12 inci',
                    'Kanal' => 'Clean dan Overdrive',
                    'Fitur' => 'Reverb Digital dan FX Loop',
                ],
            ],
            [
                'id' => 15,
                'slug' => 'clarity-small-diaphragm-pair',
                'name' => 'Clarity Small Diaphragm Pair',
                'category' => 'audio',
                'category_label' => 'Audio',
                'subtitle' => 'Sepasang Mikrofon Kondensor',
                'price' => 5350000,
                'stock' => 6,
                'featured' => false,
                'image' => 'images/placeholders/product-condenser-mic.svg',
                'description' => 'Sepasang mikrofon kondensor diafragma kecil untuk merekam gitar akustik, overhead drum, dan instrumen dengan detail yang seimbang.',
                'specs' => [
                    'Pola Polar' => 'Cardioid',
                    'Respons Frekuensi' => '30 Hz - 20 kHz',
                    'Sensitivitas' => '12 mV/Pa',
                    'Kelengkapan' => 'Klip Mikrofon dan Stereo Bar',
                ],
            ],
            [
                'id' => 16,
                'slug' => 'quenchless-vintage-s-junior',
                'name' => 'Quenchless Vintage S Junior',
                'category' => 'gitar',
                'category_label' => 'Gitar',
                'subtitle' => 'Gitar Elektrik Skala Pendek',
                'price' => 8950000,
                'stock' => 5,
                'featured' => false,
                'image' => 'images/placeholders/product-electric-guitar.svg',
                'description' => 'Gitar elektrik skala pendek dengan bodi kompak dan konfigurasi pickup serbaguna, nyaman untuk pemain muda maupun gitaris yang menyukai neck ringkas.',
                'specs' => [
                    'Skala' => '24 inci',
                    'Bodi' => 'Basswood',
                    'Pickup' => 'Humbucker dan Single-Coil',
                    'Bridge' => 'Hardtail Enam Saddle',
                ],
            ],
            [
                'id' => 17,
                'slug' => 'deep-tone-active-bass-5',
                'name' => 'Deep Tone Active Bass 5',
                'category' => 'bass',
                'category_label' => 'Bass',
                'subtitle' => 'Bass Aktif 5 Senar',
                'price' => 11200000,
                'stock' => 3,
                'featured' => false,
                'image' => 'images/placeholders/product-bass.svg',
                'description' => 'Bass lima senar aktif dengan rentang low yang solid dan kontrol tone onboard untuk kebutuhan panggung dan home studio.',
                'specs' => [
                    'Bodi' => 'Alder',
                    'Neck' => 'Maple, Bolt-On',
                    'Pickup' => 'Dua Split-Coil',
                    'Elektronik' => 'Preamp Aktif 2-Band',
                ],
            ],
            [
                'id' => 18,
                'slug' => 'rhythm-maple-snare-14',
                'name' => 'Rhythm Maple Snare 14',
                'category' => 'drum',
                'category_label' => 'Drum',
                'subtitle' => 'Snare Drum Maple 14 Inci',
                'price' => 4250000,
                'stock' => 4,
                'featured' => false,
                'image' => 'images/placeholders/product-drum.svg',
                'description' => 'Snare maple dengan karakter artikulasi jelas dan sensitivitas tinggi, sesuai untuk rekaman studio maupun permainan live.',
                'specs' => [
                    'Ukuran' => '14 x 6 inci',
                    'Shell' => 'Maple 8-Ply',
                    'Hoop' => 'Triple-Flange 2.3 mm',
                    'Finishing' => 'Natural Satin',
                ],
            ],
            [
                'id' => 19,
                'slug' => 'foundation-4x10-bass-cabinet',
                'name' => 'Foundation 4x10 Bass Cabinet',
                'category' => 'amplifier',
                'category_label' => 'Amplifier',
                'subtitle' => 'Kabinet Speaker Bass',
                'price' => 13800000,
                'stock' => 2,
                'featured' => false,
                'image' => 'images/placeholders/product-tube-amp.svg',
                'description' => 'Kabinet bass 4x10 dengan konstruksi kokoh dan respons punchy untuk panggung, dapat dipasangkan dengan head amplifier bass.',
                'specs' => [
                    'Speaker' => '4x10 inci',
                    'Daya Maksimum' => '800 Watt',
                    'Impedansi' => '8 Ohm',
                    'Konektor' => 'Speaker Input Ganda',
                ],
            ],
            [
                'id' => 20,
                'slug' => 'aurora-grand-jumbo',
                'name' => 'Aurora Grand Jumbo',
                'category' => 'gitar',
                'category_label' => 'Gitar',
                'subtitle' => 'Gitar Akustik Grand Jumbo',
                'price' => 15600000,
                'stock' => 3,
                'featured' => false,
                'image' => 'images/placeholders/product-acoustic-guitar.svg',
                'description' => 'Gitar akustik grand jumbo dengan volume besar dan sustain panjang, dilengkapi preamp untuk kebutuhan panggung.',
                'specs' => [
                    'Top' => 'Solid Cedar',
                    'Back & Side' => 'Rosewood Laminasi',
                    'Neck' => 'Mahogany dengan Skala 25.5 inci',
                    'Elektronik' => 'Under-Saddle Piezo dan EQ 3-Band',
                ],
            ],
            [
                'id' => 21,
                'slug' => 'pulse-usb-audio-interface',
                'name' => 'Pulse USB Audio Interface',
                'category' => 'audio',
                'category_label' => 'Audio',
                'subtitle' => 'Audio Interface 2-In 2-Out',
                'price' => 2950000,
                'stock' => 9,
                'featured' => false,
                'image' => 'images/placeholders/product-condenser-mic.svg',
                'description' => 'Audio interface USB ringkas dengan dua preamp mikrofon dan monitoring langsung untuk merekam vokal maupun instrumen.',
                'specs' => [
                    'Input' => '2 Combo XLR/TRS',
                    'Resolusi' => '24-bit / 192 kHz',
                    'Monitoring' => 'Direct Monitor dengan Kontrol Mix',
                    'Koneksi' => 'USB-C',
                ],
            ],
            [
                'id' => 22,
                'slug' => 'modern-keys-73-stage-piano',
                'name' => 'Modern Keys 73 Stage Piano',
                'category' => 'keyboard',
                'category_label' => 'Keyboard',
                'subtitle' => 'Stage Piano 73 Tuts',
                'price' => 18400000,
                'stock' => 3,
                'featured' => false,
                'image' => 'images/placeholders/product-synth.svg',
                'description' => 'Stage piano 73 tuts dengan mekanisme hammer-action dan pilihan suara piano elektrik untuk pemain panggung.',
                'specs' => [
                    'Tuts' => '73 Hammer-Action',
                    'Suara' => 'Piano Akustik, Elektrik, dan Organ',
                    'Polifoni' => '128 Note',
                    'Konektivitas' => 'MIDI, USB, dan Output Stereo',
                ],
            ],
            [
                'id' => 23,
                'slug' => 'kickstart-electronic-drum-pad',
                'name' => 'Kickstart Electronic Drum Pad',
                'category' => 'drum',
                'category_label' => 'Drum',
                'subtitle' => 'Pad Drum Elektrik Portabel',
                'price' => 1850000,
                'stock' => 10,
                'featured' => false,
                'image' => 'images/placeholders/product-drum.svg',
                'description' => 'Pad drum portabel dengan bantalan responsif dan metronom bawaan untuk latihan ritme kapan saja.',
                'specs' => [
                    'Pad' => '8 Pad Sensitif Sentuhan',
                    'Suara' => '100 Suara Instrumen',
                    'Koneksi' => 'USB MIDI dan Headphone',
                    'Daya' => 'Adaptor 9V atau USB',
                ],
            ],
            [
                'id' => 24,
                'slug' => 'clearwave-wireless-microphone',
                'name' => 'Clearwave Wireless Microphone',
                'category' => 'audio',
                'category_label' => 'Audio',
                'subtitle' => 'Sistem Mikrofon Nirkabel',
                'price' => 3750000,
                'stock' => 5,
                'featured' => false,
                'image' => 'images/placeholders/product-condenser-mic.svg',
                'description' => 'Sistem mikrofon nirkabel satu kanal dengan receiver ringkas dan koneksi stabil untuk presentasi maupun penampilan.',
                'specs' => [
                    'Tipe' => 'Handheld Dynamic',
                    'Respons Frekuensi' => '50 Hz - 16 kHz',
                    'Jangkauan' => 'Hingga 50 Meter',
                    'Kelengkapan' => 'Receiver, Mikrofon, dan Kabel',
                ],
            ],
            [
                'id' => 25,
                'slug' => 'quenchless-twin-reverb-combo',
                'name' => 'Quenchless Twin Reverb Combo',
                'category' => 'amplifier',
                'category_label' => 'Amplifier',
                'subtitle' => 'Amplifier Gitar Combo 2x12',
                'price' => 16800000,
                'stock' => 2,
                'featured' => false,
                'image' => 'images/placeholders/product-tube-amp.svg',
                'description' => 'Amplifier combo 2x12 dengan clean headroom luas, reverb berkarakter, dan dua kanal untuk kebutuhan panggung.',
                'specs' => [
                    'Daya Output' => '85 Watt',
                    'Speaker' => '2x12 inci Ceramic',
                    'Kanal' => 'Normal dan Vibrato',
                    'Efek' => 'Spring Reverb dan Tremolo',
                ],
            ],
        ];
    }

    /**
     * Mengambil koleksi unggulan untuk ditampilkan di Beranda.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function featured(int $limit = 5): array
    {
        return array_slice(
            array_values(array_filter(self::all(), fn (array $item): bool => (bool) ($item['featured'] ?? false))),
            0,
            $limit
        );
    }

    /**
     * Filter produk berdasarkan kategori dan kata kunci pencarian.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function filter(?string $category = null, ?string $search = null): array
    {
        $items = self::all();

        if ($category && array_key_exists($category, self::categories())) {
            $items = array_filter($items, fn (array $item): bool => $item['category'] === $category);
        }

        if ($search !== null && trim($search) !== '') {
            $needle = mb_strtolower(trim($search));
            $items = array_filter($items, function (array $item) use ($needle): bool {
                $haystack = mb_strtolower(
                    $item['name'].' '.$item['subtitle'].' '.$item['category_label'].' '.$item['description']
                );

                return str_contains($haystack, $needle);
            });
        }

        return array_values($items);
    }

    /**
     * Mencari satu produk berdasarkan slug.
     *
     * @return array<string, mixed>|null
     */
    public static function findBySlug(string $slug): ?array
    {
        foreach (self::all() as $item) {
            if ($item['slug'] === $slug) {
                return $item;
            }
        }

        return null;
    }

    public static function formatRupiah(int $amount): string
    {
        return 'Rp '.number_format($amount, 0, ',', '.');
    }

    public static function whatsappUrl(?string $message = null): string
    {
        $number = preg_replace('/\D+/', '', (string) StoreProfile::current()->whatsapp_number);
        $number = $number ?: (string) config('quenchless.whatsapp.number', '6281234567890');
        $text = $message ?: (string) config('quenchless.whatsapp.default_message');

        return 'https://wa.me/'.$number.'?text='.rawurlencode($text);
    }
}
