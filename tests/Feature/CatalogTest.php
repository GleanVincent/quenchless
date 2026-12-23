<?php

namespace Tests\Feature;

use Tests\TestCase;

class CatalogTest extends TestCase
{
    public function test_catalog_has_a_separate_page_with_all_products(): void
    {
        $this->get('/katalog')
            ->assertOk()
            ->assertSee('Katalog')
            ->assertSee('Quenchless Custom Series S')
            ->assertSee('Solstice Stage Piano 88');
    }

    public function test_catalog_can_filter_by_category_and_search(): void
    {
        $this->get('/katalog?kategori=gitar')
            ->assertOk()
            ->assertSee('Quenchless Custom Series S')
            ->assertSee('Heritage Rosewood Dreadnought')
            ->assertDontSee('Monarch Classic Valve 40');

        $this->get('/katalog?q=Condenser')
            ->assertOk()
            ->assertSee('Aether Large Condenser')
            ->assertDontSee('Quenchless Custom Series S');
    }
}
