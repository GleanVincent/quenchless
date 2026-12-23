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
