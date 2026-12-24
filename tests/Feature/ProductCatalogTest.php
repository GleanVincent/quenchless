<?php

namespace Tests\Feature;

use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_displays_featured_products_from_the_database(): void
    {
        $this->seed(ProductSeeder::class);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Quenchless Custom Series S')
            ->assertDontSee('Velvet 4 Studio Bass');
    }
}