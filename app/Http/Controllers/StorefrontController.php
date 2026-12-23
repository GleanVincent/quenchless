<?php

namespace App\Http\Controllers;

use App\Data\ProductCatalog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'brands' => ProductCatalog::brands(),
            'highlights' => ProductCatalog::highlights(),
            'featuredProducts' => ProductCatalog::featured(4),
            'whatsappUrl' => ProductCatalog::whatsappUrl(),
        ]);
    }

    public function catalog(Request $request): View
    {
        $filters = $request->validate([
            'kategori' => ['nullable', 'string', Rule::in(array_keys(ProductCatalog::categories()))],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        return view('pages.catalog', [
            'products' => ProductCatalog::filter($filters['kategori'] ?? null, $filters['q'] ?? null),
            'categories' => ProductCatalog::categories(),
            'selectedCategory' => $filters['kategori'] ?? '',
            'searchQuery' => $filters['q'] ?? '',
            'totalProducts' => count(ProductCatalog::all()),
        ]);
    }
}
