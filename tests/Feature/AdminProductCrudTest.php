<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_product_list_and_forms(): void
    {
        $this->seed(ProductSeeder::class);
        $this->actingAs($this->admin());

        $this->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('Profil toko')
            ->assertSee('Quenchless Custom Series S')
            ->assertDontSee('Slug URL')
            ->assertDontSee('quenchless-custom-series-s')
            ->assertSee('Tambah produk')
            ->assertSee('Ubah Quenchless Custom Series S');
    }

    public function test_admin_can_create_a_product(): void
    {
        Storage::fake('public');
        $data = $this->validProductData();

        $this->actingAs($this->admin())
            ->post(route('admin.products.store'), $data)
            ->assertRedirect(route('admin.products.index'));

        $product = Product::query()->where('slug', 'studio-electric-guitar')->firstOrFail();

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'slug' => 'studio-electric-guitar',
            'category_label' => 'Gitar',
            'price' => 12500000,
            'featured' => true,
        ]);
        Storage::disk('public')->assertExists($product->image);
    }

    public function test_admin_can_edit_a_product(): void
    {
        Storage::fake('public');
        $product = Product::query()->create($this->validProductDataForModel());
        $data = $this->validProductData();
        $data['name'] = 'Studio Electric Guitar Updated';

        $this->actingAs($this->admin())
            ->put(route('admin.products.update', $product), $data)
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Studio Electric Guitar Updated',
            'slug' => 'studio-electric-guitar',
        ]);
    }

    public function test_admin_can_delete_a_product(): void
    {
        $product = Product::query()->create($this->validProductDataForModel());

        $this->actingAs($this->admin())
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_admin_can_toggle_featured_status_from_the_product_card(): void
    {
        $data = $this->validProductDataForModel();
        $data['featured'] = false;
        $product = Product::query()->create($data);

        $this->actingAs($this->admin())
            ->patch(route('admin.products.featured', $product))
            ->assertRedirect();

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'featured' => true,
        ]);
    }

    public function test_admin_can_toggle_draft_status_and_hide_product_from_public(): void
    {
        $product = Product::query()->create($this->validProductDataForModel());

        $this->actingAs($this->admin())
            ->patch(route('admin.products.publish', $product))
            ->assertRedirect();

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'is_published' => false,
        ]);

        // Admin masih bisa melihat halaman detail produk draft
        $this->actingAs($this->admin())
            ->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Draft');

        // Pengunjung publik tidak melihat produk draft di katalog maupun halaman detail
        auth()->logout();
        $this->get(route('catalog'))
            ->assertOk()
            ->assertDontSee($product->name);

        $this->get(route('products.show', $product))
            ->assertNotFound();
    }

    public function test_admin_can_adjust_product_stock_quickly(): void
    {
        $data = $this->validProductDataForModel();
        $data['stock'] = 1;
        $product = Product::query()->create($data);

        $this->actingAs($this->admin())
            ->patchJson(route('admin.products.stock', $product), ['delta' => -1])
            ->assertOk()
            ->assertJson(['stock' => 0]);

        // Tidak boleh kurang dari 0
        $this->actingAs($this->admin())
            ->patchJson(route('admin.products.stock', $product), ['delta' => -1])
            ->assertOk()
            ->assertJson(['stock' => 0]);

        $this->actingAs($this->admin())
            ->patchJson(route('admin.products.stock', $product), ['delta' => 1])
            ->assertOk()
            ->assertJson(['stock' => 1]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 1,
        ]);
    }

    public function test_customer_cannot_access_product_management(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.products.index'))
            ->assertForbidden();
    }

    public function test_duplicate_product_names_receive_a_unique_generated_slug(): void
    {
        Product::query()->create($this->validProductDataForModel());
        $data = $this->validProductData();

        $this->actingAs($this->admin())
            ->post(route('admin.products.store'), $data)
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'name' => 'Studio Electric Guitar',
            'slug' => 'studio-electric-guitar-2',
        ]);
    }

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => User::ROLE_ADMIN])->save();

        return $user->fresh();
    }

    private function validProductData(): array
    {
        return [
            'name' => 'Studio Electric Guitar',
            'category' => 'gitar',
            'subtitle' => 'Gitar Elektrik',
            'price' => 12500000,
            'stock' => 4,
            'image' => new UploadedFile(
                base_path('public/images/placeholders/product-electric-guitar.jpg'),
                'product.jpg',
                'image/jpeg',
                null,
                true
            ),
            'description' => 'Gitar elektrik untuk kebutuhan studio.',
            'specs' => [
                ['name' => 'Pickup', 'value' => 'Dual Alnico V'],
            ],
            'featured' => '1',
        ];
    }

    private function validProductDataForModel(): array
    {
        $data = $this->validProductData();
        $data['slug'] = 'studio-electric-guitar';
        $data['category_label'] = 'Gitar';
        $data['specs'] = ['Pickup' => 'Dual Alnico V'];
        $data['image'] = 'images/placeholders/product-electric-guitar.jpg';

        return $data;
    }
}