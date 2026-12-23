<?php

namespace Database\Seeders;

use App\Data\ProductCatalog;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        foreach (ProductCatalog::all() as $product) {
            unset($product['id']);

            Product::query()->updateOrCreate(
                ['slug' => $product['slug']],
                $product
            );
        }
    }
}