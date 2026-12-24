<?php

namespace App\Http\Controllers;

use App\Data\ProductCatalog;
use App\Models\Product;
<<<<<<< Updated upstream
use App\Models\StoreProfile;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
=======
>>>>>>> Stashed changes
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'brands' => ProductCatalog::brands(),
            'highlights' => ProductCatalog::highlights(),
<<<<<<< Updated upstream
            'storeProfile' => StoreProfile::current(),
=======
>>>>>>> Stashed changes
            'featuredProducts' => Product::query()
                ->where('featured', true)
                ->orderBy('id')
                ->limit(4)
                ->get()
                ->toArray(),
            'whatsappUrl' => ProductCatalog::whatsappUrl(),
        ]);
    }

    public function catalog(Request $request): View
    {
        $filters = $request->validate([
            'kategori' => ['nullable', 'string', Rule::in(array_keys(ProductCatalog::categories()))],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $products = Product::query()
            ->when($filters['kategori'] ?? null, fn ($query, $category) => $query->where('category', $category))
            ->when($filters['q'] ?? null, function ($query, $search): void {
                $search = '%'.$search.'%';

                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', $search)
                        ->orWhere('subtitle', 'like', $search)
                        ->orWhere('category_label', 'like', $search)
                        ->orWhere('description', 'like', $search);
                });
            })
            ->orderBy('name')
            ->get()
            ->toArray();

        return view('pages.catalog', [
            'products' => $products,
            'categories' => ProductCatalog::categories(),
            'selectedCategory' => $filters['kategori'] ?? '',
            'searchQuery' => $filters['q'] ?? '',
            'totalProducts' => Product::count(),
        ]);
    }

    public function show(Product $product): View
    {
        $relatedProducts = Product::query()
            ->whereKeyNot($product->getKey())
            ->orderByRaw('CASE WHEN category = ? THEN 0 ELSE 1 END', [$product->category])
            ->orderByDesc('featured')
            ->orderBy('name')
            ->limit(4)
            ->get()
            ->toArray();

        $formattedPrice = ProductCatalog::formatRupiah($product->price);
        $whatsappMessage = sprintf(
            'Halo %s, saya tertarik dengan produk %s (%s) dengan harga %s. Apakah unit ini masih tersedia?',
            config('quenchless.name', 'Quenchless Music'),
            $product->name,
            $product->subtitle,
            $formattedPrice
        );

        return view('pages.product-detail', [
            'title' => $product->name.' — '.config('quenchless.name', 'Quenchless Music'),
            'product' => $product,
            'formattedPrice' => $formattedPrice,
            'whatsappUrl' => ProductCatalog::whatsappUrl($whatsappMessage),
            'storeProfile' => StoreProfile::current(),
            'relatedProducts' => $relatedProducts,
        ]);
    }
}
