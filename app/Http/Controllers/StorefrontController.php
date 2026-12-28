<?php

namespace App\Http\Controllers;

use App\Data\ProductCatalog;
use App\Models\Product;
use App\Models\StoreProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function home(): View
    {
        $storeProfile = StoreProfile::current();

        return view('pages.home', [
            'title' => config('quenchless.name', 'Quenchless Music').' — Showroom & Koleksi Instrumen Musik',
            'metaDescription' => Str::limit(trim(preg_replace('/\s+/', ' ', (string) $storeProfile->description)), 160),
            'brands' => ProductCatalog::brands(),
            'highlights' => ProductCatalog::highlights(),
            'storeProfile' => $storeProfile,
            'featuredProducts' => Product::published()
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
            'urutkan' => ['nullable', 'string', Rule::in(['unggulan', 'nama', 'harga_terendah', 'harga_tertinggi'])],
        ]);

        $selectedCategory = trim((string) ($filters['kategori'] ?? ''));
        $searchQuery = trim((string) ($filters['q'] ?? ''));
        $selectedSort = trim((string) ($filters['urutkan'] ?? 'unggulan'));

        $query = Product::published()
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
            });

        match ($selectedSort) {
            'nama' => $query->orderBy('name'),
            'harga_terendah' => $query->orderBy('price')->orderBy('name'),
            'harga_tertinggi' => $query->orderByDesc('price')->orderBy('name'),
            default => $query->orderByDesc('featured')->orderBy('name'),
        };

        $products = $query->get()->toArray();
        $categoryCounts = Product::published()
            ->selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category')
            ->all();

        $categories = ProductCatalog::categories();
        $catalogDescription = $selectedCategory !== '' && isset($categories[$selectedCategory])
            ? 'Jelajahi koleksi '.$categories[$selectedCategory].' pilihan di showroom '.config('quenchless.name', 'Quenchless Music').'.'
            : 'Jelajahi katalog gitar, bass, drum, keyboard, amplifier, dan audio di showroom '.config('quenchless.name', 'Quenchless Music').'.';

        return view('pages.catalog', [
            'title' => 'Katalog Produk — '.config('quenchless.name', 'Quenchless Music'),
            'metaDescription' => $catalogDescription,
            'products' => $products,
            'categories' => $categories,
            'categoryCounts' => $categoryCounts,
            'selectedCategory' => $selectedCategory,
            'selectedSort' => $selectedSort,
            'searchQuery' => $searchQuery,
            'totalProducts' => Product::published()->count(),
        ]);
    }

    public function show(Product $product): View
    {
        if (! $product->is_published && ! auth()->user()?->isAdmin()) {
            abort(404);
        }

        $relatedProducts = Product::published()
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

        $productMetaDescription = Str::limit(
            trim($product->subtitle.' · '.$formattedPrice.' — '.preg_replace('/\s+/', ' ', (string) $product->description)),
            160
        );

        return view('pages.product-detail', [
            'title' => $product->name.' ('.$formattedPrice.') — '.config('quenchless.name', 'Quenchless Music'),
            'metaDescription' => $productMetaDescription,
            'ogType' => 'product',
            'ogImage' => $product->image_url,
            'product' => $product,
            'formattedPrice' => $formattedPrice,
            'whatsappUrl' => ProductCatalog::whatsappUrl($whatsappMessage),
            'storeProfile' => StoreProfile::current(),
            'relatedProducts' => $relatedProducts,
        ]);
    }

    public function contact(): View
    {
        $storeProfile = StoreProfile::current();
        $whatsappMessage = sprintf(
            'Halo %s, saya datang dari website dan ingin berkonsultasi mengenai instrumen, harga, atau layanan showroom.',
            config('quenchless.name', 'Quenchless Music')
        );

        return view('pages.contact', [
            'title' => 'Hubungi Kami — '.config('quenchless.name', 'Quenchless Music'),
            'metaDescription' => 'Hubungi '.config('quenchless.name', 'Quenchless Music').' via WhatsApp '.$storeProfile->whatsapp_number.' atau kunjungi showroom di '.$storeProfile->address.'.',
            'storeProfile' => $storeProfile,
            'whatsappUrl' => ProductCatalog::whatsappUrl($whatsappMessage),
            'instagramUrl' => $storeProfile->instagram_url,
            'facebookUrl' => $storeProfile->facebook_url,
            'mapsUrl' => $storeProfile->maps_url,
            'mapsEmbedUrl' => config('quenchless.showroom.maps_embed_url'),
        ]);
    }
}
