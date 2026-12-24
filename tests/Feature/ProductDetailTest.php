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

    public function test_catalog_supports_multi_word_and_specification_search_with_category_filter(): void
    {
        Product::query()->create([
            'slug' => 'heritage-rosewood-dreadnought',
            'name' => 'Heritage Rosewood Dreadnought',
            'category' => 'gitar',
            'category_label' => 'Gitar',
            'subtitle' => 'Gitar Akustik Buatan Tangan',
            'price' => 28000000,
            'stock' => 2,
            'featured' => true,
            'image' => 'images/placeholders/product-acoustic-guitar.svg',
            'description' => 'Gitar akustik dreadnought solid wood.',
            'specs' => ['Top' => 'Solid Sitka Spruce'],
        ]);

        Product::query()->create([
            'slug' => 'monarch-classic-valve-40',
            'name' => 'Monarch Classic Valve 40',
            'category' => 'amplifier',
            'category_label' => 'Amplifier',
            'subtitle' => 'Amplifier Tabung Klasik',
            'price' => 19200000,
            'stock' => 4,
            'featured' => true,
            'image' => 'images/placeholders/product-tube-amp.svg',
            'description' => 'Amplifier tabung 40 watt.',
            'specs' => ['Speaker' => 'Alnico Vintage'],
        ]);

        $this->get(route('catalog', ['q' => 'gitar sitka', 'kategori' => 'gitar']))
            ->assertOk()
            ->assertSee('Heritage Rosewood Dreadnought')
            ->assertDontSee('Monarch Classic Valve 40');
    }

    public function test_admin_product_form_includes_interactive_image_editor_and_storefront_uses_full_bleed_cards(): void
    {
        $admin = \App\Models\User::factory()->create();
        $admin->forceFill(['role' => \App\Models\User::ROLE_ADMIN])->save();

        $product = Product::query()->create([
            'slug' => 'gitar-editor-test',
            'name' => 'Gitar Editor Test',
            'category' => 'gitar',
            'category_label' => 'Gitar',
            'subtitle' => 'Gitar Elektrik',
            'price' => 12000000,
            'stock' => 2,
            'featured' => true,
            'image' => 'images/placeholders/product-electric-guitar.jpg',
            'description' => 'Produk uji editor foto admin.',
            'specs' => [],
        ]);

        $this->actingAs($admin)
            ->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('productImageEditor', false)
            ->assertSee('Editor Foto Produk')
            ->assertSee('Hapus latar putih otomatis')
            ->assertSee('Terapkan foto');

        $this->get(route('catalog'))
            ->assertOk()
            ->assertSee('object-cover', false);

        $this->get(route('products.show', $product->slug))
            ->assertOk()
            ->assertSee('object-cover', false);
    }

    public function test_contact_page_renders_fast_response_wa_instagram_portfolio_and_google_maps(): void
    {
        StoreProfile::query()->create([
            'description' => 'Profil toko Quenchless Music.',
            'whatsapp_number' => '+62 898-3747-078',
        ]);

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('Contact Center')
            ->assertSee('Fast Response WA')
            ->assertSee('Portofolio')
            ->assertSee('https://www.instagram.com/quenchless_musik/', false)
            ->assertSee('https://wa.me/628983747078', false)
            ->assertSee('Quenchless Musik Palembang')
            ->assertSee('output=embed', false);
    }

    public function test_admin_can_upload_edit_and_delete_multi_photo_gallery_and_detail_page_renders_slider(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');

        $admin = \App\Models\User::factory()->create();
        $admin->forceFill(['role' => \App\Models\User::ROLE_ADMIN])->save();

        $makePhoto = static fn (string $name): \Illuminate\Http\UploadedFile => new \Illuminate\Http\UploadedFile(
            base_path('public/images/placeholders/product-electric-guitar.jpg'),
            $name,
            'image/jpeg',
            null,
            true
        );

        // 1. Store product with 1 main photo + 3 extra gallery photos (total 4 photos)
        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'name' => 'Custom Strat Sunburst',
                'category' => 'gitar',
                'subtitle' => 'Gitar Elektrik Custom',
                'price' => 21500000,
                'stock' => 2,
                'image' => $makePhoto('front.jpg'),
                'gallery' => [
                    $makePhoto('back.jpg'),
                    $makePhoto('headstock.jpg'),
                    $makePhoto('body.jpg'),
                ],
                'description' => 'Gitar custom dengan 4 sudut foto.',
                'specs' => [
                    ['name' => 'Body', 'value' => 'Alder'],
                ],
            ])
            ->assertRedirect(route('admin.products.index'));

        $product = Product::query()->where('slug', 'custom-strat-sunburst')->firstOrFail();

        $this->assertCount(3, $product->gallery);
        $this->assertCount(4, $product->gallery_urls);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($product->image);
        foreach ($product->gallery as $path) {
            \Illuminate\Support\Facades\Storage::disk('public')->assertExists($path);
        }

        // 2. Detail page displays slider, counter, thumbnails, and lightbox
        $this->get(route('products.show', $product->slug))
            ->assertOk()
            ->assertSee('data-gallery-track', false)
            ->assertSee('1 / 4')
            ->assertSee('data-gallery-thumb="3"', false)
            ->assertSee('sf-gallery-lightbox', false);

        // 3. Update product: remove 1 old gallery photo & add 2 new gallery photos (total 4 extra = 5 photos)
        $removedPath = $product->gallery[0];
        $this->actingAs($admin)
            ->put(route('admin.products.update', $product), [
                'name' => 'Custom Strat Sunburst',
                'category' => 'gitar',
                'subtitle' => 'Gitar Elektrik Custom',
                'price' => 21500000,
                'stock' => 2,
                'remove_gallery' => [$removedPath],
                'gallery' => [
                    $makePhoto('neck.jpg'),
                    $makePhoto('bridge.jpg'),
                ],
                'description' => 'Gitar custom dengan 5 sudut foto.',
                'specs' => [
                    ['name' => 'Body', 'value' => 'Alder'],
                ],
            ])
            ->assertRedirect(route('admin.products.index'));

        $product->refresh();
        $this->assertCount(4, $product->gallery);
        $this->assertCount(5, $product->gallery_urls);
        \Illuminate\Support\Facades\Storage::disk('public')->assertMissing($removedPath);

        // 4. Deleting product cleans up both main photo and all gallery photos
        $allPaths = array_merge([$product->image], $product->gallery);
        $this->actingAs($admin)
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));

        foreach ($allPaths as $path) {
            \Illuminate\Support\Facades\Storage::disk('public')->assertMissing($path);
        }
    }
}
