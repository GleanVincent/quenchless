<?php

namespace Tests\Feature;

use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCatalogPersistenceTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_seeder_creates_25_products_and_is_idempotent(): void
    {
        $this->seed(ProductSeeder::class);

        $this->assertDatabaseCount('products', 25);

        $this->seed(ProductSeeder::class);

        $this->assertDatabaseCount('products', 25);
        $this->assertDatabaseHas('products', [
            'slug' => 'quenchless-twin-reverb-combo',
        ]);
    }

    public function test_homepage_reads_featured_products_from_database(): void
    {
        $this->seed(ProductSeeder::class);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Quenchless Custom Series S')
            ->assertDontSee('Velvet 4 Studio Bass');
    }

    public function test_public_catalog_filters_database_products_by_category(): void
    {
        $this->seed(ProductSeeder::class);

        $this->get(route('catalog', ['kategori' => 'bass']))
            ->assertOk()
            ->assertSee('Velvet 4 Studio Bass')
            ->assertDontSee('Quenchless Custom Series S');
    }
}
