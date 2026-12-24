<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\StoreProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_cards_on_home_and_catalog_link_to_detail_page_instead_of_whatsapp(): void
    {
        $product = Product::query()->create([
            'slug' => 'gitar-kustom-palembang',
            'name' => 'Gitar Kustom Palembang',
            'category' => 'gitar',
            'category_label' => 'Gitar',
            'subtitle' => 'Gitar Elektrik Kustom',
            'price' => 15500000,
            'stock' => 4,
            'featured' => true,
            'image' => 'images/placeholders/product-electric-guitar.jpg',
            'description' => 'Gitar kustom buatan tangan dengan suara hangat.',
            'specs' => ['Body' => 'Mahogany'],
        ]);

        $detailUrl = route('products.show', $product->slug);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('href="'.$detailUrl.'"', false);

        $this->get(route('catalog'))
            ->assertOk()
            ->assertSee('href="'.$detailUrl.'"', false);
    }

    public function test_product_detail_page_displays_all_admin_fields_and_whatsapp_button(): void
    {
        StoreProfile::query()->create([
            'description' => 'Profil toko Quenchless Music.',
            'whatsapp_number' => '+62 811-2233-4455',
        ]);

        $product = Product::query()->create([
            'slug' => 'amp-tabung-signature',
            'name' => 'Amp Tabung Signature 30W',
            'category' => 'amplifier',
            'category_label' => 'Amplifier',
            'subtitle' => 'Amplifier Tabung Boutique',
            'price' => 18750000,
            'stock' => 6,
            'featured' => true,
            'image' => 'images/placeholders/product-tube-amp.svg',
            'description' => "Amplifier tabung 30 watt dengan headroom luas.\nCocok untuk studio dan panggung.",
            'specs' => [
                'Daya' => '30 Watt Class A',
                'Speaker' => '1x12 Alnico',
            ],
        ]);

        $response = $this->get(route('products.show', $product->slug));

        $response->assertOk()
            ->assertSee('Amp Tabung Signature 30W')
            ->assertSee('Amplifier Tabung Boutique')
            ->assertSee('Rp 18.750.000')
            ->assertSee('Stok tersedia (6 unit)')
            ->assertSee('Amplifier tabung 30 watt dengan headroom luas.')
            ->assertSee('Cocok untuk studio dan panggung.')
            ->assertSee('Daya')
            ->assertSee('30 Watt Class A')
            ->assertSee('Speaker')
            ->assertSee('1x12 Alnico')
            ->assertSee('Pesan via WhatsApp')
            ->assertSee('https://wa.me/6281122334455', false);
    }

    public function test_product_detail_page_shows_out_of_stock_state_and_returns_404_for_unknown_slug(): void
    {
        $product = Product::query()->create([
            'slug' => 'synth-langka-8',
            'name' => 'Synth Langka 8',
            'category' => 'keyboard',
            'category_label' => 'Keyboard',
            'subtitle' => 'Synthesizer Analog',
            'price' => 29000000,
            'stock' => 0,
            'featured' => false,
            'image' => 'images/placeholders/product-synth.svg',
            'description' => 'Unit edisi terbatas.',
            'specs' => [],
        ]);

        $this->get(route('products.show', $product->slug))
            ->assertOk()
            ->assertSee('Stok sementara kosong')
            ->assertSee('Tanya Pre-Order via WhatsApp');

        $this->get('/produk/tidak-ada-slug-ini')->assertNotFound();
    }
}
