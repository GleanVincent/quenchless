<?php

namespace App\Http\Controllers;

use App\Data\ProductCatalog;
use App\Models\Product;
use App\Models\StoreProfile;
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
            'storeProfile' => StoreProfile::current(),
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

        $selectedCategory = trim((string) ($filters['kategori'] ?? ''));
        $searchQuery = trim((string) ($filters['q'] ?? ''));

        $products = Product::query()
            ->when($selectedCategory !== '', fn ($query) => $query->where('category', $selectedCategory))
            ->when($searchQuery !== '', function ($query) use ($searchQuery): void {
                $terms = preg_split('/\s+/', $searchQuery, -1, PREG_SPLIT_NO_EMPTY) ?: [];

                foreach ($terms as $term) {
                    $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term).'%';

                    $query->where(function ($subQuery) use ($like): void {
                        $subQuery->where('name', 'like', $like)
                            ->orWhere('subtitle', 'like', $like)
                            ->orWhere('category_label', 'like', $like)
                            ->orWhere('category', 'like', $like)
                            ->orWhere('description', 'like', $like)
                            ->orWhere('specs', 'like', $like);
                    });
                }
            })
            ->orderBy('name')
            ->get()
            ->toArray();

        return view('pages.catalog', [
            'products' => $products,
            'categories' => ProductCatalog::categories(),
            'selectedCategory' => $selectedCategory,
            'searchQuery' => $searchQuery,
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
